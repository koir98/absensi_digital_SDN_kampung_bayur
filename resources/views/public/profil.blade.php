@extends('layouts.public')

@section('title', 'Profil & Visi Misi Sekolah')

@section('content')
<!-- Header Banner -->
<div class="bg-navy-950 text-white py-14 border-b border-white/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-8">
        <span class="text-xs font-bold text-amber-400 uppercase tracking-widest block mb-2">Mengenal Lebih Dekat</span>
        <h1 class="text-3xl sm:text-4xl font-black">Informasi Lengkap SD N KAMPUNG BAYUR</h1>
        <p class="text-slate-400 text-xs sm:text-sm mt-2 max-w-2xl">Mewujudkan generasi berakhlak terpuji, cerdas, kreatif, berbudaya lingkungan, dan melek teknologi informasi.</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-8 py-16 space-y-16">
    <!-- Identitas Sekolah Lengkap Resmi Kemdikbud -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
        <div class="lg:col-span-8 bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-xs space-y-6">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <h2 class="text-xl font-black text-slate-900 flex items-center gap-2.5">
                    <i class="fa-solid fa-school-circle-check text-amber-500"></i>
                    <span>Data Pokok Pendidikan (Dapodik)</span>
                </h2>
                <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-xs font-extrabold border border-emerald-200">
                    Akreditasi: B
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left">
                    <tbody class="divide-y divide-slate-100">
                        <tr>
                            <td class="font-bold text-slate-500 py-3 w-56">NPSN</td>
                            <td class="font-mono font-bold text-navy-950 py-3 text-sm">20602992</td>
                        </tr>
                        <tr>
                            <td class="font-bold text-slate-500 py-3">Nama Sekolah</td>
                            <td class="font-bold text-slate-900 py-3">SD N KAMPUNG BAYUR</td>
                        </tr>
                        <tr>
                            <td class="font-bold text-slate-500 py-3">Naungan Lembaga</td>
                            <td class="font-semibold text-slate-800 py-3">Kementerian Pendidikan dan Kebudayaan</td>
                        </tr>
                        <tr>
                            <td class="font-bold text-slate-500 py-3">Jenjang / Status</td>
                            <td class="font-semibold text-slate-800 py-3">Sekolah Dasar (SD) / Negeri</td>
                        </tr>
                        <tr>
                            <td class="font-bold text-slate-500 py-3">Tanggal Berdiri</td>
                            <td class="font-semibold text-slate-800 py-3">1 Januari 1970</td>
                        </tr>
                        <tr>
                            <td class="font-bold text-slate-500 py-3">Tanggal Operasional</td>
                            <td class="font-semibold text-slate-800 py-3">1 Januari 1910</td>
                        </tr>
                        <tr>
                            <td class="font-bold text-slate-500 py-3">No. SK Operasional</td>
                            <td class="font-mono font-semibold text-slate-800 py-3">421.2/SK 864/1986</td>
                        </tr>
                        <tr>
                            <td class="font-bold text-slate-500 py-3">Akreditasi / Tanggal SK</td>
                            <td class="font-semibold text-slate-800 py-3">B &bull; 3 Desember 2018</td>
                        </tr>
                        <tr>
                            <td class="font-bold text-slate-500 py-3">No. SK Akreditasi</td>
                            <td class="font-mono font-semibold text-slate-800 py-3">038/BAN-SM-Prov/SK/2018</td>
                        </tr>
                        <tr>
                            <td class="font-bold text-slate-500 py-3">Sertifikasi</td>
                            <td class="font-semibold text-slate-800 py-3">Belum Bersertifikat</td>
                        </tr>
                        <tr>
                            <td class="font-bold text-slate-500 py-3">Alamat Lengkap</td>
                            <td class="font-semibold text-slate-800 py-3">Jl. Cadas Kampung Bayur</td>
                        </tr>
                        <tr>
                            <td class="font-bold text-slate-500 py-3">Desa / Kelurahan</td>
                            <td class="font-semibold text-slate-800 py-3">Lebak Wangi</td>
                        </tr>
                        <tr>
                            <td class="font-bold text-slate-500 py-3">Kecamatan</td>
                            <td class="font-semibold text-slate-800 py-3">Kec. Sepatan Timur</td>
                        </tr>
                        <tr>
                            <td class="font-bold text-slate-500 py-3">Kabupaten / Provinsi</td>
                            <td class="font-semibold text-slate-800 py-3">Kab. Tangerang, Banten</td>
                        </tr>
                        <tr>
                            <td class="font-bold text-slate-500 py-3">Email Resmi</td>
                            <td class="font-mono font-bold text-blue-600 py-3">sdnegerikampungbayur@gmail.com</td>
                        </tr>
                        <tr>
                            <td class="font-bold text-slate-500 py-3">Kepala Sekolah</td>
                            <td class="font-bold text-slate-900 py-3">Neneng Komariah</td>
                        </tr>
                        <tr>
                            <td class="font-bold text-slate-500 py-3">Operator Sekolah</td>
                            <td class="font-bold text-slate-900 py-3">Dasuki, S.Pd.SD</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Kartu Pimpinan & Operator -->
        <div class="lg:col-span-4 space-y-6">
            <!-- Kepala Sekolah Card -->
            <div class="bg-navy-950 text-white p-6 rounded-3xl border border-white/10 shadow-xl text-center space-y-4 relative overflow-hidden group">
                <div class="w-32 h-40 rounded-2xl overflow-hidden mx-auto border-2 border-amber-400/80 shadow-lg bg-slate-800">
                    <img src="{{ asset('kepsek.jpg') }}" alt="Kepala Sekolah - Neneng Komariah, S.Pd." class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                </div>
                <div>
                    <span class="text-[10px] text-amber-400 font-black uppercase tracking-wider block">Kepala Sekolah</span>
                    <h3 class="text-base font-black text-white mt-1">Neneng Komariah, S.Pd.</h3>
                    <p class="text-xs text-slate-400 mt-0.5">Pimpinan Lembaga SDN Kampung Bayur</p>
                </div>
            </div>

            <!-- Operator Sekolah Card -->
            <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xs text-center space-y-4">
                <div class="w-20 h-20 rounded-2xl bg-blue-50 text-blue-600 mx-auto flex items-center justify-center text-3xl border border-blue-100">
                    <i class="fa-solid fa-laptop-code"></i>
                </div>
                <div>
                    <span class="text-[10px] text-blue-600 font-black uppercase tracking-wider block">Operator Sekolah & Dapodik</span>
                    <h4 class="text-base font-black text-slate-900 mt-1">Dasuki, S.Pd.SD</h4>
                    <p class="text-xs text-slate-500 mt-1">Pengelola Data & Administrasi Digital</p>
                </div>
            </div>

            <!-- Sejarah Singkat -->
            <div class="bg-gradient-to-br from-amber-500 to-amber-600 text-navy-950 p-6 rounded-3xl shadow-lg space-y-2">
                <span class="text-[10px] font-black uppercase tracking-widest bg-navy-950/20 px-2.5 py-1 rounded-full inline-block">Riwayat</span>
                <h4 class="text-base font-black">Berdiri Sejak 1970</h4>
                <p class="text-xs leading-relaxed font-medium opacity-90">
                    Berdasarkan rekam jejak historis, kegiatan operasional pendidikan telah berlangsung dengan SK Operasional No. 421.2/SK 864/1986 melayani tunas bangsa di wilayah Sepatan Timur.
                </p>
            </div>
        </div>
    </div>

    <!-- Visi dan Misi Resmi SD Negeri Kampung Bayur -->
    <div class="space-y-8">
        <!-- Banner Title Visi Misi -->
        <div class="text-center max-w-3xl mx-auto space-y-2">
            <span class="px-4 py-1.5 rounded-full bg-amber-500/10 text-amber-600 text-xs font-black uppercase tracking-widest border border-amber-500/20">
                Pedoman Nilai & Arah Pendidikan
            </span>
            <h2 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">VISI DAN MISI SD NEGERI KAMPUNG BAYUR</h2>
            <p class="text-xs sm:text-sm text-slate-500">Komitmen luhur segenap pendidik dan tenaga kependidikan dalam membentuk insan yang unggul dan berkarakter.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">
            <!-- Visi Card -->
            <div class="lg:col-span-5 bg-gradient-to-br from-navy-950 via-navy-900 to-slate-900 text-white p-8 sm:p-10 rounded-3xl border border-white/10 shadow-2xl flex flex-col justify-between relative overflow-hidden group">
                <div class="absolute -top-24 -right-24 w-48 h-48 bg-amber-500/20 rounded-full blur-3xl pointer-events-none"></div>

                <div class="space-y-6 relative z-10">
                    <div class="flex items-center justify-between">
                        <div class="inline-flex items-center gap-2.5 px-4 py-2 rounded-2xl bg-amber-500/20 text-amber-400 border border-amber-500/30 font-black text-xs uppercase tracking-widest">
                            <i class="fa-solid fa-eye text-sm"></i>
                            <span>VISI</span>
                        </div>

                        <!-- Mini Kepsek Avatar -->
                        <div class="flex items-center gap-2.5 bg-white/10 backdrop-blur-md px-3 py-1.5 rounded-2xl border border-white/10">
                            <img src="{{ asset('kepsek.jpg') }}" alt="Kepala Sekolah" class="w-8 h-8 rounded-full object-cover border border-amber-400">
                            <div class="text-left">
                                <span class="text-[9px] text-amber-400 font-bold block uppercase leading-none">Kepsek</span>
                                <span class="text-[10px] text-white font-bold leading-none">Neneng Komariah</span>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-3">
                        <span class="text-xs font-bold text-amber-400/90 uppercase tracking-widest block">Visi Resmi Sekolah:</span>
                        <blockquote class="text-xl sm:text-2xl font-black leading-snug text-white font-serif italic border-l-4 border-amber-400 pl-4 py-1">
                            &ldquo;MEWUJUDKAN MURID SD NEGERI KAMPUNG BAYUR YANG DISIPLIN, BERPRESTASI, BERBUDAYA BERAKHLAK MULIA DAN MENCINTAI LINGKUNGAN&rdquo;
                        </blockquote>
                    </div>
                </div>

                <div class="pt-8 border-t border-white/10 flex items-center gap-3 text-xs text-slate-300 relative z-10">
                    <div class="w-8 h-8 rounded-xl bg-amber-400/20 text-amber-400 flex items-center justify-center font-bold">
                        <i class="fa-solid fa-graduation-cap"></i>
                    </div>
                    <span class="font-bold">SD NEGERI KAMPUNG BAYUR &bull; KAB. TANGERANG</span>
                </div>
            </div>

            <!-- Misi Card -->
            <div class="lg:col-span-7 bg-white p-8 sm:p-10 rounded-3xl border border-slate-200 shadow-xl flex flex-col justify-between space-y-6">
                <div>
                    <div class="inline-flex items-center gap-3 px-4 py-2 rounded-2xl bg-blue-50 text-blue-700 border border-blue-200 font-black text-xs uppercase tracking-widest mb-6">
                        <i class="fa-solid fa-bullseye text-sm text-blue-600"></i>
                        <span>MISI</span>
                    </div>

                    <ol class="space-y-4">
                        <li class="flex items-start gap-3.5 group">
                            <span class="w-7 h-7 rounded-xl bg-amber-500 text-navy-950 font-black text-xs flex items-center justify-center shrink-0 shadow-sm mt-0.5">1</span>
                            <span class="text-slate-800 font-semibold text-xs sm:text-sm leading-relaxed">
                                Menanamkan budaya disiplin sebagai landasan pembentukan karakter murid
                            </span>
                        </li>
                        <li class="flex items-start gap-3.5 group">
                            <span class="w-7 h-7 rounded-xl bg-amber-500 text-navy-950 font-black text-xs flex items-center justify-center shrink-0 shadow-sm mt-0.5">2</span>
                            <span class="text-slate-800 font-semibold text-xs sm:text-sm leading-relaxed">
                                Mengembangkan potensi murid secara optimal agar berprestasi dibidang akademik dan non akademik
                            </span>
                        </li>
                        <li class="flex items-start gap-3.5 group">
                            <span class="w-7 h-7 rounded-xl bg-amber-500 text-navy-950 font-black text-xs flex items-center justify-center shrink-0 shadow-sm mt-0.5">3</span>
                            <span class="text-slate-800 font-semibold text-xs sm:text-sm leading-relaxed">
                                Membentuk murid yang beriman, bertaqwa kepada Tuhan yang maha esa, dan berakhlak mulia
                            </span>
                        </li>
                        <li class="flex items-start gap-3.5 group">
                            <span class="w-7 h-7 rounded-xl bg-amber-500 text-navy-950 font-black text-xs flex items-center justify-center shrink-0 shadow-sm mt-0.5">4</span>
                            <span class="text-slate-800 font-semibold text-xs sm:text-sm leading-relaxed">
                                Menumbuhkan kecintaan terhadap budaya bangsa serta budaya lokal sebagian dari pembentukan karakter
                            </span>
                        </li>
                        <li class="flex items-start gap-3.5 group">
                            <span class="w-7 h-7 rounded-xl bg-amber-500 text-navy-950 font-black text-xs flex items-center justify-center shrink-0 shadow-sm mt-0.5">5</span>
                            <span class="text-slate-800 font-semibold text-xs sm:text-sm leading-relaxed">
                                Mewujudkan budaya sekolah yang peduli, bersih, sehat, dan berwawasan lingkungan
                            </span>
                        </li>
                        <li class="flex items-start gap-3.5 group">
                            <span class="w-7 h-7 rounded-xl bg-amber-500 text-navy-950 font-black text-xs flex items-center justify-center shrink-0 shadow-sm mt-0.5">6</span>
                            <span class="text-slate-800 font-semibold text-xs sm:text-sm leading-relaxed">
                                Mengembangkan kolaborasi antara sekolah, keluarga, dan masyarakat untuk mendukung peningkatan mutu pendidikan
                            </span>
                        </li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
