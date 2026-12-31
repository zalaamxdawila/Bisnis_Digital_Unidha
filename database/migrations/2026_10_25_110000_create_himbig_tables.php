<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Setting;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Susunan Pengurus HIMBIG
        if (!Schema::hasTable('himbig_pengurus')) {
            Schema::create('himbig_pengurus', function (Blueprint $table) {
                $table->id();
                $table->string('nama');
                $table->string('jabatan');
                $table->string('divisi')->nullable();
                $table->string('periode')->nullable()->default('2026/2027');
                $table->string('foto')->nullable();
                $table->text('deskripsi')->nullable();
                $table->integer('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();

                $table->index(['periode', 'is_active', 'sort_order']);
            });
        }

        // 2. Kegiatan Mahasiswa HIMBIG
        if (!Schema::hasTable('himbig_kegiatan')) {
            Schema::create('himbig_kegiatan', function (Blueprint $table) {
                $table->id();
                $table->string('judul');
                $table->string('slug')->unique();
                $table->text('deskripsi')->nullable();
                $table->date('tanggal')->nullable();
                $table->string('lokasi')->nullable();
                $table->string('foto_utama')->nullable();
                $table->enum('status', ['published', 'draft'])->default('published');
                $table->integer('sort_order')->default(0);
                $table->timestamps();

                $table->index(['status', 'tanggal', 'sort_order']);
            });
        }

        // 3. Album Foto Kegiatan HIMBIG
        if (!Schema::hasTable('himbig_albums')) {
            Schema::create('himbig_albums', function (Blueprint $table) {
                $table->id();
                $table->string('judul');
                $table->string('slug')->unique();
                $table->text('deskripsi')->nullable();
                $table->date('tanggal_kegiatan')->nullable();
                $table->string('foto_sampul')->nullable();
                $table->boolean('is_active')->default(true);
                $table->integer('sort_order')->default(0);
                $table->timestamps();

                $table->index(['is_active', 'sort_order']);
            });
        }

        // 4. Foto-foto di dalam Album HIMBIG
        if (!Schema::hasTable('himbig_album_photos')) {
            Schema::create('himbig_album_photos', function (Blueprint $table) {
                $table->id();
                $table->foreignId('album_id')->constrained('himbig_albums')->cascadeOnDelete();
                $table->string('foto');
                $table->string('caption')->nullable();
                $table->integer('sort_order')->default(0);
                $table->timestamps();

                $table->index(['album_id', 'sort_order']);
            });
        }

        // 5. Tambah kolom prestasi pada tabel alumni jika belum ada
        if (Schema::hasTable('alumni') && !Schema::hasColumn('alumni', 'prestasi')) {
            Schema::table('alumni', function (Blueprint $table) {
                $table->string('prestasi')->nullable()->after('perusahaan');
            });
        }

        // 6. Pengaturan Profil HIMBIG tambahan
        $additionalSettings = [
            [
                'group' => 'himbig',
                'key' => 'himbig_periode',
                'value' => '2026/2027',
                'type' => 'text',
                'label' => 'Periode Kepengurusan Aktif',
                'description' => 'Periode kepengurusan yang sedang berlaku, contoh: 2026/2027.',
                'sort_order' => 2,
            ],
            [
                'group' => 'himbig',
                'key' => 'himbig_visi',
                'value' => 'Menjadi himpunan mahasiswa bisnis digital yang inovatif, berdaya saing, dan berintegritas tinggi dalam mencetak talenta technopreneur unggul.',
                'type' => 'textarea',
                'label' => 'Visi HIMBIG',
                'description' => 'Visi organisasi HIMBIG yang ditampilkan pada halaman profil.',
                'sort_order' => 12,
            ],
            [
                'group' => 'himbig',
                'key' => 'himbig_misi',
                'value' => "1. Menumbuhkembangkan potensi akademik dan keahlian digital terapan mahasiswa.\n2. Mengakselerasi kolaborasi dengan industri digital, startup, dan ekosistem technopreneurship.\n3. Mewadahi aspirasi, solidaritas, dan kreativitas mahasiswa Bisnis Digital UNIDHA.",
                'type' => 'textarea',
                'label' => 'Misi HIMBIG',
                'description' => 'Misi organisasi HIMBIG yang ditampilkan pada halaman profil.',
                'sort_order' => 13,
            ],
            [
                'group' => 'himbig',
                'key' => 'himbig_logo',
                'value' => '',
                'type' => 'image',
                'label' => 'Logo HIMBIG',
                'description' => 'File logo resmi organisasi HIMBIG.',
                'sort_order' => 14,
            ],
            [
                'group' => 'himbig',
                'key' => 'himbig_visible',
                'value' => '1',
                'type' => 'toggle',
                'label' => 'Status Tampil Halaman HIMBIG',
                'description' => 'Aktifkan untuk menampilkan halaman HIMBIG pada website publik.',
                'sort_order' => 15,
            ],
        ];

        foreach ($additionalSettings as $s) {
            Setting::firstOrCreate(
                ['key' => $s['key']],
                [
                    'group' => $s['group'],
                    'value' => $s['value'],
                    'type' => $s['type'],
                    'label' => $s['label'],
                    'description' => $s['description'],
                    'sort_order' => $s['sort_order'],
                ]
            );
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('himbig_album_photos');
        Schema::dropIfExists('himbig_albums');
        Schema::dropIfExists('himbig_kegiatan');
        Schema::dropIfExists('himbig_pengurus');

        if (Schema::hasTable('alumni') && Schema::hasColumn('alumni', 'prestasi')) {
            Schema::table('alumni', function (Blueprint $table) {
                $table->dropColumn('prestasi');
            });
        }

        Setting::whereIn('key', [
            'himbig_periode',
            'himbig_visi',
            'himbig_misi',
            'himbig_logo',
            'himbig_visible'
        ])->delete();
    }
};
