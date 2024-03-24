<?php

namespace App\Repositories;

use Exception;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Storage;

use Image;

class ImageRepository
{
    public function saveImage($image, $to, $w = 200, $h = 200)
    {
        [$x, $y] = [0, 0];

        $image = Image::make($image);

        $width = $image->width();
        $height = $image->height();

        if ($width > $height) {
            $x = floor(($width - $height) / 2);
            $width = $height;
        }

        if ($width < $height) {
            $y = floor(($height - $width) / 2);
            $height = $width;
        }

        $image->crop($width, $height, $x, $y);
        $image->resize($w, $h);
        $image->encode('jpg');
        $image->orientate();

        $name = uniqid() .'_'. $w .'_'. $h .'.jpg';
        $path = $to .'/'. $name;

        if (Storage::disk('public')->put($path, $image)) {
            return $name;
        }

        throw new Exception('Невозможно сохранить изображение');
    }

    public function deleteImage($image, $from)
    {
        if (!$image) return;
        $path = $from . $image;
        Storage::disk('public')->delete($path);
    }
}