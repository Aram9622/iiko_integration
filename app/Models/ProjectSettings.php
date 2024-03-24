<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectSettings extends Model
{
    use HasFactory;

    protected $fillable = [
        'sector',
        'tax',
        'taxation_system',
        'show_call_waiter',
        'show_tips',
        'online_payment',
        'online_order',
    ];

    protected $casts = [
        'online_payment' => 'boolean',
        'online_order' => 'boolean',
        'prepayment' => 'boolean',
        'show_call_waiter' => 'boolean',
        'show_tips' => 'boolean',
    ];

    public function isVerifyB2pFields() {
        return $this->sector && $this->signature && isset($this->tax) && isset($this->taxation_system);
    }
}
