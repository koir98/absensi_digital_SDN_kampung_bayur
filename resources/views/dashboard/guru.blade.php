@extends('layouts.app')

@section('title', 'Dashboard Guru - ' . ($managedClass->nama_kelas ?? 'Portal'))
@section('page-title', 'Dashboard Guru ' . ($managedClass->nama_kelas ?? ''))

@section('content')
<div class="space-y-6">

    <!-- Welcome Hero Card Khusus Guru Sesuai Akun Login -->
    <div class="bg-gradient-to-r from-navy-950 via-navy-900 to-slate-900 rounded-3xl p-6 sm:p-8 text-white shadow-xl relative overflow-hidden border border-white/10">
        <div class="absolute -right-20 -bottom-20 w-80 h-80 bg-amber-500/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="space-y-2 max-w-xl">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-500/20 text-amber-300 text-xs font-bold border border-amber-500/30">
                        <i class="fa-solid fa-chalkboard-user"></i>
                        Wali {{ $managedClass->nama_kelas ?? 'Kelas' }}
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/10 backdrop-blur-md text-slate-300 text-xs font-bold border border-white/10">
                        <i class="fa-regular fa-calendar-check"></i>
                        {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
                    </span>
                </div>
                <h2 class="text-2xl sm:text-3xl font-black tracking-tight text-white">
                    Selamat Datang, {{ $user->name }}
                </h2>
                <p class="text-slate-300 text-xs sm:text-sm leading-relaxed">
                    Portal Khusus Wali {{ $managedClass->nama_kelas ?? 'Kelas' }} &bull; Anda memiliki hak akses penuh untuk mengelola absensi dan data siswa di rombel ini.
                </p>
            </div>

            <!-- Quick Action Buttons Khusus Kelas Ini -->
            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('attendance.student.index') }}" class="px-5 py-3 rounded-2xl bg-amber-500 hover:bg-amber-600 text-navy-950 font-black text-xs sm:text-sm shadow-xl shadow-amber-500/20 transition flex items-center gap-2">
                    <i class="fa-solid fa-list-check text-base"></i>
                    <span>Input Absensi {{ $managedClass->nama_kelas ?? '' }}</span>
                </a>

                <a href="{{ route('reports.student') }}" class="px-5 py-3 rounded-2xl bg-white/10 hover:bg-white/20 text-white font-bold text-xs sm:text-sm border border-white/20 transition flex items-center gap-2">
                    <i class="fa-solid fa-file-invoice"></i>
                    <span>Rekap & Unduh Laporan</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Ringkasan Statistik Siswa Kelas Ini Hari Ini -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 sm:gap-4">
        <!-- 1. Total Siswa Kelas -->
        <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-xs text-center">
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Total Siswa</span>
            <div class="text-2xl font-black text-slate-900 mt-1">{{ $totalStudents }}</div>
            <span class="text-[10px] text-slate-500 mt-0.5 block">{{ $managedClass->nama_kelas ?? 'Kelas' }}</span>
        </div>

        <!-- 2. Hadir Hari Ini -->
        <div class="bg-white rounded-2xl p-4 border border-emerald-200 bg-emerald-50/30 shadow-xs text-center">
            <span class="text-[10px] font-bold text-emerald-700 uppercase tracking-wider block">Hadir Hari Ini</span>
            <div class="text-2xl font-black text-emerald-600 mt-1">{{ $studentStats['hadir'] }}</div>
            <span class="text-[10px] text-emerald-600 font-semibold mt-0.5 block">
                {{ $totalStudents > 0 ? round(($studentStats['hadir'] / $totalStudents) * 100) : 0 }}% Siswa
            </span>
        </div>

        <!-- 3. Sakit -->
        <div class="bg-white rounded-2xl p-4 border border-purple-200 bg-purple-50/30 shadow-xs text-center">
            <span class="text-[10px] font-bold text-purple-700 uppercase tracking-wider block">Sakit</span>
            <div class="text-2xl font-black text-purple-600 mt-1">{{ $studentStats['sakit'] }}</div>
            <span class="text-[10px] text-purple-600 font-semibold mt-0.5 block">Keterangan Sakit</span>
        </div>

        <!-- 4. Izin -->
        <div class="bg-white rounded-2xl p-4 border border-blue-200 bg-blue-50/30 shadow-xs text-center">
            <span class="text-[10px] font-bold text-blue-700 uppercase tracking-wider block">Izin</span>
            <div class="text-2xl font-black text-blue-600 mt-1">{{ $studentStats['izin'] }}</div>
            <span class="text-[10px] text-blue-600 font-semibold mt-0.5 block">Izin Orang Tua</span>
        </div>

        <!-- 5. Alfa -->
        <div class="bg-white rounded-2xl p-4 border border-rose-200 bg-rose-50/30 shadow-xs text-center">
            <span class="text-[10px] font-bold text-rose-700 uppercase tracking-wider block">Alfa</span>
            <div class="text-2xl font-black text-rose-600 mt-1">{{ $studentStats['alpa'] }}</div>
            <span class="text-[10px] text-rose-600 font-semibold mt-0.5 block">Tanpa Keterangan</span>
        </div>

        <!-- 6. Belum Absen -->
        <div class="bg-white rounded-2xl p-4 border border-amber-200 bg-amber-50/30 shadow-xs text-center">
            <span class="text-[10px] font-bold text-amber-700 uppercase tracking-wider block">Belum Terdata</span>
            <div class="text-2xl font-black text-amber-600 mt-1">{{ $studentStats['belum'] }}</div>
            <span class="text-[10px] text-amber-600 font-semibold mt-0.5 block">Perlu Diabsen</span>
        </div>
    </div>

    <!-- Grafik Kehadiran 7 Hari & Informasi Keamanan CBAC -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Grafik Tren Kehadiran 7 Hari -->
        <div class="lg:col-span-8 bg-white rounded-3xl p-6 sm:p-7 border border-slate-200 shadow-xs">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="font-black text-slate-900 text-base">Grafik Tren Kehadiran {{ $managedClass->nama_kelas ?? 'Kelas' }}</h3>
                    <p class="text-xs text-slate-400">Monitoring kehadiran siswa tepat waktu, sakit/izin, dan alfa dalam 7 hari terakhir</p>
                </div>
                <span class="px-3 py-1 bg-amber-50 text-amber-700 border border-amber-200 text-xs font-bold rounded-xl">7 Hari Terakhir</span>
            </div>
            <div class="h-64 sm:h-72">
                <canvas id="attendanceChart"></canvas>
            </div>
        </div>

        <!-- Kartu Informasi Keamanan & Hak Akses Guru -->
        <div class="lg:col-span-4 bg-white rounded-3xl p-6 sm:p-7 border border-slate-200 shadow-xs flex flex-col justify-between">
            <div>
                <h3 class="font-black text-slate-900 text-base mb-1">Status Hak Akses Anda</h3>
                <p class="text-xs text-slate-400 mb-4">Class-Based Access Control (CBAC) Aktif</p>

                <div class="space-y-3">
                    <div class="p-3.5 rounded-2xl bg-emerald-50 border border-emerald-100 text-xs text-emerald-900">
                        <div class="flex items-center gap-2 mb-1 font-bold">
                            <i class="fa-solid fa-shield-check text-emerald-600"></i>
                            <span>Diizinkan:</span>
                        </div>
                        <ul class="list-disc list-inside space-y-0.5 text-[11px] text-emerald-800">
                            <li>Kelola siswa {{ $managedClass->nama_kelas ?? 'kelas Anda' }}</li>
                            <li>Input & edit absensi {{ $managedClass->nama_kelas ?? 'kelas Anda' }}</li>
                            <li>Unduh rekapitulasi laporan absensi</li>
                            <li>Lihat statistik dan grafik harian</li>
                        </ul>
                    </div>

                    <div class="p-3.5 rounded-2xl bg-rose-50 border border-rose-100 text-xs text-rose-900">
                        <div class="flex items-center gap-2 mb-1 font-bold">
                            <i class="fa-solid fa-ban text-rose-600"></i>
                            <span>Dibatasi Secara Ketat:</span>
                        </div>
                        <ul class="list-disc list-inside space-y-0.5 text-[11px] text-rose-800">
                            <li>Tidak dapat mengakses data kelas lain</li>
                            <li>Tidak dapat masuk ke dashboard admin</li>
                            <li>Manipulasi URL kelas lain dicegah sistem</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 mt-4">
                <a href="{{ route('reports.student') }}" class="w-full py-2.5 px-3 rounded-xl bg-navy-950 hover:bg-navy-900 text-white font-bold text-xs text-center transition flex items-center justify-center gap-2">
                    <i class="fa-solid fa-file-pdf"></i>
                    <span>Unduh Rekap Absensi {{ $managedClass->nama_kelas ?? '' }} &rarr;</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Tabel Daftar Siswa Kelas Ini -->
    <div class="bg-white rounded-3xl p-6 sm:p-7 border border-slate-200 shadow-xs space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h3 class="font-black text-slate-900 text-base">Tabel Daftar Siswa {{ $managedClass->nama_kelas ?? 'Kelas' }} ({{ $classStudents->count() }} Siswa)</h3>
                <p class="text-xs text-slate-400">Daftar nama lengkap, NISN, jenis kelamin, dan status presensi hari ini</p>
            </div>
            <a href="{{ route('attendance.student.index') }}" class="px-4 py-2 rounded-xl bg-amber-500 hover:bg-amber-600 text-navy-950 font-bold text-xs flex items-center gap-1.5 transition">
                <i class="fa-solid fa-pen-to-square"></i> Input / Edit Absensi Hari Ini
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-slate-200 text-slate-400 font-bold uppercase tracking-wider bg-slate-50">
                        <th class="py-3 px-3 w-12 text-center">No</th>
                        <th class="py-3 px-3">Nama Lengkap</th>
                        <th class="py-3 px-3">NISN</th>
                        <th class="py-3 px-3">NIS</th>
                        <th class="py-3 px-3 text-center">L/P</th>
                        <th class="py-3 px-3">Nama Orang Tua</th>
                        <th class="py-3 px-3 text-center">Status Hari Ini</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-600">
                    @forelse($classStudents as $idx => $student)
                    @php
                        $att = $student->attendances->first();
                    @endphp
                    <tr class="hover:bg-slate-50 transition">
                        <td class="py-2.5 px-3 text-center font-bold text-slate-400">{{ $idx + 1 }}</td>
                        <td class="py-2.5 px-3 font-bold text-slate-900">{{ $student->nama_lengkap }}</td>
                        <td class="py-2.5 px-3 font-mono text-slate-600">{{ $student->nisn ?? '-' }}</td>
                        <td class="py-2.5 px-3 font-mono text-slate-500">{{ $student->nis ?? '-' }}</td>
                        <td class="py-2.5 px-3 text-center">
                            @if($student->jenis_kelamin === 'L')
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-100 text-blue-700">L</span>
                            @else
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-pink-100 text-pink-700">P</span>
                            @endif
                        </td>
                        <td class="py-2.5 px-3 text-slate-500">{{ $student->nama_ortu ?? '-' }}</td>
                        <td class="py-2.5 px-3 text-center">
                            @if(!$att)
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-500">Belum Absen</span>
                            @elseif($att->status === 'hadir')
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">Hadir ({{ substr($att->jam_absen ?? '-', 0, 5) }})</span>
                            @elseif($att->status === 'sakit')
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-purple-100 text-purple-800">Sakit</span>
                            @elseif($att->status === 'izin')
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-blue-100 text-blue-800">Izin</span>
                            @else
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-800">Alfa</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-8 text-center text-slate-400">Tidak ada data siswa di kelas ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Riwayat Absensi Terkini Kelas Ini -->
    <div class="bg-white rounded-3xl p-6 sm:p-7 border border-slate-200 shadow-xs">
        <div class="flex items-center justify-between mb-3">
            <div>
                <h3 class="font-black text-slate-900 text-base">Riwayat Rekam Absensi {{ $managedClass->nama_kelas ?? 'Kelas' }}</h3>
                <p class="text-xs text-slate-400">Riwayat input dan update presensi terbaru siswa</p>
            </div>
            <a href="{{ route('reports.student') }}" class="text-xs font-bold text-blue-600 hover:underline">
                Lihat Rekap Lengkap &rarr;
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-slate-100 text-slate-400 font-bold uppercase tracking-wider">
                        <th class="py-2.5 px-3">Nama Siswa</th>
                        <th class="py-2.5 px-3">Tanggal</th>
                        <th class="py-2.5 px-3">Jam Absen</th>
                        <th class="py-2.5 px-3">Status</th>
                        <th class="py-2.5 px-3">Metode</th>
                        <th class="py-2.5 px-3">Keterangan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-600">
                    @forelse($recentStudentAttendances as $r)
                    <tr class="hover:bg-slate-50">
                        <td class="py-2.5 px-3 font-bold text-slate-900">{{ $r->student->nama_lengkap ?? '-' }}</td>
                        <td class="py-2.5 px-3">{{ \Carbon\Carbon::parse($r->tanggal)->translatedFormat('d M Y') }}</td>
                        <td class="py-2.5 px-3 font-mono font-bold text-emerald-600">{{ $r->jam_absen ?? '-' }}</td>
                        <td class="py-2.5 px-3">
                            @if($r->status === 'hadir')
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">Hadir</span>
                            @elseif($r->status === 'sakit')
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-purple-100 text-purple-800">Sakit</span>
                            @elseif($r->status === 'izin')
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-100 text-blue-800">Izin</span>
                            @else
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-800">Alfa</span>
                            @endif
                        </td>
                        <td class="py-2.5 px-3 capitalize">{{ $r->metode ?? 'guru' }}</td>
                        <td class="py-2.5 px-3 text-slate-500">{{ $r->keterangan ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-4 text-center text-slate-400">Belum ada riwayat absensi terdata di kelas ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('attendanceChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($chartLabels) !!},
            datasets: [
                {
                    label: 'Siswa Hadir',
                    data: {!! json_encode($chartHadir) !!},
                    backgroundColor: '#10b981',
                    borderRadius: 8,
                },
                {
                    label: 'Sakit / Izin',
                    data: {!! json_encode($chartSakitIzin) !!},
                    backgroundColor: '#f59e0b',
                    borderRadius: 8,
                },
                {
                    label: 'Alfa',
                    data: {!! json_encode($chartAlpa) !!},
                    backgroundColor: '#f43f5e',
                    borderRadius: 8,
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        boxWidth: 12,
                        font: { family: "'Plus Jakarta Sans', sans-serif", size: 11, weight: 'bold' }
                    }
                }
            },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: { font: { family: "'Plus Jakarta Sans', sans-serif", size: 10 } }
                },
                y: {
                    beginAtZero: true,
                    ticks: { precision: 0, font: { family: "'Plus Jakarta Sans', sans-serif", size: 10 } }
                }
            }
        }
    });
</script>
@endpush
