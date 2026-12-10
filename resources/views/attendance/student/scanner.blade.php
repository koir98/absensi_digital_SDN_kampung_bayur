@extends('layouts.app')

@section('title', 'Scan QR Siswa')
@section('page-title', 'Scan Kartu QR Presensi Siswa')

@section('content')
<div class="space-y-6">

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        
        <!-- Scanner Viewport Card -->
        <div class="lg:col-span-7 bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-xs">
            <div class="flex flex-wrap items-center justify-between gap-3 pb-4 border-b border-slate-100 mb-4">
                <div>
                    <h3 class="font-bold text-slate-900 text-base flex items-center gap-2">
                        <i class="fa-solid fa-camera text-blue-600"></i>
                        <span>Pemindai Kartu Siswa</span>
                    </h3>
                    <p class="text-xs text-slate-400">Arahkan QR Code Kartu Pelajar ke depan kamera</p>
                </div>

                <!-- Camera ON / OFF Controls -->
                <div class="flex items-center gap-2.5">
                    <span id="cameraStatusBadge" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-slate-100 text-slate-600 text-xs font-semibold border border-slate-200 transition">
                        <span id="cameraStatusDot" class="w-2 h-2 rounded-full bg-slate-400"></span>
                        <span id="cameraStatusText">Kamera Nonaktif (OFF)</span>
                    </span>

                    <!-- Master ON / OFF Toggle Button -->
                    <button type="button" id="btnToggleCamera" onclick="toggleCamera()"
                        class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl font-bold text-xs shadow-sm transition duration-200 bg-emerald-600 hover:bg-emerald-500 text-white active:scale-95">
                        <i id="btnToggleCameraIcon" class="fa-solid fa-power-off"></i>
                        <span id="btnToggleCameraText">Nyalakan Kamera (ON)</span>
                    </button>
                </div>
            </div>

            <!-- Scanner Camera Box -->
            <div class="bg-slate-950 rounded-2xl p-4 text-center text-white relative overflow-hidden min-h-[320px] flex flex-col justify-center items-center border border-slate-800 shadow-inner">
                
                <!-- Video Container -->
                <div id="reader" class="w-full max-w-sm mx-auto rounded-xl overflow-hidden hidden shadow-lg"></div>

                <!-- Scanner Active Floating Corner Overlay & Controls -->
                <div id="cameraActiveOverlay" class="hidden w-full max-w-sm mx-auto mt-3">
                    <div class="flex items-center justify-between text-[11px] text-slate-300 bg-slate-900/90 backdrop-blur px-3 py-2 rounded-xl border border-slate-700/80">
                        <span class="flex items-center gap-1.5 text-emerald-400 font-semibold">
                            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                            Pemindaian Aktif
                        </span>
                        <button type="button" onclick="stopScanner()" class="px-2.5 py-1 rounded-lg bg-rose-600/90 hover:bg-rose-500 text-white font-bold transition flex items-center gap-1">
                            <i class="fa-solid fa-video-slash"></i> Matikan (OFF)
                        </button>
                    </div>
                </div>

                <!-- Placeholder when Camera is OFF -->
                <div id="scannerPlaceholder" class="py-10 px-4 space-y-3">
                    <div class="w-16 h-16 rounded-2xl bg-slate-900 border border-slate-800 text-slate-500 flex items-center justify-center text-3xl mx-auto shadow-inner">
                        <i class="fa-solid fa-video-slash text-slate-400"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-sm text-slate-200">Kamera Sedang Nonaktif (OFF)</h4>
                        <p class="text-xs text-slate-400 mt-1 max-w-xs mx-auto">Klik tombol ON di bawah atau di pojok kanan atas untuk menyalakan kamera pemindai</p>
                    </div>
                    <button type="button" onclick="startScanner()" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-emerald-600 to-emerald-500 hover:from-emerald-500 hover:to-emerald-400 text-white font-bold text-xs shadow-lg shadow-emerald-600/30 transition transform hover:-translate-y-0.5">
                        <i class="fa-solid fa-power-off"></i>
                        <span>Nyalakan Kamera (ON)</span>
                    </button>
                </div>
            </div>

            <!-- Manual Barcode Scanner / Input Input -->
            <div class="mt-6 pt-5 border-t border-slate-100">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                    <i class="fa-solid fa-barcode text-blue-600 mr-1"></i> Input Barcode Gun / Manual Token
                </label>
                <form id="manualForm" onsubmit="handleManualSubmit(event)" class="flex gap-2">
                    <input type="text" id="manualToken" placeholder="Scan barcode atau masukkan NISN/token..." autofocus
                        class="flex-1 px-4 py-2.5 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:outline-none focus:border-blue-500 font-mono">
                    <button type="submit" class="px-4 py-2.5 bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs rounded-xl transition">
                        Proses
                    </button>
                </form>
                <p class="text-[11px] text-slate-400 mt-1.5">Dapat digunakan langsung dengan alat scanner barcode USB/Bluetooth yang dicolokkan ke laptop.</p>
            </div>

            <!-- Demo Quick Test Buttons -->
            <div class="mt-4 p-4 rounded-2xl bg-blue-50/70 border border-blue-200">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-bold text-blue-900 flex items-center gap-1.5">
                        <i class="fa-solid fa-flask text-blue-600"></i> Uji Coba Cepat (Tanpa Kamera Fisik):
                    </span>
                    <a href="{{ route('students.printCardsBatch') }}" target="_blank" class="text-xs text-blue-600 font-bold hover:underline flex items-center gap-1">
                        <i class="fa-solid fa-print"></i> Cetak Kartu Siswa &rarr;
                    </a>
                </div>
                <p class="text-[11px] text-slate-600 mb-2.5">Klik salah satu siswa di bawah untuk mensimulasikan hasil scan QR secara langsung:</p>
                <div class="flex flex-wrap gap-2 text-xs">
                    <button type="button" onclick="testScanToken('QR-M9XUFMD2MN-1001')" class="px-3 py-1.5 rounded-xl bg-white hover:bg-blue-600 hover:text-white border border-blue-200 text-slate-700 font-semibold shadow-2xs transition flex items-center gap-1.5">
                        <i class="fa-solid fa-qrcode text-blue-500"></i>
                        <span>Aditya Pratama (Kls 1A)</span>
                    </button>
                    <button type="button" onclick="testScanToken('QR-NROGQAVYZT-1002')" class="px-3 py-1.5 rounded-xl bg-white hover:bg-blue-600 hover:text-white border border-blue-200 text-slate-700 font-semibold shadow-2xs transition flex items-center gap-1.5">
                        <i class="fa-solid fa-qrcode text-blue-500"></i>
                        <span>Anisa Rahmawati (Kls 1A)</span>
                    </button>
                    <button type="button" onclick="testScanToken('QR-ONWJUUT2CA-1003')" class="px-3 py-1.5 rounded-xl bg-white hover:bg-blue-600 hover:text-white border border-blue-200 text-slate-700 font-semibold shadow-2xs transition flex items-center gap-1.5">
                        <i class="fa-solid fa-qrcode text-blue-500"></i>
                        <span>Bagas Maulana (Kls 1A)</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Feedback & Info Card -->
        <div class="lg:col-span-5 space-y-6">
            
            <!-- Result Card -->
            <div id="resultCard" class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-xs text-center">
                <div class="w-16 h-16 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-3xl mx-auto mb-3 border border-blue-100" id="resultIcon">
                    <i class="fa-solid fa-id-card"></i>
                </div>
                <h4 class="font-bold text-slate-900 text-base" id="resTitle">Menunggu Pemindaian</h4>
                <p class="text-xs text-slate-400 mt-1" id="resDesc">Arahkan kartu siswa ke kamera untuk mencatat absensi secara instan.</p>

                <div id="studentDetailsBox" class="hidden mt-4 pt-4 border-t border-slate-100 text-left space-y-2 text-xs">
                    <div class="flex justify-between py-1 border-b border-slate-50">
                        <span class="text-slate-400">Nama Siswa:</span>
                        <strong class="text-slate-900" id="resNama">-</strong>
                    </div>
                    <div class="flex justify-between py-1 border-b border-slate-50">
                        <span class="text-slate-400">Kelas:</span>
                        <strong class="text-blue-600" id="resKelas">-</strong>
                    </div>
                    <div class="flex justify-between py-1 border-b border-slate-50">
                        <span class="text-slate-400">NISN:</span>
                        <span class="font-mono" id="resNisn">-</span>
                    </div>
                    <div class="flex justify-between py-1">
                        <span class="text-slate-400">Jam Masuk:</span>
                        <strong class="text-emerald-600 font-mono" id="resJam">-</strong>
                    </div>
                </div>
            </div>

            <!-- Quick Instructions -->
            <div class="bg-gradient-to-br from-blue-900 to-indigo-950 text-white rounded-3xl p-6 shadow-md text-xs space-y-3">
                <h4 class="font-bold text-sm text-blue-300 flex items-center gap-2">
                    <i class="fa-solid fa-circle-info"></i> Petunjuk Presensi Gerbang
                </h4>
                <ul class="space-y-1.5 text-slate-300 list-disc list-inside">
                    <li>Posisikan kartu pelajar 10-20 cm dari lensa kamera.</li>
                    <li>Sistem otomatis membunyikan notifikasi "BEEP" saat kartu terbaca.</li>
                    <li>Siswa yang sudah hadir hari ini akan diberi peringatan agar tidak terjadi duplikasi.</li>
                </ul>
            </div>

        </div>

    </div>

    <!-- Live Recent Scans Table -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-xs">
        <h3 class="font-bold text-slate-900 text-base mb-4">Riwayat Hasil Scan Hari Ini</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-slate-100 text-slate-400 font-semibold uppercase tracking-wider">
                        <th class="py-2.5 px-3">Jam Scan</th>
                        <th class="py-2.5 px-3">Nama Siswa</th>
                        <th class="py-2.5 px-3">Kelas</th>
                        <th class="py-2.5 px-3">NISN</th>
                        <th class="py-2.5 px-3">Status</th>
                    </tr>
                </thead>
                <tbody id="scansTableBody" class="divide-y divide-slate-100 text-slate-600">
                    @forelse($recentScans as $scan)
                    <tr class="hover:bg-slate-50">
                        <td class="py-2.5 px-3 font-mono text-slate-900 font-bold">{{ $scan->jam_absen ?? '-' }}</td>
                        <td class="py-2.5 px-3 font-semibold text-slate-800">{{ $scan->student->nama_lengkap ?? '-' }}</td>
                        <td class="py-2.5 px-3">{{ $scan->student->schoolClass->nama_kelas ?? '-' }}</td>
                        <td class="py-2.5 px-3 font-mono text-slate-500">{{ $scan->student->nisn ?? '-' }}</td>
                        <td class="py-2.5 px-3">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">Hadir (Scan QR)</span>
                        </td>
                    </tr>
                    @empty
                    <tr id="emptyRow">
                        <td colspan="5" class="py-6 text-center text-slate-400">Belum ada aktivitas scan kartu siswa hari ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<!-- html5-qrcode library -->
