<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('class_id')->constrained('school_classes')->cascadeOnDelete();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->date('tanggal');
            $table->time('jam_absen')->nullable();
            $table->enum('status', ['hadir', 'sakit', 'izin', 'alpa'])->default('hadir');
            $table->enum('metode', ['guru', 'qr_scan', 'admin'])->default('guru');
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->unique(['student_id', 'tanggal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_attendances');
    }
};
