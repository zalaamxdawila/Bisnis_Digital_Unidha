<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('media_prodi')) {
            Schema::create('media_prodi', function (Blueprint $table) {
                $table->id();
                $table->string('judul');
                $table->text('deskripsi')->nullable();
                $table->enum('jenis', ['foto', 'video'])->default('foto');
                $table->string('file_path', 500);
                $table->string('original_name')->nullable();
                $table->string('mime_type', 100)->nullable();
                $table->unsignedBigInteger('file_size')->nullable(); // in bytes
                $table->date('tanggal_kegiatan')->nullable();
                $table->string('status', 20)->default('published'); // 'published', 'draft'
                $table->integer('sort_order')->default(0);
                $table->unsignedInteger('views')->default(0);
                $table->unsignedInteger('downloads')->default(0);
                $table->timestamps();

                $table->index('jenis');
                $table->index('status');
                $table->index('tanggal_kegiatan');
            });
        }

        // Migrasi data lama dari tabel `galeri` ke `media_prodi`
        if (Schema::hasTable('galeri')) {
            $galeris = DB::table('galeri')->get();
            foreach ($galeris as $g) {
                $exists = DB::table('media_prodi')->where('file_path', $g->gambar)->first();
                if (!$exists) {
                    $ext = strtolower(pathinfo($g->gambar, PATHINFO_EXTENSION));
                    $mime = match ($ext) {
                        'webp' => 'image/webp',
                        'png' => 'image/png',
                        'gif' => 'image/gif',
                        default => 'image/jpeg',
                    };

                    $size = null;
                    try {
                        if (Storage::disk('public')->exists($g->gambar)) {
                            $size = Storage::disk('public')->size($g->gambar);
                        }
                    } catch (\Throwable $e) {
                        $size = null;
                    }

                    DB::table('media_prodi')->insert([
                        'judul' => $g->judul ?: 'Dokumentasi Galeri',
                        'deskripsi' => $g->deskripsi,
                        'jenis' => 'foto',
                        'file_path' => $g->gambar,
                        'original_name' => basename($g->gambar),
                        'mime_type' => $mime,
                        'file_size' => $size,
                        'tanggal_kegiatan' => $g->created_at ? date('Y-m-d', strtotime($g->created_at)) : null,
                        'status' => (!isset($g->is_active) || $g->is_active) ? 'published' : 'draft',
                        'sort_order' => $g->sort_order ?? 0,
                        'views' => 0,
                        'downloads' => 0,
                        'created_at' => $g->created_at ?? now(),
                        'updated_at' => $g->updated_at ?? now(),
                    ]);
                }
            }
        }

        // Migrasi data lama dari tabel `media` jika ada
        if (Schema::hasTable('media')) {
            $medias = DB::table('media')->get();
            foreach ($medias as $m) {
                $filePath = $m->path ?? $m->filename ?? null;
                if ($filePath && !DB::table('media_prodi')->where('file_path', $filePath)->exists()) {
                    $mime = $m->mime_type ?? '';
                    $jenis = str_starts_with($mime, 'video/') ? 'video' : 'foto';

                    DB::table('media_prodi')->insert([
                        'judul' => $m->caption ?: ($m->alt_text ?: pathinfo($m->original_name ?? 'Media File', PATHINFO_FILENAME)),
                        'deskripsi' => $m->alt_text ?? null,
                        'jenis' => $jenis,
                        'file_path' => $filePath,
                        'original_name' => $m->original_name ?? basename($filePath),
                        'mime_type' => $mime ?: null,
                        'file_size' => $m->size ?? null,
                        'tanggal_kegiatan' => $m->created_at ? date('Y-m-d', strtotime($m->created_at)) : null,
                        'status' => 'published',
                        'sort_order' => 0,
                        'views' => 0,
                        'downloads' => 0,
                        'created_at' => $m->created_at ?? now(),
                        'updated_at' => $m->updated_at ?? now(),
                    ]);
                }
            }
        }

        // Perbarui tabel navigasi jika ada link ke /galeri
        if (Schema::hasTable('navigations')) {
            DB::table('navigations')
                ->where('url', '/galeri')
                ->orWhere('url', 'galeri')
                ->update([
                    'label' => 'Media Prodi',
                    'url' => '/media-prodi',
                ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('media_prodi');
    }
};

