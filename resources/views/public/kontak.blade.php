@extends('layouts.public')

@section('title', 'Kontak & Lokasi Sekolah')

@section('content')
<div class="bg-navy-950 text-white py-14 border-b border-white/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-8">
        <span class="text-xs font-bold text-amber-400 uppercase tracking-widest block mb-2">Layanan Pengaduan & Informasi</span>
        <h1 class="text-3xl sm:text-4xl font-black">Hubungi Kami & Peta Lokasi</h1>
        <p class="text-slate-400 text-xs sm:text-sm mt-2 max-w-2xl">Kami siap melayani kebutuhan informasi akademis, administrasi sekolah, dan pertanyaan seputar sistem presensi QR.</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-8 py-16 space-y-12">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
        <!-- Info Kontak -->
        <div class="lg:col-span-5 space-y-6">
            <div class="bg-white p-8 rounded-3xl border border-slate-200 shadow-xs space-y-6">
                <h3 class="text-lg font-black text-slate-900">Saluran Komunikasi Resmi</h3>
                
                <div class="space-y-4 text-xs text-slate-600">
                    <div class="flex items-start gap-3.5">
                        <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0 text-base">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>
                        <div>
                            <span class="font-bold text-slate-900 block mb-0.5">Alamat Lembaga</span>
                            <p class="text-slate-500 leading-relaxed">{{ $setting->alamat ?? 'SDN Kampung Bayur, Desa Lebakwangi, Kec. Sepatan Timur, Kab. Tangerang, Banten' }}</p>
                            <span class="inline-block mt-1 font-mono text-[11px] text-slate-400">Koordinat: -6.142545, 106.599709</span>
                        </div>
                    </div>

                    <div class="flex items-start gap-3.5">
                        <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 text-base">
                            <i class="fa-solid fa-phone"></i>
                        </div>
                        <div>
                            <span class="font-bold text-slate-900 block mb-0.5">Telepon & WhatsApp</span>
                            <p class="text-slate-500 leading-relaxed">0878-4100-6746 (Senin - Jumat 07.00 - 15.00 WIB)</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3.5">
                        <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0 text-base">
                            <i class="fa-solid fa-envelope"></i>
                        </div>
                        <div>
                            <span class="font-bold text-slate-900 block mb-0.5">Email Layanan</span>
                            <p class="text-slate-500 leading-relaxed">{{ $setting->email_sekolah ?? 'info@sdnkampungbayur.sch.id' }}</p>
                        </div>
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100 space-y-2">
                    <a href="https://wa.me/6287841006746?text=Halo%20Operator%20SDN%20Kampung%20Bayur" target="_blank" class="w-full py-3 rounded-2xl bg-emerald-500 hover:bg-emerald-600 text-white font-bold text-xs flex items-center justify-center gap-2 shadow-md transition">
                        <i class="fa-brands fa-whatsapp text-lg"></i>
                        <span>Chat WhatsApp Operator Sekolah</span>
                    </a>

                    <a href="https://www.bing.com/maps?q=SDN+Kampung+Bayur&cp=-6.142544746398926~106.5997085571289&lvl=16" target="_blank" class="w-full py-2.5 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs flex items-center justify-center gap-2 transition">
                        <i class="fa-solid fa-diamond-turn-right text-blue-600"></i>
                        <span>Buka Petunjuk Arah (Navigasi)</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Formulir Pesan -->
        <div class="lg:col-span-7 bg-white p-8 sm:p-10 rounded-3xl border border-slate-200 shadow-xs">
            <h3 class="text-lg font-black text-slate-900 mb-1">Kirim Pesan / Pengaduan</h3>
            <p class="text-xs text-slate-500 mb-6">Sampaikan pertanyaan atau saran Anda kepada pihak manajemen sekolah.</p>

            <form action="#" method="GET" class="space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap</label>
                        <input type="text" required placeholder="Contoh: Budi Santoso" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-amber-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nomor WhatsApp / HP</label>
                        <input type="tel" required placeholder="08xxxxxxxxxx" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-amber-500 focus:outline-none">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Status Penanya</label>
                    <select class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-amber-500 focus:outline-none text-slate-600">
                        <option>Orang Tua / Wali Murid</option>
                        <option>Calon Wali Murid Baru (PPDB)</option>
                        <option>Alumni</option>
                        <option>Masyarakat Umum / Instansi</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Pesan / Masukan</label>
                    <textarea rows="4" required placeholder="Tuliskan pesan Anda secara jelas..." class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-amber-500 focus:outline-none"></textarea>
                </div>
                <button type="button" onclick="alert('Pesan pengaduan berhasil dicatat! Tim admin SDN Kampung Bayur akan segera menghubungi Anda.')" class="px-6 py-3 rounded-2xl bg-navy-900 hover:bg-navy-800 text-white font-bold text-xs uppercase tracking-wider transition shadow-md">
                    Kirim Pesan Sekarang
                </button>
            </form>
        </div>
    </div>

    <!-- Peta Lokasi Akurat SDN Kampung Bayur -->
    <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-xs space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h3 class="text-base font-black text-slate-900 flex items-center gap-2">
                    <i class="fa-solid fa-map-location-dot text-amber-500"></i>
                    <span>Peta Lokasi Resmi: SDN Kampung Bayur</span>
                </h3>
                <p class="text-xs text-slate-500">Titik Koordinat Presisi: Lat -6.142545, Long 106.599709</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="https://www.google.com/maps/search/?api=1&query=-6.142544746398926,106.5997085571289" target="_blank" class="px-3.5 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs flex items-center gap-1.5 transition">
                    <i class="fa-brands fa-google text-rose-500"></i> Google Maps
                </a>
                <a href="https://www.bing.com/maps?q=SDN+Kampung+Bayur&cp=-6.142544746398926~106.5997085571289&lvl=16" target="_blank" class="px-3.5 py-1.5 rounded-xl bg-blue-50 hover:bg-blue-100 text-blue-700 font-bold text-xs flex items-center gap-1.5 transition">
                    <i class="fa-solid fa-map text-blue-600"></i> Bing Maps
                </a>
            </div>
        </div>

        <div class="w-full h-96 rounded-2xl overflow-hidden border border-slate-200 relative shadow-inner">
            <iframe 
                src="https://maps.google.com/maps?q=-6.142544746398926,106.5997085571289&hl=id&z=16&output=embed" 
                width="100%" 
                height="100%" 
                style="border:0;" 
                allowfullscreen="" 
                loading="lazy" 
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>
    </div>
</div>
@endsection
