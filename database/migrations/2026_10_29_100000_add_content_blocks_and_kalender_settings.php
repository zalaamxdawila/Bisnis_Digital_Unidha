<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Setting;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Add video_url and content_blocks to posts table
        Schema::table('posts', function (Blueprint $table) {
            if (!Schema::hasColumn('posts', 'video_url')) {
                $table->string('video_url', 500)->nullable()->after('featured_image');
            }
            if (!Schema::hasColumn('posts', 'content_blocks')) {
                $table->longText('content_blocks')->nullable()->after('content');
            }
        });

        // 2. Add Kalender Akademik settings if not exists
        $kalenderDefaults = [
            [
                'group' => 'profil',
                'key' => 'kalender_akademik_tahun',
                'value' => '2026/2027',
                'type' => 'text',
                'label' => 'Tahun Kalender Akademik',
                'description' => 'Tahun akademik aktif untuk kalender (contoh: 2026/2027)',
                'sort_order' => 8,
            ],
            [
                'group' => 'profil',
                'key' => 'kalender_akademik_pdf',
                'value' => null,
                'type' => 'file',
                'label' => 'File Dokumen PDF Kalender Akademik',
                'description' => 'Unggah berkas PDF kalender akademik resmi (maks. 15 MB).',
                'sort_order' => 9,
            ],
            [
                'group' => 'profil',
                'key' => 'kalender_akademik_pdf_name',
                'value' => null,
                'type' => 'text',
                'label' => 'Nama File PDF Kalender Akademik',
                'description' => 'Nama asli dokumen PDF yang diunggah.',
                'sort_order' => 10,
            ],
        ];

        foreach ($kalenderDefaults as $item) {
            if (!Setting::where('key', $item['key'])->exists()) {
                Setting::create($item);
            }
        }

        // 3. Add Homepage Pillar settings if not exists
        $pillarDefaults = [
            [
                'group' => 'hero',
                'key' => 'hero_pillar_title',
                'value' => 'Pilar Keunggulan',
                'type' => 'text',
                'label' => 'Beranda → Pilar Keunggulan: Judul Bagian',
                'description' => 'Judul bagian pilar keunggulan pada kartu visual beranda.',
                'sort_order' => 18,
            ],
            [
                'group' => 'hero',
                'key' => 'hero_pillar_subtitle',
                'value' => 'S1 Bisnis Digital UNIDHA',
                'type' => 'text',
                'label' => 'Beranda → Pilar Keunggulan: Subjudul / Nama Prodi',
                'description' => 'Subjudul di bawah judul Pilar Keunggulan.',
                'sort_order' => 19,
            ],
            [
                'group' => 'hero',
                'key' => 'hero_pillar_tag',
                'value' => 'Kurikulum OBE',
                'type' => 'text',
                'label' => 'Beranda → Pilar Keunggulan: Badge Tag',
                'description' => 'Badge tag di pojok kanan atas kartu pilar keunggulan.',
                'sort_order' => 20,
            ],
        ];

        foreach ($pillarDefaults as $item) {
            if (!Setting::where('key', $item['key'])->exists()) {
                Setting::create($item);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            if (Schema::hasColumn('posts', 'video_url')) {
                $table->dropColumn('video_url');
            }
            if (Schema::hasColumn('posts', 'content_blocks')) {
                $table->dropColumn('content_blocks');
            }
        });
    }
};

