<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HimbigJabatan extends Model
{
    protected $table = 'himbig_jabatan';

    protected $fillable = [
        'nama',
        'is_struktural',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_struktural' => 'boolean',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function pengurus(): HasMany
    {
        return $this->hasMany(HimbigPengurus::class, 'jabatan_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeStruktural($query)
    {
        return $query->where('is_struktural', true);
    }

    public function scopeNonStruktural($query)
    {
        return $query->where('is_struktural', false);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    /**
     * Pemegang jabatan saat ini (terutama untuk jabatan struktural yang tunggal)
     */
    public function getHolderAttribute(): ?HimbigPengurus
    {
        return $this->pengurus()->where('is_active', true)->first();
    }

    public function getPengurusCountAttribute(): int
    {
        return $this->pengurus()->count();
    }
}

