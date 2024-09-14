<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ModifierRestriction extends Model
{
    protected $fillable = [
        'modifier_id',
        'min_quantity',
        'max_quantity',
        'free_quantity',
        'default_quantity',
    ];

    public function modifier(): BelongsTo
    {
        return $this->belongsTo(Modifier::class);
    }
}
