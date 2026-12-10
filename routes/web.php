<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CmsController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SchoolClassController;
use App\Http\Controllers\SchoolSettingController;
use App\Http\Controllers\StudentAttendanceController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use Illuminate\Support\Facades\Route;

// Public Website Routes (Profil Sekolah & Cek Kehadiran Murid)
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/profil', [PublicController::class, 'profil'])->name('public.profil');
Route::get('/guru', [PublicController::class, 'guru'])->name('public.guru');
Route::get('/kelas', [PublicController::class, 'kelas'])->name('public.kelas');
Route::get('/fasilitas', [PublicController::class, 'fasilitas'])->name('public.fasilitas');
Route::get('/galeri', [PublicController::class, 'galeri'])->name('public.galeri');
Route::get('/berita', [PublicController::class, 'berita'])->name('public.berita');
Route::get('/berita/{slug}', [PublicController::class, 'detailBerita'])->name('public.berita.detail');
Route::get('/pengumuman', [PublicController::class, 'pengumuman'])->name('public.pengumuman');
Route::get('/prestasi', [PublicController::class, 'prestasi'])->name('public.prestasi');
Route::get('/kalender', [PublicController::class, 'kalender'])->name('public.kalender');
Route::get('/ppdb', [PublicController::class, 'ppdb'])->name('public.ppdb');
Route::get('/unduhan', [PublicController::class, 'unduhan'])->name('public.unduhan');
Route::get('/kontak', [PublicController::class, 'kontak'])->name('public.kontak');
Route::get('/cek-kehadiran', [PublicController::class, 'checkStudent'])->name('public.checkStudent');

// Authentication Admin & Portal Guru
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/login/2fa', [AuthController::class, 'show2FaForm'])->name('login.2fa');
Route::post('/login/2fa', [AuthController::class, 'verify2Fa'])->name('login.2fa.verify');
Route::post('/login/2fa/resend', [AuthController::class, 'resend2Fa'])->name('login.2fa.resend');
Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('logout');

// Authenticated Portal
Route::middleware('auth')->group(function () {
    // Dashboard otomatis redirect ke tampilan Guru (kelasnya) atau Admin/Kepsek (seluruh sekolah)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // === HAK AKSES GURU & ADMIN: Presensi Siswa & Scanner Gate ===
    Route::middleware('role:admin,guru')->group(function () {
        Route::prefix('presensi-siswa')->name('attendance.student.')->group(function () {
            Route::get('/', [StudentAttendanceController::class, 'index'])->name('index');
            Route::post('/bulk', [StudentAttendanceController::class, 'storeBulk'])->name('storeBulk');
            Route::get('/scan-qr', [StudentAttendanceController::class, 'qrScanner'])->name('scanner');
            Route::post('/api-scan', [StudentAttendanceController::class, 'processQr'])->name('processQr');
        });
    });

    // === HAK AKSES REKAP LAPORAN (Guru: otomatis terkunci ke kelasnya; Admin: semua kelas) ===
    Route::prefix('laporan')->name('reports.')->group(function () {
        Route::get('/siswa', [ReportController::class, 'studentReport'])->middleware('class.access')->name('student');
    });

    // Master Siswa: Read untuk Guru (Kelasnya), CRUD Penuh untuk Admin
    Route::get('/students', [StudentController::class, 'index'])->middleware('class.access')->name('students.index');

    // === HAK AKSES KHUSUS ADMIN (CRUD PENUH MASTER DATA, AKUN, KONTEN, PENGATURAN) ===
    Route::middleware('role:admin')->group(function () {
        // Master Siswa Tambah/Edit/Hapus & Cetak Kartu Identitas Siswa QR
        Route::get('/students/cards', [StudentController::class, 'printCard'])->name('students.printCardsBatch');
        Route::get('/students/{id}/card', [StudentController::class, 'printCard'])->name('students.printCard');
        Route::resource('students', StudentController::class)->except(['index']);

        // Master Kelas 1-6 (CRUD & Pembagian Wali Kelas)
        Route::resource('classes', SchoolClassController::class)->except(['show', 'create', 'edit']);

        // Data Pendidik & Kelola Akun Guru/Staf
        Route::delete('/teachers/{id}', [TeacherController::class, 'destroy'])->name('teachers.destroy');
        Route::resource('teachers', TeacherController::class)->only(['index', 'create', 'store', 'edit', 'update']);

        // Kelola Fasilitas Sekolah
        Route::prefix('kelola-fasilitas')->name('cms.facilities.')->group(function () {
            Route::get('/', [CmsController::class, 'facilityIndex'])->name('index');
            Route::post('/', [CmsController::class, 'facilityStore'])->name('store');
            Route::put('/{id}', [CmsController::class, 'facilityUpdate'])->name('update');
            Route::delete('/{id}', [CmsController::class, 'facilityDestroy'])->name('destroy');
        });

        // Kelola Galeri Sekolah
        Route::prefix('kelola-galeri')->name('cms.galleries.')->group(function () {
            Route::get('/', [CmsController::class, 'galleryIndex'])->name('index');
            Route::post('/', [CmsController::class, 'galleryStore'])->name('store');
            Route::put('/{id}', [CmsController::class, 'galleryUpdate'])->name('update');
            Route::delete('/{id}', [CmsController::class, 'galleryDestroy'])->name('destroy');
        });

        // Kelola Berita Sekolah
        Route::prefix('kelola-berita')->name('cms.news.')->group(function () {
            Route::get('/', [CmsController::class, 'newsIndex'])->name('index');
            Route::post('/', [CmsController::class, 'newsStore'])->name('store');
            Route::put('/{id}', [CmsController::class, 'newsUpdate'])->name('update');
            Route::delete('/{id}', [CmsController::class, 'newsDestroy'])->name('destroy');
        });

        // Kelola Prestasi Siswa (CRUD)
        Route::prefix('kelola-prestasi')->name('cms.achievements.')->group(function () {
            Route::get('/', [CmsController::class, 'achievementIndex'])->name('index');
            Route::post('/', [CmsController::class, 'achievementStore'])->name('store');
            Route::put('/{id}', [CmsController::class, 'achievementUpdate'])->name('update');
            Route::delete('/{id}', [CmsController::class, 'achievementDestroy'])->name('destroy');
        });

        // Pengaturan Sistem
        Route::get('/pengaturan', [SchoolSettingController::class, 'index'])->name('settings.index');
        Route::put('/pengaturan', [SchoolSettingController::class, 'update'])->name('settings.update');
    });
});
