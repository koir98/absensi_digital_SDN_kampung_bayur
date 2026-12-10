<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use App\Models\Facility;
use App\Models\Gallery;
use App\Models\News;
use App\Models\SchoolClass;
use App\Models\SchoolSetting;
use App\Models\Student;
use App\Models\StudentAttendance;
use App\Models\TeacherAttendance;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function home()
    {
        $setting = SchoolSetting::getSetting();
        $today = Carbon::today()->toDateString();

        $studentsPresentToday = StudentAttendance::whereDate('tanggal', $today)
            ->where('status', 'hadir')
            ->count();

        $teachersPresentToday = TeacherAttendance::whereDate('tanggal', $today)
            ->whereIn('status', ['hadir', 'terlambat'])
            ->count();

        $totalStudents = Student::where('status_aktif', true)->count();
        $totalTeachers = User::whereIn('role', ['guru', 'kepala_sekolah'])->count();
        $totalClasses = SchoolClass::count();

        $recentNews = News::where('is_published', true)
            ->latest('tanggal_publikasi')
            ->latest('id')
            ->take(3)
            ->get();

        $announcements = [
            [
                'title' => 'Jadwal Penilaian Akhir Semester (PAS) Ganjil Tahun Ajaran 2026/2027',
                'date' => '01 Des 2026',
                'badge' => 'Penting',
                'color' => 'rose'
            ],
            [
                'title' => 'Sosialisasi Kartu Pelajar Digital QR Code untuk Seluruh Orang Tua Murid',
                'date' => '10 Nov 2026',
                'badge' => 'Sosialisasi',
                'color' => 'blue'
            ],
            [
                'title' => 'Peringatan Hari Pahlawan Nasional & Parade Pakaian Adat Nusantara',
                'date' => '10 Nov 2026',
                'badge' => 'Kegiatan',
                'color' => 'emerald'
            ]
        ];

        return view('public.home', compact(
            'setting',
            'studentsPresentToday',
            'teachersPresentToday',
            'totalStudents',
            'totalTeachers',
            'totalClasses',
            'recentNews',
            'announcements'
        ));
    }

    public function profil()
    {
        $setting = SchoolSetting::getSetting();
        return view('public.profil', compact('setting'));
    }

    public function guru()
    {
        $setting = SchoolSetting::getSetting();
        $teachers = User::whereIn('role', ['guru', 'kepala_sekolah', 'admin'])
            ->orderByRaw("CASE 
                WHEN role = 'kepala_sekolah' THEN 1 
                WHEN role = 'admin' THEN 2 
                ELSE 3 
            END")
            ->orderBy('name', 'asc')
            ->get();
        return view('public.guru', compact('setting', 'teachers'));
    }

    public function kelas()
    {
        $setting = SchoolSetting::getSetting();
        $classes = SchoolClass::with('waliKelas')->withCount('students')->orderBy('nama_kelas', 'asc')->get();
        return view('public.kelas', compact('setting', 'classes'));
    }

    public function fasilitas()
    {
        $setting = SchoolSetting::getSetting();
        $facilities = Facility::latest()->get();
        return view('public.fasilitas', compact('setting', 'facilities'));
    }

    public function galeri()
    {
        $setting = SchoolSetting::getSetting();
        $galleries = Gallery::latest()->get();
        return view('public.galeri', compact('setting', 'galleries'));
    }

    public function berita(Request $request)
    {
        $setting = SchoolSetting::getSetting();
        $query = News::where('is_published', true);

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        if ($request->filled('q')) {
            $keyword = $request->q;
            $query->where(function($q) use ($keyword) {
                $q->where('judul', 'like', "%{$keyword}%")
                  ->orWhere('ringkasan', 'like', "%{$keyword}%")
                  ->orWhere('konten', 'like', "%{$keyword}%");
            });
        }

        $newsList = $query->latest('tanggal_publikasi')->latest('id')->paginate(9)->withQueryString();
        $categories = News::where('is_published', true)->select('kategori')->distinct()->pluck('kategori');

        return view('public.berita', compact('setting', 'newsList', 'categories'));
    }

    public function detailBerita($slug)
    {
        $setting = SchoolSetting::getSetting();
        $news = News::where('slug', $slug)->orWhere('id', $slug)->firstOrFail();
        $recentNews = News::where('id', '!=', $news->id)
            ->where('is_published', true)
            ->latest('tanggal_publikasi')
            ->take(4)
            ->get();

        return view('public.berita_detail', compact('setting', 'news', 'recentNews'));
    }

    public function pengumuman()
    {
        $setting = SchoolSetting::getSetting();
        return view('public.pengumuman', compact('setting'));
    }

    public function prestasi(Request $request)
    {
        $setting = SchoolSetting::getSetting();
        $query = Achievement::query();

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        if ($request->filled('tingkat')) {
            $query->where('tingkat', $request->tingkat);
        }

        if ($request->filled('tahun')) {
            $query->where('tahun', $request->tahun);
        }

        $achievements = $query->latest('tahun')->latest('tanggal_perolehan')->latest('id')->paginate(9)->withQueryString();
        $categories = Achievement::select('kategori')->distinct()->pluck('kategori');
        $years = Achievement::select('tahun')->distinct()->orderBy('tahun', 'desc')->pluck('tahun');

        return view('public.prestasi', compact('setting', 'achievements', 'categories', 'years'));
    }

    public function kalender()
    {
        $setting = SchoolSetting::getSetting();
        return view('public.kalender', compact('setting'));
    }

    public function ppdb()
    {
        $setting = SchoolSetting::getSetting();
        return view('public.ppdb', compact('setting'));
    }

    public function unduhan()
    {
        $setting = SchoolSetting::getSetting();
        return view('public.unduhan', compact('setting'));
    }

    public function kontak()
    {
        $setting = SchoolSetting::getSetting();
        return view('public.kontak', compact('setting'));
    }

    // Portal Cek Presensi Siswa untuk Orang Tua
    public function checkStudent(Request $request)
    {
        $setting = SchoolSetting::getSetting();
        $keyword = trim($request->input('keyword', ''));
        $student = null;
        $attendances = collect();
        $monthlyStats = ['hadir' => 0, 'sakit' => 0, 'izin' => 0, 'alpa' => 0];

        if ($keyword !== '') {
            $student = Student::with('schoolClass.waliKelas')
                ->where('nisn', $keyword)
                ->orWhere('nis', $keyword)
                ->first();

            if ($student) {
                $startOfMonth = Carbon::now()->startOfMonth()->toDateString();
                $endOfMonth = Carbon::now()->endOfMonth()->toDateString();

                $attendances = StudentAttendance::where('student_id', $student->id)
                    ->latest('tanggal')
                    ->take(30)
                    ->get();

                $monthAttendances = StudentAttendance::where('student_id', $student->id)
                    ->whereBetween('tanggal', [$startOfMonth, $endOfMonth])
                    ->get();

                foreach ($monthAttendances as $att) {
                    if (isset($monthlyStats[$att->status])) {
                        $monthlyStats[$att->status]++;
                    }
                }
            }
        }

        return view('public.check_student', compact('setting', 'keyword', 'student', 'attendances', 'monthlyStats'));
    }
}
