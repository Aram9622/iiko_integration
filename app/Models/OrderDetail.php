<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OrderDetail extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'dishe_size_id',
        'amount',
        'quantity',
        'comment',
    ];

    protected $casts = [
        'paid_back_at' => 'datetime',
    ];

    const NEW = 'new';
    const PAID = 'paid';

    # relations

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function disheSize()
    {
        return $this->belongsTo(DisheSize::class);
    }

    # attributes

    /**
     * @return Attribute
     */
    protected function amount(): Attribute
    {
        return Attribute::make(
            get: fn(int $value) => (float) ($value / 100),
            set: fn(float $value) => $value * 100,
        );
    }

    # scopes

    public function scopePaid($query)
    {
        return $query->where('status', self::PAID);
    }

    public function scopeUnpaid($query)
    {
        return $query->where('status', '!=', self::PAID);
    }

    public function scopeReverted($query)
    {
        return $query->whereNotNull('paid_back_at');
    }

    public function scopeNotReverted($query)
    {
        return $query->whereNull('paid_back_at');
    }
}
