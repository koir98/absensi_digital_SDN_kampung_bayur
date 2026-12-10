@extends('layouts.public')

@section('title', 'Papan Pengumuman Resmi')

@section('content')
<div class="bg-navy-950 text-white py-14 border-b border-white/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-8">
        <span class="text-xs font-bold text-amber-400 uppercase tracking-widest block mb-2">Papan Informasi</span>
        <h1 class="text-3xl sm:text-4xl font-black">Pengumuman & Surat Edaran</h1>
        <p class="text-slate-400 text-xs sm:text-sm mt-2 max-w-2xl">Pemberitahuan resmi mengenai agenda libur, jadwal ujian, program sekolah, dan kegiatan kedinasan.</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-8 py-16">
    @php
    $announcements = [
        [
            'title' => 'Jadwal Penilaian Akhir Semester (PAS) Ganjil Tahun Ajaran 2026/2027',
            'no' => 'SE/045/SDN-KB/XI/2026',
            'date' => '01 Des 2026',
            'badge' => 'Penting',
            'color' => 'rose',
            'desc' => 'Diberitahukan kepada seluruh wali murid bahwa Penilaian Akhir Semester Ganjil akan diselenggarakan pada tanggal 01 s/d 08 Desember 2026. Mohon bimbingan belajar di rumah dimaksimalkan.'
        ],
        [
            'title' => 'Sosialisasi & Pembagian Kartu Pelajar Pintar Ber-Barcode QR Code',
            'no' => 'SE/042/SDN-KB/X/2026',
            'date' => '10 Nov 2026',
            'badge' => 'Sosialisasi',
            'color' => 'blue',
            'desc' => 'Undangan kehadiran wali murid kelas 1 hingga 6 untuk serah terima kartu fisik siswa sekaligus panduan penggunaan portal absensi online.'
        ],
        [
            'title' => 'Peringatan Hari Pahlawan Nasional & Lomba Kreasi Baju Pahlawan',
            'no' => 'SE/040/SDN-KB/X/2026',
            'date' => '10 Nov 2026',
            'badge' => 'Kegiatan',
            'color' => 'emerald',
            'desc' => 'Upacara bendera gabungan disertai pawai budaya pejuang nasional. Siswa diharapkan mengenakan pakaian adat atau kostum pahlawan.'
        ],
        [
            'title' => 'Pelaksanaan Imunisasi BIAS (Bulan Imunisasi Anak Sekolah) Bersama Puskesmas',
            'no' => 'SE/038/SDN-KB/IX/2026',
            'date' => '18 Okt 2026',
            'badge' => 'Kesehatan',
            'color' => 'amber',
            'desc' => 'Program imunisasi campak dan DT/Td untuk siswa kelas 1, 2, dan 5 oleh tenaga medis Puskesmas setempat.'
        ]
    ];
    @endphp

    <div class="space-y-4">
        @foreach($announcements as $a)
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-xs hover:border-amber-400 transition">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-slate-100">
                <div class="flex items-center gap-3">
                    <span class="px-3 py-1 rounded-full bg-amber-500/10 text-amber-600 font-bold text-xs uppercase tracking-wider border border-amber-500/20">
                        {{ $a['badge'] }}
                    </span>
                    <span class="text-xs font-mono text-slate-400">{{ $a['no'] }}</span>
                </div>
                <div class="text-xs font-semibold text-slate-400 flex items-center gap-1.5">
                    <i class="fa-regular fa-calendar text-blue-500"></i>
                    <span>Diumumkan: {{ $a['date'] }}</span>
                </div>
            </div>
            <div class="mt-4">
                <h3 class="text-lg font-bold text-slate-900 leading-snug">{{ $a['title'] }}</h3>
                <p class="text-xs text-slate-600 mt-2 leading-relaxed">
                    {{ $a['desc'] }}
                </p>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
