<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class AlbumMediaItem extends Model
{
    protected $table = 'album_media_items';

    protected $fillable = [
        'album_id',
        'file_name',
        'file_path',
        'jenis',
        'mime_type',
        'file_size',
        'downloads',
        'sort_order',
    ];

    protected $casts = [
        'file_size' => 'integer',
        'downloads' => 'integer',
        'sort_order' => 'integer',
    ];

    public function album(): BelongsTo
    {
        return $this->belongsTo(AlbumMediaProdi::class, 'album_id');
    }

    public function scopeFoto($query)
    {
        return $query->where('jenis', 'foto');
    }

    public function scopeVideo($query)
    {
        return $query->where('jenis', 'video');
    }

    public function getIsFotoAttribute(): bool
    {
        return $this->jenis === 'foto';
    }

    public function getIsVideoAttribute(): bool
    {
        return $this->jenis === 'video';
    }

    public function getUrlAttribute(): string
    {
        if (Str::startsWith($this->file_path, ['http://', 'https://'])) {
            return $this->file_path;
        }
        return asset('storage/' . ltrim($this->file_path, '/'));
    }

    public function getDownloadFilenameAttribute(): string
    {
        $ext = pathinfo($this->file_path, PATHINFO_EXTENSION);
        if (!$ext) {
            $ext = $this->jenis === 'video' ? 'mp4' : 'jpg';
        }

        $base = pathinfo($this->file_name ?: '', PATHINFO_FILENAME);
        if (empty($base) || Str::contains($base, ['php', 'tmp', 'upload'])) {
            $base = ($this->album ? $this->album->judul : 'media') . '-' . $this->id;
        }
        $slug = Str::slug($base) ?: 'media-prodi';
        return "{$slug}.{$ext}";
    }

    public function getFormattedSizeAttribute(): string
    {
        $bytes = (int) $this->file_size;
        if ($bytes <= 0) return '-';
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 1) . ' MB';
        }
        return number_format($bytes / 1024, 0) . ' KB';
    }
}

