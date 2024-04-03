<?php

namespace App\Services\Media\Conversions;

use Intervention\Image\Image;

interface MediaConversion
{
    public function manipulate(Image $image): void;
}
