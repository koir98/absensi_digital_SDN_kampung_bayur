@extends('layouts.app')

@section('title', 'Kelola Presensi Guru')
@section('page-title', 'Kelola Presensi Pendidik & Tenaga Kependidikan')

@section('content')
<div class="space-y-6">

    <!-- Filter Card -->
    <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs">
        <form action="{{ route('attendance.teacher.manage') }}" method="GET" class="flex flex-wrap items-center justify-between gap-4">
            <div class="flex flex-wrap items-center gap-3">
                <div>
                    <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1">Pilih Tanggal</label>
                    <input type="date" name="tanggal" value="{{ $date }}" class="px-3.5 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:outline-none focus:border-blue-500 font-medium">
                </div>
                <div class="pt-5">
                    <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs rounded-xl shadow-xs transition">
                        <i class="fa-solid fa-filter mr-1"></i> Tampilkan
                    </button>
                </div>
            </div>

            <div class="flex items-center gap-2 pt-5">
                <a href="{{ route('reports.teacher', ['bulan' => \Carbon\Carbon::parse($date)->month, 'tahun' => \Carbon\Carbon::parse($date)->year]) }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition flex items-center gap-1.5">
                    <i class="fa-solid fa-file-invoice"></i>
                    <span>Rekap Bulanan</span>
                </a>
            </div>
        </form>
    </div>

    <!-- Attendance Table -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-xs">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="font-bold text-slate-900 text-base">Daftar Kehadiran Guru & Tenaga Kependidikan</h3>
                <p class="text-xs text-slate-400">Tanggal: <strong>{{ \Carbon\Carbon::parse($date)->translatedFormat('l, d F Y') }}</strong></p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-slate-100 text-slate-400 font-semibold uppercase tracking-wider">
                        <th class="py-3 px-3">Nama Pendidik</th>
                        <th class="py-3 px-3">NIP</th>
                        <th class="py-3 px-3">Jabatan</th>
                        <th class="py-3 px-3">Status</th>
                        <th class="py-3 px-3">Jam Masuk</th>
                        <th class="py-3 px-3">Jam Pulang</th>
                        <th class="py-3 px-3">Keterangan</th>
                        <th class="py-3 px-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-600">
                    @forelse($users as $u)
                    @php
                        $att = $u->attendances->first();
                    @endphp
                    <tr class="hover:bg-slate-50">
                        <td class="py-3 px-3 font-semibold text-slate-900">
                            {{ $u->name }}
                        </td>
                        <td class="py-3 px-3 font-mono text-slate-500">{{ $u->nip ?? '-' }}</td>
                        <td class="py-3 px-3">{{ $u->jabatan ?? '-' }}</td>
                        <td class="py-3 px-3">
                            @if(!$att)
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600">Belum Absen</span>
                            @elseif($att->status === 'hadir')
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">Tepat Waktu</span>
                            @elseif($att->status === 'terlambat')
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800">Terlambat</span>
                            @elseif($att->status === 'izin')
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-blue-100 text-blue-800">Izin</span>
                            @elseif($att->status === 'sakit')
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-purple-100 text-purple-800">Sakit</span>
                            @else
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-100 text-rose-800">Alpa</span>
                            @endif
                        </td>
                        <td class="py-3 px-3 font-mono">{{ $att->jam_masuk ?? '-' }}</td>
                        <td class="py-3 px-3 font-mono">{{ $att->jam_pulang ?? '-' }}</td>
                        <td class="py-3 px-3 text-slate-500">{{ $att->keterangan ?? '-' }}</td>
                        <td class="py-3 px-3 text-center">
                            <button type="button" onclick="openEditModal({{ $u->id }}, '{{ addslashes($u->name) }}', '{{ $att ? $att->status : 'hadir' }}', '{{ $att ? $att->jam_masuk : '' }}', '{{ $att ? $att->jam_pulang : '' }}', '{{ $att ? addslashes($att->keterangan ?? '') : '' }}')"
                                class="px-3 py-1.5 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white transition font-semibold text-[11px]">
                                <i class="fa-solid fa-pen-to-square mr-1"></i> Sesuaikan
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="py-6 text-center text-slate-400">Tidak ada data guru.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- Modal Sesuaikan Absensi Guru Manual -->
<div id="editModal" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl p-6 sm:p-8 max-w-md w-full shadow-2xl">
        <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-4">
            <h4 class="font-bold text-slate-900 text-base">Sesuaikan Presensi Guru</h4>
            <button type="button" onclick="closeEditModal()" class="text-slate-400 hover:text-slate-600">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <form action="{{ route('attendance.teacher.manual') }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" name="user_id" id="modalUserId">
            <input type="hidden" name="tanggal" value="{{ $date }}">

            <div>
                <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Nama Guru</label>
                <input type="text" id="modalUserName" readonly class="w-full px-3 py-2 text-xs bg-slate-100 border border-slate-200 rounded-xl font-bold text-slate-800">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Status Kehadiran</label>
                <select name="status" id="modalStatus" required class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:outline-none focus:border-blue-500 font-semibold">
                    <option value="hadir">Hadir Tepat Waktu</option>
                    <option value="terlambat">Hadir Terlambat</option>
                    <option value="izin">Izin</option>
                    <option value="sakit">Sakit</option>
                    <option value="alpa">Alpa (Tanpa Keterangan)</option>
                </select>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Jam Masuk</label>
                    <input type="time" name="jam_masuk" id="modalJamMasuk" class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:outline-none focus:border-blue-500 font-mono">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Jam Pulang</label>
                    <input type="time" name="jam_pulang" id="modalJamPulang" class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:outline-none focus:border-blue-500 font-mono">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Catatan / Keterangan</label>
                <input type="text" name="keterangan" id="modalKeterangan" placeholder="Contoh: Sakit demam, surat terlampir..."
                    class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:outline-none focus:border-blue-500">
            </div>

            <div class="flex gap-2 pt-2">
                <button type="button" onclick="closeEditModal()" class="flex-1 py-2.5 rounded-xl border border-slate-200 text-slate-600 font-semibold text-xs hover:bg-slate-50">
                    Batal
                </button>
                <button type="submit" class="flex-1 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-md">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openEditModal(userId, name, status, jamMasuk, jamPulang, ket) {
        document.getElementById('modalUserId').value = userId;
        document.getElementById('modalUserName').value = name;
        document.getElementById('modalStatus').value = status;
        document.getElementById('modalJamMasuk').value = jamMasuk;
        document.getElementById('modalJamPulang').value = jamPulang;
        document.getElementById('modalKeterangan').value = ket;
        document.getElementById('editModal').classList.remove('hidden');
    }

    function closeEditModal() {
        document.getElementById('editModal').classList.add('hidden');
    }
</script>
@endpush
