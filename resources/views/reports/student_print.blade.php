<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Absensi Siswa - {{ $selectedClass->nama_kelas }} ({{ \Carbon\Carbon::create($year, $month, 1)->translatedFormat('F Y') }})</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            color: #000;
            background: #fff;
        }
        @media print {
            .no-print {
                display: none !important;
            }
            @page {
                size: A4 landscape;
                margin: 10mm;
            }
        }
    </style>
</head>
<body class="p-4" onload="window.print()">

    <!-- Print Action Bar -->
    <div class="no-print mb-6 bg-slate-100 p-3 rounded-xl flex items-center justify-between border border-slate-300">
        <span class="text-xs font-semibold text-slate-700">Pratinjau Cetak Laporan Presensi Siswa</span>
        <button onclick="window.print()" class="px-4 py-1.5 bg-blue-600 text-white font-bold text-xs rounded-lg shadow-sm">
            Cetak / Simpan PDF
        </button>
    </div>

    <!-- Kop Surat Resmi SDN Kampung Bayur -->
    <div class="border-b-4 border-double border-black pb-3 mb-4 text-center">
        <h3 class="text-sm font-bold uppercase tracking-wider">Pemerintah Kota Tangerang &bull; Dinas Pendidikan</h3>
        <h1 class="text-xl font-extrabold uppercase tracking-tight my-0.5">{{ $setting->nama_sekolah }}</h1>
        <p class="text-[11px] text-gray-700">
            NPSN: {{ $setting->npsn }} &bull; {{ $setting->alamat }} &bull; Telp: {{ $setting->no_telp }}
        </p>
        <p class="text-[10px] text-gray-600">Email: {{ $setting->email_sekolah }}</p>
    </div>

    <!-- Title & Metadata -->
    <div class="text-center mb-4">
        <h2 class="text-sm font-bold uppercase underline">Laporan Rekapitulasi Presensi Siswa</h2>
        <div class="flex justify-between text-xs mt-2 font-medium px-1">
            <span>Kelas / Rombel: <strong>{{ $selectedClass->nama_kelas }}</strong></span>
            <span>Bulan / Tahun: <strong>{{ \Carbon\Carbon::create($year, $month, 1)->translatedFormat('F Y') }}</strong></span>
            <span>Tahun Ajaran: <strong>2026/2027</strong></span>
        </div>
    </div>

    <!-- Matrix Table -->
    <table class="w-full text-center text-[10px] border-collapse border border-black mb-6">
        <thead>
            <tr class="bg-gray-100 font-bold">
                <th rowspan="2" class="border border-black py-1 px-1 w-6">No</th>
                <th rowspan="2" class="border border-black py-1 px-2 text-left min-w-[140px]">Nama Siswa</th>
                <th rowspan="2" class="border border-black py-1 w-12">NISN</th>
                <th colspan="{{ $daysInMonth }}" class="border border-black py-0.5">Tanggal</th>
                <th colspan="4" class="border border-black py-0.5">Total</th>
                <th rowspan="2" class="border border-black py-1 w-10">%</th>
            </tr>
            <tr class="text-[9px]">
                @for($d = 1; $d <= $daysInMonth; $d++)
                    @php
                        $isSunday = \Carbon\Carbon::create($year, $month, $d)->isSunday();
                    @endphp
                    <th class="border border-black w-5 {{ $isSunday ? 'bg-gray-200' : '' }}">{{ $d }}</th>
                @endfor
                <th class="border border-black w-5">H</th>
                <th class="border border-black w-5">S</th>
                <th class="border border-black w-5">I</th>
                <th class="border border-black w-5">A</th>
            </tr>
        </thead>
        <tbody>
            @foreach($students as $idx => $student)
            @php
                $sum = $summary[$student->id];
                $effectiveDays = $sum['hadir'] + $sum['sakit'] + $sum['izin'] + $sum['alpa'];
                $pct = $effectiveDays > 0 ? round(($sum['hadir'] / $effectiveDays) * 100) : 0;
            @endphp
            <tr>
                <td class="border border-black py-0.5">{{ $idx + 1 }}</td>
                <td class="border border-black py-0.5 px-2 text-left font-semibold truncate">{{ $student->nama_lengkap }}</td>
                <td class="border border-black py-0.5 font-mono">{{ $student->nisn }}</td>
                @for($d = 1; $d <= $daysInMonth; $d++)
                    @php
                        $status = $attendancesMatrix[$student->id][$d] ?? null;
                        $isSunday = \Carbon\Carbon::create($year, $month, $d)->isSunday();
                    @endphp
                    <td class="border border-black py-0.5 font-bold {{ $isSunday ? 'bg-gray-100' : '' }}">
                        @if($status === 'hadir') H
                        @elseif($status === 'sakit') S
                        @elseif($status === 'izin') I
                        @elseif($status === 'alpa') A
                        @else -
                        @endif
                    </td>
                @endfor
                <td class="border border-black py-0.5 font-bold">{{ $sum['hadir'] }}</td>
                <td class="border border-black py-0.5 font-bold">{{ $sum['sakit'] }}</td>
                <td class="border border-black py-0.5 font-bold">{{ $sum['izin'] }}</td>
                <td class="border border-black py-0.5 font-bold">{{ $sum['alpa'] }}</td>
                <td class="border border-black py-0.5 font-bold">{{ $pct }}%</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Signature Block -->
    <div class="grid grid-cols-2 text-center text-xs mt-8">
        <div>
            <p>Mengetahui,</p>
            <p class="font-bold">Kepala Sekolah {{ $setting->nama_sekolah }}</p>
            <div class="h-16"></div>
            <p class="font-bold underline">{{ $setting->nama_kepsek }}</p>
            <p>NIP. {{ $setting->nip_kepsek }}</p>
        </div>

        <div>
            <p>Tangerang, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
            <p class="font-bold">Wali Kelas {{ $selectedClass->nama_kelas }}</p>
            <div class="h-16"></div>
            <p class="font-bold underline">{{ $selectedClass->waliKelas->name ?? '....................................' }}</p>
            <p>NIP. {{ $selectedClass->waliKelas->nip ?? '.................................' }}</p>
        </div>
    </div>

</body>
</html>
