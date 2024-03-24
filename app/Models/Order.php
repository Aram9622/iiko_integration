<?php

namespace App\Models;

use App\Events\OrderUpdatedEvent;
use App\Events\OrderUpdatingEvent;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;

class Order extends Model
{
    use HasFactory, Notifiable, SoftDeletes;

    const NEW = 'new';
    const WORK = 'work';
    const PAID = 'paid';
    const CLOSE = 'close';
    const CANCEL = 'cancel';

    const PAYMENT_TYPE_CASH = 1;
    const PAYMENT_TYPE_CARD = 2;

    protected $fillable = [
        'project_id',
        'table_id',
        'user_id',
        'status',
        'total_person',
        'payment_type',
    ];

    protected $casts = [
        'paid_at' => 'datetime',
        'paid_back_at' => 'datetime',
    ];

    protected $dispatchesEvents = [
        'updating' => OrderUpdatingEvent::class,
        'updated' => OrderUpdatedEvent::class,
    ];

    public function dishes()
    {
        # Требует название таблицы dishe_order, поэтому прописываем явно
        # Добавление в ответ полей из связанной таблицы order_dishe
        return $this->belongsToMany(Dishe::class, 'order_dishe')
            ->withPivot(['id', 'price', 'quantity', 'comment', 'paid_back_at'])
            ->orderByPivot('id', 'desc')
            ->withTimestamps();
    }

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function table() {
        return $this->belongsTo(Table::class);
    }

    public function project() {
        return $this->belongsTo(Project::class);
    }

    # scopes

    public function scopeByUserId($query, $userId) {
        return $query->where('user_id', $userId);
    }

    public function scopeByStatus($query, $status)
    {
        if (!is_array($status)) {
            $status = [$status];
        }
        
        return $query->whereIn('status', $status);
    }

    # attributes

    public function getTotalPriceAttribute() {
        # Подсчет суммы невозвращенных позиций в связанной таблице order_dishe
        return $this->dishes->whereNull('pivot.paid_back_at')->sum('pivot.price');
    }

    # helpers

    public function hasDishes()
    {
        return $this->dishes()->exists();
    }

    public function canChangeStatus($status)
    {
        switch ($this->status) {
            case self::NEW: return $status === self::WORK || $status === self::CANCEL;
            case self::WORK: return $status === self::PAID || $status === self::CANCEL;
            case self::PAID: return $status === self::CLOSE || $status === self::CANCEL;
            case self::CLOSE: return $status === self::CANCEL;
        }

        return false;
    }

    public function canUpdate(string $type = 'order') {
        return match ($type) {
            'order' => in_array($this->status, [self::NEW, self::WORK]),
            'status' => in_array($this->status, [self::NEW, self::WORK, self::PAID, self::CLOSE]),
            'reverse' => in_array($this->status, [self::PAID, self::CLOSE]),
            default => false,
        };
    }

    public function isPaid() {
        return $this->paid_at !== null;
    }

    public function isReverted() {
        return $this->paid_back_at !== null;
    }

    public function isPaymentByCash() {
        return $this->payment_type === self::PAYMENT_TYPE_CASH;
    }

    public function isPaymentByCard() {
        return $this->payment_type === self::PAYMENT_TYPE_CARD;
    }

    public function canReverseByCard() {
        return $this->isPaymentByCard() && $this->isPaid() && !$this->isReverted();
    }

    public function reverted() {
        $this->status = self::CANCEL;
        $this->paid_back_at = now();
        $this->save();
    }

    public function partlyReverted(array $orderDishesIds) {
        $this->dishes()->newPivotStatement()->whereIn('id', $orderDishesIds)->update(['paid_back_at' => now()]);
    }
}
