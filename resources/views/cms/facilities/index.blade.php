@extends('layouts.app')

@section('title', 'Kelola Fasilitas Sekolah')
@section('page-title', 'Kelola Fasilitas Sekolah')

@section('content')
<div class="space-y-6">
    <!-- Header Action -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-3xl border border-slate-200 shadow-xs">
        <div>
            <h2 class="text-lg font-black text-slate-900">Daftar Sarana & Fasilitas</h2>
            <p class="text-xs text-slate-500">Edit, tambah foto dari komputer, atau hapus fasilitas sekolah yang tampil pada website publik.</p>
        </div>
        <button onclick="document.getElementById('modalTambah').classList.remove('hidden')" class="px-5 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-navy-950 font-bold text-xs flex items-center gap-2 shadow-md transition shrink-0">
            <i class="fa-solid fa-plus"></i>
            <span>Tambah Fasilitas</span>
        </button>
    </div>

    @if(session('success'))
    <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold flex items-center gap-2">
        <i class="fa-solid fa-circle-check text-emerald-600"></i>
        <span>{{ session('success') }}</span>
    </div>
    @endif

    <!-- Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($facilities as $f)
        <div class="bg-white rounded-3xl overflow-hidden border border-slate-200 shadow-xs flex flex-col justify-between">
            <div>
                <div class="h-48 overflow-hidden relative bg-slate-100">
                    <img src="{{ $f->foto }}" alt="{{ $f->nama_fasilitas }}" class="w-full h-full object-cover">
                </div>
                <div class="p-5">
                    <h3 class="font-bold text-base text-slate-900 leading-snug">{{ $f->nama_fasilitas }}</h3>
                    <p class="text-xs text-slate-500 mt-2 line-clamp-3 leading-relaxed">{{ $f->deskripsi }}</p>
                </div>
            </div>
            <div class="p-4 bg-slate-50 border-t border-slate-100 flex items-center justify-between gap-2">
                <button onclick="editFacility({{ json_encode($f) }})" class="px-3.5 py-1.5 rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100 font-bold text-xs transition flex items-center gap-1.5">
                    <i class="fa-solid fa-pen-to-square"></i>
                    <span>Edit / Ganti Foto</span>
                </button>
                <form action="{{ route('cms.facilities.destroy', $f->id) }}" method="POST" onsubmit="return confirm('Hapus fasilitas ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="p-1.5 text-slate-400 hover:text-rose-600 transition">
                        <i class="fa-solid fa-trash-can"></i>
                    </button>
                </form>
            </div>
        </div>
        @endforeach
    </div>
</div>

<!-- Modal Tambah -->
<div id="modalTambah" class="hidden fixed inset-0 z-50 bg-navy-950/60 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 space-y-4 shadow-2xl">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <h3 class="text-base font-black text-slate-900">Tambah Fasilitas Baru</h3>
            <button onclick="document.getElementById('modalTambah').classList.add('hidden')" class="text-slate-400 hover:text-slate-600"><i class="fa-solid fa-xmark text-lg"></i></button>
        </div>
        <form action="{{ route('cms.facilities.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
            @csrf
            <div>
                <label class="block font-bold text-slate-700 mb-1">Nama Fasilitas <span class="text-rose-500">*</span></label>
                <input type="text" name="nama_fasilitas" required placeholder="Contoh: Perpustakaan Digital" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-amber-500 focus:outline-hidden">
            </div>
            <div>
                <label class="block font-bold text-slate-700 mb-1">Pilih File Foto dari Komputer</label>
                <input type="file" name="foto_file" accept="image/*" class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-amber-500 file:text-navy-950 hover:file:bg-amber-600 cursor-pointer">
            </div>
            <div>
                <label class="block font-bold text-slate-700 mb-1">Deskripsi Singkat</label>
                <textarea name="deskripsi" rows="3" placeholder="Tuliskan keterangan fasilitas..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-amber-500 focus:outline-hidden"></textarea>
            </div>
            <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('modalTambah').classList.add('hidden')" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-600 font-bold">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-amber-500 text-navy-950 font-black shadow-md hover:bg-amber-600">Simpan Fasilitas</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit -->
<div id="modalEdit" class="hidden fixed inset-0 z-50 bg-navy-950/60 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 space-y-4 shadow-2xl">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <h3 class="text-base font-black text-slate-900">Edit / Ganti Foto Fasilitas</h3>
            <button onclick="document.getElementById('modalEdit').classList.add('hidden')" class="text-slate-400 hover:text-slate-600"><i class="fa-solid fa-xmark text-lg"></i></button>
        </div>
        <form id="formEdit" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
            @csrf
            @method('PUT')
            <div>
                <label class="block font-bold text-slate-700 mb-1">Nama Fasilitas <span class="text-rose-500">*</span></label>
                <input type="text" id="edit_nama" name="nama_fasilitas" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-amber-500">
            </div>
            <div>
                <label class="block font-bold text-slate-700 mb-1">Ganti File Foto dari Komputer</label>
                <div class="flex items-center gap-3 mb-2">
                    <img id="edit_foto_prev" src="" alt="Preview" class="w-14 h-14 rounded-xl object-cover border border-slate-200">
                    <input type="file" name="foto_file" accept="image/*" class="w-full text-xs text-slate-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-blue-600 file:text-white cursor-pointer">
                </div>
            </div>
            <div>
                <label class="block font-bold text-slate-700 mb-1">Deskripsi Singkat</label>
                <textarea id="edit_deskripsi" name="deskripsi" rows="3" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-amber-500"></textarea>
            </div>
            <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('modalEdit').classList.add('hidden')" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-600 font-bold">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-blue-600 text-white font-bold shadow-md hover:bg-blue-700">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function editFacility(f) {
        document.getElementById('formEdit').action = '/kelola-fasilitas/' + f.id;
        document.getElementById('edit_nama').value = f.nama_fasilitas;
        document.getElementById('edit_foto_prev').src = f.foto;
        document.getElementById('edit_deskripsi').value = f.deskripsi || '';
        document.getElementById('modalEdit').classList.remove('hidden');
    }
</script>
@endsection
