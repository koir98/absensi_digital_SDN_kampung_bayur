@extends('layouts.app')

@section('title', 'Edit Guru & Hak Akses')
@section('page-title', 'Ubah Akun & Hak Akses Kelas Guru')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-xs">
        
        <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-6">
            <div>
                <h3 class="font-bold text-slate-900 text-lg">Kelola Akun: {{ $teacher->name }}</h3>
                <p class="text-xs text-slate-400">Atur hak akses kelas (CBAC), email, username, dan kata sandi login</p>
            </div>
            <a href="{{ route('teachers.index') }}" class="text-xs font-semibold text-slate-500 hover:text-slate-800">
                <i class="fa-solid fa-arrow-left mr-1"></i> Kembali
            </a>
        </div>

        <form action="{{ route('teachers.update', $teacher->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')

            <!-- Foto Profil Guru Saat Ini & Upload Foto Baru -->
            <div class="p-4 bg-slate-50 rounded-2xl border border-slate-200 flex flex-col sm:flex-row items-center gap-5">
                <div class="relative group">
                    @if($teacher->foto)
                        <img id="previewImg" src="{{ str_starts_with($teacher->foto, 'http') ? $teacher->foto : asset($teacher->foto) }}" alt="{{ $teacher->name }}" class="w-24 h-24 rounded-2xl object-cover border-2 border-amber-500 shadow-md">
                    @else
                        <div id="previewPlaceholder" class="w-24 h-24 rounded-2xl bg-gradient-to-tr from-amber-500 to-amber-600 text-navy-950 font-black text-2xl flex items-center justify-center border-2 border-slate-300 shadow-md">
                            {{ strtoupper(substr($teacher->name, 0, 2)) }}
                        </div>
                        <img id="previewImg" src="" alt="Preview" class="hidden w-24 h-24 rounded-2xl object-cover border-2 border-amber-500 shadow-md">
                    @endif
                </div>
                <div class="flex-1 text-center sm:text-left">
                    <label class="block text-xs font-bold text-slate-800 mb-1">Foto Guru / Tenaga Pendidik</label>
                    <p class="text-[11px] text-slate-500 mb-2.5">Format: JPG, JPEG, PNG, WEBP (Maksimal 3MB). Ditampilkan di website dan profil portal.</p>
                    <input type="file" name="foto" id="fotoInput" accept="image/*" class="text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-amber-100 file:text-navy-950 hover:file:bg-amber-200 cursor-pointer">
                </div>
            </div>

            <!-- Bagian Hak Akses Kelas (Class-Based Access Control) -->
            <div class="p-4 bg-amber-50/50 rounded-2xl border border-amber-200 space-y-2">
                <div class="flex items-center gap-2 text-amber-900 font-bold text-xs">
                    <i class="fa-solid fa-chalkboard text-amber-600"></i>
                    <span>Tentukan Guru Sebagai Wali Kelas (Hak Akses Kelas)</span>
                </div>
                <p class="text-[11px] text-amber-800 leading-relaxed">
                    Sistem otomatis mengarahkan guru ke kelas ini saat login. Guru hanya dapat melihat, menginput, dan mengunduh laporan siswa di kelas ini.
                </p>
                <select name="class_id" class="w-full px-3.5 py-2.5 text-xs bg-white border border-amber-300 rounded-xl focus:outline-none focus:border-amber-500 font-bold text-slate-800">
                    <option value="">-- Pilih Kelas Tanggung Jawab (Wali Kelas) --</option>
                    @foreach($classes as $c)
                        <option value="{{ $c->id }}" {{ (old('class_id', $teacher->managedClass->id ?? '') == $c->id) ? 'selected' : '' }}>
                            {{ $c->nama_kelas }} (Tingkat {{ $c->tingkat }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap & Gelar <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $teacher->name) }}" required
                        class="w-full px-3.5 py-2.5 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:outline-none focus:border-blue-500 font-medium">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Username Login</label>
                    <input type="text" name="username" value="{{ old('username', $teacher->username) }}" placeholder="Contoh: dedi"
                        class="w-full px-3.5 py-2.5 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:outline-none focus:border-blue-500 font-mono">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Email Login</label>
                    <input type="email" name="email" value="{{ old('email', $teacher->email) }}" placeholder="Contoh: dedi@gmail.com"
                        class="w-full px-3.5 py-2.5 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:outline-none focus:border-blue-500 font-mono">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">NIP (Nomor Induk Pegawai)</label>
                    <input type="text" name="nip" value="{{ old('nip', $teacher->nip) }}" placeholder="Contoh: 19950510..."
                        class="w-full px-3.5 py-2.5 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:outline-none focus:border-blue-500 font-mono">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">NUPTK</label>
                    <input type="text" name="nuptk" value="{{ old('nuptk', $teacher->teacherProfile->nuptk ?? '') }}" placeholder="Contoh: 1842773..."
                        class="w-full px-3.5 py-2.5 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:outline-none focus:border-blue-500 font-mono">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Pangkat / Golongan</label>
                    <input type="text" name="pangkat_gol" value="{{ old('pangkat_gol', $teacher->teacherProfile->pangkat_gol ?? '') }}" placeholder="Contoh: Penata Tingkat I / III D atau IX"
                        class="w-full px-3.5 py-2.5 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:outline-none focus:border-blue-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Status Kepegawaian</label>
                    <input type="text" name="status_kepegawaian" value="{{ old('status_kepegawaian', $teacher->teacherProfile->status_kepegawaian ?? '') }}" placeholder="Contoh: PNS / PPPK / PPPK PW / NON ASN"
                        class="w-full px-3.5 py-2.5 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:outline-none focus:border-blue-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Jabatan Fungsional</label>
                    <input type="text" name="jabatan" value="{{ old('jabatan', $teacher->jabatan) }}" placeholder="Contoh: Guru Kelas, Guru Muda..."
                        class="w-full px-3.5 py-2.5 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:outline-none focus:border-blue-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Peran / Hak Akses Sistem <span class="text-rose-500">*</span></label>
                    <select name="role" required class="w-full px-3.5 py-2.5 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:outline-none focus:border-blue-500 font-semibold">
                        <option value="guru" {{ old('role', $teacher->role) === 'guru' ? 'selected' : '' }}>Guru Kelas (Portal Guru Terbatas)</option>
                        <option value="admin" {{ old('role', $teacher->role) === 'admin' ? 'selected' : '' }}>Admin Tata Usaha (Akses Penuh 1-6)</option>
                        <option value="kepala_sekolah" {{ old('role', $teacher->role) === 'kepala_sekolah' ? 'selected' : '' }}>Kepala Sekolah (Monitoring Penuh)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nomor HP / WhatsApp (Opsional)</label>
                    <input type="text" name="no_hp" value="{{ old('no_hp', $teacher->no_hp ?? ($teacher->teacherProfile->no_hp ?? '')) }}" placeholder="Contoh: 08123456789"
                        class="w-full px-3.5 py-2.5 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:outline-none focus:border-blue-500 font-mono">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Status Akun <span class="text-rose-500">*</span></label>
                    <select name="status_aktif" required class="w-full px-3.5 py-2.5 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:outline-none focus:border-blue-500 font-semibold">
                        <option value="1" {{ old('status_aktif', $teacher->status_aktif) ? 'selected' : '' }}>Aktif (Dapat Login)</option>
                        <option value="0" {{ !old('status_aktif', $teacher->status_aktif) ? 'selected' : '' }}>Nonaktif / Mutasi (Tidak Bisa Login)</option>
                    </select>
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Ganti Kata Sandi (Opsional)</label>
                    <input type="password" name="password" placeholder="Kosongkan jika tidak ingin mengubah kata sandi"
                        class="w-full px-3.5 py-2.5 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:outline-none focus:border-blue-500 font-mono">
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Alamat Tempat Tinggal (Opsional)</label>
                    <textarea name="alamat" rows="2"
                        class="w-full px-3.5 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:outline-none focus:border-blue-500">{{ old('alamat', $teacher->alamat) }}</textarea>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('teachers.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-slate-600 font-semibold text-xs hover:bg-slate-50">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-navy-950 font-black text-xs shadow-md shadow-amber-500/20 transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>

    </div>
</div>

<script>
    document.getElementById('fotoInput')?.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(event) {
                const previewImg = document.getElementById('previewImg');
                const placeholder = document.getElementById('previewPlaceholder');
                if (previewImg) {
                    previewImg.src = event.target.result;
                    previewImg.classList.remove('hidden');
                }
                if (placeholder) {
                    placeholder.classList.add('hidden');
                }
            };
            reader.readAsDataURL(file);
        }
    });
</script>
@endsection
