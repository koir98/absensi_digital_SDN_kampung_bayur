<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Kartu Pelajar & Presensi - {{ $setting->nama_sekolah }}</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- QRCode.js library for client-side QR generation -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #f1f5f9;
        }
        .card-container {
            width: 85.6mm;
            height: 53.98mm;
            box-sizing: border-box;
            page-break-inside: avoid;
        }
        @media print {
            .no-print {
                display: none !important;
            }
            body {
                background: white !important;
                margin: 0 !important;
                padding: 10mm !important;
            }
            .grid-print {
                display: grid !important;
                grid-template-columns: repeat(2, 1fr) !important;
                gap: 8mm !important;
            }
        }
    </style>
</head>
<body class="p-6">

    <!-- Print Action Bar -->
    <div class="no-print max-w-4xl mx-auto mb-6 bg-white p-4 rounded-2xl shadow-sm border border-slate-200 flex items-center justify-between">
        <div>
            <h2 class="font-bold text-slate-900 text-sm">Cetak Kartu Pelajar & QR Presensi</h2>
            <p class="text-xs text-slate-500">Total: <strong>{{ $students->count() }}</strong> kartu siap dicetak</p>
        </div>
        <div class="flex items-center gap-3">
            <button onclick="window.print()" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs rounded-xl shadow-md transition flex items-center gap-2">
                <i class="fa-solid fa-print"></i>
                <span>Cetak Sekarang (Print / PDF)</span>
            </button>
        </div>
    </div>

    <!-- Cards Grid -->
    <div class="max-w-4xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-6 grid-print">
        @foreach($students as $student)
        <div class="card-container bg-white rounded-2xl shadow-md border-2 border-slate-300 relative overflow-hidden flex flex-col justify-between p-3.5 select-none">
            
            <!-- Background Decorative Stripes -->
            <div class="absolute top-0 right-0 w-32 h-32 bg-blue-500/10 rounded-full blur-2xl pointer-events-none"></div>
            <div class="absolute bottom-0 left-0 w-24 h-24 bg-indigo-500/10 rounded-full blur-xl pointer-events-none"></div>

            <!-- Card Header -->
            <div class="flex items-center gap-2.5 border-b-2 border-blue-600 pb-2 relative z-10">
                <div class="w-10 h-10 flex items-center justify-center shrink-0">
                    <img src="{{ asset('logo.png') }}" alt="Logo" class="w-full h-full object-contain">
                </div>
                <div class="min-w-0 flex-1">
                    <span class="block font-black text-[11px] text-slate-900 tracking-tight leading-tight uppercase truncate">
                        {{ $setting->nama_sekolah }}
                    </span>
                    <span class="text-[8px] text-blue-700 font-bold uppercase tracking-wider block">
                        KARTU PELAJAR & PRESENSI DIGITAL
                    </span>
                    <span class="text-[7px] text-slate-400 block truncate">
                        NPSN: {{ $setting->npsn }} &bull; Kota Tangerang
                    </span>
                </div>
            </div>

            <!-- Card Body: Photo, Info, QR Code -->
            <div class="flex items-center justify-between gap-2.5 my-auto relative z-10">
                
                <!-- Student Avatar Placeholder -->
                <div class="w-16 h-20 rounded-xl bg-slate-100 border border-slate-300 flex flex-col items-center justify-center text-slate-400 shrink-0 overflow-hidden shadow-xs">
                    <i class="fa-solid fa-user text-2xl text-slate-300 mb-0.5"></i>
                    <span class="text-[7px] font-bold text-slate-500">2x3 FOTO</span>
                </div>

                <!-- Student Metadata -->
                <div class="flex-1 min-w-0 text-[9px] text-slate-700 space-y-0.5">
                    <div>
                        <span class="text-[7.5px] text-slate-400 font-semibold block uppercase">Nama Siswa:</span>
                        <strong class="text-[10.5px] text-slate-950 font-extrabold block truncate leading-tight">{{ $student->nama_lengkap }}</strong>
                    </div>
                    <div class="grid grid-cols-2 gap-1 pt-0.5">
                        <div>
                            <span class="text-[7px] text-slate-400 block">NISN:</span>
                            <span class="font-mono font-bold text-slate-900 text-[9px]">{{ $student->nisn }}</span>
                        </div>
                        <div>
                            <span class="text-[7px] text-slate-400 block">Kelas:</span>
                            <span class="font-bold text-blue-700 text-[9px]">{{ $student->schoolClass->nama_kelas ?? '-' }}</span>
                        </div>
                    </div>
                    <div>
                        <span class="text-[7px] text-slate-400 block">Jenis Kelamin:</span>
                        <span class="text-[8px] font-medium">{{ $student->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
                    </div>
                </div>

                <!-- QR Code Box -->
                <div class="shrink-0 flex flex-col items-center bg-white p-1 rounded-xl border border-slate-200 shadow-xs">
                    <div id="qrcode-{{ $student->id }}" class="w-16 h-16 flex items-center justify-center"></div>
                    <span class="text-[6.5px] font-mono text-slate-400 mt-0.5 uppercase tracking-tighter">SCAN PRESENSI</span>
                </div>

            </div>

            <!-- Card Footer -->
            <div class="border-t border-slate-200 pt-1 text-[7px] text-slate-400 flex items-center justify-between relative z-10">
                <span>Kartu ini sah sebagai identitas & kartu presensi murid</span>
                <span class="font-bold text-slate-700">T.A. 2026/2027</span>
            </div>

        </div>
        @endforeach
    </div>

    <script>
        // Generate QR Codes client-side
        document.addEventListener("DOMContentLoaded", function () {
            @foreach($students as $student)
            new QRCode(document.getElementById("qrcode-{{ $student->id }}"), {
                text: "{{ $student->qr_code_token }}",
                width: 64,
                height: 64,
                colorDark : "#0f172a",
                colorLight : "#ffffff",
                correctLevel : QRCode.CorrectLevel.M
            });
            @endforeach
        });
    </script>
</body>
</html>
