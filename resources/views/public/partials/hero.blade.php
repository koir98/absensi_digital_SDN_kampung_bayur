<!-- Hero Section -->
<section class="relative overflow-hidden pt-12 pb-20 bg-gradient-to-b from-blue-50/50 via-white to-slate-50 border-b border-slate-200/60">
  <div class="max-w-7xl mx-auto px-4 sm:px-8 text-center">
    <h1 class="text-4xl sm:text-5xl font-extrabold text-slate-950 tracking-tight leading-tight">{{ $setting->nama_sekolah }}</h1>
    <p class="mt-4 text-lg text-slate-600">{{ $setting->visi_misi ?? 'Visi dan Misi Sekolah' }}</p>
    <div class="mt-6 flex justify-center space-x-4">
      <a href="#" class="px-6 py-3 rounded-xl bg-blue-600 text-white font-bold hover:bg-blue-700">PPDB</a>
      <a href="#" class="px-6 py-3 rounded-xl bg-white border border-slate-300 text-slate-700 font-bold hover:bg-slate-100">Kontak</a>
    </div>
  </div>
</section>