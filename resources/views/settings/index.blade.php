@extends('layouts.app')

@section('title', 'Pengaturan Sekolah')
@section('page-title', 'Pengaturan Profil & Jam Presensi Sekolah')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-xs">
        
        <div class="pb-4 border-b border-slate-100 mb-6">
            <h3 class="font-bold text-slate-900 text-lg">Konfigurasi Sistem SDN Kampung Bayur</h3>
            <p class="text-xs text-slate-400">Pengaturan ini mempengaruhi jam kerja dan validasi presensi seluruh guru dan murid</p>
        </div>

        <form action="{{ route('settings.update') }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Bagian 1: Identitas Sekolah -->
            <div>
                <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-3 flex items-center gap-2">
                    <i class="fa-solid fa-school text-blue-600"></i> Identitas Satuan Pendidikan
                </h4>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Resmi Sekolah <span class="text-rose-500">*</span></label>
                        <input type="text" name="nama_sekolah" value="{{ old('nama_sekolah', $setting->nama_sekolah) }}" required
                            class="w-full px-3.5 py-2.5 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:outline-none focus:border-blue-500 font-bold text-slate-800">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">NPSN <span class="text-rose-500">*</span></label>
                        <input type="text" name="npsn" value="{{ old('npsn', $setting->npsn) }}" required
                            class="w-full px-3.5 py-2.5 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:outline-none focus:border-blue-500 font-mono">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nomor Telepon Sekolah</label>
                        <input type="text" name="no_telp" value="{{ old('no_telp', $setting->no_telp) }}"
                            class="w-full px-3.5 py-2.5 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:outline-none focus:border-blue-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Email Sekolah</label>
                        <input type="email" name="email_sekolah" value="{{ old('email_sekolah', $setting->email_sekolah) }}"
                            class="w-full px-3.5 py-2.5 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:outline-none focus:border-blue-500">
                    </div>

                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Alamat Lengkap</label>
                        <textarea name="alamat" rows="2"
                            class="w-full px-3.5 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:outline-none focus:border-blue-500">{{ old('alamat', $setting->alamat) }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Bagian 2: Jam Operasional Presensi -->
            <div class="pt-6 border-t border-slate-100">
                <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-3 flex items-center gap-2">
                    <i class="fa-regular fa-clock text-blue-600"></i> Aturan Waktu & Jam Presensi
                </h4>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Jam Masuk <span class="text-rose-500">*</span></label>
                        <input type="time" name="jam_masuk" value="{{ old('jam_masuk', substr($setting->jam_masuk, 0, 5)) }}" required
                            class="w-full px-3.5 py-2.5 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:outline-none focus:border-blue-500 font-mono font-bold">
                        <span class="text-[10px] text-slate-400 mt-1 block">Awal presensi masuk</span>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Batas Terlambat <span class="text-rose-500">*</span></label>
                        <input type="time" name="batas_terlambat" value="{{ old('batas_terlambat', substr($setting->batas_terlambat, 0, 5)) }}" required
                            class="w-full px-3.5 py-2.5 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:outline-none focus:border-blue-500 font-mono font-bold text-amber-600">
                        <span class="text-[10px] text-slate-400 mt-1 block">Lewat jam ini = Terlambat</span>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Jam Pulang <span class="text-rose-500">*</span></label>
                        <input type="time" name="jam_pulang" value="{{ old('jam_pulang', substr($setting->jam_pulang, 0, 5)) }}" required
                            class="w-full px-3.5 py-2.5 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:outline-none focus:border-blue-500 font-mono font-bold text-indigo-600">
                        <span class="text-[10px] text-slate-400 mt-1 block">Batas mulai absen pulang</span>
                    </div>
                </div>
            </div>

            <!-- Bagian 3: Geofencing Lokasi -->
            <div class="pt-6 border-t border-slate-100">
                <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-3 flex items-center gap-2">
                    <i class="fa-solid fa-map-location-dot text-blue-600"></i> Koordinat Lokasi Sekolah & Geofencing
                </h4>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Latitude</label>
                        <input type="text" name="latitude" value="{{ old('latitude', $setting->latitude) }}"
                            class="w-full px-3.5 py-2.5 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:outline-none focus:border-blue-500 font-mono">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Longitude</label>
                        <input type="text" name="longitude" value="{{ old('longitude', $setting->longitude) }}"
                            class="w-full px-3.5 py-2.5 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:outline-none focus:border-blue-500 font-mono">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Radius Toleransi (Meter) <span class="text-rose-500">*</span></label>
                        <input type="number" name="radius_meter" value="{{ old('radius_meter', $setting->radius_meter) }}" required min="10" max="2000"
                            class="w-full px-3.5 py-2.5 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:outline-none focus:border-blue-500 font-mono">
                    </div>
                </div>
            </div>

            <!-- Bagian 4: Penandatangan Laporan (Kepala Sekolah) -->
            <div class="pt-6 border-t border-slate-100">
                <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-3 flex items-center gap-2">
                    <i class="fa-solid fa-signature text-blue-600"></i> Kepala Sekolah (Penandatangan Laporan)
                </h4>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Kepala Sekolah & Gelar</label>
                        <input type="text" name="nama_kepsek" value="{{ old('nama_kepsek', $setting->nama_kepsek) }}"
                            class="w-full px-3.5 py-2.5 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:outline-none focus:border-blue-500 font-semibold">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">NIP Kepala Sekolah</label>
                        <input type="text" name="nip_kepsek" value="{{ old('nip_kepsek', $setting->nip_kepsek) }}"
                            class="w-full px-3.5 py-2.5 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:outline-none focus:border-blue-500 font-mono">
                    </div>
                </div>
            </div>

            <div class="pt-6 border-t border-slate-100 flex items-center justify-end">
                <button type="submit" class="px-6 py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs sm:text-sm shadow-md shadow-blue-500/20 transition flex items-center gap-2">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span>Simpan Pengaturan Sekolah</span>
                </button>
            </div>
        </form>

    </div>
</div>
@endsection
