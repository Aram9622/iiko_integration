<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'order',
        'active',
        'menu_id',
    ];

    protected $casts = [
        'active' => 'boolean',
    ];

    # relations

    public function dishes() 
    {
        // TODO-NEW: сортировка не нужна здесь
        return $this->hasMany(Dishe::class, 'category_id', 'id')->orderBy('order', 'asc')->orderBy('id', 'desc');
    }

    public function activeDishes() 
    {
        return $this->dishes()->active();
    }

    # scopes

    public function scopeSearchByName($query, $name) {
        return $query->where('name', 'like', "%{$name}%");
    }

    public function scopeActive($query) {
        return $query->where('active', 1);
    }
}
