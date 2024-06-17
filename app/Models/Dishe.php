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
        'photo',
        'order',
        'active',
    ];

    protected $casts = [
        'active' => 'boolean',
    ];

    # relations

    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function sizes()
    {
        return $this->hasMany(DisheSize::class);
    }

    public function activeSizes()
    {
        return $this->sizes()
            ->active()
            ->available();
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

    # helpers

    public function hasMaxNumberOfSizes(): bool
    {
        return $this->sizes()->count() >= config('app.max_sizes_per_dish');
    }

    public function hasMinNumberOfSizes(): bool
    {
        return $this->sizes()->count() === 1;
    }

    public function hasOneActiveSize(): bool
    {
        return $this->sizes()->active()->count() === 1;
    }
}
