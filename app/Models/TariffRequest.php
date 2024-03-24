<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TariffRequest extends Model
{
    use HasFactory;

    const CREATED = 'created'; // создана заявка
    const CONTRACTED = 'contracted'; // подписан договор (в ручном режиме)
    const COMPLETED = 'completed'; // завершено (авто: после перехода на тариф)
    const CANCELED = 'canceled'; // отменено (смешанный)
    // const CANCELED_BY_UPGRADE = 'canceled_by_upgrade'; // отменено в связи с переходом на другой тариф

    protected $table = 'tariff_request';

    protected $fillable = [
        'tariff_id',
    ];

    public function scopeInProcess($query)
    {
        return $query->whereIn('status', [TariffRequest::CREATED, TariffRequest::CONTRACTED]);
    }

    # helpers

    public function isContracted()
    {
        return $this->status === TariffRequest::CONTRACTED;
    }

    public function complete() {
        $this->status = TariffRequest::COMPLETED;
        $this->save();
    }
}
