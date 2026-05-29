# Product Requirements Document (PRD)
# SiswaPintar — Aplikasi Manajemen Siswa, Absensi & Pelanggaran
# Versi MVP / Pilot Project

**Versi:** 1.0.0-MVP
**Tanggal:** 25 Mei 2026
**Status:** Draft
**Deployment:** Lokal / Offline (1 PC sekolah)
**Estimasi Pengerjaan:** 3–5 minggu

---

## 1. Ringkasan Produk

SiswaPintar MVP adalah aplikasi manajemen sekolah yang berjalan secara **lokal/offline di satu komputer sekolah**. Tahap ini difokuskan pada fitur inti yang langsung bisa dipakai dan diuji coba, sebelum dikembangkan lebih lanjut.

### 1.1 Tujuan MVP

- Mendigitalisasi absensi dan pencatatan pelanggaran yang sebelumnya manual
- Menghasilkan laporan rekap yang bisa langsung dicetak
- Menjadi fondasi yang solid untuk pengembangan fitur lanjutan

### 1.2 Fitur MVP (In Scope)

```
+----+------------------------------------------+----------+
| No | Fitur                                    | Status   |
+----+------------------------------------------+----------+
| 1  | Login pengguna & hak akses               | MVP v1   |
| 2  | Data master siswa & guru                 | MVP v1   |
| 3  | Absensi siswa & guru                     | MVP v1   |
| 4  | Pencatatan pelanggaran & akumulasi poin  | MVP v1   |
| 5  | Cetak laporan rekap (PDF)                | MVP v1   |
+----+------------------------------------------+----------+
```

### 1.3 Fitur Lanjutan (Out of Scope MVP, masuk v2)

```
+----+------------------------------------------+----------+
| No | Fitur                                    | Status   |
+----+------------------------------------------+----------+
| 1  | Kirim notifikasi WhatsApp (wa.me / API)  | v2       |
| 2  | Scan QR Code absensi                     | v2       |
| 3  | Poin karakter / poin kebaikan            | v2       |
| 4  | Broadcast pesan ke wali murid            | v2       |
| 5  | Dashboard grafik statistik lanjutan      | v2       |
| 6  | Akun wali murid (portal orang tua)       | v2       |
| 7  | Multi-sekolah / SaaS                     | v3+      |
+----+------------------------------------------+----------+
```

---

## 2. Tech Stack

```
+-------------------+-------------------------+-------------------------------------+
| Layer             | Teknologi               | Alasan                              |
+-------------------+-------------------------+-------------------------------------+
| Backend Framework | Laravel 13 (v13.7.0)    | Latest stable, rilis Maret 2026     |
| Runtime           | PHP 8.3                 | Minimum requirement Laravel 13      |
| Starter Kit       | Laravel Breeze (Vue)    | Bundled Vue 3 + Inertia + Tailwind  |
| Frontend          | Inertia.js v3 + Vue 3   | SPA feel tanpa API terpisah         |
| Language          | TypeScript              | Bundled di Vue starter kit L13      |
| CSS               | Tailwind CSS v4         | Latest, native CSS architecture     |
| UI Component      | shadcn-vue              | Bundled di Vue starter kit L13      |
| Asset Bundler     | Vite (latest)           | Lightning-fast HMR                  |
| Database          | MySQL 8                 | Reliable, mudah di-backup lokal     |
| Role & Permission | Spatie Permission       | Multi-role access control           |
| Excel Import      | maatwebsite/excel           | Import data siswa dari Excel            |
| PDF Export        | DomPDF                      | Generate laporan PDF, gratis            |
| Web Server        | Nginx (Docker)          | Container, konsisten dev & produksi |
| Containerization  | Docker Compose          | Portable, mudah migrasi ke VPS      |
+-------------------+-------------------------+-------------------------------------+
```

> **Catatan deployment:** Semua environment (dev & PC sekolah) menggunakan Docker Compose. Guru/staff lain di jaringan yang sama (LAN/WiFi sekolah) bisa akses lewat browser menggunakan IP lokal PC tersebut.

