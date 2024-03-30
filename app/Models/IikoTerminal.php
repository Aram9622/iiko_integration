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
 * @property int $type
 * @property boolean $active
 */
class IikoTerminal extends Model
{
  use HasFactory;

  protected $fillable = [];

  protected $casts = [
    'active' => 'boolean'
  ];
}