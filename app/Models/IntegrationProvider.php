<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphOne;


/**
 * Class IntegrationProvider
 *
 * @property int $id
 * @property int $user_id
 * @property string $name
 * @property string $api_key
 * @property string $token
 * @property User $user
 */
class IntegrationProvider extends Model
{
    use HasFactory;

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

    public static function getById($id): Model|\Illuminate\Database\Eloquent\Collection|\Illuminate\Database\Eloquent\Builder|array|null
    {
        return self::query()->find($id);
    }
}
