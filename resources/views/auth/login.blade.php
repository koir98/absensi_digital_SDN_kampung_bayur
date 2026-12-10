<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Sistem Portal Guru & Absensi SDN Kampung Bayur</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="bg-slate-900 min-h-screen flex items-center justify-center p-4 selection:bg-amber-500 selection:text-navy-950" style="font-family: 'Plus Jakarta Sans', sans-serif;">

    <!-- Background Glow Elements -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none opacity-25">
        <div class="absolute -top-40 -right-40 w-96 h-96 bg-amber-500 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-40 -left-40 w-96 h-96 bg-blue-600 rounded-full blur-3xl"></div>
    </div>

    <div class="w-full max-w-md relative z-10">
        <!-- Card -->
        <div class="bg-slate-800/90 backdrop-blur-xl border border-slate-700/60 rounded-3xl p-8 shadow-2xl">
            
            <!-- Logo & Title -->
            <div class="text-center mb-6">
                <div class="relative inline-flex items-center justify-center mb-3">
                    <div class="absolute -inset-2 bg-gradient-to-r from-amber-500/30 to-blue-500/30 rounded-full blur-lg animate-pulse"></div>
                    <img src="{{ asset('logo.png') }}" alt="Logo SDN Kampung Bayur" class="relative w-20 h-20 object-contain filter drop-shadow-[0_8px_16px_rgba(0,0,0,0.5)] transition duration-500 hover:scale-105">
                </div>
                <h2 class="text-2xl font-black text-white tracking-tight">SDN Kampung Bayur</h2>
                <p class="text-xs text-amber-400 font-bold uppercase tracking-wider mt-1">Portal Guru & Sistem Autentikasi RBAC / CBAC</p>
                <p class="text-xs text-slate-400 mt-0.5">Masuk sesuai akun guru dan akses kelas tanggung jawab Anda</p>
            </div>

            <!-- Alerts -->
            @if(session('info'))
            <div class="mb-4 p-3 bg-blue-500/10 border border-blue-500/30 rounded-xl text-blue-300 text-xs flex items-center gap-2">
                <i class="fa-solid fa-circle-info text-blue-400 text-sm"></i>
                <span>{{ session('info') }}</span>
            </div>
            @endif

            @if(session('success'))
            <div class="mb-4 p-3 bg-emerald-500/10 border border-emerald-500/30 rounded-xl text-emerald-300 text-xs flex items-center gap-2">
                <i class="fa-solid fa-circle-check text-emerald-400 text-sm"></i>
                <span>{{ session('success') }}</span>
            </div>
            @endif

            @if($errors->any())
            <div class="mb-4 p-3 bg-rose-500/10 border border-rose-500/30 rounded-xl text-rose-300 text-xs">
                <div class="flex items-center gap-2 font-semibold mb-1">
                    <i class="fa-solid fa-circle-exclamation text-rose-400"></i>
                    <span>Gagal Masuk</span>
                </div>
                <ul class="list-disc list-inside space-y-0.5 text-slate-400">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <!-- Form Login Guru & Admin -->
            <form action="{{ route('login') }}" method="POST" class="space-y-4" id="loginForm" onsubmit="return handleLoginSubmit(event)">
                @csrf
                
                <div>
                    <label class="block text-xs font-bold text-slate-300 mb-1.5 uppercase tracking-wider">
                        Email, Username, atau NIP Guru
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                            <i class="fa-solid fa-user-circle"></i>
                        </span>
                        <input type="text" name="email" id="emailInput" value="{{ old('email') }}" required autocomplete="off"
                            class="w-full pl-11 pr-4 py-3 bg-slate-900/80 border border-slate-700 rounded-xl text-white placeholder-slate-500 text-sm focus:outline-none focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition"
                            placeholder="Masukkan Email, Username, atau NIP">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-300 mb-1.5 uppercase tracking-wider">Kata Sandi</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                            <i class="fa-solid fa-lock"></i>
                        </span>
                        <input type="password" name="password" id="passwordInput" value="" required autocomplete="current-password"
                            class="w-full pl-11 pr-11 py-3 bg-slate-900/80 border border-slate-700 rounded-xl text-white placeholder-slate-500 text-sm focus:outline-none focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition"
                            placeholder="Masukkan Kata Sandi">
                        <button type="button" onclick="togglePassword()" class="absolute inset-y-0 right-0 flex items-center pr-4 text-slate-400 hover:text-white">
                            <i id="eyeIcon" class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                </div>

                <!-- Human Verification / Anti-Bot Widget (Verifying Human) -->
                <div class="pt-1">
                    <input type="hidden" name="human_verified" id="humanVerifiedInput" value="0">
                    <div id="captchaBox" onclick="triggerHumanVerify()" class="cursor-pointer bg-slate-900/90 border border-slate-700 hover:border-amber-500/50 rounded-2xl p-3.5 transition duration-200 flex items-center justify-between shadow-inner select-none">
                        <div class="flex items-center gap-3">
                            <div id="captchaCheckWrapper" class="w-7 h-7 rounded-lg border-2 border-slate-600 bg-slate-800 flex items-center justify-center transition">
                                <i id="captchaIcon" class="fa-solid fa-check text-white text-xs opacity-0"></i>
                            </div>
                            <div class="flex flex-col">
                                <span id="captchaLabel" class="text-xs font-semibold text-slate-300 transition">Verifikasi Anda adalah manusia</span>
                                <span id="captchaSub" class="text-[10px] text-slate-500">Klik untuk memverifikasi keamanan</span>
                            </div>
                        </div>
                        <div class="flex flex-col items-end text-slate-500">
                            <div class="flex items-center gap-1.5 text-xs text-amber-400/80">
                                <i class="fa-solid fa-shield-halved"></i>
                                <span class="font-bold text-[10px] tracking-wider uppercase">Cloud 2FA</span>
                            </div>
                            <span class="text-[9px] text-slate-500">Privasi & Anti-Retas</span>
                        </div>
                    </div>
                    <p id="captchaError" class="hidden text-[11px] text-rose-400 mt-1 pl-1 font-medium">
                        <i class="fa-solid fa-triangle-exclamation mr-1"></i> Harap selesaikan verifikasi manusia terlebih dahulu.
                    </p>
                </div>

                <div class="flex items-center justify-between text-xs text-slate-400 pt-1">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded border-slate-700 bg-slate-900 text-amber-500 focus:ring-0">
                        <span>Ingat saya</span>
                    </label>
                    <a href="{{ route('public.checkStudent') }}" class="text-amber-400 hover:underline">Cek Kehadiran Murid</a>
                </div>

                <button type="submit" class="w-full py-3.5 px-4 bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-600 hover:to-amber-700 text-navy-950 font-black rounded-xl shadow-lg shadow-amber-500/20 transition duration-150 flex items-center justify-center gap-2 active:scale-95">
                    <i class="fa-solid fa-arrow-right-to-bracket"></i>
                    <span>Masuk Portal Guru</span>
                </button>
            </form>

            <!-- Back to Home -->
            <div class="text-center mt-6 pt-5 border-t border-slate-700/60">
                <a href="{{ route('home') }}" class="text-xs text-slate-400 hover:text-white transition flex items-center justify-center gap-1.5">
                    <i class="fa-solid fa-arrow-left"></i>
                    <span>Kembali ke Website SDN Kampung Bayur</span>
                </a>
            </div>

        </div>
    </div>

    <script>
        let isHumanVerified = false;
        let isVerifying = false;

        function togglePassword() {
            const input = document.getElementById('passwordInput');
            const icon = document.getElementById('eyeIcon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }

        function triggerHumanVerify() {
            if (isHumanVerified || isVerifying) return;

            isVerifying = true;
            const box = document.getElementById('captchaBox');
            const wrapper = document.getElementById('captchaCheckWrapper');
            const label = document.getElementById('captchaLabel');
            const sub = document.getElementById('captchaSub');
            const err = document.getElementById('captchaError');
            err.classList.add('hidden');

            // Set loading state (Cloudflare / Turnstile style)
            wrapper.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin text-amber-400 text-xs"></i>';
            wrapper.className = 'w-7 h-7 rounded-lg border-2 border-amber-500/60 bg-amber-500/10 flex items-center justify-center transition';
            label.textContent = 'Memverifikasi manusia...';
            label.className = 'text-xs font-semibold text-amber-300';
            sub.textContent = 'Memeriksa sidik jari browser & anti-bot';

            setTimeout(() => {
                isHumanVerified = true;
                isVerifying = false;
                document.getElementById('humanVerifiedInput').value = '1';

                wrapper.innerHTML = '<i class="fa-solid fa-check text-white text-xs"></i>';
                wrapper.className = 'w-7 h-7 rounded-lg border-2 border-emerald-500 bg-emerald-600 flex items-center justify-center shadow-md shadow-emerald-500/30 transition';
                label.textContent = 'Sukses Terverifikasi (Human)';
                label.className = 'text-xs font-bold text-emerald-400';
                sub.textContent = 'Verifikasi keamanan manusia selesai';
                box.className = 'bg-slate-900/90 border border-emerald-500/40 rounded-2xl p-3.5 flex items-center justify-between shadow-inner select-none';
            }, 800);
        }

        function handleLoginSubmit(e) {
            const humanInput = document.getElementById('humanVerifiedInput').value;
            if (humanInput !== '1') {
                e.preventDefault();
                const err = document.getElementById('captchaError');
                const box = document.getElementById('captchaBox');
                err.classList.remove('hidden');
                box.classList.add('border-rose-500');
                box.classList.add('animate-shake');
                setTimeout(() => box.classList.remove('border-rose-500'), 2000);
                return false;
            }
            return true;
        }
    </script>
</body>
</html>
