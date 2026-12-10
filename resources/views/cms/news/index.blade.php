@extends('layouts.app')

@section('title', 'Kelola Berita & Informasi Sekolah')
@section('page-title', 'Kelola Berita & Informasi Sekolah')

@section('content')
<div class="space-y-6">
    <!-- Header Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-3xl border border-slate-200 shadow-xs">
        <div>
            <h2 class="text-lg font-black text-slate-900">Publikasi Warta & Berita</h2>
            <p class="text-xs text-slate-500">Tambah foto kegiatan, artikel prestasi, atau hapus warta sekolah yang tersimpan di database.</p>
        </div>
        <button onclick="openCreateModal()" class="px-5 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-navy-950 font-bold text-xs flex items-center gap-2 shadow-md shadow-amber-500/20 transition shrink-0">
            <i class="fa-solid fa-plus"></i>
            <span>Tulis Berita Baru</span>
        </button>
    </div>

    @if(session('success'))
    <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold flex items-center gap-2.5 shadow-xs">
        <i class="fa-solid fa-circle-check text-emerald-600 text-base"></i>
        <span>{{ session('success') }}</span>
    </div>
    @endif

    @if($errors->any())
    <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-bold space-y-1">
        <div class="flex items-center gap-2">
            <i class="fa-solid fa-triangle-exclamation text-rose-600"></i>
            <span>Terjadi kesalahan input:</span>
        </div>
        <ul class="list-disc list-inside font-normal text-rose-700 pl-4">
            @foreach($errors->all() as $err)
            <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <!-- Cards Grid Data Berita -->
    @if($newsList->isEmpty())
    <div class="bg-white rounded-3xl p-12 text-center border border-slate-200">
        <div class="w-16 h-16 rounded-full bg-slate-100 mx-auto flex items-center justify-center text-slate-400 mb-3">
            <i class="fa-regular fa-newspaper text-2xl"></i>
        </div>
        <h4 class="font-bold text-slate-800 text-sm">Belum Ada Berita</h4>
        <p class="text-xs text-slate-500 mt-1">Klik tombol 'Tulis Berita Baru' untuk menambahkan postingan pertama.</p>
    </div>
    @else
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($newsList as $item)
        <div class="bg-white rounded-3xl overflow-hidden border border-slate-200 shadow-xs flex flex-col justify-between group">
            <div>
                <div class="h-48 overflow-hidden relative bg-slate-100">
                    <img src="{{ $item->foto }}" alt="{{ $item->judul }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <span class="absolute top-3 left-3 px-3 py-1 rounded-full bg-navy-950/80 backdrop-blur-md text-amber-400 text-[10px] font-bold uppercase tracking-wider border border-white/20">
                        {{ $item->kategori }}
                    </span>
                    @if($item->youtube_url)
                    <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full bg-red-600/90 text-white text-[10px] font-bold flex items-center gap-1 shadow-md">
                        <i class="fa-brands fa-youtube"></i> Video YT
                    </span>
                    @endif
                    <span class="absolute bottom-3 right-3 px-2.5 py-0.5 rounded-md bg-black/60 text-white text-[10px] backdrop-blur-xs">
                        <i class="fa-regular fa-calendar mr-1"></i> {{ optional($item->tanggal_publikasi)->translatedFormat('d M Y') }}
                    </span>
                </div>
                <div class="p-5">
                    <div class="flex items-center gap-1.5 text-[11px] text-slate-400 mb-2">
                        <i class="fa-regular fa-user text-amber-500"></i>
                        <span>{{ $item->penulis }}</span>
                    </div>
                    <h3 class="font-bold text-base text-slate-900 leading-snug line-clamp-2">{{ $item->judul }}</h3>
                    <p class="text-xs text-slate-500 mt-2 line-clamp-3 leading-relaxed">{{ $item->ringkasan ?: strip_tags($item->konten) }}</p>
                </div>
            </div>
            <div class="p-4 bg-slate-50 border-t border-slate-100 flex items-center justify-between gap-2">
                <button onclick="editNews({{ json_encode($item) }})" class="px-3.5 py-2 rounded-xl bg-blue-50 text-blue-700 hover:bg-blue-100 font-bold text-xs transition flex items-center gap-1.5">
                    <i class="fa-solid fa-pen-to-square"></i>
                    <span>Edit Berita</span>
                </button>
                <form action="{{ route('cms.news.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus berita ini secara permanen?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="p-2 text-rose-500 hover:text-rose-700 hover:bg-rose-50 rounded-xl transition" title="Hapus Berita">
                        <i class="fa-solid fa-trash-can"></i>
                    </button>
                </form>
            </div>
        </div>
        @endforeach
    </div>

    <div class="pt-4">
        {{ $newsList->links() }}
    </div>
    @endif
