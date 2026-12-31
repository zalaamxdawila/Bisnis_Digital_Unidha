<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Gabungkan Berita & Pengumuman menjadi satu modul Berita berkategori.
     * - Tambah kategori baru untuk menampung semua jenis post
     * - Assign kategori 'Pengumuman' ke post lama bertipe pengumuman yang belum punya kategori
     * - Assign kategori 'Informasi' ke post bertipe berita yang belum punya kategori
     */
    public function up(): void
    {
        // Ubah kategori lama 'pengumuman' type menjadi 'berita' type agar tergabung
        // Kategori "Pengumuman Resmi" (type=pengumuman) -> ubah type menjadi 'berita'
        DB::table('categories')
            ->where('slug', 'pengumuman-resmi')
            ->where('type', 'pengumuman')
            ->update(['type' => 'berita']);

        // Kategori "Kegiatan Mahasiswa" (type=agenda) -> ubah type menjadi 'berita'
        DB::table('categories')
            ->where('slug', 'kegiatan-mahasiswa')
            ->where('type', 'agenda')
            ->update(['type' => 'berita']);

        // Tambah kategori berita baru jika belum ada (slug-unique safe)
        $newCategories = [
            ['name' => 'Informasi', 'slug' => 'informasi', 'sort_order' => 5],
            ['name' => 'Berita Duka', 'slug' => 'berita-duka', 'sort_order' => 6],
            ['name' => 'Pengumuman', 'slug' => 'pengumuman', 'sort_order' => 7],
        ];

        foreach ($newCategories as $cat) {
            $exists = DB::table('categories')
                ->where('slug', $cat['slug'])
                ->exists();

            if (!$exists) {
                DB::table('categories')->insert(array_merge($cat, [
                    'type' => 'berita',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]));
            }
        }

        // Ambil ID kategori "Pengumuman" untuk assign ke post pengumuman tanpa kategori
        $pengumumanCategoryId = DB::table('categories')
            ->where('slug', 'pengumuman')
            ->where('type', 'berita')
            ->value('id');

        // Ambil ID kategori "Informasi" untuk fallback
        $informasiCategoryId = DB::table('categories')
            ->where('slug', 'informasi')
            ->where('type', 'berita')
            ->value('id');

        // Assign kategori ke post pengumuman yang belum punya kategori
        if ($pengumumanCategoryId) {
            DB::table('posts')
                ->where('type', 'pengumuman')
                ->whereNull('category_id')
                ->update(['category_id' => $pengumumanCategoryId]);
        }

        // Assign kategori ke post berita yang belum punya kategori
        if ($informasiCategoryId) {
            DB::table('posts')
                ->where('type', 'berita')
                ->whereNull('category_id')
                ->update(['category_id' => $informasiCategoryId]);
        }

        // Ubah semua post bertipe 'pengumuman' menjadi 'berita'
        DB::table('posts')
            ->where('type', 'pengumuman')
            ->update(['type' => 'berita']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Kembalikan post yang dulunya pengumuman
        $pengumumanCategoryId = DB::table('categories')
            ->where('slug', 'pengumuman')
            ->where('type', 'berita')
            ->value('id');

        if ($pengumumanCategoryId) {
            DB::table('posts')
                ->where('category_id', $pengumumanCategoryId)
                ->update(['type' => 'pengumuman']);
        }

        // Kembalikan type kategori
        DB::table('categories')
            ->where('slug', 'pengumuman-resmi')
            ->where('type', 'berita')
            ->update(['type' => 'pengumuman']);

        DB::table('categories')
            ->where('slug', 'kegiatan-mahasiswa')
            ->where('type', 'berita')
            ->update(['type' => 'agenda']);
    }
};
