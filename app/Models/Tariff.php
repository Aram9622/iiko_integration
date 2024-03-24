<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tariff extends Model
{
    use HasFactory;

    const TARIFF_TYPE_FEE = 'subscription_fee';
    const TARIFF_TYPE_COMMISSION = 'turnover_commission';

    protected $casts = [
        'percent' => 'float',
        'price' => 'float',
    ];

    # scopes

    public function scopeActive($query) {
        return $query->where('active', 1);
    }

    # helpers

    public function isActive() {
        return $this->active;
    }

    public static function getTestTariff() {
        $tariff = self::firstWhere('type', self::TARIFF_TYPE_FEE);

        return [
            'tariff_id' => $tariff->id,
            'price' => 0,
            'valid_from' => now(),
            'valid_till' => today()->endOfYear(),
        ];
    }

    public function isFixedTariff() {
        # абонентская плата
        return $this->type === self::TARIFF_TYPE_FEE;
    }

    public function isDynamicTariff() {
        # комиссия за оборот
        return $this->type === self::TARIFF_TYPE_COMMISSION;
    }
}
