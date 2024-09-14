<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ModifierDependency extends Model
{
    protected $fillable = [
        'modifier_id',
        'dependent_modifier_id',
        'dependency_type',
    ];

    const TYPES = [
        'REQUIRED' => 1,
        'INCOMPATIBLE' => 2,
    ];

    public function modifier(): BelongsTo
    {
        return $this->belongsTo(Modifier::class);
    }

    public function dependentModifier(): BelongsTo
    {
        return $this->belongsTo(Modifier::class);
    }
}
