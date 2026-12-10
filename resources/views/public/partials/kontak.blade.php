<!-- Contact Section -->
<section class="my-12">
    <h2 class="text-2xl font-bold text-slate-800 mb-4">Kontak</h2>
    <ul class="text-slate-600 space-y-1">
        <li><strong>Alamat:</strong> {{ $setting->alamat }}</li>
        <li><strong>Telepon:</strong> {{ $setting->no_telp }}</li>
        <li><strong>Email:</strong> {{ $setting->email_sekolah }}</li>
        <li><strong>Google Maps:</strong> <a href="{{ $setting->google_maps ?? '#' }}" target="_blank" class="text-blue-600 hover:underline">Lihat di peta</a></li>
    </ul>
</section>