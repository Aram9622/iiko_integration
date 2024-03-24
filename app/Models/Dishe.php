<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Collection;

class Dishe extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'menu_id',
        'category_id',
        'name',
        'description',
        'price',
        'photo',
        'order',
        'active',
        'weight',
        'kcal',
        'proteins',
        'fats',
        'carbohydrates',
    ];

    protected $casts = [
        'active' => 'boolean',
    ];

    # relations

    public function menu() {
        return $this->belongsTo(Menu::class);
    }

    public function category() {
        return $this->belongsTo(Category::class);
    }

    # scopes

    public function scopeSearchByName($query, $name) {
        return $query->where('name', 'like', "%{$name}%");
    }

    public function scopeActive($query) {
        return $query->where('active', 1);
    }

    public function scopeActiveById($query, $id) {
        if (!is_array($id) && !($id instanceof Collection)) {
            $id = [$id];
        }

        return $query->whereIn('id', $id)->Active();
    }
}
