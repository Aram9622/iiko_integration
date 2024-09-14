<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DisheSizeModifier extends Model
{
    protected $fillable = [
        'dishe_size_id',
        'modifier_id',
        'required',
    ];

    protected $casts = [
        'required' => 'boolean',
    ];

    public function disheSize(): BelongsTo
    {
        return $this->belongsTo(DisheSize::class);
    }

    public function modifier(): BelongsTo
    {
        return $this->belongsTo(Modifier::class);
    }
}
