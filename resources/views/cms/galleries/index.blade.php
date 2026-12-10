@extends('layouts.app')

@section('title', 'Kelola Galeri Foto & Video Kegiatan')
@section('page-title', 'Kelola Galeri Foto & Video Kegiatan')

@section('content')
<div class="space-y-6">
    <!-- Header Action -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-3xl border border-slate-200 shadow-xs">
        <div>
            <h2 class="text-lg font-black text-slate-900 flex items-center gap-2">
                <i class="fa-solid fa-photo-film text-amber-500"></i>
                Daftar Foto & Video Dokumentasi Kegiatan
            </h2>
            <p class="text-xs text-slate-500">Admin dapat mengunggah foto kegiatan maupun file/link video kegiatan sekolah.</p>
        </div>
        <button onclick="document.getElementById('modalTambah').classList.remove('hidden')" class="px-5 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-navy-950 font-bold text-xs flex items-center gap-2 shadow-md transition shrink-0">
            <i class="fa-solid fa-plus"></i>
            <span>Upload Foto/Video Baru</span>
        </button>
    </div>

    @if(session('success'))
    <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold flex items-center gap-2">
        <i class="fa-solid fa-circle-check text-emerald-600"></i>
        <span>{{ session('success') }}</span>
    </div>
    @endif

    <!-- Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @foreach($galleries as $g)
        <div class="bg-white rounded-3xl overflow-hidden border border-slate-200 shadow-xs flex flex-col justify-between group">
            <div>
                <div class="h-44 overflow-hidden relative bg-slate-950 flex items-center justify-center">
                    @if($g->tipe === 'video' && $g->video_url)
                        <video class="w-full h-full object-cover" muted preload="metadata">
                            <source src="{{ $g->video_url }}" type="video/mp4">
                        </video>
                        <div class="absolute inset-0 bg-black/40 flex items-center justify-center pointer-events-none group-hover:scale-110 transition">
                            <span class="w-12 h-12 rounded-full bg-rose-600/90 text-white flex items-center justify-center text-lg shadow-lg">
                                <i class="fa-solid fa-play ml-1"></i>
                            </span>
                        </div>
                    @else
                        <img src="{{ $g->foto }}" alt="{{ $g->judul }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    @endif

                    <span class="absolute top-2.5 left-2.5 px-2.5 py-0.5 rounded-full bg-navy-950/85 backdrop-blur-md text-amber-400 text-[10px] font-bold uppercase tracking-wider border border-white/10">
                        {{ $g->kategori }}
                    </span>

                    <span class="absolute top-2.5 right-2.5 px-2.5 py-0.5 rounded-full {{ $g->tipe === 'video' ? 'bg-rose-600 text-white' : 'bg-blue-600 text-white' }} text-[10px] font-black uppercase tracking-wider shadow-xs">
                        <i class="fa-solid {{ $g->tipe === 'video' ? 'fa-video' : 'fa-camera' }} mr-1"></i>
                        {{ $g->tipe ?? 'foto' }}
                    </span>
                </div>
                <div class="p-4">
                    <h3 class="font-bold text-xs text-slate-900 leading-snug line-clamp-2">{{ $g->judul }}</h3>
                    <p class="text-[11px] text-slate-500 mt-1 line-clamp-2">{{ $g->keterangan ?? '-' }}</p>
                </div>
            </div>
            <div class="p-3 bg-slate-50 border-t border-slate-100 flex items-center justify-between gap-2">
                <button onclick="editGallery({{ json_encode($g) }})" class="px-3 py-1.5 rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100 font-bold text-[11px] transition flex items-center gap-1">
                    <i class="fa-solid fa-pen-to-square"></i>
                    <span>Edit</span>
                </button>
                <form action="{{ route('cms.galleries.destroy', $g->id) }}" method="POST" onsubmit="return confirm('Hapus dokumentasi kegiatan ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="p-1.5 text-slate-400 hover:text-rose-600 transition" title="Hapus">
                        <i class="fa-solid fa-trash-can text-xs"></i>
                    </button>
                </form>
            </div>
        </div>
        @endforeach
    </div>
</div>

