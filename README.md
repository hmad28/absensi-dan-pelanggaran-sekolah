# Absensi dan Pelanggaran Sekolah

Aplikasi administrasi sekolah untuk mengelola absensi siswa berbasis QR, pelanggaran, poin karakter, laporan murid, notifikasi, dan kebutuhan operasional wali kelas/admin sekolah.

## Fitur utama

- **Dashboard sekolah** untuk ringkasan siswa, absensi, pelanggaran, dan aktivitas penting.
- **Master Data**: data siswa, data guru, kelas, user, dan role.
- **QR Absensi Siswa**:
  - QR per siswa dibuat dari Data Siswa,
  - guru membuka scanner dari Absensi Siswa,
  - scan QR langsung membuat/memperbarui data absensi,
  - duplicate scan memberi pilihan update waktu terbaru,
  - QR siswa stabil setelah dibuat dan hanya berubah jika user sengaja buat ulang.
- **Status absensi**: Hadir, Terlambat, Alpha, filter sudah scan/belum scan/semua; siswa belum scan baru dianggap Alpha setelah batas terlambat lewat pada hari efektif.
- **Pelanggaran siswa**: input, validasi, dan poin otomatis untuk scan terlambat.
- **Poin karakter** untuk mencatat perilaku positif siswa.
- **Laporan murid**:
  - admin sekolah bisa melihat semua laporan murid,
  - wali kelas hanya bisa melihat murid di kelas sendiri,
  - wali murid hanya melihat anak yang terhubung,
  - detail siswa menampilkan absensi, pelanggaran, poin karakter, dan ringkasan poin.
- **Laporan cetak/export** untuk absensi, pelanggaran, karakter, dan surat panggilan orang tua.
- **Notifikasi dan WhatsApp** untuk kebutuhan komunikasi sekolah.
- **Kalender Akademik** untuk menandai hari libur agar tidak dihitung Alpha dan QR scanner ditolak pada tanggal libur.
- **Backup** data aplikasi.

## Tech stack

- **Backend**: Laravel 13, PHP 8.3+
- **Frontend**: Vue 3, Inertia.js, TypeScript, Tailwind CSS
- **Database**: MySQL/MariaDB atau SQLite untuk testing
- **Auth/Role**: Laravel Breeze + Spatie Permission
- **Export**: DomPDF, Laravel Excel
- **QR**: qrcode, jsQR
- **Runtime lokal**: Docker Compose

## Role akses

| Role | Akses utama |
| --- | --- |
| `admin-sekolah` | Semua fitur dan semua laporan murid |
| `guru-kelas` | Absensi siswa, scanner QR, input pelanggaran/karakter, laporan murid kelas sendiri |
| `bk-walas` | Koreksi absensi, validasi pelanggaran, laporan, notifikasi |
| `kepala-sekolah` | Monitoring dan laporan sekolah |
| `wali-murid` | Dashboard wali murid dan laporan anak terhubung |

## Instalasi lokal

### 1. Clone repository

```bash
git clone https://github.com/hmad28/absensi-dan-pelanggaran-sekolah.git
cd absensi-dan-pelanggaran-sekolah
```

### 2. Salin environment

```bash
cp .env.example .env
```

Sesuaikan koneksi database dan konfigurasi aplikasi di `.env`.

### 3. Install dependency

```bash
composer install
npm install
```

### 4. Generate key dan migrasi database

```bash
php artisan key:generate
php artisan migrate --seed
```

### 5. Build frontend

```bash
npm run build
```

### 6. Jalankan aplikasi

```bash
php artisan serve
npm run dev
```

Atau gunakan Docker Compose jika environment proyek sudah disiapkan:

```bash
docker compose up -d
```

## Perintah penting

```bash
# Jalankan test Laravel
php artisan test

# Build frontend production
npm run build

# Format/check style Laravel jika diperlukan
./vendor/bin/pint

# Jalankan migrasi baru
php artisan migrate

# Seed role dan permission
php artisan db:seed --class=RolePermissionSeeder
```

## Alur QR absensi

1. Admin/guru membuka **Master Data > Data Siswa**.
2. Pilih siswa.
3. Klik **Generate QR** jika siswa belum punya QR, atau **Lihat QR** jika sudah pernah dibuat.
4. Cetak QR ke kartu siswa.
5. Guru membuka **Absensi Siswa > QR Scanner** dari HP/browser.
6. Guru scan QR siswa.
7. Data absensi masuk otomatis ke `/attendance/students`.
8. Jika siswa scan terlambat, status menjadi terlambat dan poin pelanggaran otomatis dibuat.
9. Siswa belum scan tampil sebagai **Belum scan** sebelum batas terlambat lewat, lalu tampil sebagai **Alpha** setelah batas lewat pada hari efektif.
10. Jika tanggal masuk Kalender Akademik sebagai hari libur aktif, siswa tidak dihitung Alpha dan scan QR ditolak.

Catatan: QR siswa tidak dibuat ulang saat halaman QR dibuka. QR hanya berubah jika user klik **Buat ulang QR** dan mengonfirmasi.

## Laporan murid

- Admin sekolah dapat membuka **Laporan Murid** dan memilih semua siswa.
- Guru kelas hanya melihat siswa dari kelas yang diampu.
- Wali murid membuka **Laporan Anak** dan hanya melihat anak yang terhubung.
- Detail laporan menampilkan:
  - total absensi,
  - hadir,
  - terlambat,
  - alpha/tidak masuk,
  - pelanggaran tervalidasi,
  - poin karakter,
  - total poin pelanggaran dan karakter.

## Struktur penting

```text
app/Http/Controllers      Controller Laravel
app/Models                Model Eloquent
app/Services              Logic domain/service
resources/js/Pages        Halaman Inertia Vue
resources/js/Components   Komponen Vue reusable
database/migrations       Skema database
database/seeders          Seeder role, permission, master data
tests/Feature             Test fitur end-to-end Laravel
```

## Testing yang terakhir diverifikasi

- `php artisan test --filter=QrStudentAttendanceTest`
- `php artisan test --filter=StudentReportAccessTest`
- `php artisan test --filter=Guardian`
- `php artisan test --filter=StudentCrudTest`
- `npm run build`

## Catatan keamanan

- `.env`, `vendor`, `node_modules`, build output, dan database lokal tidak masuk git.
- Token QR siswa disimpan terenkripsi dan hash token dipakai untuk validasi scan.
- Akses laporan murid dibatasi sesuai role dan scope kelas/wali murid.

## Lisensi

Internal project untuk kebutuhan administrasi sekolah Cahaya Sunnah.