---

## 3. Manajemen Pengguna & Hak Akses

### 3.1 Role yang Tersedia di MVP

```
+------------------+-------------------------------------------+
| Role             | Kebutuhan Utama                           |
+------------------+-------------------------------------------+
| Admin Sekolah    | Kelola semua data, user, konfigurasi      |
| Guru Kelas       | Input absensi & pelanggaran harian        |
| Guru BK/Walas    | Validasi pelanggaran, lihat semua data    |
| Kepala Sekolah   | Monitoring laporan, read-only             |
+------------------+-------------------------------------------+
```

### 3.2 Permission Matrix MVP

```
+-------------------------+-------+-------+--------+--------+
| Fitur                   | Admin | Guru  | BK/Wal | Kepsek |
+-------------------------+-------+-------+--------+--------+
| Kelola data siswa       |  YES  |  NO   |   NO   |   NO   |
| Kelola data guru        |  YES  |  NO   |   NO   |   NO   |
| Kelola user             |  YES  |  NO   |   NO   |   NO   |
| Input absensi siswa     |  YES  |  YES  |   YES  |   NO   |
| Input absensi guru      |  YES  |  YES  |   NO   |   NO   |
| Input pelanggaran       |  YES  |  YES  |   YES  |   NO   |
| Validasi pelanggaran    |  YES  |  NO   |   YES  |   NO   |
| Lihat semua laporan     |  YES  |  NO   |   YES  |   YES  |
| Cetak laporan PDF       |  YES  |  YES  |   YES  |   YES  |
| Konfigurasi master data |  YES  |  NO   |   NO   |   NO   |
+-------------------------+-------+-------+--------+--------+
```

### 3.3 Fitur Auth

- Login email + password
- Reset password oleh Admin
- Riwayat aktivitas sederhana (siapa input apa, kapan)
- Logout manual

---

## 4. Data Master Siswa

### 4.1 Field Data Siswa

```
+--------------------+---------------+----------------------------+
| Field              | Tipe          | Keterangan                 |
+--------------------+---------------+----------------------------+
| id                 | UUID          | Primary key                |
| nis                | VARCHAR(20)   | Nomor Induk Siswa          |
| nisn               | VARCHAR(20)   | Nomor NISN (opsional)      |
| nama_lengkap       | VARCHAR(100)  |                            |
| kelas_id           | FK            | Relasi ke tabel kelas      |
| foto               | VARCHAR       | Path foto (opsional)       |
| nama_wali          | VARCHAR(100)  | Nama wali murid            |
| no_hp_wali         | VARCHAR(20)   | Nomor HP wali murid        |
| alamat             | TEXT          |                            |
| jenis_kelamin      | ENUM          | L / P                      |
| status             | ENUM          | aktif / nonaktif           |
+--------------------+---------------+----------------------------+
```

### 4.2 Fitur Data Master Siswa

- CRUD lengkap data siswa
- Filter by kelas dan status
- Import data dari Excel menggunakan `maatwebsite/excel`
- **Tombol "Download Template Excel"** wajib tersedia di halaman import — staf TU mengisi data sesuai kolom yang sudah ditentukan, menghindari error parser akibat format kolom tidak sesuai
- Upload foto siswa (opsional)

---

## 5. Data Master Guru

### 5.1 Field Data Guru

```
+--------------------+---------------+----------------------------+
| Field              | Tipe          | Keterangan                 |
+--------------------+---------------+----------------------------+
| id                 | UUID          |                            |
| nip                | VARCHAR(30)   | NIP (opsional honorer)     |
| nama_lengkap       | VARCHAR(100)  |                            |
| jabatan            | VARCHAR(100)  | Wali kelas, guru mapel, BK |
| no_hp              | VARCHAR(20)   |                            |
| status             | ENUM          | aktif / nonaktif           |
+--------------------+---------------+----------------------------+
```

---

## 6. Modul Absensi Siswa

