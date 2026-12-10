<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tambah username ke tabel users jika belum ada
        if (!Schema::hasColumn('users', 'username')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('username', 60)->nullable()->unique()->after('name');
            });
        }

        // 2. Buat tabel teachers (profil guru) yang berelasi dengan users
        if (!Schema::hasTable('teachers')) {
            Schema::create('teachers', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->string('nama_lengkap', 150);
                $table->string('nip', 50)->nullable();
                $table->string('nuptk', 50)->nullable();
                $table->string('pangkat_gol', 100)->nullable();
                $table->string('jabatan', 100)->nullable();
                $table->string('status_kepegawaian', 50)->nullable(); // PNS, PPPK, PPPK PW, NON ASN
                $table->string('no_hp', 25)->nullable();
                $table->text('alamat')->nullable();
                $table->string('foto')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('teachers');
        if (Schema::hasColumn('users', 'username')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('username');
            });
        }
    }
};
