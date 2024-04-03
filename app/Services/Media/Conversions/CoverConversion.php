<?php

namespace App\Services\Media\Conversions;

use Intervention\Image\Image;

class CoverConversion implements MediaConversion
{
    public function __construct(
        protected $width = 800
    ) {}

    public function manipulate(Image $image): void
    {
        if ($image->width() > $this->width) {
            $image->resize($this->width, null, function($constraint) {
                $constraint->aspectRatio();
            });
        }

        $currentWidth = $image->width();
        $currentHeight = $image->height();

        $newWidth = min($currentWidth, floor($image->height() * 16 / 9));
        $newHeight = min($currentHeight, floor($newWidth * 9 / 16));

        $x = floor(($currentWidth - $newWidth) / 2);

        $image->crop($newWidth, $newHeight, $x);
    }
}
