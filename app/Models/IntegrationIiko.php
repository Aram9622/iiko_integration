<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphOne;


/**
 * Class IntegrationIiko
 *
 * @property int $id
 * @property int $user_id
 * @property string $name
 * @property string $api_key
 * @property string $token
 * @property User $user
 */
class IntegrationIiko extends Model
{
    use HasFactory;

    protected $table = 'integration_iiko';

    protected $fillable = [
        'name',
        'api_key',
        'token'
    ];

    /**
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function integration(): MorphOne
    {
        return $this->morphOne(Integration::class, 'integrationable');
    }
}
