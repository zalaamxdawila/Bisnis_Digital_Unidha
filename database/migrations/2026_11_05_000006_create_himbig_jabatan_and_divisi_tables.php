<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Buat tabel himbig_jabatan
        if (!Schema::hasTable('himbig_jabatan')) {
            Schema::create('himbig_jabatan', function (Blueprint $table) {
                $table->id();
                $table->string('nama', 100)->unique();
                $table->boolean('is_struktural')->default(true); // true = hanya boleh 1 orang (Pengurus Inti)
                $table->integer('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();

                $table->index('is_struktural');
                $table->index('sort_order');
            });
        }

        // 2. Buat tabel himbig_divisi
        if (!Schema::hasTable('himbig_divisi')) {
            Schema::create('himbig_divisi', function (Blueprint $table) {
                $table->id();
                $table->string('nama', 100)->unique();
                $table->text('deskripsi')->nullable();
                $table->integer('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();

                $table->index('sort_order');
                $table->index('is_active');
            });
        }

        // 3. Tambah kolom nim, jabatan_id, divisi_id ke himbig_pengurus
        if (Schema::hasTable('himbig_pengurus')) {
            Schema::table('himbig_pengurus', function (Blueprint $table) {
                if (!Schema::hasColumn('himbig_pengurus', 'nim')) {
                    $table->string('nim', 30)->nullable()->after('nama');
                }
                if (!Schema::hasColumn('himbig_pengurus', 'jabatan_id')) {
                    $table->foreignId('jabatan_id')->nullable()->after('jabatan')->constrained('himbig_jabatan')->nullOnDelete();
                }
                if (!Schema::hasColumn('himbig_pengurus', 'divisi_id')) {
                    $table->foreignId('divisi_id')->nullable()->after('divisi')->constrained('himbig_divisi')->nullOnDelete();
                }
            });
        }

        // 4. Seed Jabatan Awal
        $defaultJabatans = [
            ['nama' => 'Ketua Umum', 'is_struktural' => true, 'sort_order' => 1],
            ['nama' => 'Wakil Ketua', 'is_struktural' => true, 'sort_order' => 2],
            ['nama' => 'Sekretaris', 'is_struktural' => true, 'sort_order' => 3],
            ['nama' => 'Bendahara', 'is_struktural' => true, 'sort_order' => 4],
            ['nama' => 'Koordinator Divisi', 'is_struktural' => false, 'sort_order' => 5],
            ['nama' => 'Anggota', 'is_struktural' => false, 'sort_order' => 99],
        ];

        foreach ($defaultJabatans as $dj) {
            DB::table('himbig_jabatan')->updateOrInsert(
                ['nama' => $dj['nama']],
                array_merge($dj, ['is_active' => true, 'created_at' => now(), 'updated_at' => now()])
            );
        }

        // 5. Seed Divisi Awal
        $defaultDivisis = [
            ['nama' => 'Divisi PSDM', 'sort_order' => 1, 'deskripsi' => 'Pengembangan Sumber Daya Mahasiswa'],
            ['nama' => 'Divisi Humas', 'sort_order' => 2, 'deskripsi' => 'Hubungan Masyarakat & Kemitraan Eksternal'],
            ['nama' => 'Divisi Kominfo', 'sort_order' => 3, 'deskripsi' => 'Komunikasi, Informasi & Media Sosial'],
            ['nama' => 'Divisi Kewirausahaan', 'sort_order' => 4, 'deskripsi' => 'Pengembangan Bisnis Digital & Startup Mahasiswa'],
            ['nama' => 'Divisi Minat dan Bakat', 'sort_order' => 5, 'deskripsi' => 'Penyaluran Minat, Bakat, Seni & Olahraga'],
            // Divisi eksisting agar data lama tidak hilang
            ['nama' => 'Divisi Aksi & Program', 'sort_order' => 6, 'deskripsi' => 'Pelaksanaan Program Kerja & Aksi Sosial'],
            ['nama' => 'Divisi Dokumentasi & Multimedia', 'sort_order' => 7, 'deskripsi' => 'Dokumentasi Visual & Produksi Konten'],
            ['nama' => 'Divisi Kreasi & Desain', 'sort_order' => 8, 'deskripsi' => 'Perancangan Grafis & Desain Kreatif'],
            ['nama' => 'Divisi Monitoring & Advokasi', 'sort_order' => 9, 'deskripsi' => 'Monitoring Internal & Advokasi Mahasiswa'],
            ['nama' => 'Divisi Pionir Control', 'sort_order' => 10, 'deskripsi' => 'Pengawasan & Pengendalian Operasional Organisasi'],
        ];

        foreach ($defaultDivisis as $dd) {
            DB::table('himbig_divisi')->updateOrInsert(
                ['nama' => $dd['nama']],
                array_merge($dd, ['is_active' => true, 'created_at' => now(), 'updated_at' => now()])
            );
        }

        // 6. Migrasikan & Petakan Data Pengurus Lama
        if (Schema::hasTable('himbig_pengurus')) {
            $jabatans = DB::table('himbig_jabatan')->get()->keyBy('nama');
            $divisis = DB::table('himbig_divisi')->get()->keyBy('nama');

            $allPengurus = DB::table('himbig_pengurus')->get();
            foreach ($allPengurus as $p) {
                $oldJabatan = strtolower($p->jabatan ?? '');
                $oldDivisi = trim($p->divisi ?? '');

                $targetJabatanId = null;
                $targetJabatanName = $p->jabatan;
                $targetDivisiId = null;
                $targetDivisiName = $p->divisi;

                // Tentukan Jabatan
                if (str_contains($oldJabatan, 'ketua hima') || str_contains($oldJabatan, 'ketua umum') || ($oldJabatan === 'ketua')) {
                    $targetJabatanId = $jabatans['Ketua Umum']->id ?? null;
                    $targetJabatanName = 'Ketua Umum';
                    $targetDivisiId = null; // Pengurus inti tidak terikat divisi tertentu
                    $targetDivisiName = null;
                } elseif (str_contains($oldJabatan, 'wakil')) {
                    $targetJabatanId = $jabatans['Wakil Ketua']->id ?? null;
                    $targetJabatanName = 'Wakil Ketua';
                    $targetDivisiId = null;
                    $targetDivisiName = null;
                } elseif (str_contains($oldJabatan, 'sekretaris')) {
                    $targetJabatanId = $jabatans['Sekretaris']->id ?? null;
                    $targetJabatanName = 'Sekretaris';
                    $targetDivisiId = null;
                    $targetDivisiName = null;
                } elseif (str_contains($oldJabatan, 'bendahara')) {
                    $targetJabatanId = $jabatans['Bendahara']->id ?? null;
                    $targetJabatanName = 'Bendahara';
                    $targetDivisiId = null;
                    $targetDivisiName = null;
                } elseif (str_contains($oldJabatan, 'koor')) {
                    $targetJabatanId = $jabatans['Koordinator Divisi']->id ?? null;
                    $targetJabatanName = 'Koordinator Divisi';
                } else {
                    $targetJabatanId = $jabatans['Anggota']->id ?? null;
                    $targetJabatanName = 'Anggota';
                }

                // Tentukan Divisi jika bukan BPH inti
                if ($targetDivisiId === null && $targetJabatanName !== 'Ketua Umum' && $targetJabatanName !== 'Wakil Ketua' && $targetJabatanName !== 'Sekretaris' && $targetJabatanName !== 'Bendahara') {
                    if (str_contains($oldDivisi, 'PSDM')) {
                        $targetDivisiId = $divisis['Divisi PSDM']->id ?? null;
                        $targetDivisiName = 'Divisi PSDM';
                    } elseif (str_contains($oldDivisi, 'Aksi')) {
                        $targetDivisiId = $divisis['Divisi Aksi & Program']->id ?? null;
                        $targetDivisiName = 'Divisi Aksi & Program';
                    } elseif (str_contains($oldDivisi, 'Dokumentasi')) {
                        $targetDivisiId = $divisis['Divisi Dokumentasi & Multimedia']->id ?? null;
                        $targetDivisiName = 'Divisi Dokumentasi & Multimedia';
                    } elseif (str_contains($oldDivisi, 'Kreasi')) {
                        $targetDivisiId = $divisis['Divisi Kreasi & Desain']->id ?? null;
                        $targetDivisiName = 'Divisi Kreasi & Desain';
                    } elseif (str_contains($oldDivisi, 'Monitoring')) {
                        $targetDivisiId = $divisis['Divisi Monitoring & Advokasi']->id ?? null;
                        $targetDivisiName = 'Divisi Monitoring & Advokasi';
                    } elseif (str_contains($oldDivisi, 'Pionir')) {
                        $targetDivisiId = $divisis['Divisi Pionir Control']->id ?? null;
                        $targetDivisiName = 'Divisi Pionir Control';
                    } elseif (!empty($oldDivisi) && $oldDivisi !== 'BPH') {
                        // Cari divisi yang mirip
                        $match = DB::table('himbig_divisi')->where('nama', 'like', "%{$oldDivisi}%")->first();
                        if ($match) {
                            $targetDivisiId = $match->id;
                            $targetDivisiName = $match->nama;
                        }
                    }
                }

                DB::table('himbig_pengurus')->where('id', $p->id)->update([
                    'jabatan_id' => $targetJabatanId,
                    'jabatan' => $targetJabatanName,
                    'divisi_id' => $targetDivisiId,
                    'divisi' => $targetDivisiName,
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('himbig_pengurus')) {
            Schema::table('himbig_pengurus', function (Blueprint $table) {
                if (Schema::hasColumn('himbig_pengurus', 'divisi_id')) {
                    $table->dropForeign(['divisi_id']);
                    $table->dropColumn('divisi_id');
                }
                if (Schema::hasColumn('himbig_pengurus', 'jabatan_id')) {
                    $table->dropForeign(['jabatan_id']);
                    $table->dropColumn('jabatan_id');
                }
                if (Schema::hasColumn('himbig_pengurus', 'nim')) {
                    $table->dropColumn('nim');
                }
            });
        }

        Schema::dropIfExists('himbig_divisi');
        Schema::dropIfExists('himbig_jabatan');
    }
};

