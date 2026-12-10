@extends('layouts.public')

@section('title', 'Sarana & Fasilitas Sekolah')

@section('content')
<div class="bg-navy-950 text-white py-14 border-b border-white/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-8">
        <span class="text-xs font-bold text-amber-400 uppercase tracking-widest block mb-2">Prasarana Unggulan</span>
        <h1 class="text-3xl sm:text-4xl font-black">Fasilitas Belajar & Sarana Penunjang</h1>
        <p class="text-slate-400 text-xs sm:text-sm mt-2 max-w-2xl">Menciptakan ruang belajar yang aman, ramah anak, bersih, dan memicu semangat eksplorasi kreativitas.</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-8 py-16">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($facilities as $f)
        <div class="bg-white rounded-3xl overflow-hidden border border-slate-200 shadow-xs hover:shadow-xl transition group duration-300 flex flex-col justify-between">
            <div>
                <div class="h-52 overflow-hidden bg-slate-100">
                    <img src="{{ $f->foto }}" alt="{{ $f->nama_fasilitas }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                </div>
                <div class="p-6">
                    <h3 class="text-lg font-bold text-slate-900 group-hover:text-amber-600 transition">{{ $f->nama_fasilitas }}</h3>
                    <p class="text-xs text-slate-500 mt-2 leading-relaxed">
                        {{ $f->deskripsi ?? 'Fasilitas penunjang proses pembelajaran di SD N KAMPUNG BAYUR.' }}
                    </p>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full py-12 text-center text-slate-400">
            <i class="fa-solid fa-building-columns text-4xl mb-3 text-slate-300"></i>
            <p>Belum ada fasilitas yang ditambahkan.</p>
        </div>
        @endforelse
    </div>
</div>
@endsection
