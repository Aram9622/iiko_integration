<?php

namespace App\Models;

use App\Events\ProjectCreatedEvent;
use App\Events\ProjectDeletedEvent;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;

class Project extends Model
{
    use HasFactory, Notifiable, SoftDeletes;

    const TYPES = [
        'POINT' => 1,
        'CAFE' => 2,
    ];

    // TODO create constants integrations

    const TIMEZONES = [
        'KALT' => 'Europe/Kaliningrad',
        'MSK' => 'Europe/Moscow',
        'SAMT' => 'Europe/Samara',
        'YEKT' => 'Europe/Ekaterinburg',
        'OMST' => 'Europe/Omsk',
        'KRAT' => 'Europe/Krasnoyarsk',
        'IRKT' => 'Europe/Irkutsk',
        'YAKT' => 'Europe/Yakutsk',
        'VLAT' => 'Europe/Vladivostok',
        'MAGT' => 'Europe/Magadan',
        'PETT' => 'Europe/Petropavlovsk',
    ];

    protected $dispatchesEvents = [
        'created' => ProjectCreatedEvent::class,
        'deleted' => ProjectDeletedEvent::class,
    ];

    protected $fillable = [
        'user_id',
        'type',
        'name',
        'alias',
        'logo',
        'cover',
        'active',
        'tips',
        'time_zone',
    ];

    protected $casts = [
        'active' => 'boolean',
    ];

    public function users()
    {
        return $this->belongsToMany(User::class);
    }

    public function menus()
    {
        return $this->hasMany(Menu::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function tables()
    {
        return $this->hasMany(Table::class);
    }

    public function invites()
    {
        return $this->hasMany(Invite::class);
    }

    public function settings()
    {
        return $this->hasOne(ProjectSettings::class);
    }

    public function tariffs()
    {
        return $this->hasMany(ProjectTariff::class);
    }

    public function tariffRequests()
    {
        return $this->hasMany(TariffRequest::class);
    }

    public function currentTariff()
    {
        return $this->hasOne(ProjectTariff::class)->ActiveNow();
    }

    public function lastTariff()
    {
        // TODO-NEW: проверить, точно ли такая сортировка? Проверка на paid?
        return $this->hasOne(ProjectTariff::class)->NotActive()->orderBy('id', 'desc');
    }

    public function currentTariffRequest()
    {
        return $this->hasOne(TariffRequest::class)->InProcess();
    }

    public function alerts(): HasManyThrough
    {
        return $this->hasManyThrough(TableAlert::class, Table::class);
    }

    public function integration(): HasOne
    {
        return $this->hasOne(Integration::class, 'project_id', 'id');
    }

    public function iikoTerminals(): HasMany
    {
        return $this->hasMany(IikoTerminal::class);
    }

    public function shifts(): HasMany
    {
        return $this->hasMany(Shift::class);
    }

    public function activeShift(): HasOne
    {
        return $this->hasOne(Shift::class)->active();
    }

    # scopes

    public function scopeByUserId($query, $id)
    {
        return $query->where('user_id', $id);
    }

    # helpers

    public function isActive(): bool
    {
        return $this->active;
    }

    public function hasActiveSubscription(): bool
    {
        return $this->tariffs()
            ->ActiveNow()
            ->exists();
    }

    public function isActiveDynamicTariff(): bool
    {
        return $this->tariffs()
            ->ActiveNow()
            ->whereRelation('tariff', 'type', Tariff::TARIFF_TYPE_COMMISSION)
            ->exists();
    }

    public function hasTariffRequest(): bool
    {
        return $this->tariffRequests()
            ->InProcess()
            ->exists();
    }

    public function hasActiveShift(): bool
    {
        return $this->activeShift()->exists();
    }

    public function isOnlinePayment(): bool
    {
        return $this->settings->online_payment;
    }

    public function isAllowCallWaiter(): bool
    {
        return $this->settings->show_call_waiter;
    }

    public function deactivateCurrentSubscription(): void
    {
        if (!$this->currentTariff) {
            return;
        }

        $this->currentTariff->active = 0;
        $this->currentTariff->save();
    }

    public function isPointType(): bool
    {
        return $this->type === self::TYPES['POINT'];
    }

    public function isCafeType(): bool
    {
        return $this->type === self::TYPES['CAFE'];
    }
}
