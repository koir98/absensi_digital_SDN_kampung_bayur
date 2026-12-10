@extends('layouts.app')

@section('title', 'Kelola Prestasi Siswa')
@section('page-title', 'Kelola Prestasi Siswa & Kejuaraan')

@section('content')
<div class="space-y-6">
    <!-- Header Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-3xl border border-slate-200 shadow-xs">
        <div>
            <h2 class="text-lg font-black text-slate-900 flex items-center gap-2">
                <i class="fa-solid fa-trophy text-amber-500"></i>
                Daftar Prestasi & Penghargaan Siswa
            </h2>
            <p class="text-xs text-slate-500">Tambah data piala kejuaraan, sertifikat, atau medali siswa yang langsung tersimpan di database.</p>
        </div>
        <button onclick="openCreateModal()" class="px-5 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-navy-950 font-bold text-xs flex items-center gap-2 shadow-md shadow-amber-500/20 transition shrink-0">
            <i class="fa-solid fa-plus"></i>
            <span>Tambah Prestasi Baru</span>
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
            <span>Terjadi kesalahan:</span>
        </div>
        <ul class="list-disc list-inside font-normal text-rose-700 pl-4">
            @foreach($errors->all() as $err)
            <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <!-- Cards Grid Data Prestasi -->
    @if($achievements->isEmpty())
    <div class="bg-white rounded-3xl p-12 text-center border border-slate-200">
        <div class="w-16 h-16 rounded-full bg-slate-100 mx-auto flex items-center justify-center text-slate-400 mb-3">
            <i class="fa-solid fa-trophy text-2xl"></i>
        </div>
        <h4 class="font-bold text-slate-800 text-sm">Belum Ada Data Prestasi</h4>
        <p class="text-xs text-slate-500 mt-1">Klik tombol 'Tambah Prestasi Baru' untuk mencatat kejuaraan siswa.</p>
    </div>
    @else
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($achievements as $item)
        <div class="bg-white rounded-3xl overflow-hidden border border-slate-200 shadow-xs flex flex-col justify-between group">
            <div>
                <div class="h-48 overflow-hidden relative bg-slate-100">
                    <img src="{{ $item->foto }}" alt="{{ $item->judul }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <span class="absolute top-3 left-3 px-3 py-1 rounded-full bg-navy-950/85 backdrop-blur-md text-amber-400 text-[10px] font-black uppercase tracking-wider border border-white/20">
                        {{ $item->peringkat }}
                    </span>
                    <span class="absolute top-3 right-3 px-2.5 py-0.5 rounded-full bg-blue-600/90 text-white text-[10px] font-bold backdrop-blur-xs">
                        {{ $item->tingkat }}
                    </span>
                </div>
                <div class="p-5">
                    <div class="flex items-center justify-between text-[11px] text-slate-400 mb-2">
                        <span class="font-bold text-amber-600"><i class="fa-solid fa-medal mr-1"></i> {{ $item->kategori }}</span>
                        <span>Tahun {{ $item->tahun }}</span>
                    </div>
                    <h3 class="font-black text-base text-slate-900 leading-snug line-clamp-2">{{ $item->judul }}</h3>
                    <div class="mt-3 pt-3 border-t border-slate-100 space-y-1 text-xs">
                        <p class="text-slate-800 font-semibold flex items-center gap-1.5">
                            <i class="fa-solid fa-user-graduate text-blue-500 text-xs"></i>
                            <span>{{ $item->nama_siswa }}</span>
                            @if($item->kelas)
                            <span class="text-[10px] px-1.5 py-0.5 rounded-md bg-slate-100 text-slate-600">({{ $item->kelas }})</span>
                            @endif
                        </p>
                        @if($item->penyelenggara)
                        <p class="text-slate-500 text-[11px] flex items-center gap-1.5">
                            <i class="fa-solid fa-landmark text-slate-400 text-xs"></i>
                            <span>{{ $item->penyelenggara }}</span>
                        </p>
                        @endif
                    </div>
                </div>
            </div>
            <div class="p-4 bg-slate-50 border-t border-slate-100 flex items-center justify-between gap-2">
                <button onclick="editAchievement({{ json_encode($item) }})" class="px-3.5 py-2 rounded-xl bg-blue-50 text-blue-700 hover:bg-blue-100 font-bold text-xs transition flex items-center gap-1.5">
                    <i class="fa-solid fa-pen-to-square"></i>
                    <span>Edit Prestasi</span>
                </button>
                <form action="{{ route('cms.achievements.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus data prestasi ini secara permanen?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="p-2 text-rose-500 hover:text-rose-700 hover:bg-rose-50 rounded-xl transition" title="Hapus Prestasi">
                        <i class="fa-solid fa-trash-can"></i>
                    </button>
                </form>
            </div>
        </div>
        @endforeach
    </div>

    <div class="pt-4">
        {{ $achievements->links() }}
    </div>
    @endif