<!-- Modal Tambah Galeri (Foto / Video) -->
<div id="modalTambah" class="hidden fixed inset-0 z-50 bg-navy-950/60 backdrop-blur-sm flex items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 space-y-4 shadow-2xl relative my-8">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <h3 class="text-base font-black text-slate-900 flex items-center gap-2">
                <i class="fa-solid fa-photo-film text-amber-500"></i>
                Tambah Galeri Kegiatan
            </h3>
            <button onclick="document.getElementById('modalTambah').classList.add('hidden')" class="text-slate-400 hover:text-slate-600"><i class="fa-solid fa-xmark text-lg"></i></button>
        </div>

        <form action="{{ route('cms.galleries.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
            @csrf
            <div>
                <label class="block font-bold text-slate-700 mb-1">Jenis Media <span class="text-rose-500">*</span></label>
                <div class="grid grid-cols-2 gap-3">
                    <label class="flex items-center gap-2 p-2.5 rounded-xl border border-slate-200 cursor-pointer hover:bg-slate-50">
                        <input type="radio" name="tipe" value="foto" checked onchange="toggleMediaFields('create', 'foto')" class="text-amber-500">
                        <span class="font-bold text-slate-800"><i class="fa-solid fa-camera mr-1 text-blue-500"></i> Foto Kegiatan</span>
                    </label>
                    <label class="flex items-center gap-2 p-2.5 rounded-xl border border-slate-200 cursor-pointer hover:bg-slate-50">
                        <input type="radio" name="tipe" value="video" onchange="toggleMediaFields('create', 'video')" class="text-amber-500">
                        <span class="font-bold text-slate-800"><i class="fa-solid fa-video mr-1 text-rose-500"></i> Video Kegiatan</span>
                    </label>
                </div>
            </div>

            <div>
                <label class="block font-bold text-slate-700 mb-1">Judul / Momen Kegiatan <span class="text-rose-500">*</span></label>
                <input type="text" name="judul" required placeholder="Contoh: Video Dokumentasi Pentas Seni & Budaya" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-amber-500 focus:outline-hidden">
            </div>

            <div>
                <label class="block font-bold text-slate-700 mb-1">Kategori Kegiatan <span class="text-rose-500">*</span></label>
                <select name="kategori" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-amber-500 focus:outline-hidden">
                    <option value="Kegiatan">Kegiatan</option>
                    <option value="Akademik">Akademik</option>
                    <option value="Ekstrakurikuler">Ekstrakurikuler & Pramuka</option>
                    <option value="Prestasi">Prestasi</option>
                    <option value="Smart School">Smart School QR</option>
                    <option value="Keagamaan">Keagamaan</option>
                </select>
            </div>

            <!-- Bagian File Foto / Thumbnail -->
            <div id="createFotoContainer">
                <label id="createFotoLabel" class="block font-bold text-slate-700 mb-1">Pilih File Foto dari Komputer <span class="text-rose-500">*</span></label>
                <input type="file" name="foto_file" accept="image/*" class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-amber-500 file:text-navy-950 hover:file:bg-amber-600 cursor-pointer">
            </div>

            <!-- Bagian Video (Hanya Tampil Jika Pilih Video) -->
            <div id="createVideoContainer" class="hidden p-3.5 rounded-2xl bg-rose-50/50 border border-rose-200 space-y-3">
                <div>
                    <label class="block font-bold text-rose-900 mb-1">Upload File Video dari Komputer (MP4/WebM)</label>
                    <input type="file" name="video_file" accept="video/mp4,video/webm,video/ogg" class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-rose-600 file:text-white cursor-pointer">
                    <span class="text-[10px] text-slate-400 block mt-1">Maksimal ukuran video: 50MB.</span>
                </div>
                <div class="relative flex py-1 items-center">
                    <div class="flex-grow border-t border-rose-200"></div>
                    <span class="shrink mx-2 text-[10px] text-rose-400 uppercase font-bold">atau link video</span>
                    <div class="flex-grow border-t border-rose-200"></div>
                </div>
                <div>
                    <input type="url" name="video_url" placeholder="https://www.youtube.com/watch?v=... atau link video online" class="w-full px-3 py-2 rounded-xl border border-rose-200 text-xs focus:ring-2 focus:ring-rose-500">
                </div>
            </div>

            <div>
                <label class="block font-bold text-slate-700 mb-1">Keterangan Singkat</label>
                <textarea name="keterangan" rows="2" placeholder="Catatan kegiatan..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-amber-500 focus:outline-hidden"></textarea>
            </div>

            <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('modalTambah').classList.add('hidden')" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-600 font-bold">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-amber-500 text-navy-950 font-black shadow-md hover:bg-amber-600">Simpan Dokumentasi</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Galeri -->
