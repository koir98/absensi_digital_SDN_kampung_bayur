@extends('layouts.public')

@section('title', 'Berita & Artikel Sekolah - SDN Kampung Bayur')

@section('content')
<!-- Header Banner Warta -->
<div class="bg-navy-950 text-white py-14 border-b border-white/10 relative overflow-hidden">
    <div class="absolute -top-32 -left-32 w-80 h-80 bg-blue-600/20 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute -bottom-32 -right-32 w-80 h-80 bg-amber-500/15 rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-8 relative z-10">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <span class="text-xs font-bold text-amber-400 uppercase tracking-widest block mb-2">Portal Informasi Sekolah</span>
                <h1 class="text-3xl sm:text-4xl font-black">Berita & Kabar Terkini</h1>
                <p class="text-slate-400 text-xs sm:text-sm mt-2 max-w-2xl">
                    Informasi terpercaya seputar kegiatan edukasi, prestasi siswa-siswi, inovasi digital, serta agenda resmi SDN Kampung Bayur.
                </p>
            </div>

            <!-- Form Pencarian Berita -->
            <form action="{{ route('public.berita') }}" method="GET" class="shrink-0 w-full md:w-80">
                <div class="relative">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari warta berita..." class="w-full pl-10 pr-4 py-2.5 rounded-2xl bg-white/10 border border-white/20 text-xs text-white placeholder-slate-400 focus:outline-hidden focus:ring-2 focus:ring-amber-500 backdrop-blur-md">
                    <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-3 text-slate-400 text-xs"></i>
                </div>
            </form>
        </div>

        <!-- Filter Kategori Kancing -->
        <div class="flex flex-wrap items-center gap-2 mt-8 pt-6 border-t border-white/10">
            <a href="{{ route('public.berita') }}" class="px-4 py-1.5 rounded-xl text-xs font-bold transition {{ !request('kategori') ? 'bg-amber-500 text-navy-950 shadow-md shadow-amber-500/20' : 'bg-white/5 text-slate-300 hover:bg-white/10 hover:text-white' }}">
                Semua
            </a>
            @foreach($categories as $cat)
            <a href="{{ route('public.berita', ['kategori' => $cat]) }}" class="px-4 py-1.5 rounded-xl text-xs font-bold transition {{ request('kategori') == $cat ? 'bg-amber-500 text-navy-950 shadow-md shadow-amber-500/20' : 'bg-white/5 text-slate-300 hover:bg-white/10 hover:text-white' }}">
                {{ $cat }}
            </a>
            @endforeach
        </div>
    </div>
</div>

<!-- Main Content Grid -->
<div class="max-w-7xl mx-auto px-4 sm:px-8 py-16">
    @if($newsList->isEmpty())
    <div class="bg-white rounded-3xl p-16 text-center border border-slate-200">
        <div class="w-20 h-20 rounded-full bg-slate-100 mx-auto flex items-center justify-center text-slate-400 mb-4">
            <i class="fa-regular fa-newspaper text-3xl"></i>
        </div>
        <h3 class="font-black text-slate-900 text-lg">Belum Ada Berita Ditemukan</h3>
        <p class="text-xs text-slate-500 mt-1 max-w-md mx-auto">
            @if(request('q') || request('kategori'))
                Tidak ada berita yang cocok dengan kata kunci atau filter yang Anda pilih.
                <br><a href="{{ route('public.berita') }}" class="text-amber-600 font-bold hover:underline mt-2 inline-block">Lihat Semua Berita</a>
            @else
                Saat ini belum ada warta atau pengumuman yang dipublikasikan.
            @endif
        </p>
    </div>
    @else
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @foreach($newsList as $item)
        <article class="bg-white rounded-3xl overflow-hidden border border-slate-200/90 shadow-xs hover:shadow-2xl hover:-translate-y-1 transition duration-300 flex flex-col justify-between group">
            <div>
                <!-- Image Header with Category Badge & YouTube Indicator -->
                <div class="h-56 overflow-hidden relative bg-slate-100">
                    <img src="{{ $item->foto }}" alt="{{ $item->judul }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <span class="absolute top-4 left-4 px-3.5 py-1 rounded-full bg-navy-950/85 backdrop-blur-md text-amber-400 text-[10px] font-black uppercase tracking-wider border border-white/20 shadow-xs">
                        {{ $item->kategori }}
                    </span>
                    @if($item->youtube_url)
                    <span class="absolute top-4 right-4 px-3 py-1 rounded-full bg-red-600/90 backdrop-blur-md text-white text-[10px] font-bold flex items-center gap-1.5 shadow-md">
                        <i class="fa-brands fa-youtube"></i> Video
                    </span>
                    @endif
                </div>

                <!-- Text Content -->
                <div class="p-6">
                    <div class="flex items-center gap-3 text-[11px] text-slate-400 mb-3">
                        <span class="flex items-center gap-1.5"><i class="fa-regular fa-calendar text-amber-500"></i> {{ optional($item->tanggal_publikasi)->translatedFormat('d F Y') }}</span>
                        <span>&bull;</span>
                        <span class="flex items-center gap-1.5"><i class="fa-regular fa-user text-blue-500"></i> {{ $item->penulis }}</span>
                    </div>

                    <h2 class="font-extrabold text-lg text-slate-900 group-hover:text-amber-600 transition leading-snug line-clamp-2 mb-3">
                        <a href="{{ route('public.berita.detail', $item->slug ?: $item->id) }}">
                            {{ $item->judul }}
                        </a>
                    </h2>

                    <p class="text-xs text-slate-600 leading-relaxed line-clamp-3">
                        {{ $item->ringkasan ?: strip_tags($item->konten) }}
                    </p>
                </div>
            </div>

            <!-- Footer Action -->
            <div class="px-6 pb-6 pt-2">
                <a href="{{ route('public.berita.detail', $item->slug ?: $item->id) }}" class="inline-flex items-center gap-2 text-xs font-black text-navy-950 group-hover:text-amber-500 transition">
                    <span>Baca Selengkapnya</span>
                    <i class="fa-solid fa-arrow-right text-[11px] group-hover:translate-x-1.5 transition-transform"></i>
                </a>
            </div>
        </article>
        @endforeach
    </div>

    <!-- Pagination -->
    <div class="mt-12">
        {{ $newsList->links() }}
    </div>
    @endif
</div>
@endsection