### 6.1 Jenis Status Absensi

```
+----------+-------+------------------------------------------+
| Status   | Kode  | Keterangan                               |
+----------+-------+------------------------------------------+
| Hadir    | H     | Masuk tepat waktu                        |
| Terlambat| T     | Masuk melebihi jam yang ditentukan       |
| Izin     | I     | Ada keterangan dari wali                 |
| Sakit    | S     | Ada surat keterangan sakit               |
| Alpha    | A     | Tidak hadir tanpa keterangan             |
+----------+-------+------------------------------------------+
```

### 6.2 Fitur Absensi Siswa

- Input absensi harian per kelas (satu halaman, semua siswa sekaligus)
- Catat catatan singkat untuk yang terlambat
- Lihat riwayat absensi per siswa
- Rekap kehadiran bulanan otomatis per kelas
- Absensi yang sudah di-submit tidak bisa diubah kecuali Admin/BK

## 7. Modul Absensi Guru

- Input absensi guru harian (Hadir / Izin / Sakit / Alpha)
- Rekap kehadiran guru per bulan
- Dikelola oleh Admin atau Guru yang ditunjuk

---

## 8. Modul Pelanggaran

### 8.1 Kategori & Contoh Pelanggaran

```
+-----------+---------------------------------------------+-------+
| Kategori  | Contoh Pelanggaran                          | Poin  |
+-----------+---------------------------------------------+-------+
| Ringan    | Tidak memakai atribut sekolah               | 5     |
| Ringan    | Terlambat masuk kelas                       | 10    |
| Ringan    | Tidak mengerjakan tugas/PR                  | 10    |
| Ringan    | Berkata kasar                               | 15    |
| Sedang    | Membolos pelajaran                          | 25    |
| Sedang    | Merusak fasilitas sekolah                   | 35    |
| Berat     | Berkelahi                                   | 50    |
| Berat     | Membawa senjata tajam                       | 75    |
+-----------+---------------------------------------------+-------+
```

Daftar jenis pelanggaran dan poin dapat dikonfigurasi oleh Admin.

### 8.2 Fitur Pelanggaran

- Input pelanggaran per siswa (pilih jenis → poin otomatis terisi)
- Validasi oleh BK/Walas sebelum poin diakumulasi
- Catatan kejadian (teks)
- Upload foto bukti (opsional)
- Riwayat pelanggaran per siswa

### 8.3 Akumulasi Poin & Threshold

```
+-------------+----------------------------------+
| Total Poin  | Keterangan                       |
+-------------+----------------------------------+
| 25          | Peringatan Pertama               |
| 50          | Pemanggilan Orang Tua            |
| 75          | Pembinaan Khusus oleh BK         |
| 100+        | Tindakan Lanjutan Sekolah        |
+-------------+----------------------------------+
```

- Poin diakumulasi per semester
- Total poin tampil di profil siswa dan dashboard
- Sistem memberi label/badge otomatis sesuai threshold

---

## 9. Cetak Laporan (PDF)

### 9.1 Jenis Laporan

```
+---------------------------+--------+---------+
| Jenis Laporan             | PDF    | Print   |
+---------------------------+--------+---------+
| Rekap absensi siswa bulanan| YES   | YES     |
| Rekap absensi guru bulanan | YES   | YES     |
| Rekap pelanggaran siswa   | YES    | YES     |
| Surat panggilan orang tua | YES    | YES     |
+---------------------------+--------+---------+
```

- Kop surat dapat diatur oleh Admin (nama sekolah, logo, alamat)
- Generate PDF menggunakan DomPDF
- Print langsung dari browser

---

## 10. Dashboard

Tampilan ringkas di halaman beranda:

```
+----------------------+-----------------------------------+
| Widget               | Data                              |
+----------------------+-----------------------------------+
| Kehadiran hari ini   | Jumlah hadir / alpha / izin       |
| Pelanggaran hari ini | Jumlah per kategori               |
| Siswa poin tertinggi | Top 5 akumulasi poin pelanggaran  |
| Absensi guru hari ini| Ringkasan kehadiran guru          |
+----------------------+-----------------------------------+
```

