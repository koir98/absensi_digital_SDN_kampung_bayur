<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use App\Models\SchoolSetting;
use App\Models\Student;
use App\Models\StudentAttendance;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentAttendanceController extends Controller
{
    // Halaman Form Presensi Siswa Per Kelas
    public function index(Request $request)
    {
        $user = Auth::user();
        $date = Carbon::parse($request->input('tanggal', Carbon::today()->toDateString()))->toDateString();

        // Jika Guru Login: batasi HANYA kelas yang diampunya
        if ($user->isGuru()) {
            $managedClass = $user->managedClass;
            if (!$managedClass) {
                abort(403, 'Akses Ditolak: Anda belum ditugaskan sebagai wali kelas.');
            }
            $classes = SchoolClass::where('id', $managedClass->id)->get();
            $selectedClassId = $managedClass->id;
            $selectedClass = $managedClass;
        } else {
            // Admin & Kepsek: bisa memilih kelas 1A sampai 6B
            $classes = SchoolClass::orderBy('tingkat')->orderBy('nama_kelas')->get();
            $defaultClassId = $classes->first()->id ?? null;
            $selectedClassId = $request->input('class_id', $defaultClassId);
            $selectedClass = SchoolClass::with('waliKelas')->find($selectedClassId);
        }

        $students = collect();
        if ($selectedClass) {
            $students = Student::where('class_id', $selectedClass->id)
                ->where('status_aktif', true)
                ->with(['attendances' => function ($q) use ($date) {
                    $q->whereDate('tanggal', $date);
                }])
                ->orderBy('nama_lengkap')
                ->get();
        }

        return view('attendance.student.index', compact('classes', 'selectedClass', 'students', 'date'));
    }

    // Simpan Presensi Massal Per Kelas
    public function storeBulk(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'class_id' => 'required|exists:school_classes,id',
            'tanggal' => 'required|date',
            'attendances' => 'required|array',
            'attendances.*.status' => 'required|in:hadir,sakit,izin,alpa',
        ]);

        $classId = (int) $request->class_id;

        // Validasi keamanan backend (CBAC): Guru hanya boleh menyimpan absensi untuk kelasnya
        if ($user->isGuru()) {
            $managedClass = $user->managedClass;
            if (!$managedClass || (int)$managedClass->id !== $classId) {
                abort(403, 'Pelanggaran Akses: Anda tidak berwenang menginput absensi kelas lain.');
            }
        }

        $userId = $user->id;
        $tanggalDate = Carbon::parse($request->tanggal)->toDateString();
        $nowTime = Carbon::now()->toTimeString();

        // Validasi seluruh student_id benar milik class_id ini
        $validStudentIds = Student::where('class_id', $classId)->pluck('id')->toArray();

        foreach ($request->attendances as $studentId => $data) {
            if (!in_array((int)$studentId, $validStudentIds)) {
                continue; // Tolak siswa yang bukan anggota kelas ini
            }

            $existing = StudentAttendance::where('student_id', $studentId)
                ->whereDate('tanggal', $tanggalDate)
                ->first();

            if ($existing) {
                $existing->update([
                    'class_id' => $classId,
                    'recorded_by' => $userId,
                    'jam_absen' => $data['status'] === 'hadir' ? ($existing->jam_absen ?? $nowTime) : null,
                    'status' => $data['status'],
                    'metode' => $existing->metode ?? 'guru',
                    'keterangan' => $data['keterangan'] ?? $existing->keterangan,
                ]);
            } else {
                StudentAttendance::create([
                    'student_id' => $studentId,
                    'tanggal' => $tanggalDate,
                    'class_id' => $classId,
                    'recorded_by' => $userId,
                    'jam_absen' => $data['status'] === 'hadir' ? ($data['jam_absen'] ?? $nowTime) : null,
                    'status' => $data['status'],
                    'metode' => 'guru',
                    'keterangan' => $data['keterangan'] ?? null,
                ]);
            }
        }

        return redirect()->route('attendance.student.index', [
            'class_id' => $classId,
            'tanggal' => $tanggalDate,
        ])->with('success', 'Presensi siswa berhasil disimpan!');
    }

    // Halaman QR Code Scanner untuk Siswa
    public function qrScanner()
    {
        $setting = SchoolSetting::getSetting();
        $today = Carbon::today()->toDateString();
        $user = Auth::user();

        $query = StudentAttendance::with(['student.schoolClass'])
            ->whereDate('tanggal', $today)
            ->where('metode', 'qr_scan');

        // Jika guru membuka scanner, hanya tampilkan scan di kelasnya
        if ($user->isGuru() && $user->managedClass) {
            $query->where('class_id', $user->managedClass->id);
        }

        $recentScans = $query->latest('updated_at')->take(10)->get();

        return view('attendance.student.scanner', compact('setting', 'recentScans'));
    }

    // API Endpoint proses QR Code Token
    public function processQr(Request $request)
    {
        $request->validate([
            'token' => 'required|string',
        ]);

        $token = trim($request->token);
        $student = Student::with('schoolClass')->where('qr_code_token', $token)->first();

        if (!$student) {
            $student = Student::with('schoolClass')
                ->where('nisn', $token)
                ->orWhere('nis', $token)
                ->first();
        }

        if (!$student) {
            return response()->json([
                'status' => 'error',
                'message' => 'Kartu QR tidak dikenali! Siswa tidak ditemukan.',
            ], 404);
        }

        // Jika Guru yang memproses QR, pastikan siswa adalah anggota kelasnya
        $user = Auth::user();
        if ($user && $user->isGuru()) {
            if (!$user->managedClass || (int)$user->managedClass->id !== (int)$student->class_id) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Akses ditolak: Siswa ini terdaftar di ' . ($student->schoolClass->nama_kelas ?? 'kelas lain') . ', bukan kelas Anda.',
                ], 403);
            }
        }

        if (!$student->status_aktif) {
            return response()->json([
                'status' => 'error',
                'message' => 'Siswa ' . $student->nama_lengkap . ' berstatus Tidak Aktif.',
            ], 400);
        }

        $today = Carbon::today()->toDateString();
        $nowTime = Carbon::now()->toTimeString();

        $attendance = StudentAttendance::where('student_id', $student->id)
            ->whereDate('tanggal', $today)
            ->first();

        if ($attendance && $attendance->status === 'hadir') {
            return response()->json([
                'status' => 'warning',
                'message' => 'Siswa ' . $student->nama_lengkap . ' sudah melakukan presensi hari ini pada pukul ' . ($attendance->jam_absen ?? '-'),
                'student' => [
                    'nama' => $student->nama_lengkap,
                    'nisn' => $student->nisn,
                    'kelas' => $student->schoolClass->nama_kelas ?? '-',
                    'jam' => $attendance->jam_absen,
                    'status' => 'hadir',
                ],
            ]);
        }

        if ($attendance) {
            $attendance->update([
                'class_id' => $student->class_id,
                'recorded_by' => Auth::id(),
                'jam_absen' => $nowTime,
                'status' => 'hadir',
                'metode' => 'qr_scan',
                'keterangan' => 'Hadir via Scan Kartu QR',
            ]);
        } else {
            StudentAttendance::create([
                'student_id' => $student->id,
                'tanggal' => $today,
                'class_id' => $student->class_id,
                'recorded_by' => Auth::id(),
                'jam_absen' => $nowTime,
                'status' => 'hadir',
                'metode' => 'qr_scan',
                'keterangan' => 'Hadir via Scan Kartu QR',
            ]);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Berhasil! ' . $student->nama_lengkap . ' (' . ($student->schoolClass->nama_kelas ?? '-') . ') tercatat Hadir.',
            'student' => [
                'nama' => $student->nama_lengkap,
                'nisn' => $student->nisn,
                'kelas' => $student->schoolClass->nama_kelas ?? '-',
                'jam' => $nowTime,
                'status' => 'hadir',
            ],
        ]);
    }
}
