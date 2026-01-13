<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi.
     */
    public function up(): void
    {
        Schema::create('dokumentasi', function (Blueprint $table) {
            $table->id();
            // Relasi ke Unit Kerja
            $table->foreignId('unit_kerja_id')
                  ->constrained('unit_kerja')
                  ->onDelete('cascade');

            // Relasi ke Nama Kegiatan
            $table->foreignId('nama_kegiatan_id')
                  ->constrained('nama_kegiatan')
                  ->onDelete('cascade');

            $table->unsignedTinyInteger('bulan'); //filter tahun kegiatan
            $table->year('tahun'); //filter tahun kegiatan
            $table->string('judul_kegiatan');
            $table->year('tahun_terbit');
            $table->string('file')->nullable();

            // Relasi ke Jenis Dokumen
            $table->foreignId('jenis_dokumen_id')
                  ->constrained('jenis_dokumen')
                  ->onDelete('cascade');

            // Relasi ke User yang mengunggah/menambahkan
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Rollback migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('dokumentasi');
    }
};