Tidak ada grafik kompleks di MVP — cukup angka dan tabel ringkas.

---

## 11. Struktur Menu MVP

```
Beranda
├── Dashboard
├── Data Siswa
│   ├── Daftar Siswa
│   └── Import dari Excel
├── Data Guru
├── Absensi
│   ├── Absensi Siswa Hari Ini
│   ├── Absensi Guru Hari Ini
│   └── Rekap Bulanan
├── Pelanggaran
│   ├── Input Pelanggaran
│   ├── Daftar Pelanggaran
│   └── Validasi (BK/Walas)
├── Laporan & Cetak
│   ├── Rekap Absensi Siswa
│   ├── Rekap Absensi Guru
│   ├── Rekap Pelanggaran
│   └── Surat Panggilan
└── Pengaturan
    ├── Data Sekolah & Kop Surat
    ├── Konfigurasi Kelas
    ├── Master Jenis Pelanggaran
    ├── Manajemen User
    └── Backup Database (download .sql/.zip)
```

---

## 12. Deployment

### 12.1 Strategi Deployment per Tahap

```
+-------------+--------------------+--------------------------------------------+
| Tahap       | Tools              | Akses                                      |
+-------------+--------------------+--------------------------------------------+
| Development | Docker Compose     | localhost — konsisten di laptop dev        |
| PC Sekolah  | Docker Compose     | LAN sekolah (IP lokal)                     |
| Online*     | + Cloudflare Tunnel| Akses dari luar sekolah via domain         |
+-------------+--------------------+--------------------------------------------+
```

*Cloudflare Tunnel bersifat opsional, aktifkan hanya jika sekolah butuh akses dari luar jaringan.

### 12.2 Stack Docker (Dev & PC Sekolah)

```
docker-compose.yml
├── app        → PHP 8.3-fpm + Laravel
├── nginx      → Web server
├── mysql      → MySQL 8
├── redis      → Cache / queue (standby untuk v2)
└── cloudflared→ Cloudflare Tunnel daemon (opsional)
```

**Prasyarat PC sekolah:** Windows 10/11 dengan WSL2 aktif + Docker Desktop — setup dilakukan sekali oleh developer saat serah terima.

### 12.3 Cloudflare Tunnel (Akses Online Gratis)

Solusi agar aplikasi lokal bisa diakses dari luar sekolah tanpa IP publik statis, tanpa port forwarding, tanpa biaya.

**Cara kerja:**

```
[HP/Laptop Guru di Rumah]
         |
         v
[absen.sekolah.sch.id] ← domain sekolah
         |
         v
[Cloudflare Edge — otomatis HTTPS]
         |
         v  ← terowongan terenkripsi (outbound)
[cloudflared daemon — PC Server Sekolah]
         |
         v
[Aplikasi Laravel — localhost:8000]
```

**Keuntungan:**

```
+-----------------------------+------------------------------------------+
| Fitur                       | Keterangan                               |
+-----------------------------+------------------------------------------+
| Tanpa IP publik statis      | Tidak perlu minta ke ISP                 |
| Tanpa port forwarding       | Tidak perlu setting router sekolah       |
| HTTPS otomatis              | SSL gratis dari Cloudflare               |
| Domain sekolah              | Bisa pakai absen.sekolah.sch.id          |
| Biaya                       | GRATIS (Cloudflare Tunnel free tier)     |
+-----------------------------+------------------------------------------+
```

**Implementasi:** Tambah service `cloudflared` ke `docker-compose.yml` atau install sebagai Windows service di PC sekolah. Arahkan tunnel ke `http://localhost:8000` via dashboard Cloudflare Zero Trust.

### 12.4 Keamanan Tambahan jika Pakai Cloudflare Tunnel

Karena aplikasi menjadi dapat diakses dari internet, wajib aktifkan pengamanan berikut:

