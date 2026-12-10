@extends('layouts.public')

@section('title', 'Galeri Foto & Video Kegiatan - SDN Kampung Bayur')

@section('content')
<div class="bg-navy-950 text-white py-14 border-b border-white/10 relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-8 relative z-10">
        <span class="text-xs font-bold text-amber-400 uppercase tracking-widest block mb-2">Dokumentasi Sekolah</span>
        <h1 class="text-3xl sm:text-4xl font-black">Galeri Foto & Video Aktivitas Siswa</h1>
        <p class="text-slate-400 text-xs sm:text-sm mt-2 max-w-2xl">Momen kebersamaan, kreativitas belajar, upacara bendera, perkemahan pramuka, pentas seni, dan video dokumentasi kegiatan resmi.</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-8 py-16">
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @forelse($galleries as $g)
        <div class="bg-white rounded-3xl overflow-hidden border border-slate-200 shadow-xs hover:shadow-2xl transition group duration-300 flex flex-col justify-between">
            <div>
                <div class="h-60 overflow-hidden relative bg-slate-900 flex items-center justify-center">
                    @if($g->tipe === 'video' && $g->video_url)
                        <video class="w-full h-full object-cover" controls preload="metadata" poster="{{ $g->foto }}">
                            <source src="{{ $g->video_url }}" type="video/mp4">
                            Browser Anda tidak mendukung tag video.
                        </video>
                    @else
                        <img src="{{ $g->foto }}" alt="{{ $g->judul }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                    @endif

                    <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-navy-950/85 backdrop-blur-md text-amber-400 text-[10px] font-bold uppercase tracking-wider border border-white/10">
                        {{ $g->kategori }}
                    </span>

                    <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full {{ $g->tipe === 'video' ? 'bg-rose-600 text-white' : 'bg-blue-600 text-white' }} text-[10px] font-black uppercase tracking-wider shadow-md">
                        <i class="fa-solid {{ $g->tipe === 'video' ? 'fa-video' : 'fa-camera' }} mr-1"></i>
                        {{ $g->tipe ?? 'foto' }}
                    </span>
                </div>
                <div class="p-4">
                    <h4 class="text-xs font-bold text-slate-800 line-clamp-2 leading-snug">{{ $g->judul }}</h4>
                    @if($g->keterangan)
                    <p class="text-[11px] text-slate-500 mt-1 line-clamp-2">{{ $g->keterangan }}</p>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full py-16 text-center text-slate-400">
            <i class="fa-solid fa-photo-film text-5xl mb-3 text-slate-300"></i>
            <p>Belum ada dokumentasi foto atau video kegiatan yang diunggah.</p>
        </div>
        @endforelse
    </div>
</div>
@endsection
