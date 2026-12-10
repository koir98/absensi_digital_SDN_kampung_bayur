<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\Facility;
use App\Models\Gallery;
use App\Models\SchoolClass;
use App\Models\SchoolSetting;
use App\Models\Student;
use App\Models\StudentAttendance;
use App\Models\Teacher;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. School Setting - Data Dapodik Resmi SD N KAMPUNG BAYUR
        $setting = SchoolSetting::updateOrCreate(
            ['id' => 1],
            [
                'nama_sekolah'     => 'SD N KAMPUNG BAYUR',
                'npsn'             => '20602992',
                'alamat'           => 'Jl. Cadas Kampung Bayur, Desa Lebak Wangi, Kec. Sepatan Timur, Kab. Tangerang, Banten',
                'jam_masuk'        => '07:00:00',
                'batas_terlambat'  => '07:15:00',
                'jam_pulang'       => '13:00:00',
                'latitude'         => '-6.142545',
                'longitude'        => '106.599709',
                'radius_meter'     => 150,
                'email_sekolah'    => 'sdnegerikampungbayur@gmail.com',
                'no_telp'          => '081234567890',
                'nama_kepsek'      => 'NENENG KOMARIAH',
                'nip_kepsek'       => '197606222007012005',
            ]
        );

        // 2. Academic Year
        AcademicYear::updateOrCreate(
            ['tahun' => '2026/2027', 'semester' => 'Ganjil'],
            ['is_active' => true]
        );

        // 3. User Admin Utama
        $admin = User::updateOrCreate(
            ['email' => 'admin@sdnkampungbayur.sch.id'],
            [
                'name'         => 'Administrator SDN Kampung Bayur',
                'username'     => 'admin',
                'password'     => Hash::make('admin123'),
                'role'         => 'admin',
                'nip'          => '198501012010011001',
                'jabatan'      => 'Administrator & Operator Sekolah',
                'no_hp'        => '081298765432',
                'alamat'       => 'Kec. Sepatan Timur, Kab. Tangerang',
                'status_aktif' => true,
            ]
        );

        // 4. Inisialisasi 12 Kelas Standar SDN Kampung Bayur (1A sampai 6B)
        $classesList = [
            ['nama_kelas' => 'Kelas 1A', 'tingkat' => 1],
            ['nama_kelas' => 'Kelas 1B', 'tingkat' => 1],
            ['nama_kelas' => 'Kelas 2A', 'tingkat' => 2],
            ['nama_kelas' => 'Kelas 2B', 'tingkat' => 2],
            ['nama_kelas' => 'Kelas 3A', 'tingkat' => 3],
            ['nama_kelas' => 'Kelas 3B', 'tingkat' => 3],
            ['nama_kelas' => 'Kelas 4A', 'tingkat' => 4],
            ['nama_kelas' => 'Kelas 4B', 'tingkat' => 4],
            ['nama_kelas' => 'Kelas 5A', 'tingkat' => 5],
            ['nama_kelas' => 'Kelas 5B', 'tingkat' => 5],
            ['nama_kelas' => 'Kelas 6A', 'tingkat' => 6],
            ['nama_kelas' => 'Kelas 6B', 'tingkat' => 6],
        ];

        $classModels = [];
        foreach ($classesList as $c) {
            $classModels[$c['nama_kelas']] = SchoolClass::updateOrCreate(
                ['nama_kelas' => $c['nama_kelas']],
                ['tingkat' => $c['tingkat']]
            );
        }

        // 5. Data Asli Guru SDN Kampung Bayur & Pemetaan Wali Kelas
        $rawTeachers = [
            [
                'nama' => 'NENENG KOMARIAH, S.Pd.',
                'nuptk' => '2954754656300002',
                'nip' => '197606222007012005',
                'pangkat' => 'Penata Tingkat I / III D',
                'jabatan' => 'Kepala Sekolah',
                'ket' => 'PNS',
                'kelas' => null,
                'username' => 'neneng',
                'email' => 'neneng@gmail.com',
                'role' => 'kepala_sekolah',
                'foto' => 'kepsek.jpg',
            ],
            [
                'nama' => 'SANSRI WANTI INDAH SARI, S.Pd.',
                'nuptk' => '5962761662300082',
                'nip' => '198306302025212002',
                'pangkat' => 'IX',
                'jabatan' => 'Guru Kelas',
                'ket' => 'PPPK',
                'kelas' => 'Kelas 1A',
                'username' => 'sansri',
                'email' => 'sansri@gmail.com',
                'role' => 'guru',
                'foto' => 'uploads/teachers/1794195299_6af13f6359f08.jpeg',
            ],
            [
                'nama' => 'TITI SYAFAATI, S.Pd.',
                'nuptk' => '3261764666300003',
                'nip' => '198609292025212075',
                'pangkat' => 'IX',
                'jabatan' => 'Guru Kelas',
                'ket' => 'PPPK PW',
                'kelas' => 'Kelas 1B',
                'username' => 'titi',
                'email' => 'titi@gmail.com',
                'role' => 'guru',
                'foto' => 'uploads/teachers/1794195384_6af13fb8b15ec.jpeg',
            ],
            [
                'nama' => 'DEWI SULASTRI, S.Pd.',
                'nuptk' => '2242765666230263',
                'nip' => '198709102025212081',
                'pangkat' => 'IX',
                'jabatan' => 'Guru Kelas',
                'ket' => 'PPPK PW',
                'kelas' => 'Kelas 2A',
                'username' => 'dewi',
                'email' => 'dewi@gmail.com',
                'role' => 'guru',
                'foto' => 'uploads/teachers/1794195479_6af14017568f6.jpeg',
            ],
            [
                'nama' => 'DEDI PRIYADI, S.Pd.',
                'nuptk' => '1842773673130002',
                'nip' => '199505102025211127',
                'pangkat' => 'IX',
                'jabatan' => 'Guru Kelas',
                'ket' => 'PPPK PW',
                'kelas' => 'Kelas 2B',
                'username' => 'dedi',
                'email' => 'dedi@gmail.com',
                'role' => 'guru',
                'foto' => 'uploads/teachers/1794195440_6af13ff0b3107.jpeg',
            ],
            [
                'nama' => 'DESNA MULTI, S.Pd.',
                'nuptk' => '5559754658300003',
                'nip' => '197612272025212021',
                'pangkat' => 'IX',
                'jabatan' => 'Guru Kelas',
                'ket' => 'PPPK PW',
                'kelas' => 'Kelas 3A',
                'username' => 'desna',
                'email' => 'desna@gmail.com',
                'role' => 'guru',
                'foto' => 'uploads/teachers/1794195520_6af1404008c4b.jpeg',
            ],
            [
                'nama' => 'LUTHFI FATHUN KARIM, S.Pd.',
                'nuptk' => '4950767668130072',
                'nip' => '198906182025211102',
                'pangkat' => 'IX',
                'jabatan' => 'Guru Kelas',
                'ket' => 'PPPK PW',
                'kelas' => 'Kelas 3B',
                'username' => 'luthfi',
                'email' => 'luthfi@gmail.com',
                'role' => 'guru',
                'foto' => 'uploads/teachers/1794195578_6af1407a58372.jpeg',
            ],
            [
                'nama' => 'NURUL TAMAMIYAH, S.Pd.',
                'nuptk' => '-',
                'nip' => '-',
                'pangkat' => '-',
                'jabatan' => 'Guru Kelas',
                'ket' => 'NON ASN',
                'kelas' => 'Kelas 4A',
                'username' => 'nurul',
                'email' => 'nurul@gmail.com',
                'role' => 'guru',
                'foto' => 'uploads/teachers/1794195670_6af140d6b26a9.jpeg',
            ],
            [
                'nama' => 'NURDJANAH, S.Pd.',
                'nuptk' => '1651753656300002',
                'nip' => '197503192021212002',
                'pangkat' => 'IX',
                'jabatan' => 'Guru Kelas',
                'ket' => 'PPPK',
                'kelas' => 'Kelas 4B',
                'username' => 'nurdjanah',
                'email' => 'nurdjanah@gmail.com',
                'role' => 'guru',
                'foto' => 'uploads/teachers/1794195612_6af1409c21f16.jpeg',
            ],
            [
                'nama' => 'SITI WIDYANINGSIH, S.Pd.',
                'nuptk' => '8361769671130023',
                'nip' => '199110292025212083',
                'pangkat' => 'IX',
                'jabatan' => 'Guru Kelas',
                'ket' => 'PPPK PW',
                'kelas' => 'Kelas 5A',
                'username' => 'siti',
                'email' => 'siti@gmail.com',
                'role' => 'guru',
                'foto' => 'uploads/teachers/1794195743_6af1411f22009.jpeg',
            ],
            [
                'nama' => 'PATONAH, M.Pd.',
                'nuptk' => '7559751653300002',
                'nip' => '197302272006042010',
                'pangkat' => 'Penata Tingkat I / III B',
                'jabatan' => 'Guru Kelas',
                'ket' => 'PNS',
                'kelas' => 'Kelas 5B',
                'username' => 'patonah',
                'email' => 'patonah@gmail.com',
                'role' => 'guru',
                'foto' => 'uploads/teachers/1794195710_6af140fef382a.jpeg',
            ],
            [
                'nama' => 'DINI SUSANTI, S.Pd.',
                'nuptk' => '7535769670210003',
                'nip' => '199112032023212017',
                'pangkat' => 'IX',
                'jabatan' => 'Guru Kelas',
                'ket' => 'PPPK',
                'kelas' => 'Kelas 6A',
                'username' => 'dini',
                'email' => 'dini@gmail.com',
                'role' => 'guru',
                'foto' => 'uploads/teachers/1794195811_6af14163cf435.jpeg',
            ],
            [
                'nama' => 'RITA FITRIANAH, M.Pd.',
                'nuptk' => '2243755658300003',
                'nip' => '197709112008012006',
                'pangkat' => 'Penata Tingkat I / III D',
                'jabatan' => 'Guru Muda',
                'ket' => 'PNS',
                'kelas' => 'Kelas 6B',
                'username' => 'rita',
                'email' => 'rita@gmail.com',
                'role' => 'guru',
                'foto' => 'uploads/teachers/1794195775_6af1413f94b8c.jpeg',
            ],
            [
                'nama' => 'SIKRON',
                'nuptk' => '0344761662110043',
                'nip' => '-',
                'pangkat' => '-',
                'jabatan' => 'Penjaga Sekolah',
                'ket' => 'PENJAGA SEKOLAH',
                'kelas' => null,
                'username' => 'sikron',
                'email' => 'sikron@gmail.com',
                'role' => 'guru',
                'foto' => 'uploads/teachers/1794194894_6af13dce62bde.jpeg',
            ],
        ];

        foreach ($rawTeachers as $t) {
            $user = User::updateOrCreate(
                ['email' => $t['email']],
                [
                    'name'         => $t['nama'],
                    'username'     => $t['username'],
                    'password'     => Hash::make($t['username'] . '123'),
                    'role'         => $t['role'],
                    'nip'          => $t['nip'],
                    'jabatan'      => $t['jabatan'],
                    'no_hp'        => '08' . rand(1100000000, 9999999999),
                    'alamat'       => 'Kp. Bayur, Kec. Sepatan Timur, Kab. Tangerang',
                    'foto'         => $t['foto'],
                    'status_aktif' => true,
                ]
            );

            Teacher::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'nama_lengkap'       => $t['nama'],
                    'nip'                => $t['nip'],
                    'nuptk'              => $t['nuptk'],
                    'pangkat_gol'        => $t['pangkat'],
                    'jabatan'            => $t['jabatan'],
                    'status_kepegawaian' => $t['ket'],
                    'no_hp'              => $user->no_hp,
                    'alamat'             => $user->alamat,
                    'foto'               => $t['foto'],
                ]
            );

            // Hubungkan guru sebagai wali kelas jika ada penugasan kelas
            if (!empty($t['kelas']) && isset($classModels[$t['kelas']])) {
                $classModels[$t['kelas']]->update(['wali_kelas_id' => $user->id]);
            }
        }

        // 6. Masukkan Seluruh Data Siswa Asli (457 Siswa dari Excel)
        $studentsJsonPath = database_path('students_parsed.json');
        if (File::exists($studentsJsonPath)) {
            $studentsData = json_decode(File::get($studentsJsonPath), true);

            // Bersihkan data siswa lama agar terisi data asli dengan presisi
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
            StudentAttendance::truncate();
            Student::truncate();
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');

            $counter = 1;
            foreach ($studentsData as $item) {
                $targetClass = $classModels[$item['class_name']] ?? null;
                if (!$targetClass) {
                    continue;
                }

                $nisn = !empty($item['nisn']) ? $item['nisn'] : 'NISN' . str_pad($counter, 8, '0', STR_PAD_LEFT);
                $nis = !empty($item['nis']) ? $item['nis'] : 'NIS' . str_pad($counter, 6, '0', STR_PAD_LEFT);

                // Pastikan NISN & NIS Unik
                if (Student::where('nisn', $nisn)->exists()) {
                    $nisn = $nisn . '_' . $counter;
                }
                if (Student::where('nis', $nis)->exists()) {
                    $nis = $nis . '_' . $counter;
                }

                $student = Student::create([
                    'nisn'          => $nisn,
                    'nis'           => $nis,
                    'nama_lengkap'  => $item['nama'],
                    'jenis_kelamin' => $item['jk'],
                    'class_id'      => $targetClass->id,
                    'tempat_lahir'  => $item['tempat_lahir'] ?? 'Tangerang',
                    'tanggal_lahir' => !empty($item['tgl_lahir']) ? $item['tgl_lahir'] : null,
                    'alamat'        => $item['alamat'] ?? 'Kampung Bayur, Lebak Wangi, Sepatan Timur',
                    'nama_ortu'     => $item['nama_ortu'] ?? '-',
                    'qr_code_token' => 'QR-BAYUR-' . strtoupper(Str::random(8)) . '-' . $counter,
                    'status_aktif'  => true,
                ]);

                // Buat presensi contoh hari ini dan beberapa hari kemarin untuk data grafik yang hidup
                for ($d = 4; $d >= 0; $d--) {
                    $tgl = Carbon::today()->subDays($d);
                    if ($tgl->isSunday() || $tgl->isSaturday()) {
                        continue;
                    }

                    $rand = rand(1, 100);
                    if ($rand <= 88) {
                        $status = 'hadir';
                        $jam = '06:' . str_pad(rand(40, 58), 2, '0', STR_PAD_LEFT) . ':00';
                        $ket = null;
                    } elseif ($rand <= 94) {
                        $status = 'sakit';
                        $jam = null;
                        $ket = 'Sakit flu/demam';
                    } elseif ($rand <= 98) {
                        $status = 'izin';
                        $jam = null;
                        $ket = 'Izin keperluan keluarga';
                    } else {
                        $status = 'alpa';
                        $jam = null;
                        $ket = 'Tanpa keterangan';
                    }

                    StudentAttendance::create([
                        'student_id'  => $student->id,
                        'class_id'    => $targetClass->id,
                        'recorded_by' => $targetClass->wali_kelas_id ?? $admin->id,
                        'tanggal'     => $tgl->toDateString(),
                        'jam_absen'   => $jam,
                        'status'      => $status,
                        'metode'      => $rand % 2 == 0 ? 'qr_scan' : 'guru',
                        'keterangan'  => $ket,
                    ]);
                }

                $counter++;
            }
        }

        // 7. Data Fasilitas & Galeri Sekolah
        $facilities = [
            ['nama_fasilitas' => 'Ruang Kelas Representatif', 'deskripsi' => '12 ruang rombel kelas (1A sampai 6B) yang bersih, nyaman, dilengkapi sarana belajar memadai.', 'foto' => 'https://images.unsplash.com/photo-1580582932707-520aed937b7b?w=600&auto=format&fit=crop&q=80'],
            ['nama_fasilitas' => 'Perpustakaan Sekolah',      'deskripsi' => 'Perpustakaan dengan ribuan koleksi buku untuk literasi siswa SDN Kampung Bayur.', 'foto' => 'https://images.unsplash.com/photo-1481627834876-b7833e8f5570?w=600&auto=format&fit=crop&q=80'],
            ['nama_fasilitas' => 'Lapangan Upacara & Olahraga','deskripsi' => 'Lapangan multifungsi untuk kegiatan upacara bendera, senam bersama, dan olahraga.', 'foto' => 'https://images.unsplash.com/photo-1517649763962-0c623066013b?w=600&auto=format&fit=crop&q=80'],
            ['nama_fasilitas' => 'Ruang UKS',                 'deskripsi' => 'Unit Kesehatan Sekolah untuk pelayanan pertolongan pertama dan pemeriksaan kesehatan murid.', 'foto' => 'https://images.unsplash.com/photo-1538108149393-fbbd81895907?w=600&auto=format&fit=crop&q=80'],
            ['nama_fasilitas' => 'Mushola Al-Ikhlas',         'deskripsi' => 'Sarana ibadah yang asri untuk pembinaan karakter religius dan shalat dhuha/dzuhur berjamaah.', 'foto' => 'https://images.unsplash.com/photo-1584551246679-0daf3d275d0f?w=600&auto=format&fit=crop&q=80'],
        ];

        foreach ($facilities as $f) {
            Facility::firstOrCreate(['nama_fasilitas' => $f['nama_fasilitas']], $f);
        }

        $galleries = [
            ['judul' => 'Upacara Hari Kemerdekaan RI di SDN Kampung Bayur', 'kategori' => 'kegiatan', 'keterangan' => 'Peringatan kemerdekaan bersama guru dan seluruh siswa kelas 1-6.', 'foto' => 'https://images.unsplash.com/photo-1527525443983-6e60c75fff46?w=600&auto=format&fit=crop&q=80'],
            ['judul' => 'Pelaksanaan Pembiasaan Shalat Dhuha',               'kategori' => 'kegiatan', 'keterangan' => 'Kegiatan rutin keagamaan di mushola sekolah.', 'foto' => 'https://images.unsplash.com/photo-1509062522246-3755977927d7?w=600&auto=format&fit=crop&q=80'],
            ['judul' => 'Kegiatan Pramuka Siaga & Penggalang',               'kategori' => 'kegiatan', 'keterangan' => 'Latihan kepramukaan setiap hari Jumat.', 'foto' => 'https://images.unsplash.com/photo-1600880292203-757bb62b4baf?w=600&auto=format&fit=crop&q=80'],
        ];

        foreach ($galleries as $g) {
            Gallery::firstOrCreate(['judul' => $g['judul']], $g);
        }
    }
}
