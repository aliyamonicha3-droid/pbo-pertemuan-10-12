# Panduan Pengujian CRUD

Lakukan pengujian setelah database `db_perpustakaan` berhasil diimpor.

## 1. Create (Tambah)
1. Buka `http://localhost/Perpus-11/`.
2. Isi NIM, nama, dan email pada formulir.
3. Klik **Tambah Anggota**.
4. Pastikan data baru muncul pada tabel.

## 2. Read (Tampilkan)
1. Muat ulang halaman utama.
2. Pastikan seluruh data anggota tampil pada tabel.
3. Pastikan jumlah data sesuai dengan isi tabel `anggota`.

## 3. Update (Ubah)
1. Klik tombol **Edit** pada salah satu anggota.
2. Ubah nama atau email.
3. Klik **Simpan Perubahan**.
4. Pastikan perubahan tampil pada tabel.

## 4. Delete (Hapus)
1. Klik tombol **Hapus**.
2. Konfirmasi penghapusan.
3. Pastikan data hilang dari tabel.

## 5. Pengujian otomatis
Dari terminal pada folder proyek, jalankan:

```bash
php tests/cek.php
```

Script menguji operasi CRUD repository dan membandingkan query SQL rentan dengan prepared statement PDO.
