@extends('layouts.public')

@section('title', 'Pusat Unduhan Dokumen Publik')

@section('content')
<div class="bg-navy-950 text-white py-14 border-b border-white/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-8">
        <span class="text-xs font-bold text-amber-400 uppercase tracking-widest block mb-2">Pusat Berkas</span>
        <h1 class="text-3xl sm:text-4xl font-black">Unduhan Dokumen & Formulir Resmi</h1>
        <p class="text-slate-400 text-xs sm:text-sm mt-2 max-w-2xl">Akses publik untuk mengunduh surat izin siswa, formulir PPDB, kalender pendidikan, dan panduan absensi digital.</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-8 py-16">
    @php
    $downloads = [
        ['name' => 'Formulir Pendaftaran Siswa Baru (PPDB 2026/2027)', 'type' => 'PDF', 'size' => '420 KB', 'cat' => 'PPDB', 'icon' => 'fa-file-pdf', 'color' => 'rose'],
        ['name' => 'Kalender Pendidikan Lengkap TA 2026/2027', 'type' => 'PDF', 'size' => '850 KB', 'cat' => 'Akademik', 'icon' => 'fa-file-pdf', 'color' => 'rose'],
        ['name' => 'Format Surat Keterangan Sakit & Permohonan Izin Siswa', 'type' => 'DOCX', 'size' => '120 KB', 'cat' => 'Kesiswaan', 'icon' => 'fa-file-word', 'color' => 'blue'],
        ['name' => 'Buku Panduan Presensi Kartu QR untuk Orang Tua Murid', 'type' => 'PDF', 'size' => '1.2 MB', 'cat' => 'Teknologi', 'icon' => 'fa-file-pdf', 'color' => 'rose'],
        ['name' => 'Tata Tertib & Kode Etik Peserta Didik SDN Kampung Bayur', 'type' => 'PDF', 'size' => '310 KB', 'cat' => 'Kesiswaan', 'icon' => 'fa-file-pdf', 'color' => 'rose'],
        ['name' => 'Format Biodata Dapodik Siswa Baru Kelas 1', 'type' => 'XLSX', 'size' => '95 KB', 'cat' => 'Administrasi', 'icon' => 'fa-file-excel', 'color' => 'emerald']
    ];
    @endphp

    <div class="bg-white rounded-3xl border border-slate-200 shadow-xs divide-y divide-slate-100 overflow-hidden">
        @foreach($downloads as $d)
        <div class="p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:bg-slate-50 transition">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-slate-100 flex items-center justify-center text-xl text-slate-700 shrink-0">
                    <i class="fa-solid {{ $d['icon'] }} text-{{ $d['color'] }}-600"></i>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-slate-900 leading-snug">{{ $d['name'] }}</h3>
                    <div class="flex items-center gap-3 text-[11px] text-slate-400 mt-1">
                        <span class="px-2 py-0.5 rounded-md bg-slate-100 font-semibold">{{ $d['cat'] }}</span>
                        <span>Format: {{ $d['type'] }}</span>
                        <span>Ukuran: {{ $d['size'] }}</span>
                    </div>
                </div>
            </div>
            <a href="#" class="px-4 py-2.5 rounded-xl bg-navy-900 hover:bg-navy-800 text-white font-bold text-xs flex items-center justify-center gap-2 transition shrink-0">
                <i class="fa-solid fa-cloud-arrow-down text-amber-400"></i>
                <span>Unduh File</span>
            </a>
        </div>
        @endforeach
    </div>
</div>
@endsection
