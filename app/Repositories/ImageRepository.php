<?php

namespace App\Repositories;

use App\Services\Media\Conversions\MediaConversion;
use App\Services\Media\Conversions\ThumbnailConversion;
use Exception;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;

class ImageRepository
{
    public function __construct(
        protected string $disk = 'public'
    ) {}

    public function disk(string $disk): self
    {
        $this->disk = $disk;

        return new self($disk);
    }

    public function saveImage(mixed $file, ?MediaConversion $conversion = new ThumbnailConversion): string
    {
        $image = Image::make($file)
            ->orientate();

        if ($conversion) {
            $conversion->manipulate($image);
        }

        $format = match ($image->mime()) {
            'image/png' => 'png',
            default => 'jpg',
        };

        $image->encode($format);

        $name = uniqid() .'_'. $image->width() .'_'. $image->height() . '.' . $format;

        if (Storage::disk($this->disk)->put($name, $image)) {
            return $name;
        }

        throw new Exception('Невозможно сохранить изображение');
    }

    public function deleteImage($image): void
    {
        if (!$image) {
            return;
        }

        Storage::disk($this->disk)->delete($image);
    }
}
