# Checklist Deployment Cahaya Sunnah

## Identitas deployment

- Nama sekolah: ______________________________
- Tanggal deploy: _____________________________
- Penanggung jawab: ___________________________
- IP komputer server: _________________________
- URL akses LAN: `http://________________:8000`

## Prasyarat komputer server

- [ ] Windows 10/11 64-bit.
- [ ] RAM minimal 8 GB.
- [ ] SSD atau storage cukup.
- [ ] Virtualization BIOS aktif.
- [ ] WSL2 terpasang.
- [ ] Docker Desktop terpasang.
- [ ] Docker Desktop berjalan.

## Persiapan aplikasi

- [ ] Project disalin ke `C:\CahayaSunnah\app`.
- [ ] `.env` dibuat dari `.env.example`.
- [ ] `APP_ENV=production`.
- [ ] `APP_DEBUG=false`.
- [ ] `APP_URL=http://<IP-KOMPUTER-SERVER>:8000`.
- [ ] Password database diganti kuat.
- [ ] `DEFAULT_ADMIN_EMAIL` sesuai kebutuhan sekolah.

## Build dan inisialisasi

Jalankan dari folder aplikasi:

```powershell
docker compose up -d --build
docker compose exec app composer install --no-dev --optimize-autoloader
docker compose exec app npm ci
docker compose exec app npm run build
docker compose exec app php artisan key:generate --force
docker compose exec app php artisan migrate --seed --force
docker compose exec app php artisan storage:link
docker compose exec app php artisan config:cache
docker compose exec app php artisan route:cache
docker compose exec app php artisan view:cache
```

Checklist:

- [ ] Containers running (`docker compose ps`).
- [ ] Migration dan seeder selesai.
- [ ] Build frontend selesai.
- [ ] Storage link dibuat.
- [ ] Config/routes/views cached.

## Firewall dan akses LAN

PowerShell sebagai Administrator:

```powershell
New-NetFirewallRule -DisplayName "Cahaya Sunnah Web" -Direction Inbound -Protocol TCP -LocalPort 8000 -Action Allow
```

Checklist:

- [ ] Rule firewall port 8000 dibuat.
- [ ] Aplikasi terbuka dari komputer server.
- [ ] Aplikasi terbuka dari minimal satu perangkat lain di LAN/WiFi.

## Setup awal aplikasi

- [ ] Login admin awal berhasil.
- [ ] Password admin default sudah diganti.
- [ ] Identitas sekolah di Pengaturan sudah diisi.
- [ ] Akun guru/BK/kepsek dibuat.
- [ ] Data kelas dibuat.
- [ ] Data guru diimpor/diinput.
- [ ] Data siswa diimpor/diinput.

## Smoke test operasional

- [ ] Admin login/logout.
- [ ] Guru login/logout.
- [ ] BK login/logout.
- [ ] Kepsek login/logout.
- [ ] Student CRUD.
- [ ] Teacher CRUD.
- [ ] Import siswa valid.
- [ ] Import siswa invalid menampilkan error.
- [ ] Submit absensi siswa.
- [ ] Duplicate absensi siswa ditolak.
- [ ] Koreksi absensi siswa.
- [ ] Submit absensi guru.
- [ ] Input pelanggaran.
- [ ] Validasi pelanggaran.
- [ ] Tolak pelanggaran.
- [ ] Dashboard tampil.
- [ ] PDF absensi siswa berhasil.
- [ ] PDF absensi guru berhasil.
- [ ] PDF pelanggaran berhasil.
- [ ] PDF surat panggilan berhasil.
- [ ] Backup database berhasil diunduh.
- [ ] Restore backup diuji di dev/staging.

## Serah terima

- [ ] `docs/handover/admin-guide.md` diberikan ke Admin/TU.
- [ ] `docs/handover/backup-restore-sop.md` diberikan ke Admin/TU dan developer.
- [ ] Admin/TU dilatih backup.
- [ ] Admin/TU dilatih input data dan laporan.
- [ ] Nomor kontak support dicatat.

## Catatan masalah

Tuliskan issue deployment/UAT di sini:

```text

```
