<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Http\Request;

class SchoolClassController extends Controller
{
    public function index()
    {
        $classes = SchoolClass::with('waliKelas')
            ->withCount('students')
            ->orderBy('tingkat')
            ->orderBy('nama_kelas')
            ->get();

        $teachers = User::whereIn('role', ['guru', 'kepala_sekolah'])->orderBy('name')->get();

        return view('classes.index', compact('classes', 'teachers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kelas' => 'required|string|max:50',
            'tingkat' => 'required|integer|min:1|max:6',
            'wali_kelas_id' => 'nullable|exists:users,id',
        ]);

        SchoolClass::create($validated);

        return redirect()->route('classes.index')->with('success', 'Data kelas baru berhasil ditambahkan!');
    }

    public function update(Request $request, SchoolClass $class)
    {
        $validated = $request->validate([
            'nama_kelas' => 'required|string|max:50',
            'tingkat' => 'required|integer|min:1|max:6',
            'wali_kelas_id' => 'nullable|exists:users,id',
        ]);

        $class->update($validated);

        return redirect()->route('classes.index')->with('success', 'Data kelas berhasil diperbarui!');
    }

    public function destroy(SchoolClass $class)
    {
        if ($class->students()->count() > 0) {
            return back()->with('error', 'Tidak dapat menghapus kelas yang masih memiliki data siswa.');
        }

        $class->delete();
        return redirect()->route('classes.index')->with('success', 'Data kelas berhasil dihapus.');
    }
}
