<!-- News Section -->
<section class="my-12">
    <h2 class="text-2xl font-bold text-slate-800 mb-4">Berita Sekolah</h2>
    @if(!empty($news))
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($news as $item)
            <div class="p-4 bg-white rounded-xl shadow-sm border border-slate-200">
                <h3 class="font-semibold text-slate-900">{{ $item['title'] ?? 'Judul Berita' }}</h3>
                <p class="text-sm text-slate-600">{{ $item['excerpt'] ?? 'Ringkasan berita...' }}</p>
                <a href="{{ $item['url'] ?? '#' }}" class="text-blue-600 hover:underline">Baca selengkapnya</a>
            </div>
            @endforeach
        </div>
    @else
        <p class="text-slate-500">Belum ada berita terbaru.</p>
    @endif
</section>