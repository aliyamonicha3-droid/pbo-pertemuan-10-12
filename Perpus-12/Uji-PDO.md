# Catatan uji PDO • hanya terminal lokal

Impor database/perpustakaan.sql terlebih dahulu. Dari direktori proyek jalankan `php tests/cek.php`. Pengguna MySQL memerlukan izin CREATE TEMPORARY TABLES. Proses dihentikan bila tabel sementara gagal dibuat.

Tabel sementara meniru kolom anggota dengan dua baris contoh. MySQL menghapus tabel sementara saat koneksi ditutup. Empat operasi CRUD, filter dan jumlah diperiksa terlebih dahulu. Dua pemeriksaan terakhir membandingkan contoh kueri langsung dari praktikum dengan parameter terikat. Kueri langsung dapat menafsirkan masukan sebagai sintaks. Pada versi PDO, masukan diperlakukan sebagai satu nilai NIM. Pengujian terbatas pada kasus ini.

Hasil yang diharapkan adalah 8 pemeriksaan lulus. Jika ada kegagalan, periksa pesan galat dan kode keluar melalui echo %ERRORLEVEL% di CMD. Nilai 0 menandakan sukses. Simpan tangkapan layar hasil lokal sebelum mengumpulkan.

|Skenario|Harapan|Hasil aktual di Laragon|
|---|---|---|
|Tambah, baca, cari, hitung, ubah, hapus|6 lulus| |
|Pembanding langsung pada data contoh|2 baris| |
|Parameter PDO|0 baris| |
