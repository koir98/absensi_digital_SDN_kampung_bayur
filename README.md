# 🏫 Sistem Presensi Digital SDN Kampung Bayur
**Berbasis Website Menggunakan Framework Laravel 12 & Database MySQL / SQLite**

Aplikasi absensi digital terpadu yang dirancang khusus untuk **SDN Kampung Bayur**, mendukung pencatatan presensi guru & staf, absensi harian siswa per rombongan belajar (kelas), pemindaian Kartu Siswa berbasis QR Code, pelaporan matriks bulanan siap cetak dengan kop resmi sekolah, serta portal pengecekan kehadiran untuk orang tua murid.

---

## ✨ Fitur-Fitur Utama

1. **Dashboard Statistik Real-Time**:
   - Total Siswa, Total Guru & Tenaga Kependidikan, Total Kelas.
   - Grafik interaktif tren kehadiran 7 hari terakhir (Chart.js).
   - Indikator kehadiran hari ini: Hadir Tepat Waktu, Terlambat, Sakit, Izin, Alpa.
   - Status persentase kehadiran per kelas (Kelas 1 s/d 6).

2. **Presensi Mandiri Guru & Pegawai**:
   - Deteksi jam otomatis sesuai jam masuk (**07:00 WIB**) dan batas terlambat (**07:15 WIB**).
   - Pengambilan foto selfie kehadiran melalui webcam/kamera smartphone.
   - Geolocation GPS terintegrasi untuk validasi titik lokasi sekolah.
   - Fitur Absen Pulang dan Formulir Pengajuan Izin / Sakit.
   - Riwayat kehadiran pribadi guru.

3. **Input Presensi Harian Siswa Per Kelas**:
   - Pilihan kelas dan tanggal presensi.
   - Tombol cepat **"Set Hadir Semua"** untuk pengisian presensi kilat 1-klik.
   - Pilihan status Hadir, Sakit, Izin, Alpa dengan input catatan/keterangan.

4. **Pemindai Kartu QR Siswa (Gate / Kiosk Mode)**:
   - Pemindaian QR Code kartu pelajar menggunakan kamera laptop / HP (html5-qrcode).
   - Dukungan alat barcode scanner gun USB / Bluetooth (plug-and-play).
   - Suara notifikasi (*beep sound*) otomatis dan feedback visual saat presensi berhasil.
   - Pencegahan duplikasi presensi pada hari yang sama.
   - Log kehadiran langsung (*live feed*) tanpa perlu refresh halaman.

5. **Cetak Kartu Pelajar & Presensi QR**:
   - Format standar kartu pelajar siap cetak di kertas A4 / PVC.
   - Dilengkapi identitas sekolah, foto siswa, NISN, kelas, dan QR Code unik yang digenerate otomatis.
   - Mendukung cetak individual maupun cetak massal per kelas.

6. **Laporan & Rekapitulasi Presensi Siap Cetak**:
   - Rekap bulanan siswa & guru format matriks kalender hari (1 - 31).
   - Format cetak resmi lengkap dengan **Kop Surat SDN Kampung Bayur**, Dinas Pendidikan Kota Tangerang, dan kolom tanda tangan Kepala Sekolah serta Wali Kelas.

7. **Portal Cek Kehadiran Murid (Untuk Wali Murid / Orang Tua)**:
   - Akses publik tanpa login cukup dengan memasukkan NISN atau NIS siswa.
   - Menampilkan profil siswa, persentase kehadiran bulan berjalan, dan riwayat presensi 30 hari terakhir.

---

## 🔑 Akun Default untuk Pengujian

Semua akun telah siap di database:

