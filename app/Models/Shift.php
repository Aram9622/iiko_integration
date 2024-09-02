<?php

namespace App\Models;

use App\Events\ShiftCreatingEvent;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Shift extends Model
{
    use HasFactory;

    protected $fillable = [
        'opened_by_user_id',
        'closed_by_user_id',
    ];

    protected $casts = [
        'closed_at' => 'datetime',
    ];

    protected $dispatchesEvents = [
        'creating' => ShiftCreatingEvent::class,
    ];

    public function project():BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function openedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function closedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeActive($query)
    {
        return $query->whereNull('closed_at');
    }

    public function isActive(): bool
    {
        return is_null($this->closed_at);
    }
}
