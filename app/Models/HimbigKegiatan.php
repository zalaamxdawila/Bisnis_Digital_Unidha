<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HimbigKegiatan extends Model
{
    protected $table = 'himbig_kegiatan';

    protected $fillable = [
        'judul',
        'slug',
        'deskripsi',
        'tanggal',
        'lokasi',
        'foto_utama',
        'status',
        'sort_order',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function scopePublished($query)
    {
        return $query->where('status', 'published')->orderBy('sort_order')->orderByDesc('tanggal');
    }

    public function getFormattedTanggalAttribute(): string
    {
        return $this->tanggal ? $this->tanggal->translatedFormat('d F Y') : '-';
    }
}