</div>

<!-- Modal Tambah Berita Baru -->
<div id="modalTambah" class="fixed inset-0 z-50 bg-navy-950/70 backdrop-blur-sm hidden flex items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white rounded-3xl max-w-2xl w-full p-6 sm:p-8 shadow-2xl relative my-8">
        <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-6">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-amber-500/10 text-amber-600 flex items-center justify-center font-bold">
                    <i class="fa-solid fa-newspaper"></i>
                </div>
                <div>
                    <h3 class="font-black text-lg text-slate-900">Tulis Berita Baru</h3>
                    <p class="text-xs text-slate-500">Berita akan langsung tersimpan di database dan tampil di website publik.</p>
                </div>
            </div>
            <button onclick="closeCreateModal()" class="text-slate-400 hover:text-slate-600 p-2"><i class="fa-solid fa-xmark text-lg"></i></button>
        </div>

        <form action="{{ route('cms.news.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Judul Berita <span class="text-rose-500">*</span></label>
                <input type="text" name="judul" required placeholder="Contoh: Siswa SDN Kampung Bayur Juara 1 Catur Tingkat Kota" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-amber-500 focus:outline-hidden">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Kategori <span class="text-rose-500">*</span></label>
                    <select name="kategori" required class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-amber-500">
                        <option value="Akademik">Akademik</option>
                        <option value="Prestasi">Prestasi</option>
                        <option value="Kegiatan">Kegiatan</option>
                        <option value="Teknologi">Teknologi</option>
                        <option value="Pendidik">Pendidik</option>
                        <option value="Literasi">Literasi</option>
                        <option value="Umum">Umum</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Publikasi <span class="text-rose-500">*</span></label>
                    <input type="date" name="tanggal_publikasi" value="{{ date('Y-m-d') }}" required class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-amber-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nama Penulis</label>
                    <input type="text" name="penulis" value="{{ auth()->user()->name ?? 'Admin Sekolah' }}" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-amber-500">
                </div>
            </div>

            <!-- Upload Foto File -->
            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-2">
                <label class="block text-xs font-bold text-slate-800 flex items-center gap-1.5">
                    <i class="fa-solid fa-camera text-amber-500"></i>
                    Pilih File Foto Berita dari Komputer <span class="text-rose-500">*</span>
                </label>
                <input type="file" name="foto_file" required accept="image/*" class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-amber-500 file:text-navy-950 hover:file:bg-amber-600 cursor-pointer">
                <span class="text-[10px] text-slate-400 block">Format gambar: JPG, PNG, WEBP (Maksimal 3MB).</span>
            </div>

            <!-- Link Video YouTube (Opsional) -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1 flex items-center gap-1.5">
                    <i class="fa-brands fa-youtube text-red-600 text-sm"></i>
                    <span>Tautan Video YouTube (Opsional)</span>
                </label>
                <input type="url" name="youtube_url" placeholder="Contoh: https://www.youtube.com/watch?v=... atau https://youtu.be/..." class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-amber-500 focus:outline-hidden">
                <span class="text-[10px] text-slate-400 block mt-1">Jika diisi, video YouTube otomatis di-embed dan bisa langsung diputar di artikel berita.</span>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Ringkasan Pendek (Opsional)</label>
                <input type="text" name="ringkasan" placeholder="Deskripsi singkat yang tampil pada cuplikan kartu berita..." class="w-full px-4 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-amber-500">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Konten Lengkap Berita <span class="text-rose-500">*</span></label>
                <textarea name="konten" rows="5" required placeholder="Tuliskan isi berita atau artikel lengkap di sini..." class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-amber-500"></textarea>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <button type="button" onclick="closeCreateModal()" class="px-5 py-2.5 rounded-xl bg-slate-100 text-slate-600 font-bold text-xs hover:bg-slate-200 transition">Batal</button>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-amber-500 text-navy-950 font-bold text-xs hover:bg-amber-600 transition shadow-md">Simpan & Publikasikan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Berita -->
