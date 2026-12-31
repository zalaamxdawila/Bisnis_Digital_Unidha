<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Standardisasi data jabatan dosen menjadi 4 pilihan tetap:
     * 1. Ketua Program Studi
     * 2. Sekretaris Program Studi
     * 3. GKM
     * 4. Dosen Biasa
     */
    public function up(): void
    {
        // 1. Normalisasi data jabatan_struktural dosen lama ke salah satu dari 4 opsi standar
        $allDosen = DB::table('dosen')->get();

        foreach ($allDosen as $d) {
            $raw = strtolower(trim($d->jabatan_struktural ?? ''));
            $standardJabatan = 'Dosen Biasa';

            if (str_contains($raw, 'kaprodi') || str_contains($raw, 'ketua')) {
                $standardJabatan = 'Ketua Program Studi';
            } elseif (str_contains($raw, 'sekretaris')) {
                $standardJabatan = 'Sekretaris Program Studi';
            } elseif (str_contains($raw, 'gkm')) {
                $standardJabatan = 'GKM';
            }

            DB::table('dosen')->where('id', $d->id)->update([
                'jabatan_struktural' => $standardJabatan,
            ]);
        }

        // 2. Perbarui sort_order sesuai prioritas jabatan
        $ordered = DB::table('dosen')
            ->orderByRaw("
                CASE 
                    WHEN jabatan_struktural = 'Ketua Program Studi' THEN 1
                    WHEN jabatan_struktural = 'Sekretaris Program Studi' THEN 2
                    WHEN jabatan_struktural = 'GKM' THEN 3
                    WHEN jabatan_struktural = 'Dosen Biasa' THEN 4
                    ELSE 5
                END ASC
            ")
            ->orderBy('nama', 'asc')
            ->get();

        $order = 1;
        foreach ($ordered as $row) {
            DB::table('dosen')->where('id', $row->id)->update(['sort_order' => $order++]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Reversible if needed
    }
};

