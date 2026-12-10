<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Autentikasi 2FA - Sistem Portal Guru SDN Kampung Bayur</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
            
            <!-- Shield & Header -->
            <div class="text-center mb-6">
                <div class="relative inline-flex items-center justify-center mb-3">
                    <div class="absolute -inset-2 bg-gradient-to-r from-amber-500/40 to-emerald-500/40 rounded-full blur-lg animate-pulse"></div>
                    <div class="relative w-16 h-16 rounded-2xl bg-gradient-to-tr from-amber-500 to-emerald-500 text-slate-950 flex items-center justify-center text-3xl shadow-xl">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>
                </div>
                <h2 class="text-2xl font-black text-white tracking-tight">Verifikasi 2FA</h2>
                <p class="text-xs text-amber-400 font-bold uppercase tracking-wider mt-1">Autentikasi Dua Faktor SDN Kampung Bayur</p>
                <p class="text-xs text-slate-400 mt-1">Perlindungan ganda untuk akun Guru & Administrator</p>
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
                    <span>Verifikasi 2FA Gagal</span>
                </div>
                <ul class="list-disc list-inside space-y-0.5 text-slate-400">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <!-- User Info Badge -->
            <div class="mb-5 p-3 rounded-2xl bg-slate-900/80 border border-slate-700/80 flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-amber-500/20 text-amber-400 flex items-center justify-center font-bold text-sm">
                        <i class="fa-solid fa-user-check"></i>
                    </div>
                    <div>
                        <div class="text-xs font-bold text-white">{{ $user->name }}</div>
                        <div class="text-[10px] text-slate-400 uppercase font-semibold">
                            {{ $user->role === 'guru' ? 'Guru SDN Kampung Bayur' : 'Administrator' }}
                        </div>
                    </div>
                </div>
                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                    Aktif
                </span>
            </div>

            <!-- Display OTP Security Token Box -->
            <div class="mb-6 p-4 rounded-2xl bg-gradient-to-br from-amber-500/10 via-slate-900/90 to-blue-500/10 border border-amber-500/30 text-center">
                <span class="text-[11px] font-bold uppercase tracking-wider text-amber-400 flex items-center justify-center gap-1.5 mb-1.5">
                    <i class="fa-solid fa-key"></i> KODE VERIFIKASI 2FA ANDA:
                </span>
                
                <div class="inline-flex items-center justify-center gap-2 my-2 bg-slate-950 px-5 py-2.5 rounded-xl border border-slate-800 shadow-inner">
                    <span id="displayedOtp" class="font-mono text-2xl font-black text-amber-300 tracking-[0.3em]">{{ $code }}</span>
                    <button type="button" onclick="copyOtp('{{ $code }}')" title="Salin Kode" class="text-slate-400 hover:text-amber-400 transition ml-2">
                        <i class="fa-regular fa-copy text-sm"></i>
                    </button>
                </div>

                <div class="flex items-center justify-center gap-2 text-[11px] text-slate-400 mt-1">
                    <i class="fa-regular fa-clock text-amber-400"></i>
                    <span>Masa berlaku kode: <strong id="countdownText" class="text-amber-400 font-mono">05:00</strong> menit</span>
                </div>
            </div>

            <!-- Form Verify 2FA -->
            <form action="{{ route('login.2fa.verify') }}" method="POST" class="space-y-4">
                @csrf
                
                <div>
                    <label class="block text-xs font-bold text-slate-300 mb-1.5 uppercase tracking-wider text-center">
                        Masukkan 6-Digit Kode Verifikasi
                    </label>
                    <div class="relative">
                        <input type="text" name="code" id="codeInput" maxlength="6" autofocus required autocomplete="one-time-code"
                            class="w-full text-center py-3.5 bg-slate-900 border border-slate-700 rounded-xl text-white placeholder-slate-600 font-mono text-xl tracking-[0.4em] font-black focus:outline-none focus:border-amber-500 focus:ring-2 focus:ring-amber-500/30 transition"
                            placeholder="000000">
                    </div>
                </div>

                <button type="submit" class="w-full py-3.5 px-4 bg-gradient-to-r from-emerald-500 to-emerald-600 hover:from-emerald-600 hover:to-emerald-700 text-white font-black rounded-xl shadow-lg shadow-emerald-500/20 transition duration-150 flex items-center justify-center gap-2 active:scale-95">
                    <i class="fa-solid fa-lock-open"></i>
                    <span>Verifikasi & Masuk ke Sistem</span>
                </button>
            </form>

            <!-- Resend & Cancel Controls -->
            <div class="mt-5 pt-4 border-t border-slate-700/60 flex items-center justify-between text-xs">
                <form action="{{ route('login.2fa.resend') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-amber-400 hover:text-amber-300 font-semibold flex items-center gap-1 transition">
                        <i class="fa-solid fa-rotate-right"></i> Kirim Ulang Kode
                    </button>
                </form>

                <a href="{{ route('logout') }}" class="text-slate-400 hover:text-rose-400 font-semibold flex items-center gap-1 transition">
                    <i class="fa-solid fa-xmark"></i> Batal Login
                </a>
            </div>

        </div>
    </div>

    <script>
        function copyOtp(code) {
            navigator.clipboard.writeText(code).then(() => {
                Swal.fire({
                    toast: true,
                    position: 'top',
                    icon: 'success',
                    title: 'Kode 2FA berhasil disalin: ' + code,
                    showConfirmButton: false,
                    timer: 1800
                });
                document.getElementById('codeInput').value = code;
                document.getElementById('codeInput').focus();
            }).catch(err => {
                document.getElementById('codeInput').value = code;
            });
        }

        // Countdown timer for 5 minutes
        const expiresTimestamp = {{ $expiresAt ?? (time() + 300) }};
        function updateTimer() {
            const now = Math.floor(Date.now() / 1000);
            const remaining = expiresTimestamp - now;
            const el = document.getElementById('countdownText');

            if (remaining <= 0) {
                if (el) el.textContent = 'Kadaluarsa';
                return;
            }

            const m = Math.floor(remaining / 60);
            const s = remaining % 60;
            if (el) {
                el.textContent = `${String(m).padStart(2, '0')}:${String(s).padStart(2, '0')}`;
            }
        }
        setInterval(updateTimer, 1000);
        updateTimer();
    </script>
</body>
</html>
