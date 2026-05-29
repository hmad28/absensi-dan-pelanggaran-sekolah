# SOP Backup dan Restore Cahaya Sunnah

## Tujuan

Menjaga data sekolah tetap aman jika komputer server rusak, aplikasi error, atau database perlu dipindahkan.

## Jadwal backup

- Masa pilot: setiap hari sekolah setelah absensi selesai.
- Setelah stabil: minimal seminggu sekali.
- Sebelum update aplikasi: wajib backup.

## Cara backup oleh Admin

1. Login sebagai Admin.
2. Buka menu Backup.
3. Klik Buat dan Download Backup.
4. Simpan file `.sql` di folder backup sekolah.
5. Salin file ke flashdisk atau penyimpanan cloud sekolah.
6. Pastikan ukuran file lebih dari 0 KB.

## Format nama file

Aplikasi membuat nama seperti:

```text
backup-YYYYMMDD-HHMMSS.sql
```

Contoh:

```text
backup-20260526-141427.sql
```

## Aturan penyimpanan backup

- Simpan minimal 3 backup terakhir.
- Jangan hanya simpan di komputer server.
- Jangan kirim file backup ke pihak yang tidak berwenang.
- Backup berisi data pribadi siswa dan guru.

## Restore database di dev/staging

Restore harus dilakukan developer/admin teknis. Jangan restore langsung ke produksi tanpa backup baru.

Langkah aman:

1. Download backup terbaru dari aplikasi.
2. Simpan salinan file asli.
3. Jalankan environment dev/staging.
4. Restore ke database kosong.
5. Login dan cek data siswa, guru, absensi, pelanggaran, laporan.
6. Catat hasil restore.

## Contoh restore manual MySQL Docker

Jalankan dari folder proyek, sesuaikan nama file backup:

```powershell
docker compose exec -T mysql mysql -u cahaya_user -psecret cahaya_sunnah < storage/app/private/backups/backup-YYYYMMDD-HHMMSS.sql
```

Jika backup berada di Windows, jalankan dari PowerShell dengan path file:

```powershell
Get-Content C:\Backup\backup-YYYYMMDD-HHMMSS.sql | docker compose exec -T mysql mysql -u cahaya_user -psecret cahaya_sunnah
```

## Verifikasi restore

Checklist:

- [ ] Login admin berhasil.
- [ ] Data siswa muncul.
- [ ] Data guru muncul.
- [ ] Data kelas muncul.
- [ ] Absensi lama muncul.
- [ ] Pelanggaran lama muncul.
- [ ] Laporan PDF bisa dibuat.
- [ ] Backup baru bisa dibuat lagi.

## Larangan

- Jangan jalankan `docker compose down -v` di komputer sekolah tanpa backup valid.
- Jangan hapus folder Docker volume.
- Jangan restore saat jam operasional sekolah tanpa izin.
- Jangan bagikan file backup ke luar tim berwenang.
