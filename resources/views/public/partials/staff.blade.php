<!-- Staff Section -->
<section class="my-12">
    <h2 class="text-2xl font-bold text-slate-800 mb-4">Guru & Tenaga Pendidik</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($teachers as $teacher)
        <div class="p-4 bg-white rounded-xl shadow-sm border border-slate-200">
            <h3 class="font-semibold text-slate-900">{{ $teacher->name }}</h3>
            <p class="text-sm text-slate-600">{{ $teacher->jabatan ?? 'Guru' }}</p>
        </div>
        @empty
        <p class="text-slate-500">Data guru belum tersedia.</p>
        @endforelse
    </div>
</section>