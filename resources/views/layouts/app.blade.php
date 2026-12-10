<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Portal') - SDN Kampung Bayur</title>

    <!-- Favicon / ikon situs -->
    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" type="image/png" href="/favicon-96x96.png" sizes="96x96">
    <link rel="icon" type="image/png" href="/favicon-192x192.png" sizes="192x192">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        navy: {
                            800: '#0f1f38',
                            900: '#0a192f',
                            950: '#050c18',
                        },
                        gold: {
                            400: '#fbbf24',
                            500: '#f59e0b',
                            600: '#d97706',
                        }
                    }
                }
            }
        }
    </script>
    
    <!-- FontAwesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }
        .scrollbar-thin::-webkit-scrollbar { width: 5px; height: 5px; }
        .scrollbar-thin::-webkit-scrollbar-thumb { background-color: #334155; border-radius: 9999px; }
        @media print {
            .no-print { display: none !important; }
            .print-only { display: block !important; }
            body { background: white !important; color: black !important; }
        }

        @keyframes float-gentle {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-4px) rotate(1deg); }
        }
        @keyframes pulse-glow {
            0%, 100% { filter: drop-shadow(0 0 8px rgba(245, 158, 11, 0.4)); }
            50% { filter: drop-shadow(0 0 16px rgba(245, 158, 11, 0.8)); }
        }
        .logo-hd-wrapper {
            position: relative;
            animation: float-gentle 4s ease-in-out infinite;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .logo-hd-wrapper .logo-img {
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
            animation: pulse-glow 3s ease-in-out infinite alternate;
        }
        .logo-hd-wrapper:hover .logo-img {
            transform: scale(1.1);
        }
    </style>
    @stack('styles')
</head>
<body class="text-slate-800 antialiased min-h-screen flex flex-col">

    <div class="flex-1 flex overflow-hidden">
        <!-- Sidebar Navigation -->
        <aside id="sidebar" class="no-print w-64 bg-navy-950 text-slate-200 flex flex-col transition-all duration-300 z-30 fixed inset-y-0 left-0 md:static md:translate-x-0 -translate-x-full shadow-2xl border-r border-white/5">
            <!-- Brand -->
            <div class="h-20 flex items-center gap-3 px-6 border-b border-white/10 bg-navy-900/60">
                <div class="logo-hd-wrapper shrink-0">
                    <img src="{{ asset('logo.png') }}" alt="Logo SDN Kampung Bayur" class="logo-img w-11 h-11 object-contain drop-shadow-md">
                </div>
                <div class="flex flex-col">
                    <span class="font-black text-sm tracking-tight text-white leading-tight">SDN KAMPUNG BAYUR</span>
                    <span class="text-[10px] text-amber-400 font-bold uppercase tracking-wider">
                        @if((auth()->user()->role ?? '') === 'guru')
                            Portal Guru {{ auth()->user()->managedClass->nama_kelas ?? '' }}
                        @else
                            Admin & Monitoring
                        @endif
                    </span>
                </div>
            </div>

            <!-- Navigation Links -->
            <div class="flex-1 overflow-y-auto px-4 py-5 space-y-1.5 scrollbar-thin">
                <div class="px-3 pb-1 text-[10px] font-black text-slate-500 uppercase tracking-widest">Utama</div>

                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition {{ request()->routeIs('dashboard') ? 'bg-amber-500 text-navy-950 shadow-md shadow-amber-500/20' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                    <i class="fa-solid fa-gauge-high w-4 text-center"></i>
                    <span>
                        @if((auth()->user()->role ?? '') === 'guru')
                            Dashboard {{ auth()->user()->managedClass->nama_kelas ?? 'Kelas' }}
                        @elseif((auth()->user()->role ?? '') === 'kepala_sekolah')
                            Dashboard Monitoring
                        @else
                            Dashboard Admin
                        @endif
                    </span>
                </a>

                {{-- HAK AKSES GURU & ADMIN: Presensi Siswa --}}
                @if(in_array(auth()->user()->role ?? '', ['admin', 'guru']))
                <div class="pt-3 px-3 pb-1 text-[10px] font-black text-slate-500 uppercase tracking-widest">Presensi Siswa</div>

                <a href="{{ route('attendance.student.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition {{ request()->routeIs('attendance.student.index') ? 'bg-amber-500 text-navy-950 shadow-md' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                    <i class="fa-solid fa-list-check w-4 text-center"></i>
                    <span>
                        @if((auth()->user()->role ?? '') === 'guru')
                            Input Absensi {{ auth()->user()->managedClass->nama_kelas ?? '' }}
                        @else
                            Input Absensi Siswa
                        @endif
                    </span>
                </a>

                <a href="{{ route('attendance.student.scanner') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition {{ request()->routeIs('attendance.student.scanner') ? 'bg-amber-500 text-navy-950 shadow-md' : 'text-amber-400 hover:bg-white/5' }}">
                    <i class="fa-solid fa-qrcode w-4 text-center"></i>
                    <span>Scan Kartu QR Siswa</span>
                </a>
                @endif

                {{-- DATA SISWA: Guru hanya melihat data kelasnya, Admin CRUD penuh --}}
                <div class="pt-3 px-3 pb-1 text-[10px] font-black text-slate-500 uppercase tracking-widest">Data Siswa</div>

                <a href="{{ route('students.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition {{ request()->routeIs('students.*') ? 'bg-amber-500 text-navy-950 shadow-md' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                    <i class="fa-solid fa-user-graduate w-4 text-center"></i>
                    <span>
                        @if((auth()->user()->role ?? '') === 'guru')
                            Siswa {{ auth()->user()->managedClass->nama_kelas ?? 'Kelas Saya' }}
                        @else
                            Data Siswa 1-6 (CRUD)
                        @endif
                    </span>
                </a>

                {{-- LAPORAN ABSENSI (Guru: Otomatis kelasnya; Admin: semua) --}}
                <div class="pt-3 px-3 pb-1 text-[10px] font-black text-slate-500 uppercase tracking-widest">Laporan & Rekapitulasi</div>

                <a href="{{ route('reports.student') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition {{ request()->routeIs('reports.student') ? 'bg-amber-500 text-navy-950 shadow-md' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                    <i class="fa-solid fa-file-invoice w-4 text-center"></i>
                    <span>
                        @if((auth()->user()->role ?? '') === 'guru')
                            Rekap Absensi {{ auth()->user()->managedClass->nama_kelas ?? '' }}
                        @else
                            Rekap Laporan Seluruh Kelas
                        @endif
                    </span>
                </a>

                {{-- HANYA ADMIN (CRUD PENUH MASTER DATA, AKUN GURU, KELAS, KONTEN) --}}
                @if((auth()->user()->role ?? '') === 'admin')
                <div class="pt-3 px-3 pb-1 text-[10px] font-black text-slate-500 uppercase tracking-widest">Kelola Master Admin</div>

                <a href="{{ route('teachers.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition {{ request()->routeIs('teachers.*') ? 'bg-amber-500 text-navy-950 shadow-md' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                    <i class="fa-solid fa-users-gear w-4 text-center text-amber-400"></i>
                    <span>Kelola Akun Guru & Hak Akses</span>
                </a>

                <a href="{{ route('classes.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition {{ request()->routeIs('classes.*') ? 'bg-amber-500 text-navy-950 shadow-md' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                    <i class="fa-solid fa-chalkboard w-4 text-center"></i>
                    <span>Kelola Kelas 1-6</span>
                </a>

                <a href="{{ route('students.printCardsBatch') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition {{ request()->routeIs('students.print*') ? 'bg-amber-500 text-navy-950 shadow-md' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                    <i class="fa-solid fa-id-card w-4 text-center"></i>
                    <span>Cetak Kartu QR Siswa</span>
                </a>

                <div class="pt-3 px-3 pb-1 text-[10px] font-black text-slate-500 uppercase tracking-widest">Konten Web Profil</div>

                <a href="{{ route('cms.news.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition {{ request()->routeIs('cms.news.*') ? 'bg-amber-500 text-navy-950 shadow-md' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                    <i class="fa-solid fa-newspaper w-4 text-center"></i>
                    <span>Kelola Berita</span>
                </a>

                <a href="{{ route('cms.achievements.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition {{ request()->routeIs('cms.achievements.*') ? 'bg-amber-500 text-navy-950 shadow-md' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                    <i class="fa-solid fa-trophy w-4 text-center text-amber-400"></i>
                    <span>Kelola Prestasi Siswa</span>
                </a>

                <a href="{{ route('cms.facilities.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition {{ request()->routeIs('cms.facilities.*') ? 'bg-amber-500 text-navy-950 shadow-md' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                    <i class="fa-solid fa-building-columns w-4 text-center"></i>
                    <span>Kelola Fasilitas</span>
                </a>

                <a href="{{ route('cms.galleries.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition {{ request()->routeIs('cms.galleries.*') ? 'bg-amber-500 text-navy-950 shadow-md' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                    <i class="fa-solid fa-photo-film w-4 text-center"></i>
                    <span>Kelola Galeri</span>
                </a>

                <a href="{{ route('settings.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition {{ request()->routeIs('settings.*') ? 'bg-amber-500 text-navy-950 shadow-md' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                    <i class="fa-solid fa-sliders w-4 text-center"></i>
                    <span>Pengaturan Jam Sekolah</span>
                </a>
                @endif

                <div class="pt-3 px-3 pb-1 text-[10px] font-black text-slate-500 uppercase tracking-widest">Tautan Luar</div>

                <a href="{{ route('home') }}" target="_blank" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold text-amber-300 hover:bg-white/5 hover:text-amber-200 transition">
                    <i class="fa-solid fa-arrow-up-right-from-square w-4 text-center"></i>
                    <span>Website Profil Sekolah</span>
                </a>
            </div>

            <!-- User Info in Sidebar Footer -->
            <div class="p-4 border-t border-white/10 bg-navy-900/40">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-amber-500/20 text-amber-400 border border-amber-500/30 flex items-center justify-center font-black text-xs">
                        {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 2)) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-xs font-bold text-white truncate">{{ auth()->user()->name ?? 'Pengguna' }}</p>
                        <p class="text-[10px] text-amber-400 capitalize truncate">
                            @if((auth()->user()->role ?? '') === 'guru')
                                Wali {{ auth()->user()->managedClass->nama_kelas ?? 'Kelas' }}
                            @else
                                {{ auth()->user()->role ?? 'Admin' }}
                            @endif
                        </p>
                    </div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" title="Keluar / Logout" class="text-slate-400 hover:text-rose-400 p-1.5 transition">
                            <i class="fa-solid fa-right-from-bracket"></i>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
            <!-- Top Navbar -->
            <header class="no-print h-20 bg-white border-b border-slate-200/80 px-4 md:px-8 flex items-center justify-between sticky top-0 z-20 shadow-xs">
                <div class="flex items-center gap-4">
                    <button id="sidebarToggle" class="md:hidden text-slate-600 hover:text-slate-900 p-2 rounded-xl hover:bg-slate-100 transition">
                        <i class="fa-solid fa-bars text-lg"></i>
                    </button>
                    <div>
                        <h1 class="text-lg sm:text-xl font-black text-slate-900">@yield('page-title', 'Dashboard')</h1>
                        <p class="text-xs text-slate-500 hidden sm:block">
                            @if(auth()->user()->isGuru())
                                Portal Khusus Wali {{ auth()->user()->managedClass->nama_kelas ?? 'Kelas' }} &bull; SDN Kampung Bayur
                            @else
                                Sistem Absensi Digital & RBAC SDN Kampung Bayur
                            @endif
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    @if(auth()->user()->isGuru())
                        <div class="px-3.5 py-1.5 bg-amber-50 border border-amber-300 rounded-xl text-xs font-bold text-amber-900 flex items-center gap-2">
                            <i class="fa-solid fa-shield-halved text-amber-600"></i>
                            <span>Wali {{ auth()->user()->managedClass->nama_kelas ?? 'Kelas' }}</span>
                        </div>
                    @else
                        <a href="{{ route('attendance.student.scanner') }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-amber-500 hover:bg-amber-600 text-navy-950 font-bold text-xs shadow-md transition">
                            <i class="fa-solid fa-qrcode"></i>
                            <span>Scan QR Gate</span>
                        </a>
                    @endif

                    <a href="{{ route('reports.student') }}" class="hidden sm:inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition">
                        <i class="fa-solid fa-file-invoice text-blue-600"></i>
                        <span>Rekap Absensi</span>
                    </a>

                    <a href="{{ route('home') }}" target="_blank" class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition flex items-center gap-1.5">
                        <i class="fa-solid fa-globe text-blue-600"></i>
                        <span class="hidden sm:inline">Web Profil</span>
                    </a>
                </div>
            </header>

            <!-- Scrollable Content Body -->
            <main class="flex-1 overflow-y-auto p-4 md:p-8">
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Mobile Sidebar Toggle Script -->
    <script>
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebar = document.getElementById('sidebar');
        if (sidebarToggle && sidebar) {
            sidebarToggle.addEventListener('click', () => {
                sidebar.classList.toggle('-translate-x-full');
            });
        }
    </script>
    @stack('scripts')
</body>
</html>
