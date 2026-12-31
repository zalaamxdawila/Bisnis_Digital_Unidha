<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $fillable = [
        'title', 'slug', 'content', 'sections', 'template',
        'meta_title', 'meta_description', 'status', 'sort_order'
    ];

    protected $casts = [
        'sections' => 'array',
    ];

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    /**
     * Get a section by type from the sections array
     */
    public function getSection(string $type): ?array
    {
        if (!$this->sections) return null;
        foreach ($this->sections as $section) {
            if (($section['type'] ?? '') === $type) {
                return $section;
            }
        }
        return null;
    }
}