<div id="modalEdit" class="hidden fixed inset-0 z-50 bg-navy-950/60 backdrop-blur-sm flex items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 space-y-4 shadow-2xl relative my-8">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <h3 class="text-base font-black text-slate-900">Edit Dokumentasi Kegiatan</h3>
            <button onclick="document.getElementById('modalEdit').classList.add('hidden')" class="text-slate-400 hover:text-slate-600"><i class="fa-solid fa-xmark text-lg"></i></button>
        </div>

        <form id="formEditGallery" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
            @csrf
            @method('PUT')
            <div>
                <label class="block font-bold text-slate-700 mb-1">Jenis Media</label>
                <select id="edit_tipe" name="tipe" onchange="toggleMediaFields('edit', this.value)" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 font-bold text-xs">
                    <option value="foto">Foto Kegiatan</option>
                    <option value="video">Video Kegiatan</option>
                </select>
            </div>

            <div>
                <label class="block font-bold text-slate-700 mb-1">Judul / Momen Kegiatan <span class="text-rose-500">*</span></label>
                <input type="text" id="edit_judul" name="judul" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block font-bold text-slate-700 mb-1">Kategori Kegiatan</label>
                <select id="edit_kategori" name="kategori" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-blue-500">
                    <option value="Kegiatan">Kegiatan</option>
                    <option value="Akademik">Akademik</option>
                    <option value="Ekstrakurikuler">Ekstrakurikuler & Pramuka</option>
                    <option value="Prestasi">Prestasi</option>
                    <option value="Smart School">Smart School QR</option>
                    <option value="Keagamaan">Keagamaan</option>
                </select>
            </div>

            <div>
                <label class="block font-bold text-slate-700 mb-1">Ganti File Foto/Thumbnail (Opsional)</label>
                <div class="flex items-center gap-3 mb-2">
                    <img id="edit_gfoto_prev" src="" alt="Preview" class="w-14 h-14 rounded-xl object-cover border border-slate-200">
                    <input type="file" name="foto_file" accept="image/*" class="w-full text-xs text-slate-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-blue-600 file:text-white cursor-pointer">
                </div>
            </div>

            <!-- Edit Video Container -->
            <div id="editVideoContainer" class="p-3.5 rounded-2xl bg-rose-50/50 border border-rose-200 space-y-2">
                <label class="block font-bold text-rose-900">Ganti Video (File Komputer / URL)</label>
                <input type="file" name="video_file" accept="video/mp4,video/webm" class="w-full text-xs text-slate-500 file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-rose-600 file:text-white cursor-pointer">
                <input type="url" id="edit_video_url" name="video_url" placeholder="https://... link video online" class="w-full px-3 py-2 rounded-xl border border-rose-200 text-xs focus:ring-2 focus:ring-rose-500">
            </div>

            <div>
                <label class="block font-bold text-slate-700 mb-1">Keterangan Tambahan</label>
                <textarea id="edit_gketerangan" name="keterangan" rows="2" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-blue-500"></textarea>
            </div>

            <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('modalEdit').classList.add('hidden')" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-600 font-bold">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-blue-600 text-white font-bold shadow-md hover:bg-blue-700">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function toggleMediaFields(context, tipe) {
        if (context === 'create') {
            const vBox = document.getElementById('createVideoContainer');
            const fLabel = document.getElementById('createFotoLabel');
            if (tipe === 'video') {
                vBox.classList.remove('hidden');
                fLabel.innerText = 'Upload Foto Thumbnail Cover Video (Opsional)';
            } else {
                vBox.classList.add('hidden');
                fLabel.innerText = 'Pilih File Foto dari Komputer *';
            }
        } else if (context === 'edit') {
            const vBox = document.getElementById('editVideoContainer');
            if (tipe === 'video') {
                vBox.classList.remove('hidden');
            } else {
                vBox.classList.add('hidden');
            }
        }
    }

    function editGallery(g) {
        document.getElementById('formEditGallery').action = '/kelola-galeri/' + g.id;
        document.getElementById('edit_tipe').value = g.tipe || 'foto';
        document.getElementById('edit_judul').value = g.judul || '';
        document.getElementById('edit_kategori').value = g.kategori || 'Kegiatan';
        document.getElementById('edit_gfoto_prev').src = g.foto || '';
        document.getElementById('edit_video_url').value = g.video_url || '';
        document.getElementById('edit_gketerangan').value = g.keterangan || '';
        
        toggleMediaFields('edit', g.tipe || 'foto');
        document.getElementById('modalEdit').classList.remove('hidden');
    }
</script>
@endsection
