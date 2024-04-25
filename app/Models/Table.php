<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Arr;

class Table extends Model
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'uuid',
        'project_id',
        'name',
        'order',
        'active',
    ];

    protected $casts = [
        'active' => 'boolean',
    ];

    # relations

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function currentOrder()
    {
        return $this->belongsTo(Order::class, 'id', 'table_id')
            ->with([
                'user',
                'details.disheSize.dishe',
            ])
            ->ByStatus([Order::NEW, Order::WORK]);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function alerts()
    {
        return $this->hasMany(TableAlert::class);
    }

    # scopes

    public function scopeFilter($query, $filters = []) {
        return $query->when(Arr::get($filters, 'status'), function($query, $status) {
            return $query->ByStatus($status);
        })
        ->when(Arr::has($filters, 'active'), function($query) use ($filters) {
            return $query->where('active', Arr::get($filters, 'active'));
        })
        ->when(Arr::get($filters, 'free'), function($query) {
            return $query->Free();
        })
        ->when(Arr::get($filters, 'q'), function($query, $q) {
            return $query->SearchByName($q);
        });
    }

    public function scopeSearchByName($query, $name) {
        return $query->where('name', 'like', "%{$name}%");
    }

    public function scopeByStatus($query, $status) {
        return $query->whereHas('orders', function($query) use ($status) {
            return $query->whereIn('status', is_array($status) ? $status : [$status]);
        });
    }

    public function scopeExcludeStatus($query, $status) {
        return $query->whereDoesntHave('orders', function($query) use ($status) {
            return $query->whereIn('status', is_array($status) ? $status : [$status]);
        });
    }

    public function scopeFree($query) {
        return $query->ExcludeStatus([Order::NEW, Order::WORK]);
    }

    # helpers

    public function isActive(): bool {
        return $this->active;
    }
}
