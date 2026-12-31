<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HimbigAlbum extends Model
{
    protected $table = 'himbig_albums';

    protected $fillable = [
        'judul',
        'slug',
        'deskripsi',
        'tanggal_kegiatan',
        'foto_sampul',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'tanggal_kegiatan' => 'date',
        'is_active' => 'boolean',
    ];

    public function photos(): HasMany
    {
        return $this->hasMany(HimbigAlbumPhoto::class, 'album_id')->orderBy('sort_order')->orderBy('id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderByDesc('tanggal_kegiatan');
    }

    public function getFormattedTanggalAttribute(): string
    {
        return $this->tanggal_kegiatan ? $this->tanggal_kegiatan->translatedFormat('d F Y') : '-';
    }
}
