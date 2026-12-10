<?php

namespace App\Http\Controllers;

use App\Models\SchoolSetting;
use App\Models\TeacherAttendance;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TeacherAttendanceController extends Controller
{
    // Halaman Presensi Mandiri Guru
    public function index()
    {
        $user = Auth::user();
        $setting = SchoolSetting::getSetting();
        $today = Carbon::today()->toDateString();

        $todayAttendance = TeacherAttendance::where('user_id', $user->id)
            ->whereDate('tanggal', $today)
            ->first();

        $history = TeacherAttendance::where('user_id', $user->id)
            ->latest('tanggal')
            ->paginate(15);

        return view('attendance.teacher.index', compact('user', 'setting', 'todayAttendance', 'history'));
    }

    // Proses Absen Masuk / Pulang / Izin / Sakit Mandiri
    public function store(Request $request)
    {
        $user = Auth::user();
        $setting = SchoolSetting::getSetting();
        $today = Carbon::today()->toDateString();
        $nowTime = Carbon::now()->toTimeString();

        $type = $request->input('action_type', 'in'); // 'in', 'out', 'permit'

        $attendance = TeacherAttendance::firstOrNew([
            'user_id' => $user->id,
            'tanggal' => $today,
        ]);

        if ($type === 'in') {
            if ($attendance->jam_masuk) {
                return back()->with('warning', 'Anda sudah melakukan presensi masuk hari ini!');
            }

            // Status: tepat waktu vs terlambat
            $status = ($nowTime > $setting->batas_terlambat) ? 'terlambat' : 'hadir';

            $fotoName = null;
            if ($request->filled('foto_selfie')) {
                $image = $request->foto_selfie;
                if (preg_match('/^data:image\/(\w+);base64,/', $image, $typeMatches)) {
                    $image = substr($image, strpos($image, ',') + 1);
                    $image = base64_decode($image);
                    $fotoName = 'selfie_' . $user->id . '_' . time() . '.' . strtolower($typeMatches[1]);
                    Storage::disk('public')->put('selfies/' . $fotoName, $image);
                }
            }

            $attendance->jam_masuk = $nowTime;
            $attendance->status = $status;
            $attendance->keterangan = $status === 'terlambat' ? 'Terlambat masuk sekolah' : 'Hadir tepat waktu';
            $attendance->foto_masuk = $fotoName ? 'selfies/' . $fotoName : null;
            $attendance->latitude_masuk = $request->input('latitude');
            $attendance->longitude_masuk = $request->input('longitude');
            $attendance->save();

            $msg = $status === 'terlambat'
                ? 'Presensi Masuk berhasil dicatat (Status: Terlambat pada ' . $nowTime . ')'
                : 'Presensi Masuk berhasil! Anda hadir tepat waktu (' . $nowTime . ')';
            return back()->with('success', $msg);

        } elseif ($type === 'out') {
            if (!$attendance->jam_masuk && !in_array($attendance->status, ['hadir', 'terlambat'])) {
                return back()->with('error', 'Anda belum melakukan presensi masuk hari ini.');
            }

            $attendance->jam_pulang = $nowTime;
            $attendance->latitude_pulang = $request->input('latitude');
            $attendance->longitude_pulang = $request->input('longitude');
            $attendance->save();

            return back()->with('success', 'Presensi Pulang berhasil dicatat pada jam ' . $nowTime . '. Selamat beristirahat!');

        } elseif ($type === 'permit') {
            $request->validate([
                'status' => 'required|in:izin,sakit',
                'keterangan' => 'required|string|max:255',
            ]);

            $attendance->status = $request->status;
            $attendance->keterangan = $request->keterangan;
            $attendance->save();

            return back()->with('success', 'Pengajuan ' . ucfirst($request->status) . ' berhasil dikirim.');
        }

        return back();
    }

    // Reset presensi hari ini untuk kebutuhan pengujian / coba lagi
    public function resetToday(Request $request)
    {
        $user = Auth::user();
        TeacherAttendance::where('user_id', $user->id)
            ->whereDate('tanggal', Carbon::today()->toDateString())
            ->delete();

        return back()->with('info', 'Presensi hari ini telah direset. Silakan coba fitur Absen Masuk kembali!');
    }

    // Admin Monitor: Daftar Seluruh Presensi Guru & Pegawai
    public function manage(Request $request)
    {
        $setting = SchoolSetting::getSetting();
        $date = $request->input('tanggal', Carbon::today()->toDateString());
        $statusFilter = $request->input('status');

        $query = User::whereIn('role', ['guru', 'kepala_sekolah', 'admin'])
            ->with(['attendances' => function ($q) use ($date) {
                $q->whereDate('tanggal', $date);
            }])
            ->orderBy('role')
            ->orderBy('name');

        $users = $query->get();

        return view('attendance.teacher.manage', compact('users', 'date', 'statusFilter', 'setting'));
    }

    // Admin Manual Record/Edit Teacher Attendance
    public function manualStore(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'tanggal' => 'required|date',
            'status' => 'required|in:hadir,terlambat,izin,sakit,alpa',
            'jam_masuk' => 'nullable',
            'jam_pulang' => 'nullable',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $attendance = TeacherAttendance::updateOrCreate(
            [
                'user_id' => $request->user_id,
                'tanggal' => $request->tanggal,
            ],
            [
                'status' => $request->status,
                'jam_masuk' => $request->jam_masuk ?: ($request->status === 'hadir' ? '07:00:00' : null),
                'jam_pulang' => $request->jam_pulang,
                'keterangan' => $request->keterangan,
            ]
        );

        return back()->with('success', 'Data presensi berhasil diperbarui!');
    }
}
