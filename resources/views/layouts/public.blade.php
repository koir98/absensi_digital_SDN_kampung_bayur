<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Website Resmi SDN Kampung Bayur') - Smart School & Sistem Absensi Digital</title>
    <meta name="description" content="Portal Resmi SDN Kampung Bayur & Sistem Manajemen Presensi Digital Siswa QR Code. Mewujudkan pendidikan dasar unggul, berkarakter, dan berbasis teknologi modern.">

    <!-- Favicon / ikon situs di Google -->
    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" type="image/png" href="/favicon-96x96.png" sizes="96x96">
    <link rel="icon" type="image/png" href="/favicon-192x192.png" sizes="192x192">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@700;800;900&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        serif: ['"Cinzel"', 'serif'],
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

    <!-- FontAwesome 6 CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- AOS Animation CDN -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass-nav {
            background: rgba(10, 25, 47, 0.88);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
        }
        .font-luxury {
            font-family: 'Cinzel', serif;
            letter-spacing: 0.04em;
        }

        /* HD Animated Glowing Logo Effect */
        @keyframes float-gentle {
            0%, 100% {
                transform: translateY(0px) rotate(0deg);
            }
            50% {
                transform: translateY(-5px) rotate(1deg);
            }
        }
        @keyframes pulse-glow {
            0%, 100% {
                box-shadow: 0 0 15px rgba(245, 158, 11, 0.35), 0 0 30px rgba(59, 130, 246, 0.25);
                filter: drop-shadow(0 0 10px rgba(245, 158, 11, 0.5));
            }
            50% {
                box-shadow: 0 0 25px rgba(245, 158, 11, 0.7), 0 0 45px rgba(59, 130, 246, 0.45);
                filter: drop-shadow(0 0 18px rgba(245, 158, 11, 0.85));
            }
        }
        @keyframes shimmer-sweep {
            0% {
                transform: translateX(-150%) skewX(-25deg);
            }
            50%, 100% {
                transform: translateX(200%) skewX(-25deg);
            }
        }
        .logo-hd-wrapper {
            position: relative;
            animation: float-gentle 4s ease-in-out infinite;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .logo-hd-wrapper .logo-img {
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            animation: pulse-glow 3s ease-in-out infinite alternate;
        }
        .logo-hd-wrapper:hover .logo-img {
            transform: scale(1.1) rotate(2deg);
        }
        @keyframes ticker-scroll {
            from { transform: translateX(0); }
            to { transform: translateX(-50%); }
        }
        .ticker-track {
            display: inline-flex;
            align-items: center;
            white-space: nowrap;
            animation: ticker-scroll 38s linear infinite;
            will-change: transform;
        }
        .ticker-track:hover { animation-play-state: paused; }
        /* Pengaman: cegah scroll horizontal di layar kecil tanpa merusak header sticky */
        html, body {
            overflow-x: clip;
        }
    </style>
    @stack('styles')
</head>
<body class="bg-slate-50 text-slate-800 flex flex-col min-h-screen selection:bg-amber-500 selection:text-white">

    <!-- Top Running Text / Headline Berjalan Cepat -->
    <div class="bg-gradient-to-r from-amber-500 via-amber-400 to-amber-500 text-navy-950 font-black py-2 px-4 overflow-hidden border-b border-amber-600/30 shadow-xs relative z-50">
        <div class="max-w-7xl mx-auto flex items-center">
            <div class="bg-navy-950 text-amber-400 text-[10px] sm:text-xs uppercase tracking-wider px-3 py-1 rounded-lg font-black shrink-0 mr-3 flex items-center gap-1.5 shadow-sm">
                <i class="fa-solid fa-bullhorn animate-bounce"></i>
                <span>INFO</span>
            </div>
            <div class="overflow-hidden whitespace-nowrap flex-1 min-w-0">
                <div class="ticker-track text-xs sm:text-sm tracking-wide font-extrabold text-navy-950">
                    <span class="pr-16">🔥 SELAMAT DATANG DI WEBSITE RESMI SDN KAMPUNG BAYUR &bull; MEWUJUDKAN SEKOLAH RAMAH ANAK, UNGGUL BERKARAKTER, DAN BERBASIS TEKNOLOGI DIGITAL PINTAR &bull; SISTEM PRESENSI QR CODE AKTIF REAL-TIME 🔥</span>
                    <span class="pr-16" aria-hidden="true">🔥 SELAMAT DATANG DI WEBSITE RESMI SDN KAMPUNG BAYUR &bull; MEWUJUDKAN SEKOLAH RAMAH ANAK, UNGGUL BERKARAKTER, DAN BERBASIS TEKNOLOGI DIGITAL PINTAR &bull; SISTEM PRESENSI QR CODE AKTIF REAL-TIME 🔥</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Notification Bar -->
    <div class="bg-navy-950 text-slate-300 text-xs py-2.5 px-4 sm:px-8 border-b border-white/10">
        <div class="max-w-7xl mx-auto flex flex-wrap justify-between items-center gap-3">
            <div class="flex items-center gap-4 text-[11px] sm:text-xs">
                <span class="flex items-center gap-1.5"><i class="fa-solid fa-school-flag text-amber-400"></i> NPSN: {{ $setting->npsn ?? '20602992' }}</span>
                <span class="hidden md:flex items-center gap-1.5 text-slate-400"><i class="fa-solid fa-map-location-dot text-blue-400"></i> Jl. Cadas Kampung Bayur, Sepatan Timur</span>
                <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-emerald-500/20 text-emerald-400 text-[10px] font-semibold tracking-wide border border-emerald-500/30">Akreditasi B</span>
            </div>
            <div class="flex items-center gap-4 text-[11px] sm:text-xs">
                <span class="hidden sm:flex items-center gap-1.5 text-slate-400"><i class="fa-regular fa-envelope text-amber-400"></i> {{ $setting->email_sekolah ?? 'sdnegerikampungbayur@gmail.com' }}</span>
                <a href="{{ route('public.checkStudent') }}" class="hidden sm:inline-flex items-center gap-1 text-amber-400 hover:text-amber-300 font-bold transition">
                    <i class="fa-solid fa-qrcode"></i> Cek Absensi Anak
                </a>
            </div>
        </div>
    </div>

    <!-- Main Navigation Bar -->
    <header class="sticky top-0 z-50 glass-nav border-b border-white/10 transition-all duration-300">
        <div class="max-w-[1400px] mx-auto px-3 sm:px-6 h-16 sm:h-20 flex items-center justify-between gap-2 sm:gap-3">
            <!-- Brand Logo -->
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 sm:gap-3 shrink-0 group">
                <div class="logo-hd-wrapper relative">
                    <img src="{{ asset('logo.png') }}" alt="Logo SDN Kampung Bayur" class="logo-img w-10 h-10 sm:w-11 sm:h-12 object-contain drop-shadow-md">
                </div>
                <div class="flex flex-col">
                    <span class="font-luxury font-extrabold text-[13px] sm:text-[15px] 2xl:text-lg text-white tracking-wide leading-none group-hover:text-amber-400 transition whitespace-nowrap">
                        SDN KAMPUNG BAYUR
                    </span>
                    <span class="text-[7px] sm:text-[8px] 2xl:text-[9px] text-amber-400 font-bold tracking-[0.14em] 2xl:tracking-[0.18em] uppercase mt-1 whitespace-nowrap">
                        Kab. Tangerang &bull; Smart School
                    </span>
                </div>
            </a>

            <!-- Desktop Navigation Menu (XL Screen Full, LG Screen Ringkas) -->
            <nav class="hidden xl:flex flex-1 min-w-0 items-center justify-center gap-0.5 text-[12px] 2xl:text-[13px] font-semibold text-slate-200 whitespace-nowrap">
                <a href="{{ route('home') }}" class="px-2 2xl:px-2.5 py-1.5 rounded-xl whitespace-nowrap transition {{ request()->routeIs('home') ? 'text-amber-400 bg-white/10 font-bold' : 'hover:text-white hover:bg-white/5' }}">Beranda</a>
                
                <!-- Profil Dropdown -->
                <div class="relative group">
                    <button class="px-2 2xl:px-2.5 py-1.5 rounded-xl whitespace-nowrap flex items-center gap-1 transition group-hover:text-amber-400 {{ request()->routeIs('public.profil*') ? 'text-amber-400 bg-white/10' : 'hover:bg-white/5' }}">
                        <span>Tentang Kami</span>
                        <i class="fa-solid fa-chevron-down text-[9px] group-hover:rotate-180 transition-transform"></i>
                    </button>
                    <div class="absolute left-0 mt-2 w-52 bg-navy-900 border border-white/10 rounded-2xl p-2 shadow-2xl opacity-0 translate-y-2 pointer-events-none group-hover:opacity-100 group-hover:translate-y-0 group-hover:pointer-events-auto transition-all duration-200 z-50">
                        <a href="{{ route('public.profil') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-xs hover:bg-white/10 hover:text-amber-400 transition">
                            <i class="fa-solid fa-landmark text-amber-400 w-4"></i> Profil & Visi Misi
                        </a>
                        <a href="{{ route('public.guru') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-xs hover:bg-white/10 hover:text-amber-400 transition">
                            <i class="fa-solid fa-chalkboard-user text-blue-400 w-4"></i> Guru & Tenaga Didik
                        </a>
                        <a href="{{ route('public.kelas') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-xs hover:bg-white/10 hover:text-amber-400 transition">
                            <i class="fa-solid fa-chalkboard text-emerald-400 w-4"></i> Informasi Kelas 1-6
                        </a>
                        <a href="{{ route('public.fasilitas') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-xs hover:bg-white/10 hover:text-amber-400 transition">
                            <i class="fa-solid fa-building-columns text-purple-400 w-4"></i> Sarana & Fasilitas
                        </a>
                    </div>
                </div>

                <a href="{{ route('public.berita') }}" class="px-2 2xl:px-2.5 py-1.5 rounded-xl whitespace-nowrap transition {{ request()->routeIs('public.berita') ? 'text-amber-400 bg-white/10' : 'hover:text-white hover:bg-white/5' }}">Berita</a>
                <a href="{{ route('public.pengumuman') }}" class="px-2 2xl:px-2.5 py-1.5 rounded-xl whitespace-nowrap transition {{ request()->routeIs('public.pengumuman') ? 'text-amber-400 bg-white/10' : 'hover:text-white hover:bg-white/5' }}">Pengumuman</a>
                <a href="{{ route('public.prestasi') }}" class="px-2 2xl:px-2.5 py-1.5 rounded-xl whitespace-nowrap transition {{ request()->routeIs('public.prestasi') ? 'text-amber-400 bg-white/10' : 'hover:text-white hover:bg-white/5' }}">Prestasi</a>
                <a href="{{ route('public.galeri') }}" class="px-2 2xl:px-2.5 py-1.5 rounded-xl whitespace-nowrap transition {{ request()->routeIs('public.galeri') ? 'text-amber-400 bg-white/10' : 'hover:text-white hover:bg-white/5' }}">Galeri</a>
                <a href="{{ route('public.kalender') }}" class="px-2 2xl:px-2.5 py-1.5 rounded-xl whitespace-nowrap transition {{ request()->routeIs('public.kalender') ? 'text-amber-400 bg-white/10' : 'hover:text-white hover:bg-white/5' }}">Kalender</a>
                <a href="{{ route('public.ppdb') }}" class="px-2 2xl:px-2.5 py-1.5 rounded-xl whitespace-nowrap text-amber-300 font-bold transition hover:text-amber-200">PPDB</a>
                <a href="{{ route('public.unduhan') }}" class="px-2 2xl:px-2.5 py-1.5 rounded-xl whitespace-nowrap transition {{ request()->routeIs('public.unduhan') ? 'text-amber-400 bg-white/10' : 'hover:text-white hover:bg-white/5' }}">Unduhan</a>
                <a href="{{ route('public.kontak') }}" class="px-2 2xl:px-2.5 py-1.5 rounded-xl whitespace-nowrap transition {{ request()->routeIs('public.kontak') ? 'text-amber-400 bg-white/10' : 'hover:text-white hover:bg-white/5' }}">Kontak</a>
            </nav>

            <!-- Quick Action & Auth Buttons (Selalu Terlihat di Desktop/Tablet) -->
            <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                <a href="{{ route('public.checkStudent') }}" class="hidden 2xl:inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-white/10 hover:bg-white/15 text-white font-semibold text-xs border border-white/15 transition whitespace-nowrap">
                    <i class="fa-solid fa-qrcode text-amber-400"></i>
                    <span>Cek Absen</span>
                </a>

                @auth
                <a href="{{ route('dashboard') }}" aria-label="Dashboard Saya" class="inline-flex items-center gap-1.5 px-3 py-2 sm:px-4 sm:py-2.5 rounded-xl bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-600 hover:to-amber-700 text-navy-950 font-black text-xs shadow-lg shadow-amber-500/20 transition whitespace-nowrap">
                    <i class="fa-solid fa-gauge-high"></i>
                    <span class="hidden sm:inline">Dashboard Saya</span>
                </a>
                @else
                <a href="{{ route('login') }}" aria-label="Portal Admin dan Guru" class="inline-flex items-center gap-1.5 px-3 py-2 sm:px-4 sm:py-2.5 rounded-xl bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-600 hover:to-amber-700 text-navy-950 font-black text-xs shadow-lg shadow-amber-500/20 transition whitespace-nowrap">
                    <i class="fa-solid fa-lock"></i>
                    <span class="hidden sm:inline">Portal Admin & Guru</span>
                </a>
                @endauth

                <!-- Mobile Hamburger Button -->
                <button id="mobileMenuBtn" class="xl:hidden text-white p-2 text-xl hover:text-amber-400 focus:outline-none">
                    <i class="fa-solid fa-bars"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Drawer -->
        <div id="mobileMenu" class="hidden xl:hidden bg-navy-900 border-b border-white/10 px-6 py-6 space-y-3">
            <a href="{{ route('home') }}" class="block py-2 text-sm font-semibold text-slate-200 hover:text-amber-400">Beranda</a>
            <a href="{{ route('public.profil') }}" class="block py-2 text-sm font-semibold text-slate-200 hover:text-amber-400">Profil & Visi Misi</a>
            <a href="{{ route('public.guru') }}" class="block py-2 text-sm font-semibold text-slate-200 hover:text-amber-400">Guru & Tenaga Didik</a>
            <a href="{{ route('public.kelas') }}" class="block py-2 text-sm font-semibold text-slate-200 hover:text-amber-400">Data Kelas 1-6</a>
            <a href="{{ route('public.fasilitas') }}" class="block py-2 text-sm font-semibold text-slate-200 hover:text-amber-400">Fasilitas</a>
            <a href="{{ route('public.berita') }}" class="block py-2 text-sm font-semibold text-slate-200 hover:text-amber-400">Berita</a>
            <a href="{{ route('public.pengumuman') }}" class="block py-2 text-sm font-semibold text-slate-200 hover:text-amber-400">Pengumuman</a>
            <a href="{{ route('public.prestasi') }}" class="block py-2 text-sm font-semibold text-slate-200 hover:text-amber-400">Prestasi Siswa</a>
            <a href="{{ route('public.galeri') }}" class="block py-2 text-sm font-semibold text-slate-200 hover:text-amber-400">Galeri Foto</a>
            <a href="{{ route('public.kalender') }}" class="block py-2 text-sm font-semibold text-slate-200 hover:text-amber-400">Kalender Akademik</a>
            <a href="{{ route('public.ppdb') }}" class="block py-2 text-sm font-bold text-amber-400">PPDB Baru</a>
            <a href="{{ route('public.unduhan') }}" class="block py-2 text-sm font-semibold text-slate-200 hover:text-amber-400">Unduhan Dokumen</a>
            <a href="{{ route('public.kontak') }}" class="block py-2 text-sm font-semibold text-slate-200 hover:text-amber-400">Kontak Sekolah</a>
            <div class="pt-4 border-t border-white/10 flex gap-2">
                <a href="{{ route('public.checkStudent') }}" class="flex-1 text-center py-2.5 rounded-xl bg-white/10 text-white font-bold text-xs">Cek Absensi</a>
                <a href="{{ route('login') }}" class="flex-1 text-center py-2.5 rounded-xl bg-amber-500 text-navy-950 font-bold text-xs">Portal Login</a>
            </div>
        </div>
    </header>

    <!-- Main Dynamic Content -->
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- Floating WhatsApp Button -->
    <a href="https://wa.me/6287841006746?text=Halo%20Operator%20SDN%20Kampung%20Bayur,%20saya%20ingin%20bertanya%20informasi%20sekolah" 
       target="_blank" 
       class="fixed bottom-6 right-6 z-40 w-14 h-14 rounded-full bg-emerald-500 hover:bg-emerald-600 text-white flex items-center justify-center text-2xl shadow-2xl hover:scale-110 transition duration-300 group"
       title="Hubungi Admin WhatsApp">
        <i class="fa-brands fa-whatsapp"></i>
        <span class="absolute right-16 bg-navy-900 text-white text-xs font-semibold py-1.5 px-3 rounded-xl whitespace-nowrap opacity-0 group-hover:opacity-100 transition shadow-lg pointer-events-none border border-white/10">
            Hubungi Kami
        </span>
    </a>

    <!-- Footer Premium (Navy & Gold Accent) -->
    <footer class="bg-navy-950 text-slate-300 border-t border-white/10 relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-8 pt-16 pb-12">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">
                <!-- Col 1: Identity -->
                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="logo-hd-wrapper relative">
                            <img src="{{ asset('logo.png') }}" alt="Logo SDN Kampung Bayur" class="w-11 h-11 object-contain drop-shadow-md">
                        </div>
                        <span class="font-black text-lg text-white">{{ $setting->nama_sekolah ?? 'SDN KAMPUNG BAYUR' }}</span>
                    </div>
                    <p class="text-xs text-slate-400 leading-relaxed">
                        Sekolah Dasar Negeri Kampung Bayur berkomitmen mencetak generasi beriman, cerdas, berkarakter, adaptif teknologi dengan sistem presensi pintar QR Code.
                    </p>
                    <div class="flex items-center gap-3 pt-2 text-slate-400">
                        <a href="https://www.tiktok.com/@sdn.kampung.bayur?is_from_webapp=1&sender_device=pc" target="_blank" rel="noopener" class="w-9 h-9 rounded-xl bg-white/5 hover:bg-amber-500 hover:text-navy-950 flex items-center justify-center transition" title="TikTok SDN Kampung Bayur"><i class="fa-brands fa-tiktok"></i></a>
                        <a href="https://www.instagram.com/sdn_kp.bayur/" target="_blank" rel="noopener" class="w-9 h-9 rounded-xl bg-white/5 hover:bg-amber-500 hover:text-navy-950 flex items-center justify-center transition" title="Instagram SDN Kampung Bayur"><i class="fa-brands fa-instagram"></i></a>
                        <a href="https://www.youtube.com/@sdnkampungbayurofficial" target="_blank" rel="noopener" class="w-9 h-9 rounded-xl bg-white/5 hover:bg-amber-500 hover:text-navy-950 flex items-center justify-center transition" title="YouTube SDN Kampung Bayur"><i class="fa-brands fa-youtube"></i></a>
                        <a href="https://wa.me/6287841006746?text=Halo%20Operator%20SDN%20Kampung%20Bayur" target="_blank" rel="noopener" class="w-9 h-9 rounded-xl bg-white/5 hover:bg-amber-500 hover:text-navy-950 flex items-center justify-center transition" title="WhatsApp Operator Sekolah"><i class="fa-brands fa-whatsapp"></i></a>
                    </div>
                </div>

                <!-- Col 2: Navigation Links -->
                <div>
                    <h4 class="text-sm font-bold text-amber-400 uppercase tracking-wider mb-4">Navigasi Sekolah</h4>
                    <ul class="space-y-2 text-xs text-slate-400">
                        <li><a href="{{ route('public.profil') }}" class="hover:text-amber-400 transition flex items-center gap-2"><i class="fa-solid fa-chevron-right text-[9px] text-amber-500"></i> Profil & Sejarah</a></li>
                        <li><a href="{{ route('public.guru') }}" class="hover:text-amber-400 transition flex items-center gap-2"><i class="fa-solid fa-chevron-right text-[9px] text-amber-500"></i> Guru & Tenaga Kependidikan</a></li>
                        <li><a href="{{ route('public.fasilitas') }}" class="hover:text-amber-400 transition flex items-center gap-2"><i class="fa-solid fa-chevron-right text-[9px] text-amber-500"></i> Fasilitas & Prasarana</a></li>
                        <li><a href="{{ route('public.prestasi') }}" class="hover:text-amber-400 transition flex items-center gap-2"><i class="fa-solid fa-chevron-right text-[9px] text-amber-500"></i> Prestasi Juara</a></li>
                        <li><a href="{{ route('public.kalender') }}" class="hover:text-amber-400 transition flex items-center gap-2"><i class="fa-solid fa-chevron-right text-[9px] text-amber-500"></i> Kalender Pendidikan</a></li>
                        <li><a href="{{ route('public.unduhan') }}" class="hover:text-amber-400 transition flex items-center gap-2"><i class="fa-solid fa-chevron-right text-[9px] text-amber-500"></i> Unduhan Dokumen</a></li>
                    </ul>
                </div>

                <!-- Col 3: Layanan Digital -->
                <div>
                    <h4 class="text-sm font-bold text-amber-400 uppercase tracking-wider mb-4">Layanan Digital</h4>
                    <ul class="space-y-2 text-xs text-slate-400">
                        <li><a href="{{ route('public.checkStudent') }}" class="hover:text-amber-400 transition flex items-center gap-2"><i class="fa-solid fa-chevron-right text-[9px] text-amber-500"></i> Cek Absensi Harian Siswa</a></li>
                        <li><a href="{{ route('public.ppdb') }}" class="hover:text-amber-400 transition flex items-center gap-2"><i class="fa-solid fa-chevron-right text-[9px] text-amber-500"></i> Info Pendaftaran PPDB</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-amber-400 transition flex items-center gap-2"><i class="fa-solid fa-chevron-right text-[9px] text-amber-500"></i> Portal Masuk Guru & Admin</a></li>
                        <li><a href="{{ route('public.berita') }}" class="hover:text-amber-400 transition flex items-center gap-2"><i class="fa-solid fa-chevron-right text-[9px] text-amber-500"></i> Warta & Berita Terkini</a></li>
                        <li><a href="{{ route('public.pengumuman') }}" class="hover:text-amber-400 transition flex items-center gap-2"><i class="fa-solid fa-chevron-right text-[9px] text-amber-500"></i> Pengumuman Sekolah</a></li>
                    </ul>
                </div>

                <!-- Col 4: Contact & Operational -->
                <div class="space-y-3">
                    <h4 class="text-sm font-bold text-amber-400 uppercase tracking-wider mb-4">Kontak & Lokasi</h4>
                    <p class="text-xs text-slate-400 flex items-start gap-2.5">
                        <i class="fa-solid fa-location-dot text-rose-400 mt-1"></i>
                        <span>{{ $setting->alamat ?? 'Kp. Bayur, Desa Lebakwangi, Kec. Sepatan Timur, Kab. Tangerang, Banten' }}</span>
                    </p>
                    <p class="text-xs text-slate-400 flex items-center gap-2.5">
                        <i class="fa-solid fa-phone text-emerald-400"></i>
                        <span>0878-4100-6746</span>
                    </p>
                    <p class="text-xs text-slate-400 flex items-center gap-2.5">
                        <i class="fa-solid fa-envelope text-amber-400"></i>
                        <span>{{ $setting->email_sekolah ?? 'info@sdnkampungbayur.sch.id' }}</span>
                    </p>
                    <div class="pt-2">
                        <div class="p-3 rounded-xl bg-white/5 border border-white/10 text-[11px] text-slate-300">
                            <span class="block font-bold text-amber-400 mb-1"><i class="fa-regular fa-clock mr-1"></i> Jam Operasional:</span>
                            Senin - Jumat: 07:00 - 14:30 WIB<br>
                            Sabtu: Ekstrakurikuler & Pramuka
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom Copyright -->
            <div class="pt-10 mt-10 border-t border-white/10 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-500">
                <p>&copy; {{ date('Y') }} {{ $setting->nama_sekolah ?? 'SDN Kampung Bayur' }}. All rights reserved.</p>
                <p class="flex items-center gap-2 text-slate-400">
                    <span>Sistem Absensi Digital QR Code & Smart School Platform</span>
                </p>
            </div>
        </div>
    </footer>

    <!-- AOS JS CDN -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            once: true,
            duration: 800,
            offset: 60,
        });

        // Mobile Menu Toggle
        const mobileBtn = document.getElementById('mobileMenuBtn');
        const mobileMenu = document.getElementById('mobileMenu');
        if (mobileBtn && mobileMenu) {
            mobileBtn.addEventListener('click', () => {
                mobileMenu.classList.toggle('hidden');
            });
        }

        // Count-up script helper
        document.addEventListener('DOMContentLoaded', () => {
            const counters = document.querySelectorAll('.countup');
            counters.forEach(counter => {
                const target = +counter.getAttribute('data-target') || 0;
                let current = 0;
                const increment = Math.max(1, Math.ceil(target / 60));
                const timer = setInterval(() => {
                    current += increment;
                    if (current >= target) {
                        counter.textContent = target;
                        clearInterval(timer);
                    } else {
                        counter.textContent = current;
                    }
                }, 25);
            });
        });
    </script>
    @stack('scripts')
</body>
</html>