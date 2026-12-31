<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HimbigPengurus extends Model
{
    protected $table = 'himbig_pengurus';

    protected $fillable = [
        'nama',
        'nim',
        'jabatan_id',
        'jabatan',
        'divisi_id',
        'divisi',
        'periode',
        'foto',
        'deskripsi',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
        'jabatan_id' => 'integer',
        'divisi_id' => 'integer',
    ];

    public function jabatanRel(): BelongsTo
    {
        return $this->belongsTo(HimbigJabatan::class, 'jabatan_id');
    }

    public function divisiRel(): BelongsTo
    {
        return $this->belongsTo(HimbigDivisi::class, 'divisi_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }

    public function scopeForPeriode($query, ?string $periode = null)
    {
        if ($periode) {
            return $query->where('periode', $periode);
        }
        return $query;
    }

    /**
     * Nama jabatan yang konsisten dari relasi atau kolom teks
     */
    public function getJabatanNamaAttribute(): string
    {
        if ($this->jabatanRel) {
            return $this->jabatanRel->nama;
        }
        return $this->jabatan ?: 'Anggota';
    }

    /**
     * Nama divisi yang konsisten dari relasi atau kolom teks
     */
    public function getDivisiNamaAttribute(): ?string
    {
        if ($this->divisiRel) {
            return $this->divisiRel->nama;
        }
        return $this->divisi ?: null;
    }

    /**
     * Cek apakah pengurus memegang jabatan struktural tunggal (Pengurus Inti)
     */
    public function getIsStrukturalAttribute(): bool
    {
        if ($this->jabatanRel) {
            return (bool) $this->jabatanRel->is_struktural;
        }
        return in_array($this->jabatan, ['Ketua Umum', 'Ketua HIMA', 'Wakil Ketua', 'Sekretaris', 'Bendahara']);
    }
}
