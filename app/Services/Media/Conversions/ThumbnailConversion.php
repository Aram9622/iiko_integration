<?php

namespace App\Services\Media\Conversions;

use Intervention\Image\Image;

class ThumbnailConversion implements MediaConversion
{
    public function __construct(
        protected $width = 200,
        protected $height = 200
    ) {}

    public function manipulate(Image $image): void
    {
        [$x, $y] = [0, 0];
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
        $image->resize($this->width, $this->height);
    }
}
