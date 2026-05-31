# Panduan Admin Cahaya Sunnah

## Akses aplikasi

- Buka `http://localhost:8011` saat di komputer server pengembangan.
- Saat di sekolah, buka `http://<IP-KOMPUTER-SERVER>:8000` dari perangkat yang tersambung LAN/WiFi yang sama.
- Login admin awal:
  - Email: `admin@cahayasunnah.local`
  - Password: `password`
- Setelah deploy sekolah, segera ubah password admin dari menu Profil.

## Menu utama

- Dashboard: ringkasan siswa, guru, absensi hari ini, pelanggaran, dan grafik ringan.
- Notifikasi: lihat pemberitahuan Alpha, pelanggaran berat, dan batas poin.
- Data Siswa: tambah, ubah, hapus, dan impor data siswa.
- Data Guru: tambah, ubah, dan hapus data guru.
- Kelas: kelola tingkat, ruang/kelompok kelas, wali kelas, status, dan urutan tampil.
- Absensi Siswa: input dan koreksi absensi siswa.
- Absensi Guru: input dan koreksi absensi guru.
- Pelanggaran: input pelanggaran siswa.
- Jenis Pelanggaran: kelola jenis dan poin pelanggaran.
- Laporan: unduh PDF dan Excel absensi, pelanggaran, poin karakter, serta surat panggilan orang tua.
- Tema gelap: tombol di header untuk mengganti tampilan terang/gelap per browser.
- Backup: buat dan unduh backup database.
- User: kelola akun dan role staf/wali murid.
- Pengaturan: isi identitas sekolah untuk kop laporan.
- Kalender Akademik: kelola hari libur agar absensi tidak salah menghitung Alpha.
- Laporan Anak: menu khusus Wali Murid untuk melihat laporan anak yang terhubung.

Menu dari brief client yang sudah aktif setelah M10:

- Kirim WhatsApp: preview pesan absensi/pelanggaran, buka WhatsApp manual, broadcast absensi per kelas, dan lihat riwayat pesan.
- QR Absensi: scan QR siswa dari halaman Absensi Siswa untuk mencatat jam datang/pulang dan terlambat otomatis.
- Poin Karakter: input poin kebaikan siswa, kelola jenis poin, dan pantau total semester.
- Notifikasi: pemberitahuan in-app untuk Alpha, pelanggaran berat, batas poin, dan rekap bulanan.
- Grafik ringan: tren absensi 7 hari, kategori pelanggaran semester, dan kategori poin karakter semester.
- Export Excel: unduhan Excel dari halaman Laporan.

Fitur yang masih roadmap setelah pilot LAN stabil:

- Email otomatis.
- WhatsApp provider resmi/API otomatis.
- Status pengiriman provider dan callback gagal/kirim.
- Grafik analitik lanjutan jika stakeholder minta.

Login demo Wali Murid setelah seeder dijalankan:

- Email: `wali@cahayasunnah.local`
- Password: `password`

## Alur harian TU/Admin

1. Login.
2. Cek Dashboard dan grafik ringan.
3. Buka Notifikasi untuk melihat siswa Alpha, pelanggaran berat, atau batas poin baru.
4. Pastikan guru sudah input absensi.
5. Buka Laporan jika perlu cetak PDF atau Excel.
6. Buka Backup dan unduh backup database di akhir hari.
7. Logout.

## Kelola master data

1. Buka Data Siswa, Data Guru, Kelas, User, atau Jenis Pelanggaran.
2. Klik baris/kartu data untuk masuk ke halaman detail.
3. Ubah field yang diperlukan lalu klik Simpan.
4. Untuk menghapus, klik Remove dan konfirmasi.
5. Klik Kembali untuk kembali ke daftar.

## Kelola akun Wali Murid

1. Login sebagai Admin.
2. Buka User.
3. Klik Tambah User atau buka detail user lama.
4. Pilih role `wali-murid`.
5. Pilih satu atau lebih siswa di bagian Anak terhubung.
6. Klik Simpan.
7. Akun wali murid hanya bisa melihat siswa yang dipilih di menu Laporan Anak.

