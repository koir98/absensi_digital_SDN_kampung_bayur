@extends('layouts.public')

@section('title', 'Kalender Akademik & Hari Libur')

@php
    $now = \Carbon\Carbon::now('Asia/Jakarta');
    $bulanIndo = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $hariIndo = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    $nowMonthLabel = $bulanIndo[(int) $now->format('n') - 1] . ' ' . $now->format('Y');
    $nowDateLabel = $hariIndo[(int) $now->format('w')] . ', ' . (int) $now->format('j') . ' ' . $bulanIndo[(int) $now->format('n') - 1] . ' ' . $now->format('Y');
@endphp

@section('content')
<!-- Header Banner -->
<div class="bg-navy-950 text-white py-14 border-b border-white/10 relative overflow-hidden">
    <div class="absolute -right-20 -bottom-20 w-80 h-80 bg-amber-500/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-8 relative z-10">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-500/10 border border-amber-500/30 text-amber-400 text-xs font-bold uppercase tracking-wider mb-3">
            <i class="fa-solid fa-calendar-check"></i>
            <span>Agenda & Hari Libur Sekolah</span>
        </div>
        <h1 class="text-3xl sm:text-4xl font-black tracking-tight">Kalender Akademik 2026/2027</h1>
        <p class="text-slate-400 text-xs sm:text-sm mt-2 max-w-2xl leading-relaxed">
            Informasi lengkap tanggal merah nasional, libur semester sekolah, pekan ujian, serta agenda kegiatan pembelajaran SDN Kampung Bayur. Klik tanggal pada kalender untuk melihat info detail.
        </p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-8 py-10 space-y-10">

    <!-- Interactive Calendar Container -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <!-- Left Column: The Interactive Calendar (Phone-style) -->
        <div class="lg:col-span-7 bg-white rounded-3xl border border-slate-200/90 shadow-sm p-5 sm:p-7 space-y-5">
            
            <!-- Calendar Navigation Header -->
            <div class="flex flex-wrap items-center justify-between gap-3 pb-4 border-b border-slate-100">
                <div class="flex items-center gap-2">
                    <button type="button" onclick="changeMonth(-1)" class="w-9 h-9 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 flex items-center justify-center transition active:scale-95" title="Bulan Sebelumnya">
                        <i class="fa-solid fa-chevron-left text-xs"></i>
                    </button>
                    <button type="button" onclick="changeMonth(1)" class="w-9 h-9 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 flex items-center justify-center transition active:scale-95" title="Bulan Berikutnya">
                        <i class="fa-solid fa-chevron-right text-xs"></i>
                    </button>
                    <h2 id="calendarMonthYear" class="text-base sm:text-lg font-black text-slate-900 tracking-tight ml-2">
                        {{ $nowMonthLabel }}
                    </h2>
                </div>

                <div class="flex items-center gap-2">
                    <button type="button" onclick="goToToday()" class="px-3.5 py-1.5 rounded-xl bg-navy-900 hover:bg-navy-800 text-white font-bold text-xs transition shadow-xs flex items-center gap-1.5 active:scale-95">
                        <i class="fa-solid fa-calendar-day text-amber-400"></i>
                        <span>Hari Ini</span>
                    </button>

                    <select id="monthSelect" onchange="jumpToMonth(this.value)" class="text-xs bg-slate-100 border border-slate-200 text-slate-700 font-semibold rounded-xl px-2.5 py-1.5 focus:outline-none focus:ring-1 focus:ring-amber-500">
                        <option value="2026-07">Juli 2026</option>
                        <option value="2026-08">Agustus 2026</option>
                        <option value="2026-09">September 2026</option>
                        <option value="2026-10">Oktober 2026</option>
                        <option value="2026-11" selected>November 2026</option>
                        <option value="2026-12">Desember 2026</option>
                        <option value="2027-01">Januari 2027</option>
                        <option value="2027-02">Februari 2027</option>
                        <option value="2027-03">Maret 2027</option>
                        <option value="2027-04">April 2027</option>
                        <option value="2027-05">Mei 2027</option>
                        <option value="2027-06">Juni 2027</option>
                        <option value="2027-07">Juli 2027</option>
                    </select>
                </div>
            </div>

            <!-- Jam & tanggal real-time (WIB) -->
            <div class="flex flex-wrap items-center gap-2 text-[11px] text-slate-500">
                <i class="fa-regular fa-clock text-amber-500"></i>
                <span class="font-semibold text-slate-600">Waktu sekarang (WIB):</span>
                <span id="liveClock" class="font-mono font-bold text-slate-800 tabular-nums">--</span>
            </div>

            <!-- Day Labels (Minggu Merah) -->
            <div class="grid grid-cols-7 gap-1 text-center font-bold text-xs uppercase tracking-wider py-1 border-b border-slate-100">
                <div class="text-rose-600 py-1 font-black">Min</div>
                <div class="text-slate-600 py-1">Sen</div>
                <div class="text-slate-600 py-1">Sel</div>
                <div class="text-slate-600 py-1">Rab</div>
                <div class="text-slate-600 py-1">Kam</div>
                <div class="text-slate-600 py-1">Jum</div>
                <div class="text-slate-600 py-1">Sab</div>
            </div>

            <!-- Calendar Days Grid (Clickable like a smartphone app) -->
            <div id="calendarDaysGrid" class="grid grid-cols-7 gap-1.5 sm:gap-2">
                <!-- Dynamically generated days -->
            </div>

            <!-- Legend Info / Keterangan Warna -->
            <div class="pt-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3 text-[11px] text-slate-600">
                <span class="font-bold text-slate-800 flex items-center gap-1.5">
                    <i class="fa-solid fa-circle-info text-blue-600"></i> Keterangan:
                </span>
                <div class="flex flex-wrap items-center gap-3">
                    <span class="inline-flex items-center gap-1.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-rose-600"></span>
                        <strong class="text-rose-700">Tanggal Merah / Libur Nasional</strong>
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                        <strong class="text-amber-700">Libur Sekolah / Semester</strong>
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-blue-500"></span>
                        <strong class="text-blue-700">Agenda / Ujian</strong>
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                        <span class="text-slate-600">Hari Masuk Sekolah</span>
                    </span>
                </div>
            </div>

        </div>

        <!-- Right Column: Interactive Date Info Panel (Updates when date is clicked) -->
        <div class="lg:col-span-5 space-y-6">
            
            <!-- Clicked Date Detail Card -->
            <div id="dateDetailCard" class="bg-gradient-to-br from-white to-slate-50 rounded-3xl border border-slate-200/90 shadow-sm p-6 sm:p-7 relative overflow-hidden transition-all duration-300">
                <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-4">
                    <span class="text-[10px] font-extrabold uppercase tracking-widest text-slate-400 flex items-center gap-1.5">
                        <i class="fa-regular fa-calendar text-amber-500"></i>
                        <span>Info Tanggal Terpilih</span>
                    </span>
                    <span id="detailBadge" class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                        Hari Sekolah
                    </span>
                </div>

                <div class="space-y-3">
                    <h3 id="detailDateFormatted" class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">
                        {{ $nowDateLabel }}
                    </h3>
                    
                    <div id="detailEventBox" class="p-4 rounded-2xl bg-slate-100 border border-slate-200 space-y-1.5">
                        <h4 id="detailEventTitle" class="font-bold text-sm text-slate-800 flex items-center gap-2">
                            <i class="fa-solid fa-graduation-cap text-blue-600"></i>
                            <span>Hari Sekolah Normal</span>
                        </h4>
                        <p id="detailEventDesc" class="text-xs text-slate-600 leading-relaxed">
                            Kegiatan Belajar Mengajar (KBM) berjalan normal. Siswa masuk pukul 07:00 WIB.
                        </p>
                    </div>

                    <div class="pt-2 text-xs text-slate-500 space-y-2">
                        <div class="flex items-center justify-between py-1.5 border-b border-slate-100">
                            <span>Status Masuk / Libur:</span>
                            <strong id="detailStatusMasuk" class="text-emerald-600 font-bold">Masuk Sekolah</strong>
                        </div>
                        <div class="flex items-center justify-between py-1.5 border-b border-slate-100">
                            <span>Sasaran Kelas:</span>
                            <span id="detailSasaran" class="text-slate-700 font-semibold">Semua Siswa (Kelas 1 - 6)</span>
                        </div>
                        <div class="flex items-center justify-between py-1.5">
                            <span>Keterangan Sekolah:</span>
                            <span id="detailKeterangan" class="text-slate-700 font-semibold">KBM Efektif</span>
                        </div>
                    </div>
                </div>

                <div class="mt-5 p-3.5 rounded-2xl bg-blue-50/70 border border-blue-100 text-xs text-blue-900 flex items-start gap-2.5">
                    <i class="fa-solid fa-lightbulb text-blue-500 mt-0.5"></i>
                    <p class="leading-relaxed text-[11px]">
                        <strong>Petunjuk:</strong> Klik atau sentuh tanggal manapun pada kalender di sebelah kiri untuk melihat status libur dan jadwal kegiatan sekolah secara instan.
                    </p>
                </div>
            </div>

            <!-- Quick Summary Card: Bulan Ini -->
            <div class="bg-navy-950 text-white rounded-3xl p-6 shadow-md relative overflow-hidden space-y-4">
                <div class="flex items-center justify-between">
                    <h4 class="font-bold text-sm text-amber-400 flex items-center gap-2">
                        <i class="fa-solid fa-bell"></i>
                        <span>Agenda Terdekat Bulan Ini</span>
                    </h4>
                    <span class="text-[10px] text-slate-400 font-mono">SDN Kampung Bayur</span>
                </div>
                
                <div id="upcomingEventsList" class="space-y-2.5 text-xs">
                    <!-- Dynamically populated -->
                </div>
            </div>

        </div>

    </div>

    <!-- Summary Table of All Events & Holidays -->
    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-sm overflow-hidden">
        <div class="p-6 bg-slate-50 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h3 class="font-bold text-slate-900 text-base flex items-center gap-2">
                    <i class="fa-solid fa-list-check text-amber-500"></i>
                    <span>Tabel Jadwal Semester & Daftar Hari Libur Resmi 2026/2027</span>
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">Daftar lengkap tanggal merah, cuti/libur semester, dan agenda penting sekolah</p>
            </div>
            
            <!-- Filter Tabs -->
            <div class="flex flex-wrap items-center gap-1.5 text-xs">
                <button type="button" onclick="filterTable('all')" id="btnFilterAll" class="px-3 py-1.5 rounded-xl font-bold bg-navy-900 text-white transition">
                    Semua
                </button>
                <button type="button" onclick="filterTable('libur_nasional')" id="btnFilterNasional" class="px-3 py-1.5 rounded-xl font-bold bg-slate-100 hover:bg-slate-200 text-slate-700 transition">
                    🔴 Tanggal Merah
                </button>
                <button type="button" onclick="filterTable('libur_sekolah')" id="btnFilterSekolah" class="px-3 py-1.5 rounded-xl font-bold bg-slate-100 hover:bg-slate-200 text-slate-700 transition">
                    🟠 Libur Sekolah
                </button>
                <button type="button" onclick="filterTable('agenda')" id="btnFilterAgenda" class="px-3 py-1.5 rounded-xl font-bold bg-slate-100 hover:bg-slate-200 text-slate-700 transition">
                    🔵 Agenda & Ujian
                </button>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left" id="eventsTable">
                <thead class="bg-slate-100/70 text-slate-500 uppercase tracking-wider font-bold">
                    <tr>
                        <th class="py-3 px-6">Bulan & Tanggal</th>
                        <th class="py-3 px-6">Kegiatan / Agenda / Hari Libur</th>
                        <th class="py-3 px-6">Kategori</th>
                        <th class="py-3 px-6">Sasaran</th>
                        <th class="py-3 px-6">Status KBM</th>
                    </tr>
                </thead>
                <tbody id="eventsTableBody" class="divide-y divide-slate-100 text-slate-700">
                    <!-- Populated dynamically via JS from master data -->
                </tbody>
            </table>
        </div>
    </div>

