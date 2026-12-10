@extends('layouts.public')

@section('title', $news->judul . ' - SDN Kampung Bayur')

@section('content')
<!-- Header Article -->
<div class="bg-navy-950 text-white py-14 border-b border-white/10 relative overflow-hidden">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 relative z-10">
        <a href="{{ route('public.berita') }}" class="inline-flex items-center gap-2 text-xs font-bold text-amber-400 hover:text-amber-300 transition mb-4">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Kembali ke Warta Berita</span>
        </a>

        <div class="flex items-center gap-2 mb-3">
            <span class="px-3 py-1 rounded-full bg-amber-500/20 text-amber-400 text-[10px] font-bold uppercase tracking-wider border border-amber-500/30">
                {{ $news->kategori }}
            </span>
            <span class="text-xs text-slate-400">&bull;</span>
            <span class="text-xs text-slate-400 flex items-center gap-1.5">
                <i class="fa-regular fa-calendar text-amber-400"></i>
                {{ optional($news->tanggal_publikasi)->translatedFormat('l, d F Y') }}
            </span>
        </div>

        <h1 class="text-2xl sm:text-3xl lg:text-4xl font-black leading-snug">
            {{ $news->judul }}
        </h1>

        <div class="flex items-center gap-3 mt-4 pt-4 border-t border-white/10 text-xs text-slate-300">
            <div class="w-8 h-8 rounded-full bg-amber-500/20 text-amber-400 flex items-center justify-center font-bold">
                <i class="fa-solid fa-user"></i>
            </div>
            <div>
                <span class="block font-bold text-white">{{ $news->penulis }}</span>
                <span class="text-[10px] text-slate-400">Pendidik & Humas SDN Kampung Bayur</span>
            </div>
        </div>
    </div>
</div>

<!-- Article Body -->
<div class="max-w-4xl mx-auto px-4 sm:px-6 py-12">
    <!-- Featured Image / YouTube Video Player -->
    @if($news->youtube_id)
    <div class="rounded-3xl overflow-hidden border border-slate-200 shadow-2xl mb-10 bg-black aspect-video relative">
        <iframe class="w-full h-full" 
                src="https://www.youtube.com/embed/{{ $news->youtube_id }}?rel=0&modestbranding=1" 
                title="{{ $news->judul }}" 
                frameborder="0" 
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
                allowfullscreen>
        </iframe>
    </div>
    @elseif($news->foto)
    <div class="rounded-3xl overflow-hidden border border-slate-200 shadow-xl mb-10 bg-slate-100 max-h-[500px]">
        <img src="{{ $news->foto }}" alt="{{ $news->judul }}" class="w-full h-full object-cover">
    </div>
    @endif

    @if($news->youtube_id && $news->foto)
    <!-- Thumbnail Foto Tambahan Jika Ada Video -->
    <div class="mb-8 p-4 rounded-2xl bg-slate-50 border border-slate-200 flex items-center gap-4">
        <img src="{{ $news->foto }}" alt="{{ $news->judul }}" class="w-20 h-16 rounded-xl object-cover border border-slate-200">
        <div>
            <span class="text-xs font-bold text-slate-800 block">Dokumentasi Foto Kegiatan</span>
            <span class="text-[11px] text-slate-500">Tersedia tayangan video YouTube dan foto dokumentasi kegiatan.</span>
        </div>
    </div>
    @endif

    <!-- Content Paragraphs -->
    <div class="prose prose-slate max-w-none text-slate-700 leading-relaxed space-y-4 text-sm sm:text-base">
        {!! nl2br(e($news->konten)) !!}
    </div>

    <!-- Share / Footer Navigation -->
    <div class="mt-12 pt-8 border-t border-slate-200 flex flex-wrap items-center justify-between gap-4">
        <a href="{{ route('public.berita') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition flex items-center gap-2">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Daftar Berita Lainnya</span>
        </a>

        <div class="flex items-center gap-2 text-xs font-bold text-slate-500">
            <span>Bagikan:</span>
            <a href="https://api.whatsapp.com/send?text={{ urlencode($news->judul . ' - ' . url()->current()) }}" target="_blank" class="w-9 h-9 rounded-xl bg-emerald-500 text-white flex items-center justify-center hover:bg-emerald-600 transition">
                <i class="fa-brands fa-whatsapp text-sm"></i>
            </a>
            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" target="_blank" class="w-9 h-9 rounded-xl bg-blue-600 text-white flex items-center justify-center hover:bg-blue-700 transition">
                <i class="fa-brands fa-facebook-f text-sm"></i>
            </a>
        </div>
    </div>
</div>
@endsection
