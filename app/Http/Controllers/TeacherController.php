<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;

class TeacherController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $role = $request->input('role');

        $query = User::with(['managedClass', 'teacherProfile']);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%")
                  ->orWhere('nip', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($role) {
            $query->where('role', $role);
        }

        $teachers = $query->orderBy('role')->orderBy('name')->paginate(15)->withQueryString();
        $classes = SchoolClass::orderBy('tingkat')->orderBy('nama_kelas')->get();

        return view('teachers.index', compact('teachers', 'classes', 'search', 'role'));
    }

    public function create()
    {
        $classes = SchoolClass::orderBy('tingkat')->orderBy('nama_kelas')->get();
        return view('teachers.create', compact('classes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'username' => 'nullable|string|max:60|unique:users,username',
            'nip' => 'nullable|string|max:50|unique:users,nip',
            'nuptk' => 'nullable|string|max:50',
            'email' => 'nullable|string|max:100|unique:users,email',
            'role' => 'required|in:admin,guru,kepala_sekolah',
            'pangkat_gol' => 'nullable|string|max:100',
            'jabatan' => 'nullable|string|max:100',
            'status_kepegawaian' => 'nullable|string|max:50',
            'class_id' => 'nullable|exists:school_classes,id',
            'no_hp' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
            'password' => 'required|string|min:6',
            'foto' => 'nullable|max:3072',
        ]);

        // Validasi ekstensi foto secara aman tanpa tergantung ekstensi PHP fileinfo
        if ($request->hasFile('foto')) {
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
            $ext = strtolower($request->file('foto')->getClientOriginalExtension());
            if (!in_array($ext, $allowedExtensions)) {
                return back()->withErrors(['foto' => 'Format file foto harus berupa JPG, JPEG, PNG, atau WEBP.'])->withInput();
            }
        }

        // Generate username / email jika kosong
        if (empty($validated['username'])) {
            $baseUser = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', explode(' ', $validated['name'])[0]));
            $validated['username'] = $baseUser . rand(10, 99);
        }

        if (empty($validated['email'])) {
            $validated['email'] = $validated['username'] . '@sdnkampungbayur.sch.id';
        }

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $destination = public_path('uploads/teachers');
            if (!File::isDirectory($destination)) {
                File::makeDirectory($destination, 0755, true, true);
            }
            $file->move($destination, $filename);
            $fotoPath = 'uploads/teachers/' . $filename;
        }

        // 1. Buat User
        $user = User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'nip' => $validated['nip'] ?? null,
            'jabatan' => $validated['jabatan'] ?? null,
            'no_hp' => $validated['no_hp'] ?? null,
            'alamat' => $validated['alamat'] ?? null,
            'foto' => $fotoPath,
            'status_aktif' => true,
        ]);

        // 2. Buat Teacher Profile
        Teacher::create([
            'user_id' => $user->id,
            'nama_lengkap' => $validated['name'],
            'nip' => $validated['nip'] ?? null,
            'nuptk' => $validated['nuptk'] ?? null,
            'pangkat_gol' => $validated['pangkat_gol'] ?? null,
            'jabatan' => $validated['jabatan'] ?? null,
            'status_kepegawaian' => $validated['status_kepegawaian'] ?? null,
            'no_hp' => $validated['no_hp'] ?? null,
            'alamat' => $validated['alamat'] ?? null,
            'foto' => $fotoPath,
        ]);

        // 3. Set Wali Kelas jika dipilih
        if (!empty($validated['class_id'])) {
            // Lepas wali kelas lama jika ada
            SchoolClass::where('wali_kelas_id', $user->id)->update(['wali_kelas_id' => null]);
            SchoolClass::where('id', $validated['class_id'])->update(['wali_kelas_id' => $user->id]);
        }

        return redirect()->route('teachers.index')->with('success', 'Akun dan profil guru baru berhasil dibuat!');
    }

    public function edit(User $teacher)
    {
        $teacher->load(['managedClass', 'teacherProfile']);
        $classes = SchoolClass::orderBy('tingkat')->orderBy('nama_kelas')->get();
        return view('teachers.edit', compact('teacher', 'classes'));
    }

    public function update(Request $request, User $teacher)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'username' => 'nullable|string|max:60|unique:users,username,' . $teacher->id,
            'nip' => 'nullable|string|max:50|unique:users,nip,' . $teacher->id,
            'nuptk' => 'nullable|string|max:50',
            'email' => 'nullable|string|max:100|unique:users,email,' . $teacher->id,
            'role' => 'required|in:admin,guru,kepala_sekolah',
            'pangkat_gol' => 'nullable|string|max:100',
            'jabatan' => 'nullable|string|max:100',
            'status_kepegawaian' => 'nullable|string|max:50',
            'class_id' => 'nullable|exists:school_classes,id',
            'no_hp' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
            'password' => 'nullable|string|min:6',
            'status_aktif' => 'required|boolean',
            'foto' => 'nullable|max:3072',
        ]);

        // Validasi ekstensi foto secara aman tanpa tergantung ekstensi PHP fileinfo
        if ($request->hasFile('foto')) {
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
            $ext = strtolower($request->file('foto')->getClientOriginalExtension());
            if (!in_array($ext, $allowedExtensions)) {
                return back()->withErrors(['foto' => 'Format file foto harus berupa JPG, JPEG, PNG, atau WEBP.'])->withInput();
            }
        }

        $userData = [
            'name' => $validated['name'],
            'username' => $validated['username'] ?? $teacher->username,
            'role' => $validated['role'],
            'nip' => $validated['nip'] ?? $teacher->nip,
            'jabatan' => $validated['jabatan'] ?? $teacher->jabatan,
            'no_hp' => $validated['no_hp'] ?? $teacher->no_hp,
            'alamat' => $validated['alamat'] ?? $teacher->alamat,
            'status_aktif' => $validated['status_aktif'],
        ];

        if (!empty($validated['email'])) {
            $userData['email'] = $validated['email'];
        }

        if (!empty($validated['password'])) {
            $userData['password'] = Hash::make($validated['password']);
        }

        if ($request->hasFile('foto')) {
            if ($teacher->foto && !str_starts_with($teacher->foto, 'http') && File::exists(public_path($teacher->foto))) {
                File::delete(public_path($teacher->foto));
            }

            $file = $request->file('foto');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $destination = public_path('uploads/teachers');
            if (!File::isDirectory($destination)) {
                File::makeDirectory($destination, 0755, true, true);
            }
            $file->move($destination, $filename);
            $userData['foto'] = 'uploads/teachers/' . $filename;
        }

        $teacher->update($userData);

        // Update / create Teacher profile
        Teacher::updateOrCreate(
            ['user_id' => $teacher->id],
            [
                'nama_lengkap' => $validated['name'],
                'nip' => $validated['nip'] ?? $teacher->nip,
                'nuptk' => $validated['nuptk'] ?? null,
                'pangkat_gol' => $validated['pangkat_gol'] ?? null,
                'jabatan' => $validated['jabatan'] ?? null,
                'status_kepegawaian' => $validated['status_kepegawaian'] ?? null,
                'no_hp' => $validated['no_hp'] ?? $teacher->no_hp,
                'alamat' => $validated['alamat'] ?? $teacher->alamat,
                'foto' => $userData['foto'] ?? $teacher->foto,
            ]
        );

        // Update Pembagian Kelas (Class-Based Access Control)
        SchoolClass::where('wali_kelas_id', $teacher->id)->update(['wali_kelas_id' => null]);
        if (!empty($validated['class_id'])) {
            SchoolClass::where('id', $validated['class_id'])->update(['wali_kelas_id' => $teacher->id]);
        }

        return redirect()->route('teachers.index')->with('success', 'Data guru dan pembagian hak akses kelas berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $teacher = User::find($id);

        if (!$teacher) {
            return redirect()->route('teachers.index')->with('error', 'Data akun tidak ditemukan.');
        }

        if ($teacher->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        // Lepas relasi wali kelas
        SchoolClass::where('wali_kelas_id', $teacher->id)->update(['wali_kelas_id' => null]);

        // Hapus profil teacher jika ada
        Teacher::where('user_id', $teacher->id)->delete();

        if ($teacher->foto && !str_starts_with($teacher->foto, 'http') && File::exists(public_path($teacher->foto))) {
            File::delete(public_path($teacher->foto));
        }

        $teacher->delete();
        return redirect()->route('teachers.index')->with('success', 'Akun guru berhasil dihapus.');
    }
}
