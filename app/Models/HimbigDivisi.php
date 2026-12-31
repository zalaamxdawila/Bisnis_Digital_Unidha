<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HimbigDivisi extends Model
{
    protected $table = 'himbig_divisi';

    protected $fillable = [
        'nama',
        'deskripsi',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function pengurus(): HasMany
    {
        return $this->hasMany(HimbigPengurus::class, 'divisi_id')->orderBy('sort_order')->orderBy('id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function getAnggotaCountAttribute(): int
    {
        return $this->pengurus()->count();
    }
}

