@extends('layouts.app')

@section('title', 'Input Absensi Siswa')
@section('page-title', auth()->user()->isGuru() ? 'Input Absensi ' . (auth()->user()->managedClass->nama_kelas ?? 'Kelas') : 'Input Presensi Siswa Harian')

@section('content')
<div class="space-y-6">

    <!-- Filter & Selector Card -->
    <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs">
        <form action="{{ route('attendance.student.index') }}" method="GET" class="flex flex-wrap items-center justify-between gap-4">
            <div class="flex flex-wrap items-center gap-3">
                @if(auth()->user()->isGuru())
                    <!-- Guru: Kelas dikunci ke kelasnya sendiri -->
                    <div>
                        <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1">Kelas Tanggung Jawab</label>
                        <div class="px-4 py-2 bg-amber-50 border border-amber-300 rounded-xl text-xs font-black text-amber-900 flex items-center gap-2">
                            <i class="fa-solid fa-lock text-amber-600"></i>
                            <span>{{ $selectedClass->nama_kelas ?? 'Kelas Saya' }}</span>
                        </div>
                        <input type="hidden" name="class_id" value="{{ $selectedClass->id ?? '' }}">
                    </div>
                @else
                    <!-- Admin & Kepsek: Bisa memilih semua kelas 1A sampai 6B -->
                    <div>
                        <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1">Pilih Rombel Kelas</label>
                        <select name="class_id" class="px-3.5 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:outline-none focus:border-amber-500 font-semibold">
                            @foreach($classes as $c)
                                <option value="{{ $c->id }}" {{ ($selectedClass && $selectedClass->id == $c->id) ? 'selected' : '' }}>
                                    {{ $c->nama_kelas }} (Tingkat {{ $c->tingkat }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <div>
                    <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1">Tanggal Presensi</label>
                    <input type="date" name="tanggal" value="{{ $date }}" class="px-3.5 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:outline-none focus:border-amber-500 font-medium">
                </div>

                <div class="pt-5">
                    <button type="submit" class="px-4 py-2 bg-navy-950 hover:bg-slate-800 text-white font-bold text-xs rounded-xl shadow-xs transition">
                        <i class="fa-solid fa-arrows-rotate mr-1 text-amber-400"></i> Muat Siswa
                    </button>
                </div>
            </div>

            <div class="flex items-center gap-2 pt-5">
                <a href="{{ route('attendance.student.scanner') }}" class="px-4 py-2 bg-amber-500 hover:bg-amber-600 text-navy-950 font-black text-xs rounded-xl shadow-xs transition flex items-center gap-1.5">
                    <i class="fa-solid fa-qrcode"></i>
                    <span>Mode Scan QR</span>
                </a>
                @if($selectedClass)
                <a href="{{ route('reports.student', ['class_id' => $selectedClass->id]) }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition flex items-center gap-1.5">
                    <i class="fa-solid fa-file-invoice text-blue-600"></i>
                    <span>Rekap & Unduh Laporan</span>
                </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Attendance Sheet Form -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-xs">
        @if(!$selectedClass)
            <div class="py-12 text-center text-slate-400">
                <i class="fa-solid fa-chalkboard text-4xl mb-3 text-slate-300"></i>
                <p class="text-sm font-semibold">Belum ada penugasan kelas untuk akun Anda. Silakan hubungi Administrator.</p>
            </div>
        @else
            <form action="{{ route('attendance.student.storeBulk') }}" method="POST">
                @csrf
                <input type="hidden" name="class_id" value="{{ $selectedClass->id }}">
                <input type="hidden" name="tanggal" value="{{ $date }}">

                <!-- Header Info & Quick Buttons -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-slate-100">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="px-3 py-1 rounded-full bg-amber-100 text-amber-900 text-xs font-black">{{ $selectedClass->nama_kelas }}</span>
                            <span class="text-xs text-slate-500">Wali Kelas: <strong>{{ $selectedClass->waliKelas->name ?? 'Belum ditentukan' }}</strong></span>
                            <span class="text-xs text-slate-400">&bull; Total: <strong>{{ $students->count() }} Murid</strong></span>
                        </div>
                        <h3 class="text-lg font-bold text-slate-900 mt-1">
                            Lembar Presensi: {{ \Carbon\Carbon::parse($date)->translatedFormat('l, d F Y') }}
                        </h3>
                    </div>

                    <div class="flex items-center gap-2">
                        <button type="button" onclick="setAllStatus('hadir')" class="px-3 py-1.5 rounded-xl bg-emerald-50 text-emerald-700 hover:bg-emerald-100 border border-emerald-200 text-xs font-bold transition flex items-center gap-1.5">
                            <i class="fa-solid fa-check-double"></i>
                            <span>Set Hadir Semua</span>
                        </button>
                    </div>
                </div>

                <!-- Students Table -->
                <div class="overflow-x-auto my-4">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="border-b border-slate-200 text-slate-400 font-semibold uppercase tracking-wider bg-slate-50">
                                <th class="py-3 px-3 w-12 text-center">No</th>
                                <th class="py-3 px-3">Nama Lengkap Siswa</th>
                                <th class="py-3 px-3">NISN / NIS</th>
                                <th class="py-3 px-3 text-center">JK</th>
                                <th class="py-3 px-4 text-center">Status Kehadiran</th>
                                <th class="py-3 px-3">Keterangan / Alasan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-600">
                            @forelse($students as $index => $student)
                            @php
                                $att = $student->attendances->first();
                                $currentStatus = $att ? $att->status : 'hadir';
                            @endphp
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="py-3 px-3 text-center font-bold text-slate-400">{{ $index + 1 }}</td>
                                <td class="py-3 px-3">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-slate-100 text-slate-700 font-bold flex items-center justify-center text-xs">
                                            {{ strtoupper(substr($student->nama_lengkap, 0, 1)) }}
                                        </div>
                                        <div>
                                            <span class="font-bold text-slate-900 block text-xs">{{ $student->nama_lengkap }}</span>
                                            @if($att && $att->metode === 'qr_scan')
                                                <span class="text-[10px] text-emerald-600 font-semibold"><i class="fa-solid fa-qrcode mr-0.5"></i> Presensi via QR</span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3 px-3 font-mono text-slate-500">
                                    {{ $student->nisn }}
                                </td>
                                <td class="py-3 px-3 text-center font-semibold {{ $student->jenis_kelamin === 'L' ? 'text-blue-600' : 'text-pink-600' }}">
                                    {{ $student->jenis_kelamin }}
                                </td>
                                <td class="py-3 px-4 text-center">
                                    <div class="inline-flex items-center gap-1.5 p-1 bg-slate-100 rounded-xl">
                                        <!-- Hadir -->
                                        <label class="cursor-pointer">
                                            <input type="radio" name="attendances[{{ $student->id }}][status]" value="hadir" {{ $currentStatus === 'hadir' ? 'checked' : '' }}
                                                class="peer sr-only radio-hadir" data-student="{{ $student->id }}">
                                            <span class="px-2.5 py-1 rounded-lg text-xs font-bold block text-slate-500 peer-checked:bg-emerald-600 peer-checked:text-white transition">
                                                Hadir
                                            </span>
                                        </label>

                                        <!-- Sakit -->
                                        <label class="cursor-pointer">
                                            <input type="radio" name="attendances[{{ $student->id }}][status]" value="sakit" {{ $currentStatus === 'sakit' ? 'checked' : '' }}
                                                class="peer sr-only radio-sakit" data-student="{{ $student->id }}">
                                            <span class="px-2.5 py-1 rounded-lg text-xs font-bold block text-slate-500 peer-checked:bg-purple-600 peer-checked:text-white transition">
                                                Sakit
                                            </span>
                                        </label>

                                        <!-- Izin -->
                                        <label class="cursor-pointer">
                                            <input type="radio" name="attendances[{{ $student->id }}][status]" value="izin" {{ $currentStatus === 'izin' ? 'checked' : '' }}
                                                class="peer sr-only radio-izin" data-student="{{ $student->id }}">
                                            <span class="px-2.5 py-1 rounded-lg text-xs font-bold block text-slate-500 peer-checked:bg-blue-600 peer-checked:text-white transition">
                                                Izin
                                            </span>
                                        </label>

                                        <!-- Alfa -->
                                        <label class="cursor-pointer">
                                            <input type="radio" name="attendances[{{ $student->id }}][status]" value="alpa" {{ $currentStatus === 'alpa' ? 'checked' : '' }}
                                                class="peer sr-only radio-alpa" data-student="{{ $student->id }}">
                                            <span class="px-2.5 py-1 rounded-lg text-xs font-bold block text-slate-500 peer-checked:bg-rose-600 peer-checked:text-white transition">
                                                Alfa
                                            </span>
                                        </label>
                                    </div>
                                </td>
                                <td class="py-3 px-3">
                                    <input type="text" name="attendances[{{ $student->id }}][keterangan]" value="{{ $att ? $att->keterangan : '' }}"
                                        placeholder="Catatan surat sakit / izin..."
                                        class="w-full px-2.5 py-1.5 text-xs bg-slate-50 border border-slate-200 rounded-lg focus:outline-none focus:border-amber-500">
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center text-slate-400">
                                    Belum ada data siswa di {{ $selectedClass->nama_kelas }}.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($students->count() > 0)
                <div class="pt-4 border-t border-slate-100 flex items-center justify-end">
                    <button type="submit" class="px-6 py-3 bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-600 hover:to-amber-700 text-navy-950 font-black text-xs sm:text-sm rounded-xl shadow-lg shadow-amber-500/25 transition flex items-center gap-2">
                        <i class="fa-solid fa-floppy-disk"></i>
                        <span>Simpan Seluruh Presensi Siswa {{ $selectedClass->nama_kelas }}</span>
                    </button>
                </div>
                @endif
            </form>
        @endif
    </div>

</div>
@endsection

@push('scripts')
<script>
    function setAllStatus(status) {
        const radios = document.querySelectorAll(`input[type="radio"][value="${status}"]`);
        radios.forEach(radio => {
            radio.checked = true;
        });
        Swal.fire({
            icon: 'success',
            title: 'Status Berhasil Diubah',
            text: 'Seluruh siswa telah diatur berstatus Hadir.',
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 2000,
            timerProgressBar: true
        });
    }
</script>
@endpush
