<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        // Verifikasi Human (Anti-bot / Anti-retas)
        if (!$request->boolean('human_verified')) {
            return back()->withErrors([
                'email' => 'Verifikasi keamanan wajib diselesaikan (Verifying you are human).'
            ])->onlyInput('email');
        }

        $input = trim($credentials['email']);
        $password = $credentials['password'];
        $remember = $request->boolean('remember');

        // Cari user berdasarkan Email, Username, NIP, atau Nama Lengkap
        $user = User::where(function ($query) use ($input) {
            $query->where('email', $input)
                  ->orWhere('username', $input)
                  ->orWhere('nip', $input)
                  ->orWhere('name', 'like', $input);
        })->first();

        if ($user && Hash::check($password, $user->password)) {
            if (!$user->status_aktif) {
                return back()->withErrors(['email' => 'Akun Anda dinonaktifkan oleh Administrator SDN Kampung Bayur.'])->onlyInput('email');
            }

            // Generate 6 Digit 2FA Security Token
            $otp = (string) mt_rand(100000, 999999);
            session([
                '2fa:user_id'    => $user->id,
                '2fa:remember'   => $remember,
                '2fa:code'       => $otp,
                '2fa:expires_at' => now()->addMinutes(5)->timestamp,
            ]);

            return redirect()->route('login.2fa')->with('info', 'Autentikasi 2FA aktif. Silakan masukkan kode verifikasi 6-digit.');
        }

        return back()->withErrors([
            'email' => 'Email / Username / NIP atau kata sandi tidak cocok.',
        ])->onlyInput('email');
    }

    public function show2FaForm()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        $userId = session('2fa:user_id');
        if (!$userId) {
            return redirect()->route('login')->withErrors(['email' => 'Sesi autentikasi telah berakhir. Silakan login kembali.']);
        }

        $user = User::find($userId);
        if (!$user) {
            return redirect()->route('login');
        }

        $code = session('2fa:code');
        $expiresAt = session('2fa:expires_at');

        return view('auth.2fa', compact('user', 'code', 'expiresAt'));
    }

    public function verify2Fa(Request $request)
    {
        $userId = session('2fa:user_id');
        $storedCode = session('2fa:code');
        $expiresAt = session('2fa:expires_at');

        if (!$userId || !$storedCode) {
            return redirect()->route('login')->withErrors(['email' => 'Sesi autentikasi telah habis. Silakan login kembali.']);
        }

        if (now()->timestamp > $expiresAt) {
            return back()->withErrors(['code' => 'Kode 2FA telah kadaluarsa. Silakan klik tombol "Kirim Ulang Kode".']);
        }

        $request->validate([
            'code' => ['required', 'string'],
        ]);

        $inputCode = preg_replace('/\s+/', '', trim($request->input('code')));

        if ($inputCode !== $storedCode) {
            return back()->withErrors(['code' => 'Kode verifikasi 2FA salah. Periksa kembali kode Anda.']);
        }

        $user = User::find($userId);
        if (!$user || !$user->status_aktif) {
            return redirect()->route('login')->withErrors(['email' => 'Akun tidak valid atau telah dinonaktifkan.']);
        }

        $remember = session('2fa:remember', false);

        // Hapus session 2FA setelah berhasil
        session()->forget(['2fa:user_id', '2fa:remember', '2fa:code', '2fa:expires_at']);

        Auth::login($user, $remember);
        $request->session()->regenerate();

        // Redirect otomatis sesuai hak akses dan peran
        if ($user->isGuru()) {
            $managedClass = $user->managedClass;
            $className = $managedClass ? $managedClass->nama_kelas : 'Guru';
            return redirect()->intended(route('dashboard'))->with('success', 'Autentikasi 2FA Berhasil! Selamat datang, ' . $user->name . ' (Wali ' . $className . ')');
        }

        return redirect()->intended(route('dashboard'))->with('success', 'Autentikasi 2FA Berhasil! Selamat datang kembali, ' . $user->name);
    }

    public function resend2Fa(Request $request)
    {
        $userId = session('2fa:user_id');
        if (!$userId) {
            return redirect()->route('login');
        }

        $otp = (string) mt_rand(100000, 999999);
        session([
            '2fa:code'       => $otp,
            '2fa:expires_at' => now()->addMinutes(5)->timestamp,
        ]);

        return back()->with('success', 'Kode verifikasi 2FA baru telah digenerate.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        session()->forget(['2fa:user_id', '2fa:remember', '2fa:code', '2fa:expires_at']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('info', 'Anda telah berhasil keluar dari sistem.');
    }
}
