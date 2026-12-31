<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dosen extends Model
{
    protected $table = 'dosen';

    public const JABATAN_KETUA = 'Ketua Program Studi (Kaprodi)';
    public const JABATAN_SEKRETARIS = 'Sekretaris Program Studi';
    public const JABATAN_GKM = 'GKM';
    public const JABATAN_DOSEN_BIASA = 'Dosen Biasa';

    /**
     * 4 Pilihan Tetap Jabatan Dosen S1 Bisnis Digital UNIDHA
     */
    public const JABATAN_OPTIONS = [
        self::JABATAN_KETUA => 'Ketua Program Studi (Kaprodi)',
        self::JABATAN_SEKRETARIS => 'Sekretaris Program Studi',
        self::JABATAN_GKM => 'GKM',
        self::JABATAN_DOSEN_BIASA => 'Dosen Biasa',
    ];

    /**
     * Jabatan struktural yang hanya boleh dipegang oleh tepat SATU dosen
     */
    public const JABATAN_STRUKTURAL_TUNGGAL = [
        self::JABATAN_KETUA,
        self::JABATAN_SEKRETARIS,
        self::JABATAN_GKM,
    ];

    protected $fillable = [
        'nama', 'nidn', 'jabatan_struktural', 'jabatan',
        'bidang_keahlian', 'pendidikan_terakhir', 'email',
        'foto', 'biografi', 'sort_order', 'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Accessor alias jabatan -> jabatan_struktural
     */
    public function getJabatanAttribute(): string
    {
        return $this->jabatan_struktural ?? self::JABATAN_DOSEN_BIASA;
    }

    /**
     * Mutator alias jabatan -> jabatan_struktural
     */
    public function setJabatanAttribute($value): void
    {
        $this->attributes['jabatan_struktural'] = $value;
    }

    /**
     * Scope pengurutan otomatis berdasarkan prioritas jabatan:
     * 1. Ketua Program Studi (Kaprodi)
     * 2. Sekretaris Program Studi
     * 3. GKM
     * 4. Dosen Biasa
     * Kemudian diurutkan berdasarkan nama dosen secara alfabetis.
     */
    public function scopeOrderByJabatan($query)
    {
        return $query->orderByRaw("
            CASE 
                WHEN jabatan_struktural IN ('Ketua Program Studi (Kaprodi)', 'Ketua Program Studi') THEN 1
                WHEN jabatan_struktural = 'Sekretaris Program Studi' THEN 2
                WHEN jabatan_struktural = 'GKM' THEN 3
                WHEN jabatan_struktural = 'Dosen Biasa' THEN 4
                ELSE 5
            END ASC
        ")->orderBy('nama', 'asc');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderByJabatan();
    }
}
