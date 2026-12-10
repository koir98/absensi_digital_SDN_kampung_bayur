@extends('layouts.public')

@section('title', 'Cek Kehadiran Murid - Portal Wali Murid')

@section('content')
<div class="bg-navy-950 text-white py-14 border-b border-white/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-8">
        <span class="text-xs font-bold text-amber-400 uppercase tracking-widest block mb-2">Portal Transparansi Kehadiran</span>
        <h1 class="text-3xl sm:text-4xl font-black">Cek Kehadiran Anak Anda</h1>
        <p class="text-slate-400 text-xs sm:text-sm mt-2 max-w-2xl">
            Masukkan Nomor Induk Siswa Nasional (NISN) atau NIS siswa untuk memantau waktu kedatangan di gerbang, kepulangan, dan statistik absensi bulanan secara real-time.
        </p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-8 py-16 space-y-12">
    <!-- Search Form Bar -->
    <div class="max-w-2xl mx-auto bg-white p-4 sm:p-6 rounded-3xl border border-slate-200 shadow-xl">
        <form action="{{ route('public.checkStudent') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
                <i class="fa-solid fa-id-card text-slate-400 absolute left-4 top-3.5 text-base"></i>
                <input 
                    type="text" 
                    name="keyword" 
                    value="{{ $keyword }}" 
                    required 
                    placeholder="Masukkan NISN atau NIS siswa (contoh: 0123456789)"
                    class="w-full pl-11 pr-4 py-3 rounded-2xl border border-slate-200 text-xs sm:text-sm focus:ring-2 focus:ring-amber-500 focus:outline-none font-semibold text-slate-800"
                >
            </div>
            <button type="submit" class="px-6 py-3 rounded-2xl bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-600 hover:to-amber-700 text-navy-950 font-black text-xs sm:text-sm shadow-md transition flex items-center justify-center gap-2 shrink-0">
                <i class="fa-solid fa-magnifying-glass"></i>
                <span>Cek Kehadiran</span>
            </button>
        </form>
    </div>

    @if($keyword !== '')
        @if($student)
        <!-- Data Profil Siswa & Stat Bulan Ini -->
        <div class="bg-white rounded-3xl border border-slate-200 shadow-xs p-6 sm:p-8 space-y-8">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 pb-6 border-b border-slate-100">
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 rounded-2xl bg-navy-950 text-amber-400 font-black text-2xl flex items-center justify-center shadow-lg">
                        {{ strtoupper(substr($student->nama_lengkap, 0, 1)) }}
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <h2 class="text-xl sm:text-2xl font-black text-slate-900">{{ $student->nama_lengkap }}</h2>
                            <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-bold">Aktif</span>
                        </div>
                        <p class="text-xs text-slate-500 mt-1">
                            NISN: <strong class="text-slate-800 font-mono">{{ $student->nisn }}</strong> &bull; 
                            Kelas: <strong class="text-slate-800">{{ $student->schoolClass->nama_kelas ?? '-' }}</strong> &bull; 
                            Wali Kelas: <strong class="text-slate-800">{{ $student->schoolClass->waliKelas->name ?? '-' }}</strong>
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <span class="px-3 py-1.5 rounded-xl bg-slate-100 text-slate-600 text-xs font-semibold">
                        <i class="fa-regular fa-calendar-check text-blue-600 mr-1"></i> Bulan {{ \Carbon\Carbon::now()->translatedFormat('F Y') }}
                    </span>
                </div>
            </div>

            <!-- 4 Statistik Kotak -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-100 text-center">
                    <span class="text-xs text-emerald-700 font-semibold block mb-0.5">Total Hadir</span>
                    <span class="text-2xl font-black text-emerald-900">{{ $monthlyStats['hadir'] }}</span>
                    <span class="text-[10px] text-emerald-600 block mt-0.5">Hari bulan ini</span>
                </div>
                <div class="p-4 rounded-2xl bg-blue-50 border border-blue-100 text-center">
                    <span class="text-xs text-blue-700 font-semibold block mb-0.5">Izin Terdata</span>
                    <span class="text-2xl font-black text-blue-900">{{ $monthlyStats['izin'] }}</span>
                    <span class="text-[10px] text-blue-600 block mt-0.5">Hari bulan ini</span>
                </div>
                <div class="p-4 rounded-2xl bg-amber-50 border border-amber-100 text-center">
                    <span class="text-xs text-amber-700 font-semibold block mb-0.5">Sakit</span>
                    <span class="text-2xl font-black text-amber-900">{{ $monthlyStats['sakit'] }}</span>
                    <span class="text-[10px] text-amber-600 block mt-0.5">Hari bulan ini</span>
                </div>
                <div class="p-4 rounded-2xl bg-rose-50 border border-rose-100 text-center">
                    <span class="text-xs text-rose-700 font-semibold block mb-0.5">Tanpa Keterangan</span>
                    <span class="text-2xl font-black text-rose-900">{{ $monthlyStats['alpa'] }}</span>
                    <span class="text-[10px] text-rose-600 block mt-0.5">Hari bulan ini</span>
                </div>
            </div>

            <!-- Tabel Riwayat Kehadiran 30 Hari Terakhir -->
            <div>
                <h3 class="font-bold text-sm text-slate-900 mb-3">Histori 30 Hari Terakhir</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-xs text-left">
                        <thead class="bg-slate-50 text-slate-500 uppercase tracking-wider font-bold">
                            <tr>
                                <th class="py-3 px-4">Hari & Tanggal</th>
                                <th class="py-3 px-4">Jam Masuk</th>
                                <th class="py-3 px-4">Jam Pulang</th>
                                <th class="py-3 px-4">Status</th>
                                <th class="py-3 px-4">Metode Absen</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700">
                            @forelse($attendances as $att)
                            <tr class="hover:bg-slate-50">
                                <td class="py-3 px-4 font-semibold text-slate-900">
                                    {{ \Carbon\Carbon::parse($att->tanggal)->translatedFormat('l, d F Y') }}
                                </td>
                                <td class="py-3 px-4 font-mono">{{ $att->jam_masuk ?? '-' }}</td>
                                <td class="py-3 px-4 font-mono">{{ $att->jam_pulang ?? '-' }}</td>
                                <td class="py-3 px-4">
                                    @if($att->status === 'hadir')
                                        <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-bold">Hadir</span>
                                    @elseif($att->status === 'terlambat')
                                        <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[10px] font-bold">Terlambat</span>
                                    @elseif($att->status === 'izin')
                                        <span class="px-2 py-0.5 rounded-full bg-blue-100 text-blue-800 text-[10px] font-bold">Izin</span>
                                    @elseif($att->status === 'sakit')
                                        <span class="px-2 py-0.5 rounded-full bg-purple-100 text-purple-800 text-[10px] font-bold">Sakit</span>
                                    @else
                                        <span class="px-2 py-0.5 rounded-full bg-rose-100 text-rose-800 text-[10px] font-bold">Alpa</span>
                                    @endif
                                </td>
                                <td class="py-3 px-4 text-slate-500">
                                    <span class="inline-flex items-center gap-1">
                                        <i class="fa-solid fa-qrcode text-amber-500"></i> Scan QR Gate
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="py-6 text-center text-slate-400">Belum ada catatan presensi dalam 30 hari terakhir.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @else
        <!-- Siswa Tidak Ditemukan -->
        <div class="bg-rose-50 border border-rose-200 text-rose-900 p-8 rounded-3xl text-center max-w-xl mx-auto space-y-3">
            <div class="w-14 h-14 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center text-2xl mx-auto">
                <i class="fa-solid fa-user-xmark"></i>
            </div>
            <h3 class="text-base font-bold">Data Siswa Tidak Ditemukan</h3>
            <p class="text-xs text-rose-700 leading-relaxed">
                Tidak ada siswa yang terdaftar dengan kata kunci <strong>"{{ $keyword }}"</strong>. Pastikan Anda memasukkan nomor NISN atau NIS yang valid.
            </p>
        </div>
        @endif
    @endif
</div>
@endsection
