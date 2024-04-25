<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property Order $order
 */
class Payment extends Model
{
    use SoftDeletes;

    const NEW = 'new';
    const PAID = 'paid';
    const CANCEL = 'cancel';

    const PAYMENT_METHOD_CASH = 1;
    const PAYMENT_METHOD_CARD = 2;

    const TYPES = [
        'FULL' => 1,
        'PARTIAL' => 2,
    ];

    protected $fillable = [
        'b2p_id',
        'type',
        'amount',
        'status',
        'method',
        'paid_at',
    ];

    protected $casts = [
        'type' => 'integer',
        'method' => 'integer',
    ];

    # relations

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function orderDetails()
    {
        return $this->belongsToMany(OrderDetail::class, 'payment_details');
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

    public function scopeByMethod($query, $method)
    {
        return $query->where('method', $method);
    }

    public function scopePaid($query)
    {
        return $query->where('status', self::PAID);
    }

    public function isPaid(): bool
    {
        return $this->status === self::PAID;
    }

    public function isFullType(): bool
    {
        return $this->type === self::TYPES['FULL'];
    }

    public function isPartialType(): bool
    {
        return $this->type === self::TYPES['PARTIAL'];
    }
}