<div id="modalEdit" class="fixed inset-0 z-50 bg-navy-950/70 backdrop-blur-sm hidden flex items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white rounded-3xl max-w-2xl w-full p-6 sm:p-8 shadow-2xl relative my-8">
        <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-6">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-blue-500/10 text-blue-600 flex items-center justify-center font-bold">
                    <i class="fa-solid fa-pen-to-square"></i>
                </div>
                <div>
                    <h3 class="font-black text-lg text-slate-900">Edit Berita</h3>
                    <p class="text-xs text-slate-500">Perbarui judul, tanggal, isi berita, atau ganti foto.</p>
                </div>
            </div>
            <button onclick="closeEditModal()" class="text-slate-400 hover:text-slate-600 p-2"><i class="fa-solid fa-xmark text-lg"></i></button>
        </div>

        <form id="formEdit" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Judul Berita <span class="text-rose-500">*</span></label>
                <input type="text" id="editJudul" name="judul" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Kategori <span class="text-rose-500">*</span></label>
                    <select id="editKategori" name="kategori" required class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-blue-500">
                        <option value="Akademik">Akademik</option>
                        <option value="Prestasi">Prestasi</option>
                        <option value="Kegiatan">Kegiatan</option>
                        <option value="Teknologi">Teknologi</option>
                        <option value="Pendidik">Pendidik</option>
                        <option value="Literasi">Literasi</option>
                        <option value="Umum">Umum</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Publikasi <span class="text-rose-500">*</span></label>
                    <input type="date" id="editTanggal" name="tanggal_publikasi" required class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nama Penulis</label>
                    <input type="text" id="editPenulis" name="penulis" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <!-- Upload / Ganti Foto -->
            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-2">
                <label class="block text-xs font-bold text-slate-800 flex items-center gap-1.5">
                    <i class="fa-solid fa-image text-blue-500"></i>
                    Foto Saat Ini & Ganti Foto dari Komputer
                </label>
                
                <div class="flex items-center gap-3">
                    <img id="editFotoPreview" src="" alt="Preview" class="w-16 h-16 rounded-xl object-cover border border-slate-200">
                    <div class="flex-1">
                        <input type="file" name="foto_file" accept="image/*" class="w-full text-xs text-slate-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-blue-600 file:text-white cursor-pointer">
                        <span class="text-[10px] text-slate-400 block mt-1">Kosongkan jika tidak ingin mengubah foto.</span>
                    </div>
                </div>
            </div>

            <!-- Link Video YouTube (Opsional) -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1 flex items-center gap-1.5">
                    <i class="fa-brands fa-youtube text-red-600 text-sm"></i>
                    <span>Tautan Video YouTube (Opsional)</span>
                </label>
                <input type="url" id="editYoutubeUrl" name="youtube_url" placeholder="Contoh: https://www.youtube.com/watch?v=..." class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-blue-500">
                <span class="text-[10px] text-slate-400 block mt-1">Masukkan URL YouTube atau kosongkan jika tidak ada video.</span>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Ringkasan</label>
                <input type="text" id="editRingkasan" name="ringkasan" class="w-full px-4 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Konten Lengkap Berita <span class="text-rose-500">*</span></label>
                <textarea id="editKonten" name="konten" rows="5" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-blue-500"></textarea>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <button type="button" onclick="closeEditModal()" class="px-5 py-2.5 rounded-xl bg-slate-100 text-slate-600 font-bold text-xs hover:bg-slate-200 transition">Batal</button>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-blue-600 text-white font-bold text-xs hover:bg-blue-700 transition shadow-md">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openCreateModal() {
        document.getElementById('modalTambah').classList.remove('hidden');
    }
    function closeCreateModal() {
        document.getElementById('modalTambah').classList.add('hidden');
    }
    function closeEditModal() {
        document.getElementById('modalEdit').classList.add('hidden');
    }

    function editNews(item) {
        document.getElementById('formEdit').action = "/kelola-berita/" + item.id;
        document.getElementById('editJudul').value = item.judul || '';
        document.getElementById('editKategori').value = item.kategori || 'Umum';
        
        let rawDate = item.tanggal_publikasi;
        if (rawDate && rawDate.length >= 10) {
            document.getElementById('editTanggal').value = rawDate.substring(0, 10);
        } else {
            document.getElementById('editTanggal').value = '{{ date('Y-m-d') }}';
        }

        document.getElementById('editPenulis').value = item.penulis || '';
        document.getElementById('editYoutubeUrl').value = item.youtube_url || '';
        document.getElementById('editRingkasan').value = item.ringkasan || '';
        document.getElementById('editKonten').value = item.konten || '';
        document.getElementById('editFotoPreview').src = item.foto || '';

        document.getElementById('modalEdit').classList.remove('hidden');
    }
</script>
@endsection