| Peran (Role) | Nama | Email Login / NIP | Kata Sandi | Keterangan |
| :--- | :--- | :--- | :--- | :--- |
| **Admin TU** | Administrator TU | `admin@sdnkampungbayur.sch.id` | `admin123` | Akses penuh seluruh sistem & master data |
| **Kepala Sekolah** | Hj. Siti Rohmah, M.Pd. | `kepsek@sdnkampungbayur.sch.id` | `kepsek123` | Monitoring, rekapitulasi, & laporan |
| **Guru Kelas 1A** | Ahmad Fauzi, S.Pd. | `guru1@sdnkampungbayur.sch.id` | `password123` | Wali Kelas 1A & presensi |
| **Guru Kelas 2A** | Nurul Hidayah, S.Pd.SD. | `guru2@sdnkampungbayur.sch.id` | `password123` | Wali Kelas 2A |
| **Guru Kelas 3A** | Bambang Supriyadi, S.Pd. | `guru3@sdnkampungbayur.sch.id` | `password123` | Wali Kelas 3A |
| **Guru Kelas 4A** | Dewi Lestari, S.Pd. | `guru4@sdnkampungbayur.sch.id` | `password123` | Wali Kelas 4A |
| **Guru Kelas 5A** | Rahmat Hidayat, S.Pd.I. | `guru5@sdnkampungbayur.sch.id` | `password123` | Wali Kelas 5A |
| **Guru Kelas 6A** | Sri Wahyuni, M.Pd. | `guru6@sdnkampungbayur.sch.id` | `password123` | Wali Kelas 6A |

*Catatan: Pada halaman login juga tersedia tombol "Pilih Akun Demo Cepat" untuk auto-fill 1-klik.*

---

## 🚀 Cara Menjalankan Aplikasi

### Opsi 1: Menjalankan Langsung (SQLite Default - Siap Pakai Instan)
Database SQLite (`database/database.sqlite`) sudah terisi data lengkap (*pre-seeded*):
```bash
php artisan serve
```
Buka browser di: **[http://localhost:8000](http://localhost:8000)**

---

### Opsi 2: Menggunakan MySQL (XAMPP / phpMyAdmin)
1. Pastikan modul **Apache** dan **MySQL** di XAMPP Control Panel telah aktif (**Running**).
2. Buka **phpMyAdmin** (`http://localhost/phpmyadmin`) dan buat database baru dengan nama:
   ```sql
   CREATE DATABASE sdn_kampung_bayur_absensi;
   ```
3. Import file database yang sudah disediakan:
   - Pilih database `sdn_kampung_bayur_absensi` -> Klik tab **Import** -> Pilih file:
     `database/sdn_kampung_bayur_absensi.sql` -> Klik **Go / Kirim**.
4. Buka file `.env` di proyek ini, sesuaikan pengaturan MySQL:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=sdn_kampung_bayur_absensi
   DB_USERNAME=root
   DB_PASSWORD=
   ```
5. Jika ingin menjalankan migrasi & seeder ulang secara otomatis via Laravel:
   ```bash
   php artisan migrate:fresh --seed
   ```
6. Jalankan server:
   ```bash
   php artisan serve
   ```

---

## 📁 Struktur Database & Relasi

- `users`: Data admin, guru, kepala sekolah (NIP, nama, jabatan, email, role, status aktif).
- `school_classes`: Data rombel kelas 1 s/d 6 dan relasi ke `wali_kelas_id`.
- `students`: Data siswa (NISN, NIS, nama, kelas, jenis kelamin, alamat, kontak ortu, `qr_code_token`).
- `school_settings`: Profil SDN Kampung Bayur, jam masuk, batas terlambat, jam pulang, koordinat GPS.
- `teacher_attendances`: Log presensi guru (jam masuk, jam pulang, foto selfie, koordinat, status hadir/terlambat/izin/sakit/alpa).
- `student_attendances`: Log presensi siswa per tanggal (status hadir/sakit/izin/alpa, metode guru/qr_scan, keterangan).
- `academic_years`: Tahun ajaran dan semester aktif.

File dump SQL siap pakai: **`database/sdn_kampung_bayur_absensi.sql`**
