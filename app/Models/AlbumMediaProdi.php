<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class AlbumMediaProdi extends Model
{
    protected $table = 'album_media_prodi';

    protected $fillable = [
        'judul',
        'slug',
        'tanggal',
        'status',
        'sort_order',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'sort_order' => 'integer',
    ];

    protected static function booted()
    {
        static::creating(function ($album) {
            if (empty($album->slug)) {
                $baseSlug = Str::slug($album->judul) ?: 'album-media';
                $slug = $baseSlug;
                $counter = 1;
                while (static::where('slug', $slug)->exists()) {
                    $slug = $baseSlug . '-' . $counter++;
                }
                $album->slug = $slug;
            }
        });
    }

    public function items(): HasMany
    {
        return $this->hasMany(AlbumMediaItem::class, 'album_id')->orderBy('sort_order')->orderBy('id');
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    /**
     * Item sampul otomatis: foto pertama, atau video pertama jika tidak ada foto
     */
    public function getCoverItemAttribute()
    {
        return $this->items->firstWhere('jenis', 'foto') ?: $this->items->first();
    }

    public function getCoverUrlAttribute(): ?string
    {
        $cover = $this->cover_item;
        return $cover ? $cover->url : null;
    }

    public function getFotoCountAttribute(): int
    {
        return $this->items->where('jenis', 'foto')->count();
    }

    public function getVideoCountAttribute(): int
    {
        return $this->items->where('jenis', 'video')->count();
    }

    public function getTotalMediaAttribute(): int
    {
        return $this->items->count();
    }

    public function getFormattedDateAttribute(): string
    {
        return $this->tanggal ? $this->tanggal->translatedFormat('d F Y') : '-';
    }
}

