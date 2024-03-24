<?php

namespace App\Models;

use App\Events\TableAlertCreatedEvent;
use App\Events\TableAlertUpdatedEvent;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TableAlert extends Model
{
    use HasFactory;

    const NEW = 'new'; // создано
    const PROCESSED = 'processed'; // обработано
    const CANCELED = 'canceled'; // отменено

    const TYPE_CALL = 'call'; // позвать официанта
    const TYPE_BILL = 'bill'; // попросить счет (для фиксированного тарифа)

    protected $fillable = [
        'status',
        'type',
        'comment',
        'status_changed_at',
    ];

    protected $dispatchesEvents = [
        'created' => TableAlertCreatedEvent::class,
        'updated' => TableAlertUpdatedEvent::class,
    ];

    # scopes

    public function scopeByStatus($query, array $statuses)
    {
        if (!is_array($statuses)) {
            $statuses = [$statuses];
        }

        return $query->whereIn('status', $statuses);
    }

    public function scopeNew($query)
    {
        return $query->ByStatus(self::NEW);
    }

    # relations

    public function table() {
        return $this->belongsTo(Table::class);
    }

    # helpers

    public function isNew() {
        return $this->status === self::NEW;
    }

    public function canChangeStatus($status)
    {
        if ($this->isNew()) {
            return in_array($status, [self::PROCESSED, self::CANCELED]);
        }

        return false;
    }

    public function canUpdate() {
        return $this->isNew();
    }
}
