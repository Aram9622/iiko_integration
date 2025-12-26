<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;
use Illuminate\Auth\Passwords\CanResetPassword;
//use Illuminate\Contracts\Auth\CanResetPassword;
use App\Notifications\ResetPasswordNotification;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable /*implements  MustVerifyEmail*/
{
    use HasApiTokens, Notifiable, CanResetPassword, SoftDeletes, HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */

    const MAX_SEANS = 5;

    const OWNER = 'owner';
    const ADMIN = 'admin';
    const USER = 'employee';

    protected $fillable = [
        'invite_id',
        'first_name',
        'last_name',
        'email',
        'password',
        'phone',
        'avatar',
        'role',
        'ip',
        'tips',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function invite()
    {
        return $this->belongsTo(Invite::class);
    }

    public function projects()
    {
        return $this->belongsToMany(Project::class)->withTimestamps();
    }

    public function scopeByUserEmail($query, $email)
    {
        return $query->where('email', $email);
    }

    public function scopeByRole($query, $role)
    {
        if (!is_array($role)) {
            $role = [$role];
        }

        return $query->whereIn('role', $role);
    }

    public function scopeAdmins($query)
    {
        return $query->ByRole(self::ADMIN);
    }

    public function scopeSearchByFullName($query, $name) {
        return $query->where(function($query) use ($name) {
            return $query->where('first_name', 'like', "%{$name}%")
                ->orWhere('last_name', 'like', "%{$name}%");
        });
    }

    public function sendPasswordResetNotification($token)
    {
        // TODO: сделать через event
        // найти место, где используется, возможно переопределение нативного метода
        $url = config('app.admin_url') . '/auth/restore/' . $token;

        $this->notify(new ResetPasswordNotification($url));
    }

    public function isEmployee()
    {
        return $this->role === User::USER;
    }

    public function isAdmin()
    {
        return $this->role === User::ADMIN;
    }

    public function isOwner()
    {
        return $this->role === User::OWNER;
    }

    public function integrationsIiko(): HasMany
    {
        return $this->hasMany(IntegrationProvider::class, 'user_id', 'id');
    }
}
