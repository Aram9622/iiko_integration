<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Integration extends Model
{
    use HasFactory;

    const TYPES = [
        'App\Models\IntegrationIiko' => 1
    ];

    protected $table = 'integrations';
    protected $fillable = [
        'integrationable_type',
        'integrationable_id',
        'project_id',
        'uuid'
    ];

//    /**
//     * @return MorphTo
//     */
//    public function integrationable(): MorphTo
//    {
//        return $this->morphTo(__FUNCTION__, 'integrationable_type', 'integrationable_id');
//    }

        public function integration_provider()
        {
            return $this->belongsTo(IntegrationProvider::class);
        }
}