</div>

<!-- Modal Tambah Prestasi -->
<div id="modalTambah" class="fixed inset-0 z-50 bg-navy-950/70 backdrop-blur-sm hidden flex items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white rounded-3xl max-w-2xl w-full p-6 sm:p-8 shadow-2xl relative my-8">
        <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-6">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-amber-500/10 text-amber-600 flex items-center justify-center font-bold">
                    <i class="fa-solid fa-trophy"></i>
                </div>
                <div>
                    <h3 class="font-black text-lg text-slate-900">Tambah Prestasi Siswa</h3>
                    <p class="text-xs text-slate-500">Data akan langsung tersimpan di database dan tampil di website publik.</p>
                </div>
            </div>
            <button onclick="closeCreateModal()" class="text-slate-400 hover:text-slate-600 p-2"><i class="fa-solid fa-xmark text-lg"></i></button>
        </div>

        <form action="{{ route('cms.achievements.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Nama Kejuaraan / Prestasi <span class="text-rose-500">*</span></label>
                <input type="text" name="judul" required placeholder="Contoh: Juara 1 Olimpiade Matematika SD Tingkat Kabupaten" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-amber-500 focus:outline-hidden">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Peringkat / Medali <span class="text-rose-500">*</span></label>
                    <input type="text" name="peringkat" required placeholder="Contoh: Juara 1 / Emas" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-amber-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Tingkat Kompetisi <span class="text-rose-500">*</span></label>
                    <select name="tingkat" required class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-amber-500">
                        <option value="Kecamatan">Kecamatan</option>
                        <option value="Kabupaten/Kota">Kabupaten/Kota</option>
                        <option value="Provinsi">Provinsi</option>
                        <option value="Nasional">Nasional</option>
                        <option value="Internasional">Internasional</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Kategori Bidang <span class="text-rose-500">*</span></label>
                    <select name="kategori" required class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-amber-500">
                        <option value="Akademik">Akademik</option>
                        <option value="Olahraga">Olahraga</option>
                        <option value="Seni & Budaya">Seni & Budaya</option>
                        <option value="Pramuka">Pramuka</option>
                        <option value="Keagamaan">Keagamaan</option>
                        <option value="Teknologi">Teknologi</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nama Siswa / Regu <span class="text-rose-500">*</span></label>
                    <input type="text" name="nama_siswa" required placeholder="Nama lengkap siswa peraih prestasi" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-amber-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Kelas</label>
                    <input type="text" name="kelas" placeholder="Contoh: Kelas 5A" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-amber-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1">Lembaga Penyelenggara</label>
                    <input type="text" name="penyelenggara" placeholder="Contoh: Dinas Pendidikan Kab. Tangerang" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-amber-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Tahun Perolehan <span class="text-rose-500">*</span></label>
                    <input type="number" name="tahun" value="{{ date('Y') }}" required class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-amber-500">
                </div>
            </div>

            <!-- Upload File Foto dari Komputer -->
            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-2">
                <label class="block text-xs font-bold text-slate-800 flex items-center gap-1.5">
                    <i class="fa-solid fa-camera text-amber-500"></i>
                    Pilih File Foto Penyerahan Piala / Piagam dari Komputer
                </label>
                <input type="file" name="foto_file" accept="image/*" class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-amber-500 file:text-navy-950 hover:file:bg-amber-600 cursor-pointer">
                <span class="text-[10px] text-slate-400 block">Format gambar: JPG, PNG, WEBP (Maksimal 3MB).</span>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi Singkat Prestasi</label>
                <textarea name="deskripsi" rows="3" placeholder="Catatan jalannya lomba atau capaian siswa..." class="w-full px-4 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-amber-500"></textarea>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <button type="button" onclick="closeCreateModal()" class="px-5 py-2.5 rounded-xl bg-slate-100 text-slate-600 font-bold text-xs hover:bg-slate-200 transition">Batal</button>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-amber-500 text-navy-950 font-bold text-xs hover:bg-amber-600 transition shadow-md">Simpan Prestasi</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Prestasi -->
