@extends('layouts.app')

@section('title', 'Presensi Guru Mandiri')
@section('page-title', 'Presensi Mandiri Guru & Staf')

@section('content')
<div class="space-y-6">

    <!-- Card Presensi Hari Ini -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        
        <!-- Action Check In / Check Out -->
        <div class="lg:col-span-7 bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-xs">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <div>
                    <h3 class="font-bold text-slate-900 text-lg">Pencatatan Kehadiran Hari Ini</h3>
                    <p class="text-xs text-slate-400">{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</p>
                </div>
                <div class="text-right">
                    <span id="bigLiveClock" class="font-mono text-xl font-black text-blue-600 block">00:00:00</span>
                    <span class="text-[10px] text-slate-400">Waktu Indonesia Barat</span>
                </div>
            </div>

            <!-- Operating Hours Notice -->
            <div class="my-4 p-3.5 rounded-2xl bg-blue-50/70 border border-blue-100 text-xs text-blue-900 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <i class="fa-regular fa-clock text-blue-600 text-base"></i>
                    <span>Masuk: <strong>{{ substr($setting->jam_masuk, 0, 5) }}</strong> &bull; Batas: <strong>{{ substr($setting->batas_terlambat, 0, 5) }}</strong></span>
                </div>
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-person-walking-arrow-right text-indigo-600 text-base"></i>
                    <span>Pulang: <strong>{{ substr($setting->jam_pulang, 0, 5) }} WIB</strong></span>
                </div>
            </div>

            @if(!$todayAttendance)
                <!-- Form Belum Absen: Absen Masuk atau Izin/Sakit -->
                <div class="space-y-4">
                    <!-- Live Camera Feed -->
                    <div class="bg-slate-900 rounded-2xl p-4 text-center text-white relative overflow-hidden">
                        <video id="webcam" autoplay playsinline class="w-full max-h-56 mx-auto rounded-xl object-cover bg-black"></video>
                        <canvas id="photoCanvas" class="hidden"></canvas>
                        
                        <div class="mt-3 flex items-center justify-center gap-3">
                            <button type="button" onclick="startCamera()" class="px-3 py-1.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-xs font-semibold text-slate-200 transition">
                                <i class="fa-solid fa-camera mr-1"></i> Buka Kamera
                            </button>
                            <button type="button" onclick="takeSnapshot()" id="snapBtn" class="px-3 py-1.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-xs font-semibold text-white transition disabled:opacity-50" disabled>
                                <i class="fa-solid fa-camera-retro mr-1"></i> Ambil Foto Selfie
                            </button>
                        </div>
                        <div id="selfiePreviewBox" class="hidden mt-3">
                            <span class="text-[11px] text-emerald-400 block mb-1">Foto berhasil diambil:</span>
                            <img id="selfiePreview" class="w-24 h-24 mx-auto rounded-xl border-2 border-emerald-500 object-cover">
                        </div>
                    </div>

                    <!-- Geolocation Info -->
                    <div class="flex items-center justify-between text-xs text-slate-500 bg-slate-50 p-3 rounded-xl border border-slate-200">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-location-crosshairs text-blue-600"></i>
                            <span id="geoStatus">Mendeteksi lokasi GPS...</span>
                        </div>
                        <button type="button" onclick="getLocation()" class="text-blue-600 font-semibold hover:underline">
                            Perbarui
                        </button>
                    </div>

                    <!-- Submit Absen Masuk -->
                    <form action="{{ route('attendance.teacher.store') }}" method="POST" id="inForm">
                        @csrf
                        <input type="hidden" name="action_type" value="in">
                        <input type="hidden" name="latitude" id="latInput">
                        <input type="hidden" name="longitude" id="lngInput">
                        <input type="hidden" name="foto_selfie" id="fotoInput">

                        <button type="submit" class="w-full py-4 rounded-2xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white font-extrabold text-sm sm:text-base shadow-lg shadow-emerald-600/25 transition duration-150 flex items-center justify-center gap-2">
                            <i class="fa-solid fa-fingerprint text-xl"></i>
                            <span>Klik di Sini untuk Absen Masuk Sekarang</span>
                        </button>
                    </form>

                    <!-- Toggle Form Izin / Sakit -->
                    <div class="pt-4 border-t border-slate-100 text-center">
                        <button type="button" onclick="togglePermitModal()" class="text-xs text-slate-500 hover:text-blue-600 font-semibold transition">
                            <i class="fa-solid fa-file-signature mr-1"></i> Berhalangan Hadir? Ajukan Surat Izin / Sakit
                        </button>
                    </div>
                </div>

            @else
                <!-- Sudah Absen Hari Ini -->
                <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200/80 text-center space-y-4">
                    <div class="w-16 h-16 rounded-full mx-auto flex items-center justify-center text-3xl
                        {{ $todayAttendance->status === 'hadir' ? 'bg-emerald-100 text-emerald-600' : ($todayAttendance->status === 'terlambat' ? 'bg-amber-100 text-amber-600' : 'bg-blue-100 text-blue-600') }}">
                        @if($todayAttendance->status === 'hadir')
                            <i class="fa-solid fa-circle-check"></i>
                        @elseif($todayAttendance->status === 'terlambat')
                            <i class="fa-solid fa-clock"></i>
                        @else
                            <i class="fa-solid fa-file-medical"></i>
                        @endif
                    </div>

                    <div>
                        <span class="inline-block px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider mb-2
                            {{ $todayAttendance->status === 'hadir' ? 'bg-emerald-100 text-emerald-800' : ($todayAttendance->status === 'terlambat' ? 'bg-amber-100 text-amber-800' : 'bg-blue-100 text-blue-800') }}">
                            Status: {{ $todayAttendance->status }}
                        </span>
                        <h4 class="text-lg font-bold text-slate-800">
                            {{ $todayAttendance->keterangan ?? 'Presensi telah dicatat' }}
                        </h4>
                    </div>

                    <div class="grid grid-cols-2 gap-3 max-w-sm mx-auto text-xs text-left">
                        <div class="bg-white p-3 rounded-xl border border-slate-200">
                            <span class="text-slate-400 block">Jam Masuk:</span>
                            <span class="text-sm font-bold text-slate-900 font-mono">{{ $todayAttendance->jam_masuk ?? '-' }}</span>
                        </div>
                        <div class="bg-white p-3 rounded-xl border border-slate-200">
                            <span class="text-slate-400 block">Jam Pulang:</span>
                            <span class="text-sm font-bold text-slate-900 font-mono">{{ $todayAttendance->jam_pulang ?? 'Belum Pulang' }}</span>
                        </div>
                    </div>

                    <!-- Tombol Absen Pulang jika sudah absen masuk tapi belum pulang -->
                    @if(in_array($todayAttendance->status, ['hadir', 'terlambat']) && !$todayAttendance->jam_pulang)
                    <form action="{{ route('attendance.teacher.store') }}" method="POST" class="pt-3">
                        @csrf
                        <input type="hidden" name="action_type" value="out">
                        <input type="hidden" name="latitude" id="latOutInput">
                        <input type="hidden" name="longitude" id="lngOutInput">
                        <button type="submit" class="w-full py-3.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm shadow-md transition flex items-center justify-center gap-2">
                            <i class="fa-solid fa-person-walking-arrow-right text-lg"></i>
                            <span>Catat Absen Pulang Sekarang</span>
                        </button>
                    </form>
                    @endif
                </div>
            @endif

        </div>

        <!-- Profil & Status Guru Card -->
        <div class="lg:col-span-5 bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex items-center gap-4 mb-6">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-tr from-blue-600 to-indigo-600 text-white flex items-center justify-center text-2xl font-bold shadow-md shadow-blue-500/20">
                        {{ strtoupper(substr($user->name, 0, 2)) }}
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-900 text-base">{{ $user->name }}</h4>
                        <p class="text-xs text-slate-500">{{ $user->jabatan ?? 'Tenaga Pendidik' }}</p>
                        <p class="text-xs text-blue-600 font-mono mt-0.5">NIP: {{ $user->nip ?? '-' }}</p>
                    </div>
                </div>

                <div class="space-y-3 text-xs border-t border-slate-100 pt-4">
                    <div class="flex justify-between py-1.5 border-b border-slate-50">
                        <span class="text-slate-400">Role Sistem</span>
                        <span class="font-bold text-slate-800 capitalize">{{ $user->role }}</span>
                    </div>
                    <div class="flex justify-between py-1.5 border-b border-slate-50">
                        <span class="text-slate-400">Wali Kelas</span>
                        <span class="font-bold text-slate-800">{{ $user->managedClass->nama_kelas ?? 'Bukan Wali Kelas' }}</span>
                    </div>
                    <div class="flex justify-between py-1.5 border-b border-slate-50">
                        <span class="text-slate-400">Email</span>
                        <span class="font-medium text-slate-800">{{ $user->email }}</span>
                    </div>
                    <div class="flex justify-between py-1.5 border-b border-slate-50">
                        <span class="text-slate-400">No. WhatsApp / HP</span>
                        <span class="font-medium text-slate-800">{{ $user->no_hp ?? '-' }}</span>
                    </div>
                </div>
            </div>

            <div class="mt-6 p-4 rounded-2xl bg-slate-50 border border-slate-200 text-xs text-slate-500">
                <span class="font-bold text-slate-700 block mb-1">Panduan Presensi:</span>
                <p>Pastikan browser Anda diizinkan untuk mengakses kamera dan lokasi GPS sekolah SDN Kampung Bayur agar presensi tercatat otomatis dan valid.</p>
            </div>
        </div>

    </div>

    <!-- Riwayat Presensi Guru Pribadi -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-xs">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="font-bold text-slate-900 text-base">Riwayat Kehadiran Pribadi</h3>
                <p class="text-xs text-slate-400">Rekap riwayat presensi Anda di SDN Kampung Bayur</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-slate-100 text-slate-400 font-semibold uppercase tracking-wider">
                        <th class="py-3 px-3">Tanggal</th>
                        <th class="py-3 px-3">Jam Masuk</th>
                        <th class="py-3 px-3">Jam Pulang</th>
                        <th class="py-3 px-3">Status</th>
                        <th class="py-3 px-3">Keterangan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-600">
                    @forelse($history as $item)
                    <tr class="hover:bg-slate-50">
                        <td class="py-3 px-3 font-semibold text-slate-900">
                            {{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('l, d M Y') }}
                        </td>
                        <td class="py-3 px-3 font-mono">{{ $item->jam_masuk ?? '-' }}</td>
                        <td class="py-3 px-3 font-mono">{{ $item->jam_pulang ?? '-' }}</td>
                        <td class="py-3 px-3">
                            @if($item->status === 'hadir')
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">Tepat Waktu</span>
                            @elseif($item->status === 'terlambat')
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800">Terlambat</span>
                            @elseif($item->status === 'izin')
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-blue-100 text-blue-800">Izin</span>
                            @elseif($item->status === 'sakit')
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-purple-100 text-purple-800">Sakit</span>
                            @else
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-100 text-rose-800">Alpa</span>
                            @endif
                        </td>
                        <td class="py-3 px-3 text-slate-500">{{ $item->keterangan ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-6 text-center text-slate-400">Belum ada riwayat kehadiran sebelumnya.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $history->links() }}
        </div>
    </div>

</div>

<!-- Modal Form Pengajuan Izin / Sakit -->
<div id="permitModal" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl p-6 sm:p-8 max-w-md w-full shadow-2xl">
        <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-4">
            <h4 class="font-bold text-slate-900 text-base">Pengajuan Izin / Sakit</h4>
            <button type="button" onclick="togglePermitModal()" class="text-slate-400 hover:text-slate-600">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <form action="{{ route('attendance.teacher.store') }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" name="action_type" value="permit">

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Jenis Keterangan</label>
                <select name="status" required class="w-full px-3 py-2.5 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:outline-none focus:border-blue-500">
                    <option value="izin">Izin (Keperluan Mendesak/Keluarga)</option>
                    <option value="sakit">Sakit (Dengan/Tanpa Surat Dokter)</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Alasan / Keterangan Rinci</label>
                <textarea name="keterangan" rows="3" required placeholder="Tuliskan alasan izin atau gejala sakit Anda..."
                    class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:outline-none focus:border-blue-500"></textarea>
            </div>

            <div class="flex gap-2 pt-2">
                <button type="button" onclick="togglePermitModal()" class="flex-1 py-2.5 rounded-xl border border-slate-200 text-slate-600 font-semibold text-xs hover:bg-slate-50">
                    Batal
                </button>
                <button type="submit" class="flex-1 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-md">
                    Kirim Pengajuan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function updateBigClock() {
        const el = document.getElementById('bigLiveClock');
        if (!el) return;
        const now = new Date();
        const h = String(now.getHours()).padStart(2, '0');
        const m = String(now.getMinutes()).padStart(2, '0');
        const s = String(now.getSeconds()).padStart(2, '0');
        el.textContent = `${h}:${m}:${s}`;
    }
    setInterval(updateBigClock, 1000);
    updateBigClock();

    function togglePermitModal() {
        document.getElementById('permitModal').classList.toggle('hidden');
    }

    // Geolocation
    function getLocation() {
        const statusEl = document.getElementById('geoStatus');
        if (!statusEl) return;
        if (navigator.geolocation) {
            statusEl.textContent = 'Mencari titik GPS...';
            navigator.geolocation.getCurrentPosition(
                (pos) => {
                    const lat = pos.coords.latitude;
                    const lng = pos.coords.longitude;
                    statusEl.textContent = `GPS Terkunci: ${lat.toFixed(4)}, ${lng.toFixed(4)}`;
                    if (document.getElementById('latInput')) document.getElementById('latInput').value = lat;
                    if (document.getElementById('lngInput')) document.getElementById('lngInput').value = lng;
                    if (document.getElementById('latOutInput')) document.getElementById('latOutInput').value = lat;
                    if (document.getElementById('lngOutInput')) document.getElementById('lngOutInput').value = lng;
                },
                (err) => {
                    statusEl.textContent = 'GPS default digunakan (-6.1702, 106.6319)';
                    if (document.getElementById('latInput')) document.getElementById('latInput').value = '-6.1702';
                    if (document.getElementById('lngInput')) document.getElementById('lngInput').value = '106.6319';
                }
            );
        } else {
            statusEl.textContent = 'GPS tidak didukung browser ini.';
        }
    }
    getLocation();

    // Webcam & Snapshot
    let videoStream = null;
    function startCamera() {
        const video = document.getElementById('webcam');
        const snapBtn = document.getElementById('snapBtn');
        if (navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
            navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user' } })
                .then(stream => {
                    videoStream = stream;
                    video.srcObject = stream;
                    snapBtn.disabled = false;
                })
                .catch(err => {
                    Swal.fire({
                        icon: 'info',
                        title: 'Kamera Tidak Tersedia',
                        text: 'Presensi tetap dapat dilanjutkan tanpa foto selfie.',
                        confirmButtonColor: '#2563eb'
                    });
                });
        }
    }

    function takeSnapshot() {
        const video = document.getElementById('webcam');
        const canvas = document.getElementById('photoCanvas');
        const preview = document.getElementById('selfiePreview');
        const box = document.getElementById('selfiePreviewBox');
        const input = document.getElementById('fotoInput');

        canvas.width = video.videoWidth || 320;
        canvas.height = video.videoHeight || 240;
        const ctx = canvas.getContext('2d');
        ctx.drawImage(video, 0, 0, canvas.width, canvas.height);

        const dataUrl = canvas.toDataURL('image/jpeg', 0.8);
        input.value = dataUrl;
        preview.src = dataUrl;
        box.classList.remove('hidden');

        // Stop stream
        if (videoStream) {
            videoStream.getTracks().forEach(track => track.stop());
        }
    }
</script>
@endpush
