@extends('layouts.public')

@section('title', 'Penerimaan Peserta Didik Baru (PPDB)')

@section('content')
<div class="bg-navy-950 text-white py-14 border-b border-white/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-8">
        <span class="text-xs font-bold text-amber-400 uppercase tracking-widest block mb-2">Pendaftaran Murid Baru</span>
        <h1 class="text-3xl sm:text-4xl font-black">Informasi PPDB Tahun Ajaran 2026/2027</h1>
        <p class="text-slate-400 text-xs sm:text-sm mt-2 max-w-2xl">Mari bergabung bersama keluarga besar SDN Kampung Bayur. Pendidikan ramah anak dengan fasilitas teknologi unggul.</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-8 py-16 space-y-12">
    <!-- Highlight Card -->
    <div class="bg-gradient-to-r from-amber-500 via-amber-600 to-amber-700 text-navy-950 p-8 sm:p-10 rounded-3xl shadow-xl flex flex-col md:flex-row items-center justify-between gap-6">
        <div class="space-y-2 max-w-2xl">
            <span class="text-xs font-black uppercase tracking-widest bg-navy-950/20 px-3 py-1 rounded-full inline-block">Bebas Biaya Gedung</span>
            <h2 class="text-2xl sm:text-3xl font-black">Pendaftaran Peserta Didik Baru Kelas 1</h2>
            <p class="text-xs sm:text-sm font-semibold opacity-90">
                Pendaftaran dapat dilakukan secara langsung di sekretariat panitia PPDB SDN Kampung Bayur atau menghubungi panitia melalui WhatsApp.
            </p>
        </div>
        <a href="https://wa.me/6287841006746?text=Halo%20Panitia%20PPDB%20SDN%20Kampung%20Bayur,%20saya%20ingin%20mendaftar%20kelas%201" target="_blank" class="px-6 py-3.5 rounded-2xl bg-navy-950 text-white font-extrabold text-xs shadow-lg hover:bg-navy-900 transition shrink-0 flex items-center gap-2">
            <i class="fa-brands fa-whatsapp text-emerald-400 text-lg"></i>
            <span>Hubungi Panitia PPDB</span>
        </a>
    </div>

    <!-- Syarat & Alur Pendaftaran -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <!-- Syarat -->
        <div class="bg-white p-8 rounded-3xl border border-slate-200 shadow-xs space-y-4">
            <h3 class="text-lg font-black text-slate-900 flex items-center gap-2">
                <i class="fa-solid fa-file-circle-check text-blue-600"></i>
                <span>Syarat Berkas Pendaftaran</span>
            </h3>
            <ul class="space-y-3 text-xs text-slate-600">
                <li class="flex items-start gap-2.5">
                    <i class="fa-solid fa-check text-emerald-500 mt-0.5"></i>
                    <span>Berusia minimal 6 tahun pada tanggal 1 Juli tahun berjalan (diutamakan 7 tahun).</span>
                </li>
                <li class="flex items-start gap-2.5">
                    <i class="fa-solid fa-check text-emerald-500 mt-0.5"></i>
                    <span>Fotokopi Akta Kelahiran calon peserta didik (2 lembar).</span>
                </li>
                <li class="flex items-start gap-2.5">
                    <i class="fa-solid fa-check text-emerald-500 mt-0.5"></i>
                    <span>Fotokopi Kartu Keluarga (KK) orang tua / wali murid (2 lembar).</span>
                </li>
                <li class="flex items-start gap-2.5">
                    <i class="fa-solid fa-check text-emerald-500 mt-0.5"></i>
                    <span>Fotokopi KTP kedua orang tua/wali (2 lembar).</span>
                </li>
                <li class="flex items-start gap-2.5">
                    <i class="fa-solid fa-check text-emerald-500 mt-0.5"></i>
                    <span>Ijazah / Surat Tanda Serta Belajar (STSB) TK/RA/PAUD (bila ada).</span>
                </li>
                <li class="flex items-start gap-2.5">
                    <i class="fa-solid fa-check text-emerald-500 mt-0.5"></i>
                    <span>Pas foto anak ukuran 3x4 berwarna (3 lembar).</span>
                </li>
            </ul>
        </div>

        <!-- Alur -->
        <div class="bg-white p-8 rounded-3xl border border-slate-200 shadow-xs space-y-4">
            <h3 class="text-lg font-black text-slate-900 flex items-center gap-2">
                <i class="fa-solid fa-route text-amber-500"></i>
                <span>Tahapan Alur Pendaftaran</span>
            </h3>
            <ol class="space-y-3.5 text-xs text-slate-600 relative border-l border-slate-200 ml-3 pl-4">
                <li class="space-y-1">
                    <div class="font-bold text-slate-900">1. Pengambilan Formulir</div>
                    <p class="text-slate-500">Orang tua hadir di sekretariat PPDB sekolah atau mengisi data awal lewat WA panitia.</p>
                </li>
                <li class="space-y-1">
                    <div class="font-bold text-slate-900">2. Verifikasi Berkas Administrasi</div>
                    <p class="text-slate-500">Panitia mengecek kesesuaian dokumen KK, Akta Kelahiran, dan domisili.</p>
                </li>
                <li class="space-y-1">
                    <div class="font-bold text-slate-900">3. Pemetaan & Orientasi Ramah Anak</div>
                    <p class="text-slate-500">Perkenalan suasana kelas bersama guru untuk kesiapan mental belajar.</p>
                </li>
                <li class="space-y-1">
                    <div class="font-bold text-slate-900">4. Pengumuman Kelulusan & Registrasi Kartu QR</div>
                    <p class="text-slate-500">Pemberian Nomor Induk Siswa serta pencetakan Kartu Pintar QR Presensi Siswa.</p>
                </li>
            </ol>
        </div>
    </div>
</div>
@endsection