<div id="modalEdit" class="fixed inset-0 z-50 bg-navy-950/70 backdrop-blur-sm hidden flex items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white rounded-3xl max-w-2xl w-full p-6 sm:p-8 shadow-2xl relative my-8">
        <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-6">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-blue-500/10 text-blue-600 flex items-center justify-center font-bold">
                    <i class="fa-solid fa-pen-to-square"></i>
                </div>
                <div>
                    <h3 class="font-black text-lg text-slate-900">Edit Data Prestasi</h3>
                    <p class="text-xs text-slate-500">Perbarui data kejuaraan, nama siswa, atau ganti foto piala.</p>
                </div>
            </div>
            <button onclick="closeEditModal()" class="text-slate-400 hover:text-slate-600 p-2"><i class="fa-solid fa-xmark text-lg"></i></button>
        </div>

        <form id="formEdit" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Nama Kejuaraan / Prestasi <span class="text-rose-500">*</span></label>
                <input type="text" id="editJudul" name="judul" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Peringkat / Medali <span class="text-rose-500">*</span></label>
                    <input type="text" id="editPeringkat" name="peringkat" required class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Tingkat Kompetisi <span class="text-rose-500">*</span></label>
                    <select id="editTingkat" name="tingkat" required class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-blue-500">
                        <option value="Kecamatan">Kecamatan</option>
                        <option value="Kabupaten/Kota">Kabupaten/Kota</option>
                        <option value="Provinsi">Provinsi</option>
                        <option value="Nasional">Nasional</option>
                        <option value="Internasional">Internasional</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Kategori Bidang <span class="text-rose-500">*</span></label>
                    <select id="editKategori" name="kategori" required class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-blue-500">
                        <option value="Akademik">Akademik</option>
                        <option value="Olahraga">Olahraga</option>
                        <option value="Seni & Budaya">Seni & Budaya</option>
                        <option value="Pramuka">Pramuka</option>
                        <option value="Keagamaan">Keagamaan</option>
                        <option value="Teknologi">Teknologi</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nama Siswa / Regu <span class="text-rose-500">*</span></label>
                    <input type="text" id="editNamaSiswa" name="nama_siswa" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Kelas</label>
                    <input type="text" id="editKelas" name="kelas" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1">Lembaga Penyelenggara</label>
                    <input type="text" id="editPenyelenggara" name="penyelenggara" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Tahun Perolehan <span class="text-rose-500">*</span></label>
                    <input type="number" id="editTahun" name="tahun" required class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-blue-500">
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

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi Singkat</label>
                <textarea id="editDeskripsi" name="deskripsi" rows="3" class="w-full px-4 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-blue-500"></textarea>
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

    function editAchievement(item) {
        document.getElementById('formEdit').action = "/kelola-prestasi/" + item.id;
        document.getElementById('editJudul').value = item.judul || '';
        document.getElementById('editPeringkat').value = item.peringkat || '';
        document.getElementById('editTingkat').value = item.tingkat || 'Kecamatan';
        document.getElementById('editKategori').value = item.kategori || 'Akademik';
        document.getElementById('editNamaSiswa').value = item.nama_siswa || '';
        document.getElementById('editKelas').value = item.kelas || '';
        document.getElementById('editPenyelenggara').value = item.penyelenggara || '';
        document.getElementById('editTahun').value = item.tahun || '{{ date('Y') }}';
        document.getElementById('editDeskripsi').value = item.deskripsi || '';
        document.getElementById('editFotoPreview').src = item.foto || '';

        document.getElementById('modalEdit').classList.remove('hidden');
    }
</script>
@endsection
