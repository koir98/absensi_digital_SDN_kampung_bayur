<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use App\Models\SchoolSetting;
use App\Models\Student;
use App\Models\StudentAttendance;
use App\Models\TeacherAttendance;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    // Rekap Absensi Siswa Bulanan
    public function studentReport(Request $request)
    {
        $setting = SchoolSetting::getSetting();
        $user = auth()->user();

        // Jika Guru Login: Kunci HANYA kelas yang diampunya
        if ($user->isGuru()) {
            $managedClass = $user->managedClass;
            if (!$managedClass) {
                abort(403, 'Akses Ditolak: Anda belum ditentukan sebagai wali kelas.');
            }
            $classes = SchoolClass::where('id', $managedClass->id)->get();
            $selectedClassId = $managedClass->id;
        } else {
            $classes = SchoolClass::orderBy('tingkat')->orderBy('nama_kelas')->get();
            $selectedClassId = $request->input('class_id', $classes->first()->id ?? null);
        }

        $month = $request->input('bulan', Carbon::now()->month);
        $year = $request->input('tahun', Carbon::now()->year);

        $selectedClass = SchoolClass::with('waliKelas')->find($selectedClassId);

        $students = collect();
        $daysInMonth = Carbon::createFromDate($year, $month, 1)->daysInMonth;
        $attendancesMatrix = [];
        $summary = [];

        if ($selectedClass) {
            $students = Student::where('class_id', $selectedClass->id)
                ->where('status_aktif', true)
                ->orderBy('nama_lengkap')
                ->get();

            $startDate = Carbon::createFromDate($year, $month, 1)->startOfMonth()->toDateString();
            $endDate = Carbon::createFromDate($year, $month, 1)->endOfMonth()->toDateString();

            $attendances = StudentAttendance::where('class_id', $selectedClass->id)
                ->whereBetween('tanggal', [$startDate, $endDate])
                ->get();

            foreach ($students as $student) {
                $attendancesMatrix[$student->id] = [];
                $summary[$student->id] = ['hadir' => 0, 'sakit' => 0, 'izin' => 0, 'alpa' => 0];

                for ($day = 1; $day <= $daysInMonth; $day++) {
                    $dateStr = Carbon::createFromDate($year, $month, $day)->toDateString();
                    $att = $attendances->first(function ($item) use ($student, $dateStr) {
                        return $item->student_id == $student->id && $item->tanggal->toDateString() == $dateStr;
                    });

                    if ($att) {
                        $attendancesMatrix[$student->id][$day] = $att->status;
                        if (isset($summary[$student->id][$att->status])) {
                            $summary[$student->id][$att->status]++;
                        }
                    } else {
                        $attendancesMatrix[$student->id][$day] = null;
                    }
                }
            }
        }

        $isPrint = $request->boolean('print');
        $viewName = $isPrint ? 'reports.student_print' : 'reports.student';

        return view($viewName, compact(
            'classes',
            'selectedClass',
            'students',
            'month',
            'year',
            'daysInMonth',
            'attendancesMatrix',
            'summary',
            'setting'
        ));
    }

    // Rekap Absensi Guru Bulanan (Khusus Admin / Kepala Sekolah)
    public function teacherReport(Request $request)
    {
        $setting = SchoolSetting::getSetting();
        $month = $request->input('bulan', Carbon::now()->month);
        $year = $request->input('tahun', Carbon::now()->year);

        $daysInMonth = Carbon::createFromDate($year, $month, 1)->daysInMonth;
        $startDate = Carbon::createFromDate($year, $month, 1)->startOfMonth()->toDateString();
        $endDate = Carbon::createFromDate($year, $month, 1)->endOfMonth()->toDateString();

        $teachers = User::whereIn('role', ['guru', 'kepala_sekolah', 'admin'])
            ->orderBy('role')
            ->orderBy('name')
            ->get();

        $attendances = TeacherAttendance::whereBetween('tanggal', [$startDate, $endDate])->get();

        $matrix = [];
        $summary = [];

        foreach ($teachers as $teacher) {
            $matrix[$teacher->id] = [];
            $summary[$teacher->id] = ['hadir' => 0, 'terlambat' => 0, 'izin' => 0, 'sakit' => 0, 'alpa' => 0];

            for ($day = 1; $day <= $daysInMonth; $day++) {
                $dateStr = Carbon::createFromDate($year, $month, $day)->toDateString();
                $att = $attendances->first(function ($item) use ($teacher, $dateStr) {
                    return $item->user_id == $teacher->id && $item->tanggal->toDateString() == $dateStr;
                });

                if ($att) {
                    $matrix[$teacher->id][$day] = $att->status;
                    if (isset($summary[$teacher->id][$att->status])) {
                        $summary[$teacher->id][$att->status]++;
                    }
                } else {
                    $matrix[$teacher->id][$day] = null;
                }
            }
        }

        $isPrint = $request->boolean('print');
        $viewName = $isPrint ? 'reports.teacher_print' : 'reports.teacher';

        return view($viewName, compact(
            'teachers',
            'month',
            'year',
            'daysInMonth',
            'matrix',
            'summary',
            'setting'
        ));
    }
}
