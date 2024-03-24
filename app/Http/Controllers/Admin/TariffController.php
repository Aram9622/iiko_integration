<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\BaseController;
use App\Http\Resources\TariffResource;
use App\Models\Tariff;

class TariffController extends BaseController
{
    public function getAll()
    {
        $tariffs = Tariff::Active()->get();

        return TariffResource::collection($tariffs);
    }
}
