<?php

namespace App\Http\Middleware;

use App\Models\SchoolClass;
use App\Models\Student;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ClassAccessMiddleware
{
    /**
     * Handle an incoming request for Class-Based Access Control (CBAC).
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        if (!$user) {
            return redirect()->route('login');
        }

        // Admin dan Kepala Sekolah memiliki akses penuh ke seluruh kelas
        if ($user->isAdmin() || $user->isKepsek()) {
            return $next($request);
        }

        // Jika Guru: lakukan validasi ketat terhadap class_id
        if ($user->isGuru()) {
            $managedClass = $user->managedClass;

            if (!$managedClass) {
                abort(403, 'Akses Ditolak: Akun Guru Anda belum ditentukan sebagai wali kelas oleh Administrator.');
            }

            $managedClassId = (int) $managedClass->id;

            // 1. Cek parameter query atau body 'class_id'
            if ($request->has('class_id')) {
                $requestedClassId = (int) $request->input('class_id');
                if ($requestedClassId !== $managedClassId) {
                    abort(403, 'Akses Ditolak: Anda hanya diizinkan mengakses data ' . $managedClass->nama_kelas . '. Upaya mengakses kelas lain diblokir sistem keamanan.');
                }
            }

            // 2. Cek parameter route 'class' atau 'schoolClass' atau 'class_id'
            $routeClass = $request->route('class') ?? $request->route('schoolClass') ?? $request->route('class_id');
            if ($routeClass) {
                $routeClassId = is_object($routeClass) ? (int)$routeClass->id : (int)$routeClass;
                if ($routeClassId !== $managedClassId) {
                    abort(403, 'Akses Ditolak: Anda tidak memiliki wewenang mengelola rombel kelas ini.');
                }
            }

            // 3. Cek parameter route 'student' (apakah siswa tersebut benar anggota kelas guru ini)
            $routeStudent = $request->route('student');
            if ($routeStudent) {
                $studentModel = is_object($routeStudent) ? $routeStudent : Student::find($routeStudent);
                if ($studentModel && (int)$studentModel->class_id !== $managedClassId) {
                    abort(403, 'Akses Ditolak: Siswa ini bukan merupakan anggota dari ' . $managedClass->nama_kelas . '.');
                }
            }
        }

        return $next($request);
    }
}
