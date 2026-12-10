@extends('layouts.public')

@section('title', 'Guru & Tenaga Kependidikan - SDN Kampung Bayur')

@section('content')
<div class="bg-navy-950 text-white py-14 border-b border-white/10 relative overflow-hidden">
    <div class="absolute -right-20 -bottom-20 w-80 h-80 bg-amber-500/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-8 relative z-10">
        <span class="text-xs font-bold text-amber-400 uppercase tracking-widest block mb-2">Pendidik Berdedikasi</span>
        <h1 class="text-3xl sm:text-4xl font-black">Dewan Guru & Tenaga Kependidikan</h1>
        <p class="text-slate-400 text-xs sm:text-sm mt-2 max-w-2xl">Mengenal para pengajar berpengalaman, berkompeten, dan ramah yang membimbing putra-putri di SDN Kampung Bayur.</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-8 py-16">
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @forelse($teachers as $teacher)
        @php
            $profile = $teacher->teacherProfile;
            $managed = $teacher->managedClass;
            $fotoUrl = $teacher->foto ? (str_starts_with($teacher->foto, 'http') ? $teacher->foto : asset($teacher->foto)) : null;
        @endphp
        <div class="bg-white rounded-3xl overflow-hidden border border-slate-200/90 shadow-sm hover:shadow-xl transition-all duration-300 group flex flex-col justify-between">
            <div>
                <!-- Teacher Photo -->
                <div class="h-72 bg-slate-900 overflow-hidden relative">
                    @if($fotoUrl)
                        <img src="{{ $fotoUrl }}" 
                             alt="{{ $teacher->name }}" 
                             class="w-full h-full object-cover object-top group-hover:scale-105 transition duration-500">
                    @else
                        <div class="w-full h-full bg-gradient-to-tr from-navy-900 to-slate-800 flex flex-col items-center justify-center text-white">
                            <div class="w-20 h-20 rounded-2xl bg-amber-500/20 text-amber-400 border border-amber-500/30 font-black text-2xl flex items-center justify-center mb-2">
                                {{ strtoupper(substr($teacher->name, 0, 2)) }}
                            </div>
                            <span class="text-xs text-slate-300 font-semibold text-center px-4">{{ $teacher->name }}</span>
                        </div>
                    @endif

                    <!-- Role / Class Badge Overlay -->
                    <div class="absolute top-3 right-3 flex flex-col items-end gap-1.5">
                        <span class="px-2.5 py-1 rounded-full bg-navy-950/85 backdrop-blur-md text-amber-400 text-[10px] font-black uppercase tracking-wider border border-white/10 shadow-md">
                            @if($teacher->role === 'kepala_sekolah')
                                Kepala Sekolah
                            @elseif($managed)
                                Wali {{ $managed->nama_kelas }}
                            @elseif($teacher->role === 'admin')
                                Admin TU
                            @else
                                {{ $profile->jabatan ?? $teacher->jabatan ?? 'Guru' }}
                            @endif
                        </span>
                        
                        @if(!empty($profile->status_kepegawaian))
                        <span class="px-2 py-0.5 rounded-full bg-slate-900/80 backdrop-blur-md text-white text-[9px] font-bold tracking-wider border border-white/10">
                            {{ $profile->status_kepegawaian }}
                        </span>
                        @endif
                    </div>
                </div>

                <!-- Teacher Details -->
                <div class="p-5">
                    <h3 class="font-bold text-base text-slate-900 group-hover:text-amber-600 transition leading-snug">
                        {{ $teacher->name }}
                    </h3>
                    
                    <p class="text-xs text-slate-600 font-medium mt-1">
                        @if($managed)
                            Guru Wali {{ $managed->nama_kelas }}
                        @else
                            {{ $profile->jabatan ?? $teacher->jabatan ?? 'Tenaga Pendidik' }}
                        @endif
                    </p>

                    <div class="mt-3.5 pt-3 border-t border-slate-100 text-[11px] text-slate-600 space-y-1.5 font-medium">
                        <div class="flex items-center justify-between">
                            <span class="text-slate-400 flex items-center gap-1.5"><i class="fa-solid fa-id-badge text-slate-400 text-xs"></i> NIP:</span>
                            <span class="font-mono font-bold text-slate-800">{{ $teacher->nip ?? ($profile->nip ?? '-') }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-slate-400 flex items-center gap-1.5"><i class="fa-solid fa-certificate text-slate-400 text-xs"></i> NUPTK:</span>
                            <span class="font-mono text-slate-700">{{ $profile->nuptk ?? '-' }}</span>
                        </div>
                        @if(!empty($profile->pangkat_gol) && $profile->pangkat_gol !== '-')
                        <div class="flex items-center justify-between">
                            <span class="text-slate-400 flex items-center gap-1.5"><i class="fa-solid fa-award text-slate-400 text-xs"></i> Pangkat/Gol:</span>
                            <span class="text-slate-700 font-semibold">{{ $profile->pangkat_gol }}</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Footer Card -->
            <div class="p-4 bg-slate-50 border-t border-slate-100 flex items-center justify-between text-xs">
                <span class="text-emerald-700 font-bold text-[11px] flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span> Tenaga Pendidik Aktif
                </span>
                <span class="text-slate-500 text-[10px] font-semibold">
                    {{ $profile->status_kepegawaian ?? 'Terdaftar' }}
                </span>
            </div>
        </div>
        @empty
        <div class="col-span-full py-16 text-center text-slate-400">
            <i class="fa-solid fa-users text-4xl mb-3 text-slate-300"></i>
            <p>Data dewan guru belum tersedia.</p>
        </div>
        @endforelse
    </div>
</div>
@endsection