## Input data siswa

1. Buka Data Siswa.
2. Klik tambah siswa untuk input manual, atau buka impor siswa.
3. Jika impor, gunakan template dari aplikasi.
4. Periksa pesan error baris jika file tidak valid.
5. Pastikan siswa masuk kelas yang benar. Label kelas tampil dari gabungan tingkat dan ruang, misalnya `Kelas 1A` atau `Kelas 7 Abu Bakar`.

## Kelola Kalender Akademik

1. Login sebagai Admin.
2. Buka Kalender Akademik.
3. Klik Tambah Libur.
4. Isi tanggal, nama libur, deskripsi opsional, dan status Aktif.
5. Tanggal libur aktif tidak menghitung siswa belum scan sebagai Alpha.
6. QR scanner akan menolak absensi pada tanggal libur aktif.
7. Ubah status ke Nonaktif jika tanggal tersebut kembali menjadi hari efektif.

## Input absensi

1. Buka Absensi Siswa atau Absensi Guru.
2. Untuk Absensi Siswa, pilih tanggal, kelas jika perlu, status, dan filter scan.
3. Default filter Scan adalah Sudah scan, sehingga daftar awal menampilkan siswa yang sudah discan/tercatat.
4. Ubah filter Scan ke Belum scan untuk melihat siswa aktif yang belum punya absensi pada tanggal tersebut, atau Semua untuk melihat roster lengkap.
5. Sebelum batas terlambat lewat, siswa belum scan tampil sebagai Belum scan; setelah batas lewat pada hari efektif, tampil sebagai Alpha.
6. Jika tanggal adalah hari libur aktif di Kalender Akademik, siswa belum scan tidak dihitung Alpha dan QR scanner ditolak.
7. Guru scan QR siswa dari HP/browser melalui QR Scanner.
8. Baris siswa muncul otomatis berisi jam datang/pulang, status, dan catatan terlambat jika melewati batas.
9. Klik Kunci / Finalisasi Absensi setelah scan selesai.
10. Jika sudah terkunci dan perlu revisi, gunakan koreksi sesuai hak akses.

Notifikasi in-app akan dibuat untuk status Alpha; pengiriman WhatsApp/email otomatis masih roadmap.

## Generate QR siswa

1. Login sebagai Admin.
2. Buka Data Siswa.
3. Klik siswa yang ingin dibuatkan QR.
4. Klik Generate / Cetak QR Siswa.
5. Cetak QR dan berikan ke siswa.

Catatan: halaman QR siswa membuat token baru setiap dibuka, sehingga QR lama untuk siswa tersebut tidak berlaku lagi.

## Scan QR absensi siswa

1. Login sebagai Admin, Guru Kelas, atau BK/Walas dari HP/browser yang dipakai scan.
2. Buka Absensi Siswa lalu klik QR Scanner.
3. Pilih kelas, tanggal, dan tipe scan: Datang atau Pulang.
4. Pilih tanggal dan tipe scan: Datang atau Pulang.
5. Klik Minta Izin & Mulai Kamera, lalu pilih Allow/Izinkan jika browser meminta izin.
6. Arahkan kamera ke QR siswa.
7. Jika scan berhasil, sistem otomatis membaca siswa dan kelas dari QR lalu memasukkan data ke Absensi Siswa.
8. Jika kamera tidak tersedia, tempel token QR siswa di input manual lalu klik Catat Scan.

Catatan kamera: browser HP biasanya hanya mengizinkan kamera dari HTTPS, localhost, atau browser yang memperbolehkan kamera untuk alamat LAN. Jika tidak ada prompt izin kamera, akses aplikasi perlu dibuat HTTPS/tunnel atau gunakan input manual.

## Input dan validasi pelanggaran

