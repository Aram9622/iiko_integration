<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class ProjectTariff extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'project_tariff';

    protected $fillable = [
        'project_id',
        'tariff_id',
        'valid_from',
        'valid_till',
        'price',
        'percent',
    ];


    protected $dates = [
        'valid_till',
        'valid_from',
    ];

    protected $casts = [
        'percent' => 'float',
        'price' => 'float',
        'active' => 'boolean',
    ];

    protected $with = ['tariff'];

    # relations

    public function tariff()
    {
        return $this->hasOne(Tariff::class, 'id', 'tariff_id');
    }

    # scopes

    public function scopeNotActive($query) {
        return $query->where('active', 0);
    }

    public function scopeActiveNow($query) {
        return $query
            ->where('active', 1)
            ->where('valid_from', '<=', now())
            ->where('valid_till', '>=', now());
    }

    # helpers

    public function isSubscriptionFreeType() {
        # бесплатная подписка на фиксированный тариф
        return $this->tariff->isFixedTariff() && intval($this->price) === 0;
    }
}
