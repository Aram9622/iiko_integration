<?php

namespace App\Models;

use App\Events\OrderCreatingEvent;
use App\Events\OrderUpdatedEvent;
use App\Events\OrderUpdatingEvent;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

/**
 * @property OrderDetail[]|Collection $details
 * @property int $number
 */
class Order extends Model
{
    use HasFactory, Notifiable;

    const NEW = 'new';
    const WORK = 'work';
    const PAID = 'paid';
    const CLOSE = 'close';
    const CANCEL = 'cancel';

    protected $fillable = [
        'project_id',
        'table_id',
        'user_id',
        'status',
        'total_person',
    ];

    protected $dispatchesEvents = [
        'creating' => OrderCreatingEvent::class,
        'updating' => OrderUpdatingEvent::class,
        'updated' => OrderUpdatedEvent::class,
    ];

    # relations

    public function details()
    {
        return $this->hasMany(OrderDetail::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function table()
    {
        return $this->belongsTo(Table::class);
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    # scopes

    public function scopeByUserId($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeByStatus($query, $status)
    {
        if (!is_array($status)) {
            $status = [$status];
        }

        return $query->whereIn('status', $status);
    }

    public function scopeActive($query)
    {
        return $query->byStatus([
            self::NEW,
            self::WORK,
            self::PAID,
        ]);
    }

    # attributes

    public function getTotalPriceAttribute()
    {
        # Подсчет суммы невозвращенных позиций в связанной таблице
        return $this->details
            ->whereNull('paid_back_at')
            ->sum('amount');
    }

    public function getTotalUnpaidPriceAttribute()
    {
        # Подсчет суммы невозвращенных позиций в связанной таблице
        return $this->details
            ->whereNull('paid_back_at')
            ->where('status', '!=', OrderDetail::PAID)
            ->sum('amount');
    }

    # helpers

    public function hasDetails(): bool
    {
        return $this->details()->exists();
    }

    public function canChangeStatus($status): bool
    {
        switch ($this->status) {
            case self::NEW: return $status === self::WORK || $status === self::CANCEL;
            case self::WORK: return $status === self::PAID || $status === self::CANCEL;
            case self::PAID: return $status === self::CLOSE || $status === self::CANCEL;
            case self::CLOSE: return $status === self::CANCEL;
        }

        return false;
    }

    public function canUpdate(string $type = 'order'): bool
    {
        return match ($type) {
            'order' => in_array($this->status, [self::NEW, self::WORK]),
            'status' => in_array($this->status, [self::NEW, self::WORK, self::PAID, self::CLOSE]),
            'reverse' => in_array($this->status, [self::PAID, self::CLOSE]),
            default => false,
        };
    }

    public function isPaid()
    {
        return $this->status === self::PAID;
    }

    public function isReverted(): bool
    {
        return $this->paid_back_at !== null;
    }

    public function isPaymentByCash(): bool
    {
        # TODO после внедрения частичной оплаты нужно будет продумать то, что payments может быть несколько и с разным способом оплаты
        return $this->payments()
            ->byMethod(Payment::PAYMENT_METHOD_CASH)
            ->exists();
    }

    public function isPaymentByCard(): bool
    {
        # TODO после внедрения частичной оплаты нужно будет продумать то, что payments может быть несколько и с разным способом оплаты
        return $this->payments()
            ->byMethod(Payment::PAYMENT_METHOD_CARD)
            ->exists();
    }

    public function canReverseByCard(): bool
    {
        return $this->isPaymentByCard() && $this->isPaid() && !$this->isReverted();
    }

    public function reverted(): void
    {
        $this->status = self::CANCEL;
        $this->paid_back_at = now();

        $this->save();
    }

    public function partlyReverted(array $orderDetailIds): void
    {
        $this->details()
            ->whereKey($orderDetailIds)
            ->update(['paid_back_at' => now()]);
    }
}