<script src="https://unpkg.com/html5-qrcode"></script>

<script>
    let html5QrCode = null;
    let isProcessing = false;
    let isCameraRunning = false;

    // Web Audio Beep
    function playBeep(success = true) {
        try {
            const ctx = new (window.AudioContext || window.webkitAudioContext)();
            const osc = ctx.createOscillator();
            const gain = ctx.createGain();
            osc.type = success ? 'sine' : 'square';
            osc.frequency.setValueAtTime(success ? 800 : 300, ctx.currentTime);
            gain.gain.setValueAtTime(0.1, ctx.currentTime);
            osc.connect(gain);
            gain.connect(ctx.destination);
            osc.start();
            osc.stop(ctx.currentTime + 0.15);
        } catch (e) {
            console.log('Audio Context error', e);
        }
    }

    function updateCameraUI(running) {
        const badge = document.getElementById('cameraStatusBadge');
        const dot = document.getElementById('cameraStatusDot');
        const text = document.getElementById('cameraStatusText');
        const btn = document.getElementById('btnToggleCamera');
        const btnIcon = document.getElementById('btnToggleCameraIcon');
        const btnText = document.getElementById('btnToggleCameraText');
        const activeOverlay = document.getElementById('cameraActiveOverlay');
        const reader = document.getElementById('reader');
        const placeholder = document.getElementById('scannerPlaceholder');

        if (running) {
            badge.className = 'inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-emerald-50 text-emerald-700 text-xs font-semibold border border-emerald-200 transition';
            dot.className = 'w-2 h-2 rounded-full bg-emerald-500 animate-pulse';
            text.textContent = 'Kamera Aktif (ON)';

            btn.className = 'inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl font-bold text-xs shadow-sm transition duration-200 bg-rose-600 hover:bg-rose-500 text-white active:scale-95';
            btnIcon.className = 'fa-solid fa-power-off text-xs';
            btnText.textContent = 'Matikan Kamera (OFF)';

            reader.classList.remove('hidden');
            activeOverlay.classList.remove('hidden');
            placeholder.classList.add('hidden');
        } else {
            badge.className = 'inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-slate-100 text-slate-600 text-xs font-semibold border border-slate-200 transition';
            dot.className = 'w-2 h-2 rounded-full bg-slate-400';
            text.textContent = 'Kamera Nonaktif (OFF)';

            btn.className = 'inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl font-bold text-xs shadow-sm transition duration-200 bg-emerald-600 hover:bg-emerald-500 text-white active:scale-95';
            btnIcon.className = 'fa-solid fa-power-off text-xs';
            btnText.textContent = 'Nyalakan Kamera (ON)';

            reader.classList.add('hidden');
            activeOverlay.classList.add('hidden');
            placeholder.classList.remove('hidden');
        }
    }

    async function startScanner() {
        if (isCameraRunning) return;

        try {
            if (!html5QrCode) {
                html5QrCode = new Html5Qrcode("reader");
            }

            document.getElementById('scannerPlaceholder').classList.add('hidden');
            document.getElementById('reader').classList.remove('hidden');

            const config = { fps: 10, qrbox: { width: 250, height: 250 } };

            await html5QrCode.start(
                { facingMode: "environment" },
                config,
                (decodedText, decodedResult) => {
                    if (!isProcessing) {
                        processToken(decodedText);
                    }
                },
                (errorMessage) => {
                    // scanning frame...
                }
            );

            isCameraRunning = true;
            updateCameraUI(true);
        } catch (err) {
            console.error("Gagal start scanner:", err);
            isCameraRunning = false;
            updateCameraUI(false);

            Swal.fire({
                icon: 'error',
                title: 'Gagal Membuka Kamera',
                text: 'Pastikan izin kamera diaktifkan di browser Anda: ' + (err.message || err),
                confirmButtonColor: '#2563eb'
            });
        }
    }

    async function stopScanner() {
        if (!isCameraRunning && !html5QrCode) {
            updateCameraUI(false);
            return;
        }

        try {
            if (html5QrCode && isCameraRunning) {
                await html5QrCode.stop();
                html5QrCode.clear();
            }
        } catch (err) {
            console.warn("Gagal stop scanner:", err);
        } finally {
            isCameraRunning = false;
            updateCameraUI(false);
        }
    }

    function toggleCamera() {
        if (isCameraRunning) {
            stopScanner();
        } else {
            startScanner();
        }
    }

    function handleManualSubmit(e) {
        e.preventDefault();
        const input = document.getElementById('manualToken');
        const token = input.value.trim();
        if (token) {
            processToken(token);
            input.value = '';
        }
    }

    function testScanToken(token) {
        processToken(token);
    }

    function processToken(token) {
        isProcessing = true;

        fetch("{{ route('attendance.student.processQr') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                "Accept": "application/json"
            },
            body: JSON.stringify({ token: token })
        })
        .then(response => response.json().then(data => ({ status: response.status, body: data })))
        .then(res => {
            const data = res.body;
            if (res.status === 200 || res.status === 201) {
                if (data.status === 'warning') {
                    playBeep(false);
                    Swal.fire({
                        icon: 'warning',
                        title: 'Sudah Hadir',
                        text: data.message,
                        timer: 3000,
                        showConfirmButton: false
                    });
                } else {
                    playBeep(true);
                    updateUI(data.student);
                    prependTableRow(data.student);

                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil Tercatat!',
                        html: `<strong>${data.student.nama}</strong> (${data.student.kelas})<br><span class="text-xs text-gray-500">Pukul ${data.student.jam}</span>`,
                        timer: 2500,
                        showConfirmButton: false
                    });
                }
            } else {
                playBeep(false);
                Swal.fire({
                    icon: 'error',
                    title: 'Tidak Ditemukan',
                    text: data.message || 'Kartu QR tidak terdaftar.',
                    timer: 3000,
                    showConfirmButton: false
                });
            }
        })
        .catch(err => {
            console.error(err);
            playBeep(false);
        })
        .finally(() => {
            setTimeout(() => {
                isProcessing = false;
            }, 2000);
        });
    }

    function updateUI(student) {
        document.getElementById('resTitle').textContent = student.nama;
        document.getElementById('resDesc').textContent = 'Presensi Berhasil Dicatat';
        document.getElementById('resNama').textContent = student.nama;
        document.getElementById('resKelas').textContent = student.kelas;
        document.getElementById('resNisn').textContent = student.nisn;
        document.getElementById('resJam').textContent = student.jam + ' WIB';
        document.getElementById('studentDetailsBox').classList.remove('hidden');

        const iconBox = document.getElementById('resultIcon');
        iconBox.className = 'w-16 h-16 rounded-2xl bg-emerald-100 text-emerald-600 flex items-center justify-center text-3xl mx-auto mb-3 border border-emerald-200';
        iconBox.innerHTML = '<i class="fa-solid fa-check"></i>';
    }

    function prependTableRow(student) {
        const emptyRow = document.getElementById('emptyRow');
        if (emptyRow) emptyRow.remove();

        const tableBody = document.getElementById('scansTableBody');
        const newRow = document.createElement('tr');
        newRow.className = 'hover:bg-slate-50 bg-emerald-50/50 transition';
        newRow.innerHTML = `
            <td class="py-2.5 px-3 font-mono text-slate-900 font-bold">${student.jam}</td>
            <td class="py-2.5 px-3 font-semibold text-slate-800">${student.nama}</td>
            <td class="py-2.5 px-3">${student.kelas}</td>
            <td class="py-2.5 px-3 font-mono text-slate-500">${student.nisn}</td>
            <td class="py-2.5 px-3">
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">Hadir (Baru Saja)</span>
            </td>
        `;
        tableBody.insertBefore(newRow, tableBody.firstChild);
    }
</script>
@endpush
