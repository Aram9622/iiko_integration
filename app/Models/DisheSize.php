<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class DisheSize
 *
 * @property int $id
 * @property string $external_uuid
 * @property int $dishe_id
 * @property string $name
 * @property integer $price
 * @property integer $quantity
 * @property float $weight
 * @property float $kcal
 * @property float $proteins
 * @property float $fats
 * @property float $carbohydrates
 * @property int $order
 * @property boolean $is_default
 * @property boolean $active
 */
class DisheSize extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'price',
        'quantity',
        'weight',
        'kcal',
        'proteins',
        'fats',
        'carbohydrates',
        'is_default',
        'order',
        'active',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'active' => 'boolean',
        'is_default' => 'boolean',
        'weight' => 'float',
        'kcal' => 'float',
        'proteins' => 'float',
        'fats' => 'float',
        'carbohydrates' => 'float',
    ];

    # relations

    public function dishe()
    {
        return $this->belongsTo(Dishe::class);
    }

    /**
     * @return Attribute
     */
    protected function price(): Attribute
    {
        return Attribute::make(
            get: fn(int $value) => (float) ($value / 100),
            set: fn(float $value) => $value * 100,
        );
    }

    public function scopeActive($query)
    {
        return $query->where('active', 1);
    }

    public function scopeAvailable($query)
    {
        // сначала проверяем на null, т. к. таких размеров будет большинство
        return $query->where(function ($query) {
            $query->whereNull('quantity')
                  ->orWhere('quantity', '!=', 0);
        });
    }    
}
