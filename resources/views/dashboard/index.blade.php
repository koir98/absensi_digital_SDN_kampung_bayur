@extends('layouts.app')

@section('title', 'Dashboard Presensi Siswa')
@section('page-title', 'Pusat Monitoring Absensi Siswa')

@section('content')
<div class="space-y-6">

    <!-- Hero Welcome Card Premium Khusus Siswa -->
    <div class="bg-gradient-to-r from-navy-950 via-navy-900 to-slate-900 rounded-3xl p-6 sm:p-8 text-white shadow-xl relative overflow-hidden border border-white/10">
        <div class="absolute -right-20 -bottom-20 w-80 h-80 bg-amber-500/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="space-y-2 max-w-xl">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/10 backdrop-blur-md text-amber-400 text-xs font-bold border border-white/10">
                    <i class="fa-regular fa-calendar-check"></i>
                    {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
                </span>
                <h2 class="text-2xl sm:text-3xl font-black tracking-tight text-white">
                    Pusat Kontrol Absensi Siswa QR Code
                </h2>
                <p class="text-slate-300 text-xs sm:text-sm leading-relaxed">
                    {{ $setting->nama_sekolah ?? 'SDN Kampung Bayur' }} &bull; Jam Masuk: <strong>{{ substr($setting->jam_masuk ?? '07:00:00', 0, 5) }} WIB</strong> (Toleransi: {{ substr($setting->batas_terlambat ?? '07:15:00', 0, 5) }} WIB)
                </p>
            </div>

            <!-- Quick Action Buttons -->
            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('attendance.student.scanner') }}" class="px-5 py-3 rounded-2xl bg-amber-500 hover:bg-amber-600 text-navy-950 font-black text-xs sm:text-sm shadow-xl shadow-amber-500/20 transition flex items-center gap-2">
                    <i class="fa-solid fa-qrcode text-base"></i>
                    <span>Scan QR Siswa (Gate)</span>
                </a>

                <a href="{{ route('reports.student') }}" class="px-5 py-3 rounded-2xl bg-white/10 hover:bg-white/20 text-white font-bold text-xs sm:text-sm border border-white/20 transition flex items-center gap-2">
                    <i class="fa-solid fa-file-invoice"></i>
                    <span>Rekap Laporan</span>
                </a>
            </div>
        </div>
    </div>

    <!-- 7 Indikator Kehadiran Siswa Hari Ini (Grid) -->
    <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-7 gap-3 sm:gap-4">
        <!-- 1. Total Siswa -->
        <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-xs text-center">
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Total Siswa</span>
            <div class="text-2xl font-black text-slate-900 mt-1 countup" data-target="{{ $totalStudents }}">{{ $totalStudents }}</div>
            <span class="text-[10px] text-slate-400 mt-0.5 block">Kelas 1 s/d 6</span>
        </div>

        <!-- 2. Siswa Hadir -->
        <div class="bg-white rounded-2xl p-4 border border-emerald-200 bg-emerald-50/30 shadow-xs text-center">
            <span class="text-[10px] font-bold text-emerald-700 uppercase tracking-wider block">Hadir Tepat</span>
            <div class="text-2xl font-black text-emerald-600 mt-1 countup" data-target="{{ $studentStats['hadir'] }}">{{ $studentStats['hadir'] }}</div>
            <span class="text-[10px] text-emerald-600 font-semibold mt-0.5 block">
                {{ $totalStudents > 0 ? round(($studentStats['hadir'] / $totalStudents) * 100) : 0 }}% Siswa
            </span>
        </div>

        <!-- 3. Terlambat -->
        <div class="bg-white rounded-2xl p-4 border border-amber-200 bg-amber-50/30 shadow-xs text-center">
            <span class="text-[10px] font-bold text-amber-700 uppercase tracking-wider block">Terlambat</span>
            <div class="text-2xl font-black text-amber-600 mt-1 countup" data-target="{{ $studentStats['terlambat'] }}">0</div>
            <span class="text-[10px] text-amber-600 font-semibold mt-0.5 block">Lewat batas jam</span>
        </div>

        <!-- 4. Sakit -->
        <div class="bg-white rounded-2xl p-4 border border-purple-200 bg-purple-50/30 shadow-xs text-center">
            <span class="text-[10px] font-bold text-purple-700 uppercase tracking-wider block">Sakit</span>
            <div class="text-2xl font-black text-purple-600 mt-1 countup" data-target="{{ $studentStats['sakit'] }}">{{ $studentStats['sakit'] }}</div>
            <span class="text-[10px] text-purple-600 font-semibold mt-0.5 block">Ada surat</span>
        </div>

        <!-- 5. Izin -->
        <div class="bg-white rounded-2xl p-4 border border-blue-200 bg-blue-50/30 shadow-xs text-center">
            <span class="text-[10px] font-bold text-blue-700 uppercase tracking-wider block">Izin</span>
            <div class="text-2xl font-black text-blue-600 mt-1 countup" data-target="{{ $studentStats['izin'] }}">{{ $studentStats['izin'] }}</div>
            <span class="text-[10px] text-blue-600 font-semibold mt-0.5 block">Keterangan ortu</span>
        </div>

        <!-- 6. Alfa -->
        <div class="bg-white rounded-2xl p-4 border border-rose-200 bg-rose-50/30 shadow-xs text-center">
            <span class="text-[10px] font-bold text-rose-700 uppercase tracking-wider block">Alfa</span>
            <div class="text-2xl font-black text-rose-600 mt-1 countup" data-target="{{ $studentStats['alpa'] }}">{{ $studentStats['alpa'] }}</div>
            <span class="text-[10px] text-rose-600 font-semibold mt-0.5 block">Tanpa ket.</span>
        </div>

        <!-- 7. Belum Masuk -->
        <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-xs text-center">
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Belum Scan</span>
            <div class="text-2xl font-black text-slate-700 mt-1 countup" data-target="{{ $studentStats['belum'] }}">{{ $studentStats['belum'] }}</div>
            <span class="text-[10px] text-slate-400 mt-0.5 block">Belum hadir</span>
        </div>
    </div>

    <!-- Grafik Kehadiran 7 Hari & Ringkasan Siswa -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        
        <!-- Weekly Attendance Bar Chart -->
        <div class="lg:col-span-8 bg-white rounded-3xl p-6 sm:p-7 border border-slate-200 shadow-xs">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="font-black text-slate-900 text-base">Grafik Tren Kehadiran Siswa (7 Hari Terakhir)</h3>
                    <p class="text-xs text-slate-400">Monitoring kehadiran siswa tepat waktu, sakit/izin, dan alfa</p>
                </div>
                <span class="px-3 py-1 bg-amber-50 text-amber-700 border border-amber-200 text-xs font-bold rounded-xl">7 Hari</span>
            </div>
            <div class="h-64 sm:h-72">
                <canvas id="attendanceChart"></canvas>
            </div>
        </div>

        <!-- Ringkasan Jam & Scan Pulang -->
        <div class="lg:col-span-4 bg-white rounded-3xl p-6 sm:p-7 border border-slate-200 shadow-xs flex flex-col justify-between">
            <div>
                <h3 class="font-black text-slate-900 text-base mb-1">Status Kepulangan Siswa</h3>
                <p class="text-xs text-slate-400 mb-4">Data pemindaian scan QR pulang hari ini</p>

                <div class="space-y-3">
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 text-center">
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">Siswa Sudah Scan Pulang</span>
                        <div class="text-3xl font-black text-navy-950 mt-1">{{ $studentStats['pulang'] }}</div>
                        <span class="text-xs text-slate-500">dari {{ $studentStats['hadir'] }} siswa yang hadir pagi</span>
                    </div>

                    <div class="p-3 rounded-2xl bg-blue-50 border border-blue-100 text-xs text-blue-900 font-semibold space-y-1">
                        <div class="flex items-center justify-between">
                            <span><i class="fa-regular fa-clock mr-1"></i> Jam Pulang:</span>
                            <strong>{{ substr($setting->jam_pulang ?? '12:30:00', 0, 5) }} WIB</strong>
                        </div>
                        <p class="text-[11px] text-blue-600">Scan masuk dan scan pulang tersimpan terpisah pada database.</p>
                    </div>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 mt-4">
                <a href="{{ route('reports.student') }}" class="w-full py-2.5 px-3 rounded-xl bg-navy-950 hover:bg-navy-900 text-white font-bold text-xs text-center transition block">
                    Buka Laporan Rekapitulasi Siswa &rarr;
                </a>
            </div>
        </div>

    </div>

    <!-- Attendance per Class Progress Grid -->
    <div class="bg-white rounded-3xl p-6 sm:p-7 border border-slate-200 shadow-xs space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h3 class="font-black text-slate-900 text-base">Monitoring Kehadiran Siswa Per Rombel Kelas (1-6)</h3>
                <p class="text-xs text-slate-400">Rincian status kehadiran per rombel SDN Kampung Bayur hari ini</p>
            </div>
            <a href="{{ route('attendance.student.index') }}" class="text-xs text-blue-600 font-bold hover:underline flex items-center gap-1">
                <span>Input Absensi Per Kelas</span> <i class="fa-solid fa-arrow-right text-[10px]"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($classes as $c)
            @php
                $percent = $c->total_students > 0 ? round(($c->hadir_today / $c->total_students) * 100) : 0;
            @endphp
            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 hover:border-amber-400 transition">
                <div class="flex items-center justify-between mb-2">
                    <span class="font-black text-slate-900 text-sm">{{ $c->nama_kelas }}</span>
                    <span class="text-xs font-black {{ $percent >= 80 ? 'text-emerald-600' : ($percent >= 60 ? 'text-amber-600' : 'text-rose-600') }}">
                        {{ $percent }}%
                    </span>
                </div>
                
                <!-- Progress Bar -->
                <div class="w-full h-2 rounded-full bg-slate-200 overflow-hidden mb-3">
                    <div class="h-full rounded-full {{ $percent >= 80 ? 'bg-emerald-500' : ($percent >= 60 ? 'bg-amber-500' : 'bg-rose-500') }}" style="width: {{ $percent }}%"></div>
                </div>

                <div class="flex items-center justify-between text-[11px] text-slate-500">
                    <span>Hadir: <strong class="text-slate-800">{{ $c->hadir_today }} / {{ $c->total_students }}</strong></span>
                    <span>S: {{ $c->sakit_today }} | I: {{ $c->izin_today }} | A: {{ $c->alpa_today }}</span>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Feed Aktivitas Scan QR Siswa Terkini (Real-time Gate Feed) -->
    <div class="bg-white rounded-3xl p-6 sm:p-7 border border-slate-200 shadow-xs">
        <div class="flex items-center justify-between mb-3">
            <div>
                <h3 class="font-black text-slate-900 text-base">Aktivitas Scan QR Siswa Terkini di Gerbang</h3>
                <p class="text-xs text-slate-400">Pemindaian langsung kartu identitas pelajar QR</p>
            </div>
            <a href="{{ route('attendance.student.scanner') }}" class="px-3 py-1.5 rounded-xl bg-amber-500 text-navy-950 font-bold text-xs flex items-center gap-1.5">
                <i class="fa-solid fa-camera"></i> Scan Kamera
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-slate-100 text-slate-400 font-bold uppercase tracking-wider">
                        <th class="py-2.5 px-3">Nama Siswa</th>
                        <th class="py-2.5 px-3">NISN</th>
                        <th class="py-2.5 px-3">Kelas</th>
                        <th class="py-2.5 px-3">Tanggal</th>
                        <th class="py-2.5 px-3">Jam Masuk</th>
                        <th class="py-2.5 px-3">Jam Pulang</th>
                        <th class="py-2.5 px-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-600">
                    @forelse($recentStudentAttendances as $r)
                    <tr class="hover:bg-slate-50">
                        <td class="py-2.5 px-3 font-bold text-slate-900">{{ $r->student->nama_lengkap ?? '-' }}</td>
                        <td class="py-2.5 px-3 font-mono">{{ $r->student->nisn ?? '-' }}</td>
                        <td class="py-2.5 px-3">{{ $r->student->schoolClass->nama_kelas ?? '-' }}</td>
                        <td class="py-2.5 px-3">{{ \Carbon\Carbon::parse($r->tanggal)->translatedFormat('d M Y') }}</td>
                        <td class="py-2.5 px-3 font-mono font-bold text-emerald-600">{{ $r->jam_masuk ?? '-' }}</td>
                        <td class="py-2.5 px-3 font-mono font-bold text-blue-600">{{ $r->jam_pulang ?? '-' }}</td>
                        <td class="py-2.5 px-3">
                            @if($r->status === 'hadir')
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">Hadir</span>
                            @elseif($r->status === 'terlambat')
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800">Terlambat</span>
                            @elseif($r->status === 'izin')
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-100 text-blue-800">Izin</span>
                            @elseif($r->status === 'sakit')
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-purple-100 text-purple-800">Sakit</span>
                            @else
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-800">Alfa</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-4 text-center text-slate-400">Belum ada aktivitas scan siswa terdata hari ini.</td>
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
