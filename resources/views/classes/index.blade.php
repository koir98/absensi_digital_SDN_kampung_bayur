@extends('layouts.app')

@section('title', 'Data Kelas')
@section('page-title', 'Kelola Rombongan Belajar (Kelas)')

@section('content')
<div class="space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h3 class="font-bold text-slate-900 text-base">Daftar Kelas & Wali Kelas</h3>
            <p class="text-xs text-slate-400">Rombel Kelas 1 sampai 6 di SDN Kampung Bayur</p>
        </div>
        <button type="button" onclick="openAddClassModal()" class="px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-md shadow-blue-500/20 transition flex items-center gap-1.5">
            <i class="fa-solid fa-plus"></i>
            <span>Tambah Kelas</span>
        </button>
    </div>

    <!-- Class Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($classes as $c)
        <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs flex flex-col justify-between hover:border-blue-400 transition">
            <div>
                <div class="flex items-center justify-between mb-3">
                    <span class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-sm">
                        {{ $c->tingkat }}
                    </span>
                    <div class="flex items-center gap-1">
                        <button type="button" onclick="openEditClassModal({{ $c->id }}, '{{ addslashes($c->nama_kelas) }}', {{ $c->tingkat }}, '{{ $c->wali_kelas_id }}')"
                            class="p-2 rounded-lg text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition" title="Edit Kelas">
                            <i class="fa-solid fa-pen-to-square text-xs"></i>
                        </button>
                        <form action="{{ route('classes.destroy', $c->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kelas ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-2 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-slate-100 transition" title="Hapus Kelas">
                                <i class="fa-solid fa-trash text-xs"></i>
                            </button>
                        </form>
                    </div>
                </div>

                <h4 class="font-bold text-slate-900 text-lg mb-1">{{ $c->nama_kelas }}</h4>
                <div class="space-y-1.5 text-xs text-slate-500 mt-3">
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-chalkboard-user text-blue-500 w-4 text-center"></i>
                        <span>Wali Kelas: <strong class="text-slate-800">{{ $c->waliKelas->name ?? 'Belum Ditentukan' }}</strong></span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-users text-emerald-500 w-4 text-center"></i>
                        <span>Jumlah Siswa: <strong class="text-slate-800">{{ $c->students_count }}</strong> anak</span>
                    </div>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 mt-5 flex items-center gap-2">
                <a href="{{ route('students.index', ['class_id' => $c->id]) }}" class="flex-1 py-2 text-center text-xs font-semibold rounded-xl bg-slate-50 hover:bg-slate-100 text-slate-700 transition">
                    Lihat Siswa
                </a>
                <a href="{{ route('attendance.student.index', ['class_id' => $c->id]) }}" class="flex-1 py-2 text-center text-xs font-bold rounded-xl bg-blue-50 hover:bg-blue-100 text-blue-700 transition">
                    Input Absen
                </a>
            </div>
        </div>
        @empty
        <div class="col-span-full py-12 text-center text-slate-400 bg-white rounded-3xl border border-slate-200">
            <p>Belum ada data kelas yang terdaftar.</p>
        </div>
        @endforelse
    </div>

</div>

<!-- Modal Tambah Kelas -->
<div id="addClassModal" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl p-6 sm:p-8 max-w-md w-full shadow-2xl">
        <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-4">
            <h4 class="font-bold text-slate-900 text-base">Tambah Rombel Kelas</h4>
            <button type="button" onclick="closeAddClassModal()" class="text-slate-400 hover:text-slate-600">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <form action="{{ route('classes.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Kelas <span class="text-rose-500">*</span></label>
                <input type="text" name="nama_kelas" required placeholder="Contoh: Kelas 1B, Kelas 2A..."
                    class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:outline-none focus:border-blue-500 font-semibold">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Tingkat Kelas (1 - 6) <span class="text-rose-500">*</span></label>
                <select name="tingkat" required class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:outline-none focus:border-blue-500">
                    @for($i = 1; $i <= 6; $i++)
                        <option value="{{ $i }}">Tingkat {{ $i }}</option>
                    @endfor
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Pilih Wali Kelas</label>
                <select name="wali_kelas_id" class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:outline-none focus:border-blue-500">
                    <option value="">-- Pilih Guru Wali Kelas --</option>
                    @foreach($teachers as $t)
                        <option value="{{ $t->id }}">{{ $t->name }} ({{ $t->jabatan ?? 'Guru' }})</option>
                    @endforeach
                </select>
            </div>

            <div class="flex gap-2 pt-2">
                <button type="button" onclick="closeAddClassModal()" class="flex-1 py-2.5 rounded-xl border border-slate-200 text-slate-600 font-semibold text-xs hover:bg-slate-50">
                    Batal
                </button>
                <button type="submit" class="flex-1 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-md">
                    Simpan Kelas
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Kelas -->
<div id="editClassModal" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl p-6 sm:p-8 max-w-md w-full shadow-2xl">
        <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-4">
            <h4 class="font-bold text-slate-900 text-base">Edit Rombel Kelas</h4>
            <button type="button" onclick="closeEditClassModal()" class="text-slate-400 hover:text-slate-600">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <form id="editClassForm" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Kelas <span class="text-rose-500">*</span></label>
                <input type="text" name="nama_kelas" id="editNamaKelas" required
                    class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:outline-none focus:border-blue-500 font-semibold">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Tingkat Kelas (1 - 6) <span class="text-rose-500">*</span></label>
                <select name="tingkat" id="editTingkat" required class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:outline-none focus:border-blue-500">
                    @for($i = 1; $i <= 6; $i++)
                        <option value="{{ $i }}">Tingkat {{ $i }}</option>
                    @endfor
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Pilih Wali Kelas</label>
                <select name="wali_kelas_id" id="editWaliKelasId" class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:outline-none focus:border-blue-500">
                    <option value="">-- Pilih Guru Wali Kelas --</option>
                    @foreach($teachers as $t)
                        <option value="{{ $t->id }}">{{ $t->name }} ({{ $t->jabatan ?? 'Guru' }})</option>
                    @endforeach
                </select>
            </div>

            <div class="flex gap-2 pt-2">
                <button type="button" onclick="closeEditClassModal()" class="flex-1 py-2.5 rounded-xl border border-slate-200 text-slate-600 font-semibold text-xs hover:bg-slate-50">
                    Batal
                </button>
                <button type="submit" class="flex-1 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-md">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openAddClassModal() {
        document.getElementById('addClassModal').classList.remove('hidden');
    }
    function closeAddClassModal() {
        document.getElementById('addClassModal').classList.add('hidden');
    }

    function openEditClassModal(id, nama, tingkat, waliId) {
        document.getElementById('editClassForm').action = `/classes/${id}`;
        document.getElementById('editNamaKelas').value = nama;
        document.getElementById('editTingkat').value = tingkat;
        document.getElementById('editWaliKelasId').value = waliId || '';
        document.getElementById('editClassModal').classList.remove('hidden');
    }
    function closeEditClassModal() {
        document.getElementById('editClassModal').classList.add('hidden');
    }
</script>
@endpush
