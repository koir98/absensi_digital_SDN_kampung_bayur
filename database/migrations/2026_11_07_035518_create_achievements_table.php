<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('achievements', function (Blueprint $table) {
            $table->id();
            $table->string('judul'); // e.g. Juara 1 Lomba Catur Tingkat Kota
            $table->string('kategori')->default('Non-Akademik'); // Akademik, Olahraga, Seni & Budaya, Pramuka, dll.
            $table->string('tingkat')->default('Kecamatan'); // Kecamatan, Kabupaten/Kota, Provinsi, Nasional, Internasional
            $table->string('peringkat')->default('Juara 1'); // Juara 1, Juara 2, Juara 3, Harapan 1, Medali Emas
            $table->string('nama_siswa')->nullable(); // Nama siswa / regu peraih prestasi
            $table->string('kelas')->nullable(); // Kelas siswa saat meraih prestasi
            $table->string('penyelenggara')->nullable(); // Dinas Pendidikan, Kemenag, dll.
            $table->year('tahun')->default(2026);
            $table->date('tanggal_perolehan')->nullable();
            $table->string('foto')->nullable();
            $table->text('deskripsi')->nullable();
            $table->boolean('is_featured')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('achievements');
    }
};