</div>

@push('scripts')
<script>
    // Master Dataset: Tanggal Merah Nasional & Libur Sekolah & Agenda 2026/2027
    const masterEvents = [
        // Juli 2026
        { start: '2026-07-14', end: '2026-07-16', dateText: '14 - 16 Juli 2026', title: 'Masa Pengenalan Lingkungan Sekolah (MPLS)', category: 'agenda', target: 'Siswa Baru Kelas 1', statusKbm: 'KBM MPLS', desc: 'Pengenalan lingkungan sekolah, guru, dan teman baru bagi siswa kelas 1.' },
        { start: '2026-07-17', end: '2026-07-17', dateText: '17 Juli 2026', title: 'Tahun Baru Islam 1448 H', category: 'libur_nasional', target: 'Semua Siswa & Guru', statusKbm: 'Libur Sekolah', desc: 'Hari libur nasional memperingati Tahun Baru Hijriyah 1448 H.' },
        
        // Agustus 2026
        { start: '2026-08-17', end: '2026-08-17', dateText: '17 Agustus 2026', title: 'Upacara HUT Kemerdekaan RI ke-81', category: 'agenda', target: 'Semua Kelas & Guru', statusKbm: 'Upacara Bendera', desc: 'Pelaksanaan upacara bendera memperingati HUT Proklamasi Kemerdekaan Republik Indonesia.' },
        { start: '2026-08-25', end: '2026-08-25', dateText: '25 Agustus 2026', title: 'Maulid Nabi Muhammad SAW', category: 'libur_nasional', target: 'Semua Siswa & Guru', statusKbm: 'Libur Sekolah', desc: 'Hari libur nasional memperingati kelahiran Nabi Muhammad SAW.' },

        // Oktober 2026
        { start: '2026-10-26', end: '2026-10-29', dateText: '26 - 29 Oktober 2026', title: 'Pelaksanaan Utama ANBK Jenjang SD', category: 'agenda', target: 'Siswa Kelas 5', statusKbm: 'KBM Penyesuaian', desc: 'Asesmen Nasional Berbasis Komputer (ANBK) untuk mengukur kompetensi literasi dan numerasi.' },

        // Desember 2026
        { start: '2026-12-01', end: '2026-12-08', dateText: '01 - 08 Desember 2026', title: 'Penilaian Akhir Semester (PAS) Ganjil', category: 'agenda', target: 'Kelas 1 s/d 6', statusKbm: 'Pekan Ujian', desc: 'Evaluasi hasil belajar siswa semester ganjil tahun pelajaran 2026/2027.' },
        { start: '2026-12-18', end: '2026-12-18', dateText: '18 Desember 2026', title: 'Pembagian Rapor Semester Ganjil', category: 'agenda', target: 'Wali Murid & Siswa', statusKbm: 'Pengambilan Rapor', desc: 'Penerimaan Buku Laporan Hasil Belajar oleh orang tua/wali murid di ruang kelas.' },
        { start: '2026-12-21', end: '2027-01-02', dateText: '21 Des 2026 - 02 Jan 2027', title: 'Libur Akhir Semester Ganjil', category: 'libur_sekolah', target: 'Seluruh Siswa', statusKbm: 'Libur Semester', desc: 'Libur semester ganjil bagi seluruh siswa SDN Kampung Bayur.' },
        { start: '2026-12-25', end: '2026-12-25', dateText: '25 Desember 2026', title: 'Hari Raya Natal', category: 'libur_nasional', target: 'Semua Siswa & Guru', statusKbm: 'Libur Sekolah', desc: 'Hari libur nasional memperingati Hari Raya Natal.' },

        // Januari 2027
        { start: '2027-01-01', end: '2027-01-01', dateText: '01 Januari 2027', title: 'Tahun Baru Masehi 2027', category: 'libur_nasional', target: 'Semua Siswa & Guru', statusKbm: 'Libur Sekolah', desc: 'Hari libur nasional Tahun Baru 2027.' },
        { start: '2027-01-04', end: '2027-01-04', dateText: '04 Januari 2027', title: 'Hari Pertama Masuk Semester Genap', category: 'agenda', target: 'Semua Siswa & Guru', statusKbm: 'KBM Efektif', desc: 'Awal kegiatan belajar mengajar semester genap tahun pelajaran 2026/2027.' },
        { start: '2027-01-06', end: '2027-01-06', dateText: '06 Januari 2027', title: 'Isra Mi\'raj Nabi Muhammad SAW', category: 'libur_nasional', target: 'Semua Siswa & Guru', statusKbm: 'Libur Sekolah', desc: 'Hari libur nasional memperingati peristiwa Isra Mi\'raj Nabi Muhammad SAW.' },

        // Februari 2027
        { start: '2027-02-06', end: '2027-02-06', dateText: '06 Februari 2027', title: 'Tahun Baru Imlek 2578 Kongzili', category: 'libur_nasional', target: 'Semua Siswa & Guru', statusKbm: 'Libur Sekolah', desc: 'Hari libur nasional perayaan Tahun Baru Imlek.' },
        { start: '2027-02-15', end: '2027-02-18', dateText: '15 - 18 Februari 2027', title: 'Libur Khusus Awal Ramadhan 1448 H', category: 'libur_sekolah', target: 'Seluruh Siswa', statusKbm: 'Libur Awal Puasa', desc: 'Libur menyambut permulaan ibadah puasa bulan suci Ramadhan 1448 H.' },

        // Maret 2027
        { start: '2027-03-09', end: '2027-03-09', dateText: '09 Maret 2027', title: 'Hari Raya Nyepi Tahun Baru Saka 1949', category: 'libur_nasional', target: 'Semua Siswa & Guru', statusKbm: 'Libur Sekolah', desc: 'Hari libur nasional Hari Raya Nyepi bagi umat Hindu.' },
        { start: '2027-03-10', end: '2027-03-11', dateText: '10 - 11 Maret 2027', title: 'Hari Raya Idul Fitri 1448 H (1 & 2 Syawal)', category: 'libur_nasional', target: 'Semua Siswa & Guru', statusKbm: 'Libur Sekolah', desc: 'Hari libur nasional perayaan Hari Raya Idul Fitri 1448 H.' },
        { start: '2027-03-12', end: '2027-03-20', dateText: '12 - 20 Maret 2027', title: 'Libur Cuti Bersama Idul Fitri 1448 H', category: 'libur_sekolah', target: 'Seluruh Siswa & Guru', statusKbm: 'Libur Lebaran', desc: 'Libur hari raya Idul Fitri dan cuti bersama bagi siswa dan tenaga pendidik.' },
        { start: '2027-03-26', end: '2027-03-26', dateText: '26 Maret 2027', title: 'Wafat Yesus Kristus (Jumat Agung)', category: 'libur_nasional', target: 'Semua Siswa & Guru', statusKbm: 'Libur Sekolah', desc: 'Hari libur nasional memperingati Wafat Yesus Kristus.' },
        { start: '2027-03-29', end: '2027-04-02', dateText: '29 Maret - 02 April 2027', title: 'Penilaian Tengah Semester (PTS) Genap', category: 'agenda', target: 'Kelas 1 s/d 6', statusKbm: 'Pekan Ujian', desc: 'Evaluasi capaian belajar siswa pada pertengahan semester genap.' },

        // Mei 2027
        { start: '2027-05-01', end: '2027-05-01', dateText: '01 Mei 2027', title: 'Hari Buruh Internasional', category: 'libur_nasional', target: 'Semua Siswa & Guru', statusKbm: 'Libur Sekolah', desc: 'Hari libur nasional memperingati Hari Buruh sedunia.' },
        { start: '2027-05-06', end: '2027-05-06', dateText: '06 Mei 2027', title: 'Kenaikan Yesus Kristus', category: 'libur_nasional', target: 'Semua Siswa & Guru', statusKbm: 'Libur Sekolah', desc: 'Hari libur nasional memperingati Kenaikan Yesus Kristus.' },
        { start: '2027-05-17', end: '2027-05-17', dateText: '17 Mei 2027', title: 'Hari Raya Waisak 2571 BE', category: 'libur_nasional', target: 'Semua Siswa & Guru', statusKbm: 'Libur Sekolah', desc: 'Hari libur nasional Hari Raya Waisak.' },
        { start: '2027-05-24', end: '2027-05-29', dateText: '24 - 29 Mei 2027', title: 'Penilaian Akhir Tahun (PAT) / Ujian Kenaikan Kelas', category: 'agenda', target: 'Kelas 1 s/d 6', statusKbm: 'Pekan Ujian Akhir', desc: 'Penilaian akhir tahun untuk penentuan kelulusan dan kenaikan kelas.' },

        // Juni 2027
        { start: '2027-06-01', end: '2027-06-01', dateText: '01 Juni 2027', title: 'Hari Lahir Pancasila', category: 'libur_nasional', target: 'Semua Siswa & Guru', statusKbm: 'Libur Sekolah', desc: 'Hari libur nasional memperingati kelahiran dasar negara Pancasila.' },
        { start: '2027-06-17', end: '2027-06-17', dateText: '17 Juni 2027', title: 'Hari Raya Idul Adha 1448 H', category: 'libur_nasional', target: 'Semua Siswa & Guru', statusKbm: 'Libur Sekolah', desc: 'Hari libur nasional Hari Raya Qurban Idul Adha.' },
        { start: '2027-06-25', end: '2027-06-25', dateText: '25 Juni 2027', title: 'Pembagian Rapor Semester Genap / Kenaikan Kelas', category: 'agenda', target: 'Wali Murid & Siswa', statusKbm: 'Pengambilan Rapor', desc: 'Penyerahan hasil belajar dan pengumuman kenaikan kelas bagi siswa kelas 1-5 dan kelulusan kelas 6.' },
        { start: '2027-06-28', end: '2027-07-10', dateText: '28 Juni - 10 Juli 2027', title: 'Libur Akhir Tahun Pelajaran (Libur Kenaikan Kelas)', category: 'libur_sekolah', target: 'Seluruh Siswa', statusKbm: 'Libur Panjang', desc: 'Libur kenaikan kelas menjelang dimulainya tahun ajaran baru 2027/2028.' },
    ];

    // Waktu server (WIB) sebagai acuan agar tanggal & jam tetap akurat
    const serverNowMs = new Date('{{ $now->toIso8601String() }}').getTime();
    const clockOffsetMs = serverNowMs - Date.now();

    function getNowWIB() {
        return new Date(Date.now() + clockOffsetMs);
    }

    const wibDateKeyFormatter = new Intl.DateTimeFormat('en-CA', {
        timeZone: 'Asia/Jakarta', year: 'numeric', month: '2-digit', day: '2-digit'
    });

    function getTodayKey() {
        const parts = {};
        wibDateKeyFormatter.formatToParts(getNowWIB()).forEach(p => { parts[p.type] = p.value; });
        return `${parts.year}-${parts.month}-${parts.day}`;
    }

    // Current State for Interactive Calendar (default: hari ini)
    const TODAY_KEY = getTodayKey();
    let currentYear = parseInt(TODAY_KEY.slice(0, 4));
    let currentMonth = parseInt(TODAY_KEY.slice(5, 7)) - 1;
    let selectedDateString = TODAY_KEY;

    const monthNamesIndo = [
        'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    const dayNamesIndo = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

    // Jam real-time WIB
    const clockDateFormatter = new Intl.DateTimeFormat('id-ID', {
        timeZone: 'Asia/Jakarta', weekday: 'long', day: 'numeric', month: 'long', year: 'numeric'
    });
    const clockTimeFormatter = new Intl.DateTimeFormat('id-ID', {
        timeZone: 'Asia/Jakarta', hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false
    });

    function updateClock() {
        const el = document.getElementById('liveClock');
        if (!el) return;
        const now = getNowWIB();
        const time = clockTimeFormatter.format(now).replace(/\./g, ':');
        el.textContent = `${clockDateFormatter.format(now)} • ${time} WIB`;
    }

    // Helper: format YYYY-MM-DD
    function formatDateKey(year, month, day) {
        const m = String(month + 1).padStart(2, '0');
        const d = String(day).padStart(2, '0');
        return `${year}-${m}-${d}`;
    }

    // Helper: find event on a specific date
    function getEventForDate(dateStr) {
        return masterEvents.find(e => dateStr >= e.start && dateStr <= e.end);
    }

    // Render Calendar
    function renderCalendar() {
        const grid = document.getElementById('calendarDaysGrid');
        grid.innerHTML = '';

        document.getElementById('calendarMonthYear').textContent = `${monthNamesIndo[currentMonth]} ${currentYear}`;
        
        const monthKey = `${currentYear}-${String(currentMonth + 1).padStart(2, '0')}`;
        const select = document.getElementById('monthSelect');
        if (select) select.value = monthKey;

        // First day of month (0 = Minggu, 1 = Senin, ...)
        const firstDayIndex = new Date(currentYear, currentMonth, 1).getDay();
        const daysInMonth = new Date(currentYear, currentMonth + 1, 0).getDate();
        const daysInPrevMonth = new Date(currentYear, currentMonth, 0).getDate();

        // Empty / previous month padded slots
        for (let i = firstDayIndex - 1; i >= 0; i--) {
            const prevDay = daysInPrevMonth - i;
            const slot = document.createElement('div');
            slot.className = 'py-2 sm:py-3 text-center text-slate-300 text-xs font-semibold select-none opacity-40';
            slot.textContent = prevDay;
            grid.appendChild(slot);
        }

        // Real Days of the month
        for (let day = 1; day <= daysInMonth; day++) {
            const dateStr = formatDateKey(currentYear, currentMonth, day);
            const dateObj = new Date(currentYear, currentMonth, day);
            const dayOfWeek = dateObj.getDay(); // 0 is Minggu
            const isSunday = (dayOfWeek === 0);
            const isToday = (dateStr === TODAY_KEY);
            const isSelected = (dateStr === selectedDateString);

            const event = getEventForDate(dateStr);

            const dayCell = document.createElement('button');
            dayCell.type = 'button';
            dayCell.onclick = () => selectDate(dateStr);

            // Base style: like an iPhone/Android calendar tile
            let cellClasses = 'relative p-1.5 sm:p-2 rounded-2xl flex flex-col items-center justify-between min-h-[58px] sm:min-h-[68px] transition duration-150 active:scale-95 text-left border ';

            if (isSelected) {
                cellClasses += 'ring-2 ring-navy-900 shadow-md scale-105 z-10 ';
            }

            // Determine badge and color theme based on event category or Sunday
            let badgeHtml = '';
            if (event) {
                if (event.category === 'libur_nasional') {
                    cellClasses += 'bg-rose-50/90 border-rose-200 text-rose-700 hover:bg-rose-100 ';
                    badgeHtml = '<span class="w-full text-[9px] font-black truncate bg-rose-600 text-white rounded-md px-1 py-0.5 text-center mt-1">Libur</span>';
                } else if (event.category === 'libur_sekolah') {
                    cellClasses += 'bg-amber-50/90 border-amber-200 text-amber-800 hover:bg-amber-100 ';
                    badgeHtml = '<span class="w-full text-[9px] font-bold truncate bg-amber-500 text-white rounded-md px-1 py-0.5 text-center mt-1">Libur KBM</span>';
                } else if (event.category === 'agenda') {
                    cellClasses += 'bg-blue-50/90 border-blue-200 text-blue-800 hover:bg-blue-100 ';
                    badgeHtml = '<span class="w-full text-[9px] font-bold truncate bg-blue-600 text-white rounded-md px-1 py-0.5 text-center mt-1">Agenda</span>';
                }
            } else if (isSunday) {
                cellClasses += 'bg-rose-50/40 border-rose-100/60 text-rose-600 hover:bg-rose-50 ';
                badgeHtml = '<span class="text-[9px] text-rose-500 font-bold mt-1">Ahad</span>';
            } else {
                cellClasses += 'bg-white border-slate-100 text-slate-800 hover:bg-slate-50 ';
                badgeHtml = '<span class="text-[9px] text-slate-400 mt-1">Masuk</span>';
            }

            if (isToday) {
                cellClasses += ' border-amber-400 font-extrabold shadow-xs ';
            }

            dayCell.className = cellClasses;

            // Day number + today indicator
            let topHtml = `<span class="text-xs sm:text-sm font-black ${isSunday || (event && event.category === 'libur_nasional') ? 'text-rose-600' : 'text-slate-900'}">${day}</span>`;
            if (isToday) {
                topHtml = `<span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-amber-400 text-slate-950 text-xs font-black">${day}</span>`;
            }

            dayCell.innerHTML = `
                <div class="w-full flex items-center justify-between">
                    ${topHtml}
                    ${isToday ? '<span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>' : ''}
                </div>
                ${badgeHtml}
            `;

            grid.appendChild(dayCell);
        }

        renderUpcomingEvents();
    }

    // Select date action
    function selectDate(dateStr) {
        selectedDateString = dateStr;
        renderCalendar();
        updateDetailPanel(dateStr);
    }

    // Update Detail Panel with selected date info
    function updateDetailPanel(dateStr) {
        const parts = dateStr.split('-');
        const y = parseInt(parts[0]);
        const m = parseInt(parts[1]) - 1;
        const d = parseInt(parts[2]);
        const dateObj = new Date(y, m, d);
        const dayOfWeek = dateObj.getDay();
        const isSunday = (dayOfWeek === 0);

        const formatted = `${dayNamesIndo[dayOfWeek]}, ${d} ${monthNamesIndo[m]} ${y}`;
        document.getElementById('detailDateFormatted').textContent = formatted;

        const event = getEventForDate(dateStr);
        const badge = document.getElementById('detailBadge');
        const eventTitle = document.getElementById('detailEventTitle');
        const eventDesc = document.getElementById('detailEventDesc');
        const statusMasuk = document.getElementById('detailStatusMasuk');
        const sasaran = document.getElementById('detailSasaran');
        const keterangan = document.getElementById('detailKeterangan');
        const eventBox = document.getElementById('detailEventBox');

        if (event) {
            if (event.category === 'libur_nasional') {
                badge.className = 'px-3 py-1 rounded-full text-[10px] font-black bg-rose-100 text-rose-800 border border-rose-300';
                badge.textContent = 'TANGGAL MERAH / LIBUR NASIONAL';

                eventBox.className = 'p-4 rounded-2xl bg-rose-50 border border-rose-200 space-y-1.5';
                eventTitle.innerHTML = `<i class="fa-solid fa-flag text-rose-600"></i> <span class="text-rose-900">${event.title}</span>`;
                eventDesc.textContent = event.desc;
                eventDesc.className = 'text-xs text-rose-800/80 leading-relaxed';

                statusMasuk.className = 'text-rose-600 font-black';
                statusMasuk.textContent = 'LIBUR SEKOLAH (Tidak Ada KBM)';
                sasaran.textContent = event.target;
                keterangan.textContent = 'Libur Resmi Pemerintah';
            } else if (event.category === 'libur_sekolah') {
                badge.className = 'px-3 py-1 rounded-full text-[10px] font-black bg-amber-100 text-amber-800 border border-amber-300';
                badge.textContent = 'LIBUR SEKOLAH / SEMESTER';

                eventBox.className = 'p-4 rounded-2xl bg-amber-50 border border-amber-200 space-y-1.5';
                eventTitle.innerHTML = `<i class="fa-solid fa-umbrella-beach text-amber-600"></i> <span class="text-amber-900">${event.title}</span>`;
                eventDesc.textContent = event.desc;
                eventDesc.className = 'text-xs text-amber-800/80 leading-relaxed';

                statusMasuk.className = 'text-amber-700 font-black';
                statusMasuk.textContent = 'LIBUR SEMESTER / KHUSUS';
                sasaran.textContent = event.target;
                keterangan.textContent = event.statusKbm;
            } else if (event.category === 'agenda') {
                badge.className = 'px-3 py-1 rounded-full text-[10px] font-black bg-blue-100 text-blue-800 border border-blue-300';
                badge.textContent = 'AGENDA SEKOLAH & PEKAN UJIAN';

                eventBox.className = 'p-4 rounded-2xl bg-blue-50 border border-blue-200 space-y-1.5';
                eventTitle.innerHTML = `<i class="fa-solid fa-calendar-check text-blue-600"></i> <span class="text-blue-900">${event.title}</span>`;
                eventDesc.textContent = event.desc;
                eventDesc.className = 'text-xs text-blue-800/80 leading-relaxed';

                statusMasuk.className = 'text-blue-700 font-black';
                statusMasuk.textContent = 'MASUK SEKOLAH (Ada Agenda Khusus)';
                sasaran.textContent = event.target;
                keterangan.textContent = event.statusKbm;
            }
        } else if (isSunday) {
            badge.className = 'px-3 py-1 rounded-full text-[10px] font-black bg-rose-100 text-rose-800 border border-rose-300';
            badge.textContent = 'HARI MINGGU (LIBUR PEKANAN)';

            eventBox.className = 'p-4 rounded-2xl bg-rose-50/70 border border-rose-200 space-y-1.5';
            eventTitle.innerHTML = `<i class="fa-solid fa-mug-hot text-rose-600"></i> <span class="text-rose-900">Libur Akhir Pekan (Ahad)</span>`;
            eventDesc.textContent = 'Hari Minggu adalah hari libur mingguan untuk seluruh siswa dan dewan guru.';
            eventDesc.className = 'text-xs text-rose-800/80 leading-relaxed';

            statusMasuk.className = 'text-rose-600 font-black';
            statusMasuk.textContent = 'LIBUR AKHIR PEKAN';
            sasaran.textContent = 'Semua Siswa & Tenaga Pendidik';
            keterangan.textContent = 'Libur Mingguan';
        } else {
            badge.className = 'px-3 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200';
            badge.textContent = 'HARI EFEKTIF SEKOLAH';

            eventBox.className = 'p-4 rounded-2xl bg-slate-100 border border-slate-200 space-y-1.5';
            eventTitle.innerHTML = `<i class="fa-solid fa-school text-emerald-600"></i> <span class="text-slate-800">Kegiatan Belajar Mengajar (KBM) Normal</span>`;
            eventDesc.textContent = 'Seluruh murid masuk sekolah sesuai jadwal kelas masing-masing. Jam presensi 07:00 WIB.';
            eventDesc.className = 'text-xs text-slate-600 leading-relaxed';

            statusMasuk.className = 'text-emerald-600 font-bold';
            statusMasuk.textContent = 'MASUK SEKOLAH (KBM Efektif)';
            sasaran.textContent = 'Semua Siswa (Kelas 1 - 6)';
            keterangan.textContent = 'Pukul 07:00 - 13:00 WIB';
        }
    }

    // Change Month
    function changeMonth(delta) {
        currentMonth += delta;
        if (currentMonth < 0) {
            currentMonth = 11;
            currentYear--;
        } else if (currentMonth > 11) {
            currentMonth = 0;
            currentYear++;
        }
        renderCalendar();
    }

    function jumpToMonth(value) {
        const parts = value.split('-');
        currentYear = parseInt(parts[0]);
        currentMonth = parseInt(parts[1]) - 1;
        renderCalendar();
    }

    function goToToday() {
        const key = getTodayKey();
        currentYear = parseInt(key.slice(0, 4));
        currentMonth = parseInt(key.slice(5, 7)) - 1;
        selectedDateString = key;
        renderCalendar();
        updateDetailPanel(key);
    }

    // Render Upcoming Events in Card
    function renderUpcomingEvents() {
        const container = document.getElementById('upcomingEventsList');
        const monthKey = `${currentYear}-${String(currentMonth + 1).padStart(2, '0')}`;
        
        // Find events in or around this month
        const filtered = masterEvents.filter(e => e.start.startsWith(monthKey) || e.end.startsWith(monthKey));

        if (filtered.length === 0) {
            container.innerHTML = `
                <div class="p-3 bg-white/5 rounded-xl border border-white/10 text-slate-400 text-center">
                    Tidak ada tanggal merah atau agenda khusus di bulan ${monthNamesIndo[currentMonth]} ${currentYear}. KBM berjalan efektif.
                </div>
            `;
            return;
        }

        container.innerHTML = filtered.map(item => {
            let badgeBg = 'bg-blue-500/20 text-blue-300 border-blue-500/30';
            if (item.category === 'libur_nasional') badgeBg = 'bg-rose-500/20 text-rose-300 border-rose-500/30';
            if (item.category === 'libur_sekolah') badgeBg = 'bg-amber-500/20 text-amber-300 border-amber-500/30';

            return `
                <div class="p-3 rounded-2xl bg-white/5 border border-white/10 hover:bg-white/10 transition cursor-pointer" onclick="selectDate('${item.start}')">
                    <div class="flex items-center justify-between mb-1">
                        <span class="font-mono font-bold text-[11px] text-amber-400">${item.dateText}</span>
                        <span class="px-2 py-0.5 rounded-full text-[9px] font-bold border ${badgeBg}">${item.statusKbm}</span>
                    </div>
                    <div class="font-bold text-white text-xs">${item.title}</div>
                    <div class="text-[11px] text-slate-400 mt-0.5">${item.desc}</div>
                </div>
            `;
        }).join('');
    }

    // Populate & Filter the Table
    let currentFilter = 'all';
    function filterTable(category) {
        currentFilter = category;
        
        // Update filter tab buttons
        document.querySelectorAll('[id^="btnFilter"]').forEach(btn => {
            btn.className = 'px-3 py-1.5 rounded-xl font-bold bg-slate-100 hover:bg-slate-200 text-slate-700 transition';
        });

        if (category === 'all') document.getElementById('btnFilterAll').className = 'px-3 py-1.5 rounded-xl font-bold bg-navy-900 text-white transition';
        if (category === 'libur_nasional') document.getElementById('btnFilterNasional').className = 'px-3 py-1.5 rounded-xl font-bold bg-rose-600 text-white transition';
        if (category === 'libur_sekolah') document.getElementById('btnFilterSekolah').className = 'px-3 py-1.5 rounded-xl font-bold bg-amber-500 text-white transition';
        if (category === 'agenda') document.getElementById('btnFilterAgenda').className = 'px-3 py-1.5 rounded-xl font-bold bg-blue-600 text-white transition';

        const tbody = document.getElementById('eventsTableBody');
        const data = (category === 'all') ? masterEvents : masterEvents.filter(e => e.category === category);

        tbody.innerHTML = data.map(item => {
            let catBadge = '';
            let kbmBadge = '';

            if (item.category === 'libur_nasional') {
                catBadge = '<span class="px-2.5 py-0.5 rounded-full bg-rose-100 text-rose-800 text-[10px] font-black border border-rose-200">🔴 Tanggal Merah Nasional</span>';
                kbmBadge = '<span class="px-2 py-0.5 rounded-full bg-rose-50 text-rose-700 text-[10px] font-bold">Libur KBM</span>';
            } else if (item.category === 'libur_sekolah') {
                catBadge = '<span class="px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[10px] font-bold border border-amber-200">🟠 Libur Sekolah</span>';
                kbmBadge = '<span class="px-2 py-0.5 rounded-full bg-amber-50 text-amber-700 text-[10px] font-bold">Libur Semester</span>';
            } else {
                catBadge = '<span class="px-2.5 py-0.5 rounded-full bg-blue-100 text-blue-800 text-[10px] font-bold border border-blue-200">🔵 Agenda & Ujian</span>';
                kbmBadge = '<span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-bold">Masuk Sekolah</span>';
            }

            return `
                <tr class="hover:bg-slate-50 transition cursor-pointer" onclick="selectDate('${item.start}')">
                    <td class="py-3.5 px-6 font-bold text-navy-900 font-mono">${item.dateText}</td>
                    <td class="py-3.5 px-6">
                        <div class="font-bold text-slate-800">${item.title}</div>
                        <div class="text-[11px] text-slate-400 mt-0.5">${item.desc}</div>
                    </td>
                    <td class="py-3.5 px-6">${catBadge}</td>
                    <td class="py-3.5 px-6 text-slate-600">${item.target}</td>
                    <td class="py-3.5 px-6">${kbmBadge}</td>
                </tr>
            `;
        }).join('');
    }

    // Initialize on Load
    document.addEventListener('DOMContentLoaded', () => {
        renderCalendar();
        updateDetailPanel(TODAY_KEY);
        filterTable('all');
        updateClock();
        setInterval(updateClock, 1000);
    });
</script>
@endpush
@endsection
