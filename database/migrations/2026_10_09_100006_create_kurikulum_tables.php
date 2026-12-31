<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kurikulum', function (Blueprint $table) {
            $table->id();
            $table->string('tahun_kurikulum'); // e.g. "2023"
            $table->string('nama')->nullable(); // e.g. "Kurikulum Merdeka Belajar"
            $table->text('deskripsi')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('mata_kuliah', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kurikulum_id')->constrained('kurikulum')->cascadeOnDelete();
            $table->string('kode')->nullable();
            $table->string('nama');
            $table->unsignedTinyInteger('sks')->default(3);
            $table->unsignedTinyInteger('semester');
            $table->enum('jenis', ['wajib', 'pilihan'])->default('wajib');
            $table->text('deskripsi')->nullable();
            $table->timestamps();

            $table->index('semester');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mata_kuliah');
        Schema::dropIfExists('kurikulum');
    }
};
