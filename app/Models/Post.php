<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Post extends Model
{
    protected $fillable = [
        'title', 'slug', 'type', 'excerpt', 'content', 'content_blocks',
        'featured_image', 'video_url', 'category_id', 'author_id',
        'status', 'published_at', 'is_pinned', 'views'
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'is_pinned' => 'boolean',
        'content_blocks' => 'array',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    // Scopes
    public function scopePublished($query)
    {
        return $query->where('status', 'published')
            ->where(function ($q) {
                $q->whereNull('published_at')
                  ->orWhere('published_at', '<=', now());
            });
    }

    public function scopeOfType($query, string $type)
    {
        return $query->where('type', $type);
    }

    public function scopeBerita($query)
    {
        return $query->ofType('berita');
    }

    public function scopePengumuman($query)
    {
        return $query->ofType('pengumuman');
    }

    public function scopeAgenda($query)
    {
        return $query->ofType('agenda');
    }

    public function scopePinned($query)
    {
        return $query->where('is_pinned', true);
    }

    /**
     * Get formatted published date
     */
    public function getFormattedDateAttribute(): string
    {
        return $this->published_at?->translatedFormat('d F Y') ?? '-';
    }
}
