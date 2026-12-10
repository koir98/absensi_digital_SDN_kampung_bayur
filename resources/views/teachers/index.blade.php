@extends('layouts.app')

@section('title', 'Data Guru & Pegawai')
@section('page-title', 'Kelola Akun Guru & Hak Akses Kelas')

@section('content')
<div class="space-y-6">

    <!-- Top Action & Search Bar -->
    <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
        
        <form action="{{ route('teachers.index') }}" method="GET" class="flex flex-wrap items-center gap-3 flex-1">
            <div class="relative flex-1 min-w-[200px] max-w-sm">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                    <i class="fa-solid fa-magnifying-glass text-xs"></i>
                </span>
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama, NIP, username, atau email..."
                    class="w-full pl-9 pr-3 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:outline-none focus:border-amber-500">
            </div>

            <div>
                <select name="role" class="px-3 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:outline-none focus:border-amber-500 font-semibold">
                    <option value="">Semua Peran</option>
                    <option value="guru" {{ $role === 'guru' ? 'selected' : '' }}>Guru Kelas</option>
                    <option value="admin" {{ $role === 'admin' ? 'selected' : '' }}>Admin Tata Usaha</option>
                    <option value="kepala_sekolah" {{ $role === 'kepala_sekolah' ? 'selected' : '' }}>Kepala Sekolah</option>
                </select>
            </div>

            <button type="submit" class="px-4 py-2 bg-navy-950 hover:bg-slate-800 text-white font-bold text-xs rounded-xl transition">
                Cari
            </button>
            @if($search || $role)
                <a href="{{ route('teachers.index') }}" class="text-xs text-rose-500 hover:underline">Reset</a>
            @endif
        </form>

        <a href="{{ route('teachers.create') }}" class="px-4 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-navy-950 text-xs font-black shadow-md shadow-amber-500/20 transition flex items-center gap-1.5">
            <i class="fa-solid fa-user-plus"></i>
            <span>Tambah Akun Guru Baru</span>
        </a>

    </div>

    <!-- Info Box Hak Akses Kelas -->
    <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-xs text-amber-900 flex items-start gap-3">
        <i class="fa-solid fa-circle-info text-amber-600 text-base mt-0.5"></i>
        <div>
            <strong class="font-bold">Sistem Pembagian Kelas (Class-Based Access Control):</strong>
            <p class="text-amber-800 mt-0.5">
                Admin berwenang penuh menentukan kelas tanggung jawab setiap guru. Setiap guru yang login ke Portal Guru hanya dapat mengelola data siswa dan absensi sesuai rombel kelas yang ditetapkan pada kolom <strong>Hak Akses Kelas</strong>.
            </p>
        </div>
    </div>

    <!-- Teachers Table -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-slate-200 text-slate-400 font-bold uppercase tracking-wider bg-slate-50">
                        <th class="py-3 px-3">Foto & Nama Lengkap</th>
                        <th class="py-3 px-3">NIP / NUPTK</th>
                        <th class="py-3 px-3">Username & Email Login</th>
                        <th class="py-3 px-3">Pangkat / Golongan</th>
                        <th class="py-3 px-3">Hak Akses Kelas</th>
                        <th class="py-3 px-3">Status Pegawai</th>
                        <th class="py-3 px-3 text-center">Status</th>
                        <th class="py-3 px-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-600">
                    @forelse($teachers as $t)
                    @php
                        $profile = $t->teacherProfile;
                        $fotoUrl = $t->foto ? (str_starts_with($t->foto, 'http') ? $t->foto : asset($t->foto)) : null;
                    @endphp
                    <tr class="hover:bg-slate-50 transition">
                        <td class="py-3 px-3">
                            <div class="flex items-center gap-3">
                                @if($fotoUrl)
                                    <img src="{{ $fotoUrl }}" alt="{{ $t->name }}" class="w-12 h-12 rounded-2xl object-cover object-top border-2 border-amber-500 shadow-sm">
                                @else
                                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-amber-500 to-amber-600 text-navy-950 font-black flex items-center justify-center text-xs shadow-xs">
                                        {{ strtoupper(substr($t->name, 0, 2)) }}
                                    </div>
                                @endif
                                <div>
                                    <span class="font-bold text-slate-900 block text-xs">{{ $t->name }}</span>
                                    <span class="text-[10px] text-slate-400">{{ $profile->jabatan ?? ($t->jabatan ?? 'Tenaga Pendidik') }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="py-3 px-3 font-mono">
                            <span class="font-bold text-slate-800 block">NIP: {{ $t->nip ?? '-' }}</span>
                            <span class="text-[10px] text-slate-500">NUPTK: {{ $profile->nuptk ?? '-' }}</span>
                        </td>
                        <td class="py-3 px-3">
                            <span class="block font-bold text-slate-800 font-mono">{{ $t->username ?? '-' }}</span>
                            <span class="text-[10px] text-slate-400">{{ $t->email ?? '-' }}</span>
                        </td>
                        <td class="py-3 px-3">
                            <span class="font-semibold text-slate-700 block">{{ $profile->pangkat_gol ?? '-' }}</span>
                        </td>
                        <td class="py-3 px-3">
                            @if($t->managedClass)
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-black bg-emerald-100 text-emerald-800 border border-emerald-200 shadow-2xs">
                                    <i class="fa-solid fa-chalkboard"></i>
                                    Wali {{ $t->managedClass->nama_kelas }}
                                </span>
                            @elseif($t->role === 'admin')
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-black bg-blue-100 text-blue-800 border border-blue-200">
                                    <i class="fa-solid fa-unlock-keyhole"></i>
                                    Semua Kelas (1-6)
                                </span>
                            @elseif($t->role === 'kepala_sekolah')
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-black bg-amber-100 text-amber-800 border border-amber-200">
                                    <i class="fa-solid fa-user-tie"></i>
                                    Monitoring Penuh
                                </span>
                            @else
                                <span class="text-[10px] text-slate-400 italic">Belum ditentukan</span>
                            @endif
                        </td>
                        <td class="py-3 px-3">
                            <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-800 font-bold text-[11px]">
                                {{ $profile->status_kepegawaian ?? ($t->jabatan ?? '-') }}
                            </span>
                        </td>
                        <td class="py-3 px-3 text-center">
                            @if($t->status_aktif)
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">Aktif</span>
                            @else
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-800">Nonaktif</span>
                            @endif
                        </td>
                        <td class="py-3 px-3 text-center">
                            <div class="flex items-center justify-center gap-1.5">
                                <a href="{{ route('teachers.edit', $t->id) }}" title="Edit Data & Hak Akses Kelas"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-navy-950 hover:bg-slate-800 text-white font-bold text-xs shadow-xs transition">
                                    <i class="fa-solid fa-pen-to-square text-xs text-amber-400"></i>
                                    <span>Kelola</span>
                                </a>
                                @if($t->id !== auth()->id())
                                <form action="{{ route('teachers.destroy', $t->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data akun guru ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" title="Hapus Akun Guru" class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-xl bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white font-bold text-xs transition">
                                        <i class="fa-solid fa-trash text-xs"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="py-8 text-center text-slate-400">Tidak ada data guru yang cocok.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $teachers->links() }}
        </div>
    </div>

</div>
@endsection
