@extends('layouts.public')

@section('title', 'Prestasi Sekolah & Siswa Juara - SDN Kampung Bayur')

@section('content')
<!-- Header Banner Prestasi -->
<div class="bg-navy-950 text-white py-14 border-b border-white/10 relative overflow-hidden">
    <div class="absolute -top-32 -left-32 w-80 h-80 bg-amber-500/15 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute -bottom-32 -right-32 w-80 h-80 bg-blue-600/20 rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-8 relative z-10">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <span class="text-xs font-bold text-amber-400 uppercase tracking-widest block mb-2">Galeri Kejuaraan</span>
                <h1 class="text-3xl sm:text-4xl font-black">Prestasi Siswa & Kejuaraan Sekolah</h1>
                <p class="text-slate-400 text-xs sm:text-sm mt-2 max-w-2xl">
                    Apresiasi atas dedikasi dan kerja keras para peserta didik yang telah mengharumkan nama SDN Kampung Bayur di berbagai bidang.
                </p>
            </div>

            <!-- Filter Kategori / Tingkat -->
            <form action="{{ route('public.prestasi') }}" method="GET" class="flex flex-wrap items-center gap-2">
                <select name="kategori" onchange="this.form.submit()" class="px-3.5 py-2 rounded-xl bg-white/10 border border-white/20 text-xs text-white focus:outline-hidden focus:ring-2 focus:ring-amber-500 backdrop-blur-md">
                    <option value="" class="text-slate-900">Semua Kategori</option>
                    @foreach($categories as $cat)
                    <option value="{{ $cat }}" {{ request('kategori') == $cat ? 'selected' : '' }} class="text-slate-900">{{ $cat }}</option>
                    @endforeach
                </select>

                <select name="tingkat" onchange="this.form.submit()" class="px-3.5 py-2 rounded-xl bg-white/10 border border-white/20 text-xs text-white focus:outline-hidden focus:ring-2 focus:ring-amber-500 backdrop-blur-md">
                    <option value="" class="text-slate-900">Semua Tingkat</option>
                    <option value="Kecamatan" {{ request('tingkat') == 'Kecamatan' ? 'selected' : '' }} class="text-slate-900">Kecamatan</option>
                    <option value="Kabupaten/Kota" {{ request('tingkat') == 'Kabupaten/Kota' ? 'selected' : '' }} class="text-slate-900">Kabupaten/Kota</option>
                    <option value="Provinsi" {{ request('tingkat') == 'Provinsi' ? 'selected' : '' }} class="text-slate-900">Provinsi</option>
                    <option value="Nasional" {{ request('tingkat') == 'Nasional' ? 'selected' : '' }} class="text-slate-900">Nasional</option>
                </select>

                @if(request('kategori') || request('tingkat'))
                <a href="{{ route('public.prestasi') }}" class="px-3 py-2 rounded-xl bg-rose-500/20 text-rose-300 text-xs font-bold hover:bg-rose-500/30 transition">Reset</a>
                @endif
            </form>
        </div>
    </div>
</div>

<!-- Main Content Grid -->
<div class="max-w-7xl mx-auto px-4 sm:px-8 py-16">
    @if($achievements->isEmpty())
    <div class="bg-white rounded-3xl p-16 text-center border border-slate-200">
        <div class="w-20 h-20 rounded-full bg-slate-100 mx-auto flex items-center justify-center text-slate-400 mb-4">
            <i class="fa-solid fa-trophy text-3xl"></i>
        </div>
        <h3 class="font-black text-slate-900 text-lg">Belum Ada Data Prestasi</h3>
        <p class="text-xs text-slate-500 mt-1 max-w-md mx-auto">
            @if(request('kategori') || request('tingkat'))
                Tidak ada data prestasi yang cocok dengan filter yang Anda pilih.
                <br><a href="{{ route('public.prestasi') }}" class="text-amber-600 font-bold hover:underline mt-2 inline-block">Lihat Semua Prestasi</a>
            @else
                Saat ini belum ada daftar prestasi yang ditampilkan.
            @endif
        </p>
    </div>
    @else
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @foreach($achievements as $item)
        <div class="bg-white rounded-3xl overflow-hidden border border-slate-200 shadow-xs hover:shadow-2xl hover:-translate-y-1 transition duration-300 flex flex-col justify-between group">
            <div>
                <!-- Foto Prestasi -->
                <div class="h-52 overflow-hidden relative bg-slate-100">
                    <img src="{{ $item->foto }}" alt="{{ $item->judul }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <span class="absolute top-3.5 left-3.5 px-3 py-1 rounded-full bg-navy-950/85 backdrop-blur-md text-amber-400 text-[10px] font-black uppercase tracking-wider border border-white/20">
                        {{ $item->peringkat }}
                    </span>
                    <span class="absolute top-3.5 right-3.5 px-2.5 py-0.5 rounded-full bg-blue-600/90 text-white text-[10px] font-bold backdrop-blur-xs">
                        {{ $item->tingkat }}
                    </span>
                </div>

                <div class="p-6">
                    <div class="flex items-center justify-between text-[11px] text-slate-400 mb-2">
                        <span class="font-bold text-amber-600"><i class="fa-solid fa-medal mr-1"></i> {{ $item->kategori }}</span>
                        <span class="font-semibold text-slate-400">Tahun {{ $item->tahun }}</span>
                    </div>

                    <h2 class="font-extrabold text-base text-slate-900 leading-snug group-hover:text-amber-600 transition mb-3">
                        {{ $item->judul }}
                    </h2>

                    <div class="space-y-1.5 pt-3 border-t border-slate-100 text-xs">
                        <p class="text-slate-800 font-bold flex items-center gap-2">
                            <i class="fa-solid fa-user-graduate text-blue-600 text-xs w-4"></i>
                            <span>{{ $item->nama_siswa }}</span>
                            @if($item->kelas)
                            <span class="text-[10px] font-semibold px-2 py-0.5 rounded-md bg-blue-50 text-blue-700">({{ $item->kelas }})</span>
                            @endif
                        </p>

                        @if($item->penyelenggara)
                        <p class="text-slate-500 text-[11px] flex items-center gap-2">
                            <i class="fa-solid fa-landmark text-slate-400 text-xs w-4"></i>
                            <span>{{ $item->penyelenggara }}</span>
                        </p>
                        @endif

                        @if($item->deskripsi)
                        <p class="text-slate-600 text-xs mt-2 line-clamp-2 leading-relaxed">
                            {{ $item->deskripsi }}
                        </p>
                        @endif
                    </div>
                </div>
            </div>

            <div class="px-6 pb-6 pt-2">
                <span class="text-[11px] text-emerald-600 font-bold flex items-center gap-1.5">
                    <i class="fa-solid fa-circle-check"></i>
                    <span>Terverifikasi Sekolah</span>
                </span>
            </div>
        </div>
        @endforeach
    </div>

    <div class="mt-12">
        {{ $achievements->links() }}
    </div>
    @endif
</div>
@endsection