```
+-------------------------------+--------------------------------------------------+
| Pengamanan                    | Implementasi                                     |
+-------------------------------+--------------------------------------------------+
| Rate limiting login           | Laravel Throttle middleware (sudah built-in)     |
| CAPTCHA halaman login         | Cloudflare Turnstile (gratis)                    |
| Cloudflare Access             | Batasi akses hanya email @sekolah.sch.id         |
|                               | atau hanya IP Indonesia                          |
| One-Time PIN (OTP) via email  | Cloudflare Access — sebelum halaman login muncul |
| Sleep mode PC server          | Edukasi staf TU agar PC server tidak dimatikan   |
|                               | sembarangan — jika PC mati, tunnel putus         |
+-------------------------------+--------------------------------------------------+
```

> **Catatan:** Error `523: Origin Is Unreachable` akan muncul di browser guru jika PC server sekolah mati atau koneksi internet sekolah putus. Pastikan ada SOP penanganan untuk kondisi ini.

### 12.5 Akses Jaringan & Firewall (LAN Only)

Jika tidak menggunakan Cloudflare Tunnel dan hanya akses LAN:

```
+---------------------------+------------------------------------------+
| Hal                       | Detail                                   |
+---------------------------+------------------------------------------+
| Port aplikasi             | 8000 (atau 80)                           |
| Akses dari LAN            | http://[IP-PC-SERVER]:8000               |
| Browser guru/staff        | Chrome / Edge, tidak perlu install apapun|
+---------------------------+------------------------------------------+
```

> **PENTING — Windows Firewall:** Wajib daftarkan port aplikasi di **Inbound Rules Windows Firewall** PC server. Kalau terlewat, HP dan laptop guru lain tidak bisa mengakses meskipun sudah terhubung ke WiFi sekolah yang sama.

---

## 13. Milestone Pengerjaan (3–5 Minggu)

```
+-----+------------------------------------------+----------+
| M   | Scope                                    | Estimasi |
+-----+------------------------------------------+----------+
| M1  | Setup project, auth, role, data master   | 1 minggu |
| M2  | Modul absensi siswa & guru               | 1 minggu |
| M3  | Modul pelanggaran + akumulasi poin       | 1 minggu |
| M4  | Laporan PDF + kop surat + dashboard      | 1 minggu |
| M5  | Testing, perbaikan, deploy ke PC sekolah | 1 minggu |
+-----+------------------------------------------+----------+
| TOTAL                                        | 5 minggu |
+-----+------------------------------------------+----------+
```

---

## 14. Non-Functional Requirements

```
+--------------------+------------------------------------------+
| Aspek              | Requirement                              |
+--------------------+------------------------------------------+
| Performa           | Load halaman < 2 detik di LAN / via Cloudflare Tunnel |
| Offline (LAN)      | Berjalan penuh di LAN tanpa internet (tanpa Cloudflare Tunnel) |
| Keamanan (LAN)     | CSRF aktif, HTTPS opsional di lokal                   |
| Keamanan (Online)  | HTTPS otomatis via Cloudflare, Rate limiting login, Turnstile CAPTCHA, Cloudflare Access |
| Backup             | Tombol "Backup Database" di Pengaturan — klik sekali, download otomatis file .sql/.zip ke komputer. Tidak perlu perintah terminal |
| Browser Support    | Chrome / Edge versi terbaru              |
| Resolusi           | Optimal di layar 1366x768 (PC sekolah)  |
+--------------------+------------------------------------------+
```

---

## 15. Rencana Pengembangan Lanjutan (v2)

Setelah MVP sukses diuji coba:

- Kirim notifikasi ke wali murid via WhatsApp (wa.me link / API)
- Scan QR Code untuk absensi
- Modul poin karakter / poin kebaikan
- Dashboard grafik & statistik lengkap
- Portal wali murid (lihat laporan anak)
- Migrasi ke server online (jika dibutuhkan)

---

*Dokumen ini bersifat living document dan akan diperbarui seiring perkembangan proyek.*
