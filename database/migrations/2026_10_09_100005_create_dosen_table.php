<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dosen', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('nidn')->nullable();
            $table->string('jabatan_akademik')->nullable(); // Lektor, Lektor Kepala, etc.
            $table->string('jabatan_struktural')->nullable(); // Kaprodi, Dekan, etc.
            $table->string('bidang_keahlian')->nullable();
            $table->string('pendidikan_terakhir')->nullable(); // S2, S3
            $table->string('email')->nullable();
            $table->string('foto')->nullable();
            $table->text('biografi')->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dosen');
    }
};
