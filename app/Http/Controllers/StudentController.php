<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use App\Models\SchoolSetting;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $search = $request->input('search');

        // Jika Guru Login: Kunci hanya kelasnya sendiri. Upaya mengganti class_id diabaikan/dicegah.
        if ($user->isGuru()) {
            $managedClass = $user->managedClass;
            if (!$managedClass) {
                abort(403, 'Akses Ditolak: Anda belum ditentukan sebagai wali kelas.');
            }
            $classId = $managedClass->id;
            $classes = SchoolClass::where('id', $managedClass->id)->get();
        } else {
            $classId = $request->input('class_id');
            $classes = SchoolClass::orderBy('tingkat')->orderBy('nama_kelas')->get();
        }

        $query = Student::with('schoolClass');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%{$search}%")
                  ->orWhere('nisn', 'like', "%{$search}%")
                  ->orWhere('nis', 'like', "%{$search}%");
            });
        }

        if ($classId) {
            $query->where('class_id', $classId);
        }

        $students = $query->orderBy('class_id')->orderBy('nama_lengkap')->paginate(15)->withQueryString();

        return view('students.index', compact('students', 'classes', 'search', 'classId'));
    }

    public function create()
    {
        $classes = SchoolClass::orderBy('tingkat')->orderBy('nama_kelas')->get();
        return view('students.create', compact('classes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:150',
            'nisn' => 'required|string|max:20|unique:students,nisn',
            'nis' => 'nullable|string|max:20|unique:students,nis',
            'class_id' => 'required|exists:school_classes,id',
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir' => 'nullable|string|max:100',
            'tanggal_lahir' => 'nullable|date',
            'nama_ortu' => 'nullable|string|max:150',
            'no_hp_ortu' => 'nullable|string|max:25',
            'alamat' => 'nullable|string',
        ]);

        $validated['qr_code_token'] = 'QR-' . strtoupper(Str::random(10)) . '-' . time();
        $validated['status_aktif'] = true;

        Student::create($validated);

        return redirect()->route('students.index')->with('success', 'Data siswa baru berhasil ditambahkan!');
    }

    public function edit(Student $student)
    {
        $classes = SchoolClass::orderBy('tingkat')->orderBy('nama_kelas')->get();
        return view('students.edit', compact('student', 'classes'));
    }

    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:150',
            'nisn' => 'required|string|max:20|unique:students,nisn,' . $student->id,
            'nis' => 'nullable|string|max:20|unique:students,nis,' . $student->id,
            'class_id' => 'required|exists:school_classes,id',
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir' => 'nullable|string|max:100',
            'tanggal_lahir' => 'nullable|date',
            'nama_ortu' => 'nullable|string|max:150',
            'no_hp_ortu' => 'nullable|string|max:25',
            'alamat' => 'nullable|string',
            'status_aktif' => 'required|boolean',
        ]);

        $student->update($validated);

        return redirect()->route('students.index')->with('success', 'Data siswa berhasil diperbarui!');
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('students.index')->with('success', 'Data siswa berhasil dihapus.');
    }

    // Cetak Kartu Pelajar + QR Code
    public function printCard(Request $request, $id = null)
    {
        $setting = SchoolSetting::getSetting();

        if ($id) {
            $students = Student::with('schoolClass')->where('id', $id)->get();
        } else {
            $classId = $request->input('class_id');
            $query = Student::with('schoolClass')->where('status_aktif', true);
            if ($classId) {
                $query->where('class_id', $classId);
            }
            $students = $query->orderBy('class_id')->orderBy('nama_lengkap')->get();
        }

        return view('students.cards', compact('students', 'setting'));
    }
}