1. Guru/BK membuka Pelanggaran.
2. Input siswa, jenis pelanggaran, tanggal, catatan kejadian, dan bukti foto/PDF jika ada.
3. Sistem menyalin kategori dan poin dari Jenis Pelanggaran.
4. Pelanggaran baru masuk status menunggu validasi.
5. Admin/BK membuka halaman pending.
6. Validasi jika benar, atau tolak dengan alasan.
7. Hanya pelanggaran tervalidasi yang menambah poin.

Batas poin dari brief client:

- 25 poin: peringatan 1.
- 50 poin: panggilan orang tua.
- 75 poin: pembinaan khusus.
- 100 poin: tindakan lanjutan sekolah.

Catatan M7: Kirim WhatsApp memakai handoff manual `wa.me`. Sistem mencatat pesan yang disiapkan, tetapi status terkirim tetap perlu dipastikan staf dari WhatsApp.

## Kirim WhatsApp

1. Login sebagai Admin, Guru Kelas, atau BK/Walas.
2. Buka Kirim WhatsApp.
3. Untuk satu siswa, buka preview dari data absensi/pelanggaran yang tersedia lalu cek isi pesan.
4. Klik Catat & Buka WhatsApp untuk menyimpan riwayat dan membuka WhatsApp Web/aplikasi.
5. Untuk broadcast absensi kelas, buka Broadcast Kelas, pilih kelas dan tanggal, cek daftar pesan, centang konfirmasi, lalu klik Catat Pesan Broadcast.
6. Riwayat pesan menunjukkan status `prepared`, artinya link WhatsApp sudah dibuat. Status ini bukan bukti pesan sudah diterima wali murid.

## Poin Karakter

1. Login sebagai Admin, Guru Kelas, BK/Walas, atau Kepala Sekolah.
2. Buka Poin Karakter untuk melihat riwayat poin kebaikan dan total semester per siswa.
3. Admin membuka Jenis Poin Karakter untuk tambah, ubah, atau hapus jenis poin kebaikan.
4. Guru Kelas, BK/Walas, atau Admin klik Input Poin.
5. Pilih siswa, jenis poin, tanggal, dan catatan jika perlu.
6. Klik Simpan. Sistem menyalin kategori dan poin dari Jenis Poin Karakter agar riwayat lama tidak berubah saat jenis poin diedit.
7. Poin karakter terpisah dari poin pelanggaran dan tidak mengurangi batas pelanggaran 25/50/75/100.

## Notifikasi

1. Login sebagai Admin, BK/Walas, Kepala Sekolah, atau Wali Murid.
2. Buka Notifikasi dari sidebar/header.
3. Periksa pemberitahuan Alpha, pelanggaran berat, batas poin, atau rekap bulanan.
4. Klik Tandai dibaca pada satu notifikasi, atau Tandai semua dibaca.
5. Wali Murid hanya melihat notifikasi yang ditujukan ke akunnya atau anak yang terhubung.

## Tema gelap

1. Klik tombol Tema di header atau drawer mobile.
2. Pilihan tersimpan di browser tersebut.
3. Tema gelap hanya mengubah tampilan aplikasi, bukan PDF atau data.

## Cetak laporan

1. Buka Laporan.
2. Pilih periode/filter yang dibutuhkan.
3. Klik PDF untuk:
   - Absensi Siswa
   - Absensi Guru
   - Pelanggaran
   - Surat Panggilan Orang Tua
4. Klik Excel untuk:
   - Absensi Siswa
   - Absensi Guru
   - Pelanggaran
   - Poin Karakter
5. Simpan atau cetak file hasil unduhan.

## Backup database

1. Login sebagai Admin.
2. Buka Backup.
3. Klik Buat dan Download Backup.
4. Simpan file `.sql` ke flashdisk/cloud sekolah.
5. Pastikan ukuran file lebih dari 0 KB.

## Jika aplikasi tidak bisa dibuka

1. Pastikan komputer server menyala.
2. Pastikan Docker Desktop berjalan.
3. Jalankan `docker compose ps` di folder aplikasi.
4. Pastikan perangkat staf tersambung WiFi/LAN yang sama.
5. Jika akses dari perangkat lain gagal, cek IP komputer server dan firewall port 8000.
