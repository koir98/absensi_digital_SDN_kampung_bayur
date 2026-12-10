<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use App\Models\SchoolSetting;
use App\Models\Student;
use App\Models\StudentAttendance;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today()->toDateString();
        $setting = SchoolSetting::getSetting();
        $user = Auth::user();

        // JIKA GURU LOGIN: Tampilkan Dashboard Guru Khusus Kelasnya (Class-Based Access)
        if ($user->isGuru()) {
            $managedClass = $user->managedClass;
            $classId = $managedClass ? $managedClass->id : null;

            // Total Siswa kelas ini
            $totalStudents = $classId 
                ? Student::where('class_id', $classId)->where('status_aktif', true)->count() 
                : 0;

            // Absensi hari ini khusus kelas ini
            $studentAttendancesToday = $classId 
                ? StudentAttendance::where('class_id', $classId)->whereDate('tanggal', $today)->get()
                : collect();

            $studentStats = [
                'hadir'     => $studentAttendancesToday->where('status', 'hadir')->count(),
                'terlambat' => $studentAttendancesToday->where('status', 'terlambat')->count(),
                'sakit'     => $studentAttendancesToday->where('status', 'sakit')->count(),
                'izin'      => $studentAttendancesToday->where('status', 'izin')->count(),
                'alpa'      => $studentAttendancesToday->where('status', 'alpa')->count(),
                'pulang'    => $studentAttendancesToday->whereNotNull('jam_absen')->count(),
            ];
            $studentStats['belum'] = max(0, $totalStudents - $studentAttendancesToday->count());

            // Daftar seluruh siswa di kelas guru ini
            $classStudents = $classId 
                ? Student::where('class_id', $classId)
                    ->where('status_aktif', true)
                    ->with(['attendances' => function ($q) use ($today) {
                        $q->whereDate('tanggal', $today);
                    }])
                    ->orderBy('nama_lengkap')
                    ->get()
                : collect();

            // Grafik tren kehadiran 7 hari khusus kelas ini
            $chartLabels = [];
            $chartHadir = [];
            $chartSakitIzin = [];
            $chartAlpa = [];

            for ($i = 6; $i >= 0; $i--) {
                $d = Carbon::today()->subDays($i);
                $chartLabels[] = $d->translatedFormat('D, d M');
                $dayAttendances = $classId 
                    ? StudentAttendance::where('class_id', $classId)->whereDate('tanggal', $d->toDateString())->get() 
                    : collect();

                $chartHadir[] = $dayAttendances->where('status', 'hadir')->count();
                $chartSakitIzin[] = $dayAttendances->whereIn('status', ['sakit', 'izin'])->count();
                $chartAlpa[] = $dayAttendances->where('status', 'alpa')->count();
            }

            // Riwayat absensi terkini di kelas ini
            $recentStudentAttendances = $classId 
                ? StudentAttendance::with(['student.schoolClass'])
                    ->where('class_id', $classId)
                    ->latest('updated_at')
                    ->take(10)
                    ->get() 
                : collect();

            return view('dashboard.guru', compact(
                'setting',
                'user',
                'managedClass',
                'totalStudents',
                'studentStats',
                'classStudents',
                'chartLabels',
                'chartHadir',
                'chartSakitIzin',
                'chartAlpa',
                'recentStudentAttendances'
            ));
        }

        // UNTUK ADMIN DAN KEPALA SEKOLAH: Tampilkan statistik penuh seluruh sekolah (Kelas 1-6)
        $totalStudents = Student::where('status_aktif', true)->count();
        $totalClasses = SchoolClass::count();
        $totalTeachers = User::whereIn('role', ['guru', 'kepala_sekolah', 'admin'])->count();

        // Student attendances today for all classes
        $studentAttendancesToday = StudentAttendance::whereDate('tanggal', $today)->get();
        
        $studentStats = [
            'hadir'     => $studentAttendancesToday->where('status', 'hadir')->count(),
            'terlambat' => $studentAttendancesToday->where('status', 'terlambat')->count(),
            'sakit'     => $studentAttendancesToday->where('status', 'sakit')->count(),
            'izin'      => $studentAttendancesToday->where('status', 'izin')->count(),
            'alpa'      => $studentAttendancesToday->where('status', 'alpa')->count(),
            'pulang'    => $studentAttendancesToday->whereNotNull('jam_absen')->count(),
        ];
        
        $recordedStudentCount = $studentAttendancesToday->count();
        $studentStats['belum'] = max(0, $totalStudents - $recordedStudentCount);

        // Attendance per Class Today (1-6)
        $classes = SchoolClass::with('waliKelas')->withCount([
            'students as total_students',
            'attendances as hadir_today' => function ($q) use ($today) {
                $q->whereDate('tanggal', $today)->where('status', 'hadir');
            },
            'attendances as sakit_today' => function ($q) use ($today) {
                $q->whereDate('tanggal', $today)->where('status', 'sakit');
            },
            'attendances as izin_today' => function ($q) use ($today) {
                $q->whereDate('tanggal', $today)->where('status', 'izin');
            },
            'attendances as alpa_today' => function ($q) use ($today) {
                $q->whereDate('tanggal', $today)->where('status', 'alpa');
            },
        ])->orderBy('tingkat')->orderBy('nama_kelas')->get();

        // 7 Days Attendance Trend across all classes
        $chartLabels = [];
        $chartHadir = [];
        $chartSakitIzin = [];
        $chartAlpa = [];

        for ($i = 6; $i >= 0; $i--) {
            $d = Carbon::today()->subDays($i);
            $chartLabels[] = $d->translatedFormat('D, d M');
            $dayStudents = StudentAttendance::whereDate('tanggal', $d->toDateString())->get();
            $chartHadir[] = $dayStudents->where('status', 'hadir')->count();
            $chartSakitIzin[] = $dayStudents->whereIn('status', ['sakit', 'izin'])->count();
            $chartAlpa[] = $dayStudents->where('status', 'alpa')->count();
        }

        // Recent Student Scan Activities across all classes
        $recentStudentAttendances = StudentAttendance::with(['student.schoolClass'])
            ->latest('updated_at')
            ->take(8)
            ->get();

        return view('dashboard.index', compact(
            'setting',
            'totalStudents',
            'totalClasses',
            'totalTeachers',
            'studentStats',
            'classes',
            'chartLabels',
            'chartHadir',
            'chartSakitIzin',
            'chartAlpa',
            'recentStudentAttendances'
        ));
    }
}
