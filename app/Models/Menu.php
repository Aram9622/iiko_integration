<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Menu extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'project_id',
        'name',
        'active',
        'order'
    ];

    protected $casts = [
        'active' => 'boolean',
    ];

    # relations

    public function dishes() 
    {
        return $this->hasMany(Dishe::class);
    }

    public function activeDishes() 
    {
        return $this->dishes()->active();
    }

    public function categories() 
    {
        return $this->hasMany(Category::class);
    }

    public function activeCategories() 
    {
        return $this->categories()->active();
    }

    public function activeCategoriesWithDishes() 
    {
        # получение активных категорий, содержащих хотя бы одно активное блюдо
        # и получение только активных блюд
        return $this->activeCategories()->whereHas('activeDishes');
    }

    public function modifiers() 
    {
        return $this->hasMany(Modifier::class);
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function scopeSearchByName($query, $name) {
        return $query->where('name', 'like', "%{$name}%");
    }

    public function scopeActive($query) {
        return $query->where('active', 1);
    }
}
