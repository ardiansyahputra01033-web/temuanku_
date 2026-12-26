TEMUKU - PHP + MYSQL (LARAGON)
================================

ISI FITUR
- Login dan pendaftaran mahasiswa.
- Dashboard ringkasan total laporan, hilang, ditemukan, dan selesai.
- CRUD laporan barang dengan validasi kolom wajib.
- Pencarian berdasarkan nama barang, lokasi, dan pelapor.
- Filter tipe laporan dan status.
- Halaman detail laporan.
- Admin: verifikasi laporan (Belum/Terverifikasi/Ditolak), ubah status, kelola kategori.
- Rekap laporan berdasarkan rentang tanggal dan cetak melalui browser.
- Hak akses: mahasiswa hanya mengubah/menghapus laporannya sendiri; admin dapat mengelola semua laporan.
- Tetap menggunakan tiga tabel dari SQL yang diberikan: pelapor, kategori_barang, laporan_barang.

CARA MENJALANKAN
1. Ekstrak folder temuanku_php ke C:\laragon\www\
   Hasilnya: C:\laragon\www\temuanku_php\
2. Jalankan Laragon, aktifkan Apache dan MySQL.
3. Buka phpMyAdmin, buat database bernama temuanku (jika belum ada).
4. Import file SQL milikmu: temuanku (2).sql.
   Jangan import ulang jika database sudah berisi data yang ingin dipertahankan.
5. Buka config.php. Default Laragon:
   host localhost, user root, password kosong, database temuanku.
   Sesuaikan jika konfigurasi MySQL-mu berbeda.
6. Buka http://localhost/temuanku_php/

AKUN ADMIN
- SQL yang kamu kirim sudah memiliki akun dengan role admin.
- Masuk menggunakan email dan password akun admin yang sebelumnya kamu buat.
- Jika kamu mendaftar akun baru dan ingin menjadikannya admin:
  jalankan SQL berikut di phpMyAdmin (ganti email sesuai akunmu):
  UPDATE pelapor SET role='admin' WHERE email='emailkamu@example.com';
  Setelah itu logout dan login kembali.
- Registrasi dari halaman aplikasi selalu membuat role mahasiswa, bukan admin.

CATATAN DATABASE
- Aplikasi mengikuti kolom yang ada di dump SQL: kategori_barang.id,
  laporan_barang.id_laporan/id_kategori/id_pelapor/tipe/nama_barang/tanggal/
  lokasi/ciri/status/kontak/verifikasi, serta pelapor.
- Tidak menambah tabel baru.
- Password akun baru disimpan menggunakan password_hash().

UJI COBA
1. Daftar akun mahasiswa baru.
2. Login, tambah laporan Hilang dan Ditemukan.
3. Cari laporan dengan nama barang/lokasi/pelapor dan gunakan filter.
4. Edit atau hapus laporan milik akun sendiri.
5. Login sebagai admin, buka Panel Admin, verifikasi laporan dan ubah status.
6. Buka Kategori Barang untuk tambah/ubah kategori.
7. Buka Rekap Laporan, pilih tanggal mulai/akhir, lalu cetak.

Jika muncul error koneksi, periksa nama database dan isi config.php.
