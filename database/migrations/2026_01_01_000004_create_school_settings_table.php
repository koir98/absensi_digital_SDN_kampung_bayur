<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('school_settings', function (Blueprint $table) {
            $table->id();
            $table->string('nama_sekolah')->default('SDN Kampung Bayur');
            $table->string('npsn', 20)->default('20601234');
            $table->text('alamat')->nullable();
            $table->time('jam_masuk')->default('07:00:00');
            $table->time('batas_terlambat')->default('07:15:00');
            $table->time('jam_pulang')->default('13:00:00');
            $table->string('latitude')->nullable()->default('-6.1702');
            $table->string('longitude')->nullable()->default('106.6319');
            $table->integer('radius_meter')->default(150);
            $table->string('email_sekolah')->nullable()->default('sdnkampungbayur@gmail.com');
            $table->string('no_telp')->nullable()->default('(021) 555-1234');
            $table->string('nama_kepsek')->nullable()->default('Hj. Siti Rohmah, M.Pd.');
            $table->string('nip_kepsek')->nullable()->default('197205101998032004');
            $table->string('logo')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('school_settings');
    }
};
