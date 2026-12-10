@extends('layouts.app')

@section('title', auth()->user()->isGuru() ? 'Data Siswa ' . (auth()->user()->managedClass->nama_kelas ?? 'Kelas') : 'Data Siswa SDN Kampung Bayur')
@section('page-title', auth()->user()->isGuru() ? 'Daftar Siswa ' . (auth()->user()->managedClass->nama_kelas ?? 'Kelas Saya') : 'Kelola Seluruh Data Siswa (Kelas 1-6)')

@section('content')
<div class="space-y-6">

    <!-- Top Action & Search Bar -->
    <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
        
        <form action="{{ route('students.index') }}" method="GET" class="flex flex-wrap items-center gap-3 flex-1">
            <div class="relative flex-1 min-w-[200px] max-w-sm">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                    <i class="fa-solid fa-magnifying-glass text-xs"></i>
                </span>
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama, NISN, atau NIS..."
                    class="w-full pl-9 pr-3 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:outline-none focus:border-amber-500">
            </div>

            @if(!auth()->user()->isGuru())
            <div>
                <select name="class_id" class="px-3 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:outline-none focus:border-amber-500 font-semibold">
                    <option value="">Semua Kelas (1-6)</option>
                    @foreach($classes as $c)
                        <option value="{{ $c->id }}" {{ $classId == $c->id ? 'selected' : '' }}>
                            {{ $c->nama_kelas }} (Tingkat {{ $c->tingkat }})
                        </option>
                    @endforeach
                </select>
            </div>
            @else
            <input type="hidden" name="class_id" value="{{ auth()->user()->managedClass->id ?? '' }}">
            @endif

            <button type="submit" class="px-4 py-2 bg-navy-950 hover:bg-slate-800 text-white font-bold text-xs rounded-xl transition">
                Cari
            </button>
            @if($search || ($classId && !auth()->user()->isGuru()))
                <a href="{{ route('students.index') }}" class="text-xs text-rose-500 hover:underline">Reset</a>
            @endif
        </form>

        @if(auth()->user()->role === 'admin')
        <div class="flex items-center gap-2">
            <a href="{{ route('students.printCardsBatch', ['class_id' => $classId]) }}" target="_blank" class="px-4 py-2.5 rounded-xl bg-indigo-50 text-indigo-700 hover:bg-indigo-100 border border-indigo-200 text-xs font-bold transition flex items-center gap-1.5">
                <i class="fa-solid fa-print"></i>
                <span>Cetak Kartu QR</span>
            </a>

            <a href="{{ route('students.create') }}" class="px-4 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-navy-950 text-xs font-black shadow-md shadow-amber-500/20 transition flex items-center gap-1.5">
                <i class="fa-solid fa-user-plus"></i>
                <span>Tambah Siswa Baru</span>
            </a>
        </div>
        @else
        <div class="px-3.5 py-2 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 text-xs font-bold flex items-center gap-2">
            <i class="fa-solid fa-chalkboard-user text-amber-600"></i>
            <span>Wali {{ auth()->user()->managedClass->nama_kelas ?? 'Kelas Saya' }}</span>
            <span class="text-slate-400">&bull; {{ $students->total() }} Murid</span>
        </div>
        @endif

    </div>

    <!-- Students Table -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-slate-100 text-slate-400 font-semibold uppercase tracking-wider bg-slate-50">
                        <th class="py-3 px-3">Nama Siswa</th>
                        <th class="py-3 px-3">NISN / NIS</th>
                        <th class="py-3 px-3">Kelas</th>
                        <th class="py-3 px-3">Jenis Kelamin</th>
                        <th class="py-3 px-3">Orang Tua / Alamat</th>
                        <th class="py-3 px-3 text-center">Status</th>
                        <th class="py-3 px-3 text-center">Aksi / Hak Akses</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-600">
                    @forelse($students as $s)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="py-3 px-3">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl bg-amber-50 text-amber-800 border border-amber-200 flex items-center justify-center font-black text-xs">
                                    {{ strtoupper(substr($s->nama_lengkap, 0, 1)) }}
                                </div>
                                <div>
                                    <span class="font-bold text-slate-900 block text-xs">{{ $s->nama_lengkap }}</span>
                                    <span class="text-[10px] text-slate-400 font-mono">{{ $s->qr_code_token }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="py-3 px-3 font-mono">
                            <span class="font-bold text-slate-800">{{ $s->nisn }}</span>
                            <span class="block text-[10px] text-slate-400">NIS: {{ $s->nis ?? '-' }}</span>
                        </td>
                        <td class="py-3 px-3">
                            <span class="px-2.5 py-1 rounded-lg bg-amber-50 text-amber-900 border border-amber-200 font-black text-[11px]">
                                {{ $s->schoolClass->nama_kelas ?? '-' }}
                            </span>
                        </td>
                        <td class="py-3 px-3 font-semibold {{ $s->jenis_kelamin === 'L' ? 'text-blue-600' : 'text-pink-600' }}">
                            {{ $s->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}
                        </td>
                        <td class="py-3 px-3">
                            <span class="block text-slate-800 font-medium">{{ $s->nama_ortu ?? '-' }}</span>
                            <span class="text-[10px] text-slate-400 truncate max-w-[200px] block">{{ $s->alamat ?? '-' }}</span>
                        </td>
                        <td class="py-3 px-3 text-center">
                            @if($s->status_aktif)
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">Aktif</span>
                            @else
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600">Nonaktif</span>
                            @endif
                        </td>
                        <td class="py-3 px-3 text-center">
                            @if(auth()->user()->role === 'admin')
                            <div class="flex items-center justify-center gap-1.5">
                                <a href="{{ route('students.printCard', $s->id) }}" target="_blank" title="Cetak Kartu Siswa"
                                    class="p-2 rounded-lg bg-indigo-50 text-indigo-600 hover:bg-indigo-600 hover:text-white transition">
                                    <i class="fa-solid fa-id-badge text-xs"></i>
                                </a>
                                <a href="{{ route('students.edit', $s->id) }}" title="Edit Siswa"
                                    class="p-2 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white transition">
                                    <i class="fa-solid fa-pen-to-square text-xs"></i>
                                </a>
                                <form action="{{ route('students.destroy', $s->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data siswa ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" title="Hapus Siswa" class="p-2 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white transition">
                                        <i class="fa-solid fa-trash text-xs"></i>
                                    </button>
                                </form>
                            </div>
                            @else
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600">
                                <i class="fa-solid fa-eye mr-1"></i> Terbaca
                            </span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-8 text-center text-slate-400">Tidak ada data siswa yang cocok.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $students->links() }}
        </div>
    </div>

</div>
@endsection
