<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Standardisasi nama jabatan Ketua Program Studi (Kaprodi)
     * dan memastikan aturan 1 pemegang jabatan struktural.
     */
    public function up(): void
    {
        // 1. Ubah 'Ketua Program Studi' menjadi 'Ketua Program Studi (Kaprodi)'
        DB::table('dosen')
            ->where('jabatan_struktural', 'Ketua Program Studi')
            ->update(['jabatan_struktural' => 'Ketua Program Studi (Kaprodi)']);

        // 2. Pastikan hanya 1 pemegang untuk setiap jabatan struktural
        $structuralRoles = [
            'Ketua Program Studi (Kaprodi)',
            'Sekretaris Program Studi',
            'GKM',
        ];

        foreach ($structuralRoles as $role) {
            $holders = DB::table('dosen')
                ->where('jabatan_struktural', $role)
                ->orderBy('sort_order', 'asc')
                ->orderBy('id', 'asc')
                ->get();

            // Jika ada lebih dari 1, pertahankan yang pertama dan ubah sisanya ke Dosen Biasa
            if ($holders->count() > 1) {
                $extraIds = $holders->slice(1)->pluck('id');
                DB::table('dosen')->whereIn('id', $extraIds)->update([
                    'jabatan_struktural' => 'Dosen Biasa',
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('dosen')
            ->where('jabatan_struktural', 'Ketua Program Studi (Kaprodi)')
            ->update(['jabatan_struktural' => 'Ketua Program Studi']);
    }
};

