<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;

class Invite extends Model
{
    use Notifiable, HasFactory, SoftDeletes;

    protected $fillable = [
        'project_id',
        'user_id',
        'type',
        'email',
    ];

    protected $dates = [
        'used_at',
    ];

    public function owner()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id', 'invite_id');
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function scopeNotUsed($query) {
        return $query->whereNull('used_at');
    }

    public function used() {
        $this->used_at = now();

        return $this->save();
    }
}
