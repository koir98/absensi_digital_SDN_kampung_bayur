@extends('layouts.public')

@section('title', 'Beranda - Smart School & Absensi QR Digital')

@section('content')
<!-- Hero Section (Light Video Background & Jernih) -->
<section class="relative bg-slate-50 text-slate-900 overflow-hidden py-20 lg:py-28 border-b border-slate-200 min-h-[620px] flex items-center">
    <!-- Video Background (HD, Muted, Autoplay, Loop, Cerah & Terlihat Jelas) -->
    <div class="absolute inset-0 w-full h-full overflow-hidden pointer-events-none">
        <video autoplay muted loop playsinline class="w-full h-full object-cover object-center filter brightness-[1.0] contrast-[1.02]">
            <source src="{{ asset('hero-bg.mp4') }}" type="video/mp4">
        </video>
        <!-- Overlay Putih Halus Transparan: video tampak jelas & teks tetap terbaca sangat tajam -->
        <div class="absolute inset-0 bg-white/40"></div>
        <div class="absolute inset-0 bg-gradient-to-r from-white/85 via-white/50 to-white/30"></div>
    </div>

    <!-- Glow Background Accents -->
    <div class="absolute -top-40 -left-40 w-96 h-96 bg-blue-500/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute top-1/2 -right-40 w-96 h-96 bg-amber-500/15 rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-8 relative z-10 w-full">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            
            <!-- Left Hero Content -->
            <div class="lg:col-span-7 space-y-6 text-center lg:text-left" data-aos="fade-right">
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-amber-500/20 border border-amber-500/40 text-amber-800 text-xs font-black uppercase tracking-wider backdrop-blur-md shadow-xs">
                    <span class="w-2.5 h-2.5 rounded-full bg-amber-500 animate-ping"></span>
                    Smart School & Digital QR Attendance System
                </div>

                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black tracking-tight leading-tight sm:leading-snug text-slate-950 drop-shadow-xs">
                    Mewujudkan Generasi Unggul di<br class="hidden sm:inline">
                    <span class="font-luxury font-black text-transparent bg-clip-text bg-gradient-to-r from-blue-700 via-indigo-700 to-amber-600 tracking-wider block mt-1.5 sm:mt-2 text-2xl sm:text-3xl lg:text-4xl">
                        SDN KAMPUNG BAYUR
                    </span>
                </h1>

                <p class="text-base sm:text-lg text-slate-800 leading-relaxed max-w-2xl mx-auto lg:mx-0 font-medium">
                    Platform ekosistem terpadu profil sekolah resmi dan tata kelola absensi digital 450+ siswa berbasis QR Code pintar. Cepat di gerbang, akurat terdata, dan transparan untuk orang tua siswa.
                </p>

                <!-- Action CTA Buttons -->
                <div class="flex flex-wrap items-center justify-center lg:justify-start gap-4 pt-2">
                    <a href="{{ route('public.checkStudent') }}" class="px-7 py-3.5 rounded-2xl bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-600 hover:to-amber-700 text-navy-950 font-black text-sm shadow-xl shadow-amber-500/30 hover:shadow-amber-500/50 transition duration-300 flex items-center gap-3 group">
                        <i class="fa-solid fa-qrcode text-base group-hover:scale-110 transition"></i>
                        <span>Cek Kehadiran Anak (Orang Tua)</span>
                    </a>
                    <a href="{{ route('public.profil') }}" class="px-7 py-3.5 rounded-2xl bg-white/90 hover:bg-white text-slate-800 font-bold text-sm border border-slate-300 shadow-md backdrop-blur-md transition duration-300 flex items-center gap-2.5">
                        <i class="fa-solid fa-compass text-blue-600"></i>
                        <span>Jelajahi Profil Sekolah</span>
                    </a>
                </div>

                <!-- Live Quick Metric Tags -->
                <div class="pt-6 border-t border-slate-300/80 flex flex-wrap items-center justify-center lg:justify-start gap-6 text-xs text-slate-700 font-semibold">
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-clock text-amber-600 text-sm"></i>
                        <span>Jam Masuk: <strong class="text-slate-900">{{ substr($setting->jam_masuk ?? '07:00:00', 0, 5) }} WIB</strong></span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-shield-halved text-emerald-600 text-sm"></i>
                        <span>Toleransi: <strong class="text-slate-900">{{ substr($setting->batas_terlambat ?? '07:15:00', 0, 5) }} WIB</strong></span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-door-open text-blue-600 text-sm"></i>
                        <span>Jam Pulang: <strong class="text-slate-900">{{ substr($setting->jam_pulang ?? '12:30:00', 0, 5) }} WIB</strong></span>
                    </div>
                </div>
            </div>

            <!-- Right Hero Card / Live Dashboard Teaser (Frosted Glass Card) -->
            <div class="lg:col-span-5" data-aos="fade-left">
                <div class="relative bg-white/80 backdrop-blur-xl border border-white/90 rounded-3xl p-6 sm:p-8 shadow-2xl shadow-slate-300/50 overflow-hidden text-slate-800">
                    <div class="flex items-center justify-between pb-5 border-b border-slate-200">
                        <div>
                            <span class="text-xs font-black text-amber-600 uppercase tracking-widest block">Live Status Hari Ini</span>
                            <h3 class="text-lg font-black text-slate-900 mt-0.5">{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</h3>
                        </div>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold border border-emerald-300">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-ping"></span> Real-Time
                        </span>
                    </div>

                    <!-- 2 Live Counters -->
                    <div class="grid grid-cols-2 gap-4 my-6">
                        <div class="bg-slate-50/90 p-4 rounded-2xl border border-slate-200 text-center shadow-xs">
                            <span class="text-xs text-slate-500 font-semibold block mb-1">Siswa Hadir</span>
                            <div class="text-3xl sm:text-4xl font-black text-emerald-600 countup" data-target="{{ $studentsPresentToday ?? 0 }}">0</div>
                            <span class="text-[11px] text-slate-500 mt-1 block">dari {{ $totalStudents ?? 450 }} siswa</span>
                        </div>
                        <div class="bg-slate-50/90 p-4 rounded-2xl border border-slate-200 text-center shadow-xs">
                            <span class="text-xs text-slate-500 font-semibold block mb-1">Guru & Staf</span>
                            <div class="text-3xl sm:text-4xl font-black text-amber-600 countup" data-target="{{ $teachersPresentToday ?? 0 }}">0</div>
                            <span class="text-[11px] text-slate-500 mt-1 block">terdata hadir</span>
                        </div>
                    </div>

                    <!-- Smart Feature Card -->
                    <div class="bg-gradient-to-r from-blue-50 to-indigo-50/70 p-4 rounded-2xl border border-blue-100 flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-blue-600 text-white flex items-center justify-center text-2xl shrink-0 shadow-md shadow-blue-500/25">
                            <i class="fa-solid fa-id-card-clip"></i>
                        </div>
                        <div class="min-w-0">
                            <h4 class="text-sm font-bold text-slate-900 truncate">Kartu Identitas Siswa QR</h4>
                            <p class="text-xs text-slate-600">Scan instan &lt; 1 detik di pos gerbang sekolah tanpa antre.</p>
                        </div>
                    </div>

                    <div class="mt-4 pt-4 border-t border-slate-200 flex items-center justify-between text-xs text-slate-500 font-semibold">
                        <span class="flex items-center gap-1.5"><i class="fa-solid fa-server text-emerald-600"></i> Server Terintegrasi</span>
                        <a href="{{ route('public.checkStudent') }}" class="text-blue-700 font-bold hover:underline">Periksa NISN Anda &rarr;</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- 4 Key Numbers Animated Stats Strip -->
<section class="py-12 bg-white border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-8">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-6 text-center">
            <div class="p-4" data-aos="fade-up" data-aos-delay="100">
                <div class="text-4xl lg:text-5xl font-black text-navy-900 countup" data-target="{{ $totalStudents > 0 ? $totalStudents : 450 }}">0</div>
                <p class="text-xs sm:text-sm font-bold uppercase tracking-wider text-slate-500 mt-2">Siswa Didik Aktif</p>
            </div>
            <div class="p-4" data-aos="fade-up" data-aos-delay="200">
                <div class="text-4xl lg:text-5xl font-black text-amber-500 countup" data-target="{{ $totalTeachers > 0 ? $totalTeachers : 24 }}">0</div>
                <p class="text-xs sm:text-sm font-bold uppercase tracking-wider text-slate-500 mt-2">Pendidik & Tenaga Kerja</p>
            </div>
            <div class="p-4" data-aos="fade-up" data-aos-delay="300">
                <div class="text-4xl lg:text-5xl font-black text-blue-600 countup" data-target="{{ $totalClasses > 0 ? $totalClasses : 12 }}">0</div>
                <p class="text-xs sm:text-sm font-bold uppercase tracking-wider text-slate-500 mt-2">Rombongan Belajar (1-6)</p>
            </div>
            <div class="p-4" data-aos="fade-up" data-aos-delay="400">
                <div class="text-4xl lg:text-5xl font-black text-emerald-600 countup" data-target="100">0</div>
                <p class="text-xs sm:text-sm font-bold uppercase tracking-wider text-slate-500 mt-2">% Absensi Digital QR</p>
            </div>
        </div>
    </div>
</section>

<!-- Sambutan Kepala Sekolah & Profil Singkat -->
<section class="py-20 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <!-- Foto Kepala Sekolah -->
            <div class="lg:col-span-5 text-center" data-aos="fade-right">
                <div class="relative inline-block">
                    <div class="w-64 h-80 sm:w-72 sm:h-96 rounded-3xl overflow-hidden shadow-2xl border-4 border-white mx-auto relative z-10 bg-slate-200">
                        <img src="{{ asset('kepsek.jpg') }}" 
                             alt="Kepala Sekolah SDN Kampung Bayur - Neneng Komariah, S.Pd." 
                             class="w-full h-full object-cover">
                    </div>
                    <div class="absolute -bottom-6 -right-4 bg-navy-950 text-white p-4 rounded-2xl shadow-xl z-20 text-left border border-white/10 hidden sm:block">
                        <span class="text-[10px] text-amber-400 font-bold uppercase tracking-wider block">Kepala Sekolah</span>
                        <h4 class="text-sm font-black">{{ $setting->nama_kepsek ?? 'Neneng Komariah, S.Pd.' }}</h4>
                        <span class="text-[11px] text-slate-400">Pimpinan SDN Kampung Bayur</span>
                    </div>
                </div>
            </div>

            <!-- Teks Sambutan -->
            <div class="lg:col-span-7 space-y-6" data-aos="fade-left">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-500/10 text-amber-700 text-xs font-bold uppercase tracking-wider border border-amber-500/20">
                    <i class="fa-solid fa-quote-left text-amber-600"></i> Sambutan Kepala Sekolah
                </div>
                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-black text-slate-900 tracking-tight leading-tight">
                    Mewujudkan Generasi Cerdas, Berkarakter & Berakhlak Mulia
                </h2>
                <div class="space-y-4 text-slate-700 text-xs sm:text-sm leading-relaxed text-justify">
                    <p class="font-bold text-slate-900">
                        Assalamu’alaikum Warahmatullahi Wabarakatuh.
                    </p>
                    <p>
                        Puji syukur ke hadirat Allah SWT atas segala rahmat dan karunia-Nya sehingga website resmi SDN Kampung Bayur dapat hadir sebagai sarana informasi, komunikasi, dan publikasi bagi seluruh warga sekolah maupun masyarakat luas.
                    </p>
                    <p>
                        Selamat datang di website resmi SDN Kampung Bayur. Kami menyambut baik kehadiran website ini sebagai salah satu bentuk upaya dalam meningkatkan kualitas pelayanan pendidikan melalui pemanfaatan teknologi informasi dan komunikasi.
                    </p>
                    <p>
                        Website ini diharapkan dapat menjadi media untuk mengenalkan profil sekolah, menyampaikan berbagai informasi akademik, menampilkan kegiatan pembelajaran, prestasi peserta didik, berita sekolah, serta berbagai program dan aktivitas yang dilaksanakan di lingkungan SDN Kampung Bayur.
                    </p>
                    <p>
                        Kami berkomitmen untuk terus menciptakan lingkungan pendidikan yang nyaman, aman, kreatif, dan inovatif guna mendukung perkembangan potensi setiap peserta didik. Dengan dukungan para guru, tenaga kependidikan, orang tua, serta masyarakat, kami berharap SDN Kampung Bayur dapat terus berkembang dan mencetak generasi yang cerdas, berkarakter, disiplin, mandiri, serta berakhlak mulia.
                    </p>
                    <p>
                        Akhir kata, kami mengucapkan terima kasih kepada semua pihak yang telah mendukung kemajuan SDN Kampung Bayur. Semoga website ini memberikan manfaat dan menjadi jembatan informasi yang positif antara sekolah dengan masyarakat.
                    </p>
                    <p class="font-bold text-slate-900">
                        Wassalamu’alaikum Warahmatullahi Wabarakatuh.
                    </p>
                </div>

                <div class="pt-2 flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-t border-slate-200">
                    <div>
                        <span class="block font-black text-sm text-slate-900">Neneng Komariah, S.Pd.</span>
                        <span class="text-xs text-slate-500">Kepala Sekolah SDN Kampung Bayur</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <a href="{{ route('public.profil') }}" class="px-5 py-2.5 rounded-xl bg-navy-950 hover:bg-navy-900 text-white font-bold text-xs uppercase tracking-wider shadow-md transition">
                            Profil Lengkap &rarr;
                        </a>
                        <a href="{{ route('public.guru') }}" class="px-5 py-2.5 rounded-xl bg-white hover:bg-slate-100 text-slate-700 font-bold text-xs uppercase tracking-wider border border-slate-300 shadow-xs transition">
                            Dewan Guru
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Keunggulan Smart School & Absensi QR -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-8">
        <div class="text-center max-w-2xl mx-auto mb-14" data-aos="fade-up">
            <span class="text-xs font-extrabold text-amber-500 uppercase tracking-widest block mb-2">Smart School Environment</span>
            <h2 class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tight">6 Pilar Ekosistem Digital SDN Kampung Bayur</h2>
            <p class="text-slate-600 text-sm mt-3">Menggabungkan kenyamanan belajar ramah anak dengan efisiensi pengelolaan sekolah berbasis teknologi terkini.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- 1 -->
            <div class="bg-slate-50 p-8 rounded-3xl border border-slate-200/80 hover:border-amber-400 hover:shadow-xl transition group duration-300" data-aos="fade-up" data-aos-delay="100">
                <div class="w-14 h-14 rounded-2xl bg-amber-500/10 text-amber-500 flex items-center justify-center text-2xl mb-6 group-hover:scale-110 group-hover:bg-amber-500 group-hover:text-white transition duration-300">
                    <i class="fa-solid fa-qrcode"></i>
                </div>
                <h3 class="text-lg font-bold text-slate-900 mb-2">Presensi QR Mandiri Cepat</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Siswa cukup mendekatkan kartu QR ke scanner tablet sekolah di gerbang, tercatat dalam hitungan detik tanpa sentuhan fisik.
                </p>
            </div>

            <!-- 2 -->
            <div class="bg-slate-50 p-8 rounded-3xl border border-slate-200/80 hover:border-blue-500 hover:shadow-xl transition group duration-300" data-aos="fade-up" data-aos-delay="200">
                <div class="w-14 h-14 rounded-2xl bg-blue-500/10 text-blue-600 flex items-center justify-center text-2xl mb-6 group-hover:scale-110 group-hover:bg-blue-600 group-hover:text-white transition duration-300">
                    <i class="fa-solid fa-mobile-screen-button"></i>
                </div>
                <h3 class="text-lg font-bold text-slate-900 mb-2">Cek Online untuk Orang Tua</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Wali murid dapat mengecek status hadir, jam masuk, jam pulang, dan riwayat bulanan putra-putrinya secara langsung via web.
                </p>
            </div>

            <!-- 3 -->
            <div class="bg-slate-50 p-8 rounded-3xl border border-slate-200/80 hover:border-emerald-500 hover:shadow-xl transition group duration-300" data-aos="fade-up" data-aos-delay="300">
                <div class="w-14 h-14 rounded-2xl bg-emerald-500/10 text-emerald-600 flex items-center justify-center text-2xl mb-6 group-hover:scale-110 group-hover:bg-emerald-600 group-hover:text-white transition duration-300">
                    <i class="fa-solid fa-chalkboard-user"></i>
                </div>
                <h3 class="text-lg font-bold text-slate-900 mb-2">Presensi Guru Berbasis Geofence</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Pendidik melakukan presensi mandiri melalui ponsel dengan validasi foto selfie dan radius koordinat GPS gerbang sekolah.
                </p>
            </div>

            <!-- 4 -->
            <div class="bg-slate-50 p-8 rounded-3xl border border-slate-200/80 hover:border-purple-500 hover:shadow-xl transition group duration-300" data-aos="fade-up" data-aos-delay="400">
                <div class="w-14 h-14 rounded-2xl bg-purple-500/10 text-purple-600 flex items-center justify-center text-2xl mb-6 group-hover:scale-110 group-hover:bg-purple-600 group-hover:text-white transition duration-300">
                    <i class="fa-solid fa-file-invoice"></i>
                </div>
                <h3 class="text-lg font-bold text-slate-900 mb-2">Rekapitulasi Siap Cetak PDF</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Laporan bulanan format matriks resmi Dinas Pendidikan dapat diunduh per kelas atau per guru dalam format PDF dan Excel.
                </p>
            </div>

            <!-- 5 -->
            <div class="bg-slate-50 p-8 rounded-3xl border border-slate-200/80 hover:border-rose-500 hover:shadow-xl transition group duration-300" data-aos="fade-up" data-aos-delay="500">
                <div class="w-14 h-14 rounded-2xl bg-rose-500/10 text-rose-600 flex items-center justify-center text-2xl mb-6 group-hover:scale-110 group-hover:bg-rose-600 group-hover:text-white transition duration-300">
                    <i class="fa-solid fa-shield-cat"></i>
                </div>
                <h3 class="text-lg font-bold text-slate-900 mb-2">Keamanan & Anti Duplikasi</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    QR Code siswa dienkripsi unik dengan token acak aman. Sistem otomatis menolak scan ganda di hari yang sama.
                </p>
            </div>

            <!-- 6 -->
            <div class="bg-slate-50 p-8 rounded-3xl border border-slate-200/80 hover:border-indigo-500 hover:shadow-xl transition group duration-300" data-aos="fade-up" data-aos-delay="600">
                <div class="w-14 h-14 rounded-2xl bg-indigo-500/10 text-indigo-600 flex items-center justify-center text-2xl mb-6 group-hover:scale-110 group-hover:bg-indigo-600 group-hover:text-white transition duration-300">
                    <i class="fa-solid fa-school"></i>
                </div>
                <h3 class="text-lg font-bold text-slate-900 mb-2">Portal Informasi Publik Terpadu</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Semua warta kegiatan, kalender akademik, PPDB, pengumuman libur, dan prestasi siswa terdokumentasi rapi dalam satu pintu.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Berita Terkini & Pengumuman -->
<section class="py-20 bg-slate-100/70 border-t border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-4" data-aos="fade-up">
            <div>
                <span class="text-xs font-bold text-amber-500 uppercase tracking-widest block">Informasi & Warta</span>
                <h2 class="text-3xl font-black text-slate-900 mt-1">Berita & Agenda Kegiatan</h2>
            </div>
            <a href="{{ route('public.berita') }}" class="text-xs font-bold text-navy-900 hover:text-amber-600 flex items-center gap-1.5 transition">
                <span>Lihat Seluruh Berita</span> <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <!-- 3 Kolom Berita -->
            <div class="lg:col-span-8 grid grid-cols-1 sm:grid-cols-2 gap-6">
                @forelse($recentNews as $news)
                <article class="bg-white rounded-3xl overflow-hidden border border-slate-200 shadow-xs hover:shadow-xl transition duration-300 flex flex-col justify-between" data-aos="fade-up">
                    <div>
                        <div class="h-48 overflow-hidden relative">
                            <img src="{{ $news->foto ?? ($news['image'] ?? 'https://images.unsplash.com/photo-1509062522246-3755977927d7?w=600') }}" alt="{{ $news->judul ?? ($news['title'] ?? 'Berita') }}" class="w-full h-full object-cover hover:scale-105 transition duration-500">
                            <span class="absolute top-4 left-4 px-3 py-1 rounded-full bg-navy-950/80 backdrop-blur-md text-amber-400 text-[10px] font-bold uppercase tracking-wider border border-white/20">
                                {{ $news->kategori ?? ($news['category'] ?? 'Umum') }}
                            </span>
                        </div>
                        <div class="p-6">
                            <span class="text-[11px] text-slate-400 font-semibold">
                                <i class="fa-regular fa-calendar mr-1"></i> 
                                {{ $news instanceof \App\Models\News ? optional($news->tanggal_publikasi)->translatedFormat('d M Y') : ($news['date'] ?? '') }}
                            </span>
                            <h3 class="text-base font-bold text-slate-900 mt-1 hover:text-amber-600 transition leading-snug line-clamp-2">
                                <a href="{{ route('public.berita.detail', $news->slug ?? $news->id ?? '') }}">{{ $news->judul ?? ($news['title'] ?? '') }}</a>
                            </h3>
                            <p class="text-xs text-slate-500 mt-2 line-clamp-3 leading-relaxed">
                                {{ $news->ringkasan ?? ($news['excerpt'] ?? '') }}
                            </p>
                        </div>
                    </div>
                    <div class="px-6 pb-6 pt-2">
                        <a href="{{ route('public.berita.detail', $news->slug ?? $news->id ?? '') }}" class="text-xs font-bold text-navy-900 hover:text-amber-600 flex items-center gap-1.5 pt-2 border-t border-slate-100">
                            <span>Baca Selengkapnya</span> <i class="fa-solid fa-arrow-right text-[10px]"></i>
                        </a>
                    </div>
                </article>
                @empty
                <div class="sm:col-span-2 bg-white rounded-3xl p-8 text-center border border-slate-200">
                    <p class="text-xs text-slate-500">Belum ada berita yang dipublikasikan.</p>
                </div>
                @endforelse
            </div>

            <!-- 1 Kolom Pengumuman & Kalender -->
            <div class="lg:col-span-4 space-y-6" data-aos="fade-left">
                <!-- Pengumuman Card -->
                <div class="bg-navy-900 text-white rounded-3xl p-6 border border-white/10 shadow-xl">
                    <div class="flex items-center justify-between pb-4 border-b border-white/10">
                        <h3 class="text-base font-black flex items-center gap-2">
                            <i class="fa-solid fa-bullhorn text-amber-400"></i>
                            <span>Pengumuman</span>
                        </h3>
                        <a href="{{ route('public.pengumuman') }}" class="text-xs text-amber-400 font-bold hover:underline">Semua</a>
                    </div>
                    <div class="divide-y divide-white/10 mt-4 space-y-4">
                        @foreach($announcements as $ann)
                        <div class="pt-4 first:pt-0 space-y-1.5">
                            <div class="flex items-center justify-between text-[11px]">
                                <span class="px-2 py-0.5 rounded-full bg-amber-400/20 text-amber-300 font-semibold border border-amber-400/30">{{ $ann['badge'] }}</span>
                                <span class="text-slate-400">{{ $ann['date'] }}</span>
                            </div>
                            <h4 class="text-xs font-bold text-slate-100 leading-snug hover:text-amber-400 transition">
                                <a href="{{ route('public.pengumuman') }}">{{ $ann['title'] }}</a>
                            </h4>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- PPDB Banner Quick Link -->
                <div class="bg-gradient-to-r from-amber-500 to-amber-600 text-navy-950 p-6 rounded-3xl shadow-xl flex flex-col justify-between">
                    <div>
                        <span class="text-[10px] font-black uppercase tracking-widest bg-navy-950/20 px-2.5 py-1 rounded-full inline-block mb-3">Tahun Ajaran 2026/2027</span>
                        <h3 class="text-xl font-black leading-tight">Penerimaan Peserta Didik Baru (PPDB)</h3>
                        <p class="text-xs text-navy-950/80 mt-2 font-medium">Informasi kuota, syarat berkas, dan pendaftaran murid baru kelas 1 SDN Kampung Bayur.</p>
                    </div>
                    <div class="pt-5 mt-5 border-t border-navy-950/20">
                        <a href="{{ route('public.ppdb') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-navy-950 text-white font-bold text-xs shadow-md hover:bg-navy-900 transition">
                            <span>Informasi PPDB</span>
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action (Cek Absensi & Kontak) -->
<section class="py-16 bg-navy-950 text-white relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-8 text-center space-y-6 relative z-10" data-aos="zoom-in">
        <h2 class="text-3xl sm:text-4xl font-black tracking-tight">Pantau Kehadiran Buah Hati Anda Hari Ini</h2>
        <p class="text-slate-300 text-sm max-w-xl mx-auto">
            Masukkan NISN atau NIS siswa untuk melihat histori kehadiran, jam masuk, jam pulang, serta catatan ketertiban sekolah secara transparan.
        </p>
        <div class="pt-4 flex flex-wrap justify-center gap-4">
            <a href="{{ route('public.checkStudent') }}" class="px-8 py-3.5 rounded-2xl bg-amber-500 hover:bg-amber-600 text-navy-950 font-black text-sm shadow-xl shadow-amber-500/20 transition flex items-center gap-2">
                <i class="fa-solid fa-magnifying-glass"></i>
                <span>Cek Presensi Siswa Sekarang</span>
            </a>
            <a href="{{ route('public.kontak') }}" class="px-8 py-3.5 rounded-2xl bg-white/10 hover:bg-white/20 text-white font-bold text-sm border border-white/20 transition flex items-center gap-2">
                <i class="fa-solid fa-envelope"></i>
                <span>Hubungi Layanan Pengaduan</span>
            </a>
        </div>
    </div>
</section>
@endsection
