<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaProdi extends Model
{
    protected $table = 'media_prodi';

    protected $fillable = [
        'judul',
        'deskripsi',
        'jenis',
        'file_path',
        'original_name',
        'mime_type',
        'file_size',
        'tanggal_kegiatan',
        'status',
        'sort_order',
        'views',
        'downloads',
    ];

    protected $casts = [
        'tanggal_kegiatan' => 'date',
        'file_size' => 'integer',
        'views' => 'integer',
        'downloads' => 'integer',
        'sort_order' => 'integer',
    ];

    /**
     * Scope untuk media yang dipublikasikan
     */
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    /**
     * Scope untuk media berstatus draft
     */
    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    /**
     * Scope untuk filter foto
     */
    public function scopeFoto($query)
    {
        return $query->where('jenis', 'foto');
    }

    /**
     * Scope untuk filter video
     */
    public function scopeVideo($query)
    {
        return $query->where('jenis', 'video');
    }

    /**
     * Scope untuk filter berdasarkan jenis jika diberikan
     */
    public function scopeOfType($query, ?string $type)
    {
        if ($type && in_array(strtolower($type), ['foto', 'video'])) {
            return $query->where('jenis', strtolower($type));
        }
        return $query;
    }

    /**
     * Cek apakah media bertipe foto
     */
    public function getIsFotoAttribute(): bool
    {
        return $this->jenis === 'foto';
    }

    /**
     * Cek apakah media bertipe video
     */
    public function getIsVideoAttribute(): bool
    {
        return $this->jenis === 'video';
    }

    /**
     * URL publik file media
     */
    public function getUrlAttribute(): string
    {
        if (Str::startsWith($this->file_path, ['http://', 'https://'])) {
            return $this->file_path;
        }
        return asset('storage/' . ltrim($this->file_path, '/'));
    }

    /**
     * Nama file unduhan yang rapi berdasarkan judul media
     */
    public function getDownloadFilenameAttribute(): string
    {
        $ext = pathinfo($this->file_path, PATHINFO_EXTENSION);
        if (!$ext) {
            $ext = $this->jenis === 'video' ? 'mp4' : 'jpg';
        }
        $slug = Str::slug($this->judul) ?: 'media-prodi-unidha';
        return "{$slug}.{$ext}";
    }

    /**
     * Ukuran file terformat (KB / MB)
     */
    public function getFormattedSizeAttribute(): string
    {
        $bytes = (int) $this->file_size;
        if ($bytes <= 0) {
            return '-';
        }
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 1) . ' MB';
        }
        return number_format($bytes / 1024, 0) . ' KB';
    }

    /**
     * Tanggal kegiatan atau tanggal dibuat terformat
     */
    public function getDisplayDateAttribute(): string
    {
        $date = $this->tanggal_kegiatan ?? $this->created_at;
        return $date ? $date->translatedFormat('d F Y') : '-';
    }
}

