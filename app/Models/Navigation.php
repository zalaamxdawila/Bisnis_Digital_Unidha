<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Navigation extends Model
{
    protected $fillable = [
        'label', 'url', 'route_name', 'location', 'parent_id',
        'sort_order', 'is_active', 'target', 'icon'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function children(): HasMany
    {
        return $this->hasMany(Navigation::class, 'parent_id')->orderBy('sort_order');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Navigation::class, 'parent_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeTopLevel($query)
    {
        return $query->whereNull('parent_id');
    }

    public function scopeByLocation($query, string $location)
    {
        return $query->where('location', $location);
    }

    /**
     * Get the resolved URL for this navigation item
     */
    public function getResolvedUrlAttribute(): string
    {
        if ($this->url) {
            return $this->url;
        }
        if ($this->route_name && \Route::has($this->route_name)) {
            return route($this->route_name);
        }
        return '#';
    }
}
