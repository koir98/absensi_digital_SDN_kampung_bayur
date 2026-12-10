@extends('layouts.app')

@section('title', 'Rekap Absensi Guru')
@section('page-title', 'Rekapitulasi Presensi Pendidik & Staf')

@section('content')
<div class="space-y-6">

    <!-- Filter Card -->
    <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs">
        <form action="{{ route('reports.teacher') }}" method="GET" class="flex flex-wrap items-center justify-between gap-4">
            <div class="flex flex-wrap items-center gap-3">
                <div>
                    <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1">Bulan</label>
                    <select name="bulan" class="px-3.5 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:outline-none focus:border-blue-500 font-semibold">
                        @for($m = 1; $m <= 12; $m++)
                            <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>
                                {{ \Carbon\Carbon::create(null, $m, 1)->translatedFormat('F') }}
                            </option>
                        @endfor
                    </select>
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1">Tahun</label>
                    <input type="number" name="tahun" value="{{ $year }}" min="2020" max="2035"
                        class="w-24 px-3.5 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:outline-none focus:border-blue-500 font-semibold font-mono">
                </div>

                <div class="pt-5">
                    <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs rounded-xl shadow-xs transition">
                        <i class="fa-solid fa-filter mr-1"></i> Tampilkan
                    </button>
                </div>
            </div>

            <div class="flex items-center gap-2 pt-5">
                <a href="{{ route('reports.teacher', ['bulan' => $month, 'tahun' => $year, 'print' => 1]) }}" target="_blank"
                    class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs rounded-xl shadow-md transition flex items-center gap-1.5">
                    <i class="fa-solid fa-print"></i>
                    <span>Cetak Rekap Guru</span>
                </a>
            </div>
        </form>
    </div>

    <!-- Matrix Table -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-xs">
        <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-4">
            <div>
                <h3 class="font-bold text-slate-900 text-base">
                    Rekapitulasi Presensi Pendidik & Tenaga Kependidikan
                </h3>
                <p class="text-xs text-slate-400">
                    Periode: <strong>{{ \Carbon\Carbon::create($year, $month, 1)->translatedFormat('F Y') }}</strong>
                </p>
            </div>
            <!-- Legend -->
            <div class="hidden md:flex items-center gap-3 text-xs">
                <span class="flex items-center gap-1"><span class="w-3 h-3 rounded-full bg-emerald-500"></span> H: Tepat Waktu</span>
                <span class="flex items-center gap-1"><span class="w-3 h-3 rounded-full bg-amber-500"></span> T: Terlambat</span>
                <span class="flex items-center gap-1"><span class="w-3 h-3 rounded-full bg-blue-500"></span> I: Izin</span>
                <span class="flex items-center gap-1"><span class="w-3 h-3 rounded-full bg-purple-500"></span> S: Sakit</span>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-center text-[11px] border-collapse border border-slate-200">
                <thead>
                    <tr class="bg-slate-100 text-slate-700 font-bold">
                        <th rowspan="2" class="border border-slate-300 py-2 px-2 w-8">No</th>
                        <th rowspan="2" class="border border-slate-300 py-2 px-3 text-left min-w-[160px]">Nama Guru / Staf</th>
                        <th colspan="{{ $daysInMonth }}" class="border border-slate-300 py-1">Tanggal Bulan {{ \Carbon\Carbon::create(null, $month, 1)->translatedFormat('F') }}</th>
                        <th colspan="5" class="border border-slate-300 py-1 bg-slate-200">Total Hari</th>
                    </tr>
                    <tr class="bg-slate-50 text-[10px] text-slate-600">
                        @for($d = 1; $d <= $daysInMonth; $d++)
                            @php
                                $isSunday = \Carbon\Carbon::create($year, $month, $d)->isSunday();
                            @endphp
                            <th class="border border-slate-300 w-6 py-1 {{ $isSunday ? 'bg-rose-100 text-rose-700 font-bold' : '' }}">
                                {{ $d }}
                            </th>
                        @endfor
                        <th class="border border-slate-300 w-6 bg-emerald-50 text-emerald-800">H</th>
                        <th class="border border-slate-300 w-6 bg-amber-50 text-amber-800">T</th>
                        <th class="border border-slate-300 w-6 bg-blue-50 text-blue-800">I</th>
                        <th class="border border-slate-300 w-6 bg-purple-50 text-purple-800">S</th>
                        <th class="border border-slate-300 w-6 bg-rose-50 text-rose-800">A</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @foreach($teachers as $idx => $t)
                    @php
                        $sum = $summary[$t->id];
                    @endphp
                    <tr class="hover:bg-slate-50">
                        <td class="border border-slate-200 py-1 font-bold text-slate-400">{{ $idx + 1 }}</td>
                        <td class="border border-slate-200 py-1 px-3 text-left font-semibold text-slate-900 truncate">
                            {{ $t->name }}
                            <span class="block text-[9px] text-slate-400 font-normal">{{ $t->jabatan ?? $t->role }}</span>
                        </td>
                        @for($d = 1; $d <= $daysInMonth; $d++)
                            @php
                                $st = $matrix[$t->id][$d] ?? null;
                                $isSunday = \Carbon\Carbon::create($year, $month, $d)->isSunday();
                            @endphp
                            <td class="border border-slate-200 py-1 font-bold {{ $isSunday ? 'bg-rose-50' : '' }}">
                                @if($st === 'hadir')
                                    <span class="text-emerald-600">H</span>
                                @elseif($st === 'terlambat')
                                    <span class="text-amber-600 font-black">T</span>
                                @elseif($st === 'izin')
                                    <span class="text-blue-600">I</span>
                                @elseif($st === 'sakit')
                                    <span class="text-purple-600">S</span>
                                @elseif($st === 'alpa')
                                    <span class="text-rose-600">A</span>
                                @else
                                    <span class="text-slate-300">&bull;</span>
                                @endif
                            </td>
                        @endfor
                        <td class="border border-slate-200 py-1 font-bold text-emerald-700 bg-emerald-50/50">{{ $sum['hadir'] }}</td>
                        <td class="border border-slate-200 py-1 font-bold text-amber-700 bg-amber-50/50">{{ $sum['terlambat'] }}</td>
                        <td class="border border-slate-200 py-1 font-bold text-blue-700 bg-blue-50/50">{{ $sum['izin'] }}</td>
                        <td class="border border-slate-200 py-1 font-bold text-purple-700 bg-purple-50/50">{{ $sum['sakit'] }}</td>
                        <td class="border border-slate-200 py-1 font-bold text-rose-700 bg-rose-50/50">{{ $sum['alpa'] }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
