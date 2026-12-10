@extends('layouts.public')

@section('title', 'Data Rombongan Belajar Kelas 1-6')

@section('content')
<div class="bg-navy-950 text-white py-14 border-b border-white/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-8">
        <span class="text-xs font-bold text-amber-400 uppercase tracking-widest block mb-2">Informasi Rombel</span>
        <h1 class="text-3xl sm:text-4xl font-black">Data Kelas 1 Sampai 6</h1>
        <p class="text-slate-400 text-xs sm:text-sm mt-2 max-w-2xl">Transparansi pembagian rombongan belajar, penugasan wali kelas, dan statistik kapasitas kelas.</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-8 py-16">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($classes as $c)
        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xs hover:border-amber-400 transition group">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-2xl bg-amber-500/10 text-amber-500 flex items-center justify-center font-black text-xl group-hover:bg-amber-500 group-hover:text-white transition">
                    {{ substr($c->nama_kelas, 0, 2) }}
                </div>
                <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-700 text-xs font-bold">
                    Tingkat {{ $c->tingkat ?? 'Dasar' }}
                </span>
            </div>

            <h3 class="text-xl font-black text-slate-900">{{ $c->nama_kelas }}</h3>
            <p class="text-xs text-slate-500 mt-1">Tahun Pelajaran 2026/2027</p>

            <div class="mt-6 pt-4 border-t border-slate-100 space-y-3 text-xs">
                <div class="flex items-center justify-between text-slate-600">
                    <span class="flex items-center gap-1.5"><i class="fa-solid fa-user-tie text-blue-500"></i> Wali Kelas:</span>
                    <strong class="text-slate-900 truncate max-w-[150px]">{{ $c->waliKelas->name ?? 'Belum Ditentukan' }}</strong>
                </div>
                <div class="flex items-center justify-between text-slate-600">
                    <span class="flex items-center gap-1.5"><i class="fa-solid fa-users text-emerald-500"></i> Total Siswa:</span>
                    <strong class="text-slate-900">{{ $c->students_count ?? 0 }} Siswa</strong>
                </div>
                <div class="flex items-center justify-between text-slate-600">
                    <span class="flex items-center gap-1.5"><i class="fa-solid fa-qrcode text-amber-500"></i> Integrasi QR:</span>
                    <span class="text-emerald-600 font-bold">Aktif Terhubung</span>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full py-12 text-center text-slate-400">
            <i class="fa-solid fa-chalkboard text-4xl mb-3 text-slate-300"></i>
            <p>Data rombongan belajar belum tersedia.</p>
        </div>
        @endforelse
    </div>
</div>
@endsection
