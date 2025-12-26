<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @class IikoTerminal
 *
 * @property int $project_id
 * @property string $external_uuid
 * @property string $name
 * @property int|null $type
 * @property boolean $active
 */
class IntegrationTerminal extends Model
{
    use HasFactory;

    const TYPES = [
        'MAIN' => 1,
        'RESERVE' => 2,
    ];

    protected $fillable = [
        'name',
        'type',
        'active',
    ];

    protected $casts = [
        'type' => 'integer',
        'active' => 'boolean'
    ];

    public function scopeActive($query)
    {
        return $query->where('active', 1);
    }

    public function isMainType(): bool
    {
        return $this->type === self::TYPES['MAIN'];
    }

    public function isReserveType(): bool
    {
        return $this->type === self::TYPES['RESERVE'];
    }
}
