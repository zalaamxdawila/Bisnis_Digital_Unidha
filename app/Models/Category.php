<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = ['name', 'slug', 'type', 'description', 'sort_order'];

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    public function galeri(): HasMany
    {
        return $this->hasMany(Galeri::class);
    }

    public function scopeByType($query, string $type)
    {
        return $query->where('type', $type)->orderBy('sort_order');
    }
}
