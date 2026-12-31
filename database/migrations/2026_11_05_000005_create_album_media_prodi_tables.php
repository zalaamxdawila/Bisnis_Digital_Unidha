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
        // 1. Buat tabel album_media_prodi
        if (!Schema::hasTable('album_media_prodi')) {
            Schema::create('album_media_prodi', function (Blueprint $table) {
                $table->id();
                $table->string('judul');
                $table->string('slug')->unique();
                $table->date('tanggal');
                $table->string('status', 20)->default('published'); // 'published', 'draft'
                $table->integer('sort_order')->default(0);
                $table->timestamps();

                $table->index('status');
                $table->index('tanggal');
            });
        }

        // 2. Buat tabel album_media_items
        if (!Schema::hasTable('album_media_items')) {
            Schema::create('album_media_items', function (Blueprint $table) {
                $table->id();
                $table->foreignId('album_id')->constrained('album_media_prodi')->onDelete('cascade');
                $table->string('file_name')->nullable();
                $table->string('file_path', 500);
                $table->enum('jenis', ['foto', 'video'])->default('foto');
                $table->string('mime_type', 100)->nullable();
                $table->unsignedBigInteger('file_size')->nullable();
                $table->unsignedInteger('downloads')->default(0);
                $table->integer('sort_order')->default(0);
                $table->timestamps();

                $table->index('album_id');
                $table->index('jenis');
            });
        }

        // 3. Migrasi data lama dari media_prodi / galeri jika ada
        $hasMediaProdi = Schema::hasTable('media_prodi');
        $hasGaleri = Schema::hasTable('galeri');

        $oldItems = collect();
        if ($hasMediaProdi) {
            $oldItems = DB::table('media_prodi')->get();
        } elseif ($hasGaleri) {
            $oldItems = DB::table('galeri')->get();
        }

        if ($oldItems->isNotEmpty() && DB::table('album_media_prodi')->count() === 0) {
            // Buat album default untuk menampung dokumentasi lama
            $albumId = DB::table('album_media_prodi')->insertGetId([
                'judul' => 'Dokumentasi Kegiatan & Kampus',
                'slug' => 'dokumentasi-kegiatan-kampus',
                'tanggal' => now()->toDateString(),
                'status' => 'published',
                'sort_order' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($oldItems as $item) {
                $filePath = $item->file_path ?? $item->gambar ?? null;
                if ($filePath) {
                    $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
                    $isVideo = in_array($ext, ['mp4', 'webm', 'mov']) || (isset($item->jenis) && $item->jenis === 'video');

                    DB::table('album_media_items')->insert([
                        'album_id' => $albumId,
                        'file_name' => $item->original_name ?? basename($filePath),
                        'file_path' => $filePath,
                        'jenis' => $isVideo ? 'video' : 'foto',
                        'mime_type' => $item->mime_type ?? ($isVideo ? 'video/mp4' : 'image/jpeg'),
                        'file_size' => $item->file_size ?? null,
                        'downloads' => $item->downloads ?? 0,
                        'sort_order' => 0,
                        'created_at' => $item->created_at ?? now(),
                        'updated_at' => $item->updated_at ?? now(),
                    ]);
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('album_media_items');
        Schema::dropIfExists('album_media_prodi');
    }
};

