<!-- Profile Section -->
<section class="my-12">
    <h2 class="text-2xl font-bold text-slate-800 mb-4">Sejarah & Identitas</h2>
    <p class="text-slate-600">{{ $setting->sejarah ?? 'Sejarah singkat sekolah...' }}</p>
    <ul class="mt-4 space-y-2 text-slate-600">
        <li><strong>NPSN:</strong> {{ $setting->npsn }}</li>
        <li><strong>Alamat:</strong> {{ $setting->alamat }}</li>
        <li><strong>Telepon:</strong> {{ $setting->no_telp }}</li>
        <li><strong>Email:</strong> {{ $setting->email_sekolah }}</li>
    </ul>
</section>