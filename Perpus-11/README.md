# Perpus-11 • Mulai dari Terminal Laragon

Ekstrak ZIP ke C:\laragon\www dan klik Start All di Laragon. Buka Terminal Laragon (CMD).

~~~bat
cd /d C:\laragon\www\Perpus-11
dir
mulai.bat
~~~

Pastikan dir menampilkan mulai.bat dan index.php. Jika hanya ada satu subfolder, masuk ke folder tersebut dulu. Tanpa Composer. Buka http://127.0.0.1:8011/ saat terminal menampilkan server berjalan. Biarkan terminal terbuka. Tekan Ctrl+C untuk berhenti.

Mode standar memakai MySQL dan pdo_mysql. Skrip menyiapkan database db_perpustakaan jika kosong, memeriksa kolom lima tabel dan menjalankan 8 tes. Jika database lama berbeda, cadangkan dan cocokkan skema terlebih dahulu. Tidak ada penghapusan tabel lama. Untuk pengumpulan tunjukkan tulisan Driver PDO: mysql dan hasil tes di terminal sendiri.

Jika hanya ingin mencoba antarmuka tanpa MySQL, gunakan `mulai.bat demo` dengan pdo_sqlite aktif. Mode demo hanya berisi anggota dan buku di folder temporer, terpisah per versi. Gunakan data fiktif. Untuk memeriksa ekstensi jalankan `php -m`. Jika port web sibuk, sesudah siapkan.php berhasil, jalankan `php -S 127.0.0.1:8099` untuk mode MySQL lalu buka alamat tersebut. Hindari mengunggah kredensial.

Langkah instalasi manual di bawah merupakan alternatif. Jika memakai mulai.bat, lewati impor manual.

# Sistem Informasi Peminjaman Buku Perpustakaan Kampus
## Lab PBO Pertemuan 11: Basis Data Berorientasi Objek dengan PDO

Proyek ini melanjutkan rancangan UML Perpustakaan dari Pertemuan 10 dan menerapkannya menggunakan MySQL, PHP OOP, Repository, serta PDO.

## Kesesuaian dengan ketentuan

1. Database dan tabel dibuat sesuai entitas proyek.
2. Class `Database` menyediakan koneksi PDO.
3. Class `AnggotaRepository` menyediakan operasi CRUD lengkap: Create, Read, Update, Delete.
4. `tests/cek.php` menguji CRUD dan membandingkan query rentan dengan prepared statement PDO.
5. `index.php` menyediakan halaman daftar anggota dan form tambah/edit data.

## Struktur folder

```text
Perpus-11/
├── src/
│   ├── Database.php
│   ├── AnggotaRepository.php
│   ├── helpers.php
│   └── bootstrap.php
├── tests/
│   └── cek.php
├── views/
│   ├── atas.php
│   ├── anggota.php
│   └── bawah.php
├── database/
│   └── perpustakaan.sql
├── index.php
├── style.css
├── Pengujian CRUD.md
└── Uji-PDO.md
```

## Persyaratan
- Laragon atau XAMPP.
- PHP 8.1+ dengan ekstensi `pdo_mysql` aktif.
- MySQL atau MariaDB.
- VS Code.

## Instalasi lokal
1. Jalankan Apache dan MySQL dari Laragon/XAMPP.
2. Salin folder proyek ke `C:\\laragon\\www\\` atau `C:\\xampp\\htdocs\\`.
3. Buka phpMyAdmin.
4. Impor file `database/perpustakaan.sql`.
5. Pengaturan database default: host `127.0.0.1`, port `3306`, database `db_perpustakaan`, user `root`, password kosong. Ubah `src/Database.php` jika konfigurasi lokal berbeda.
6. Buka `http://localhost/Perpus-11/`.

## Pengujian CRUD
Ikuti panduan pada `Pengujian CRUD.md`.

## Pengujian PDO dan SQL Injection
Ikuti panduan pada `Uji-PDO.md`, kemudian jalankan:

```bash
php tests/cek.php
```

Pengujian ini hanya untuk database lokal praktikum. Jangan gunakan query rentan pada aplikasi produksi.

## Upload ke GitHub

```bash
git init
git add .
git commit -m "Lab pertemuan 11: database dan PDO"
git branch -M main
git remote add origin https://github.com/USERNAME/NAMA-REPOSITORY.git
git push -u origin main
```

Ganti `USERNAME` dan `NAMA-REPOSITORY` dengan alamat repository kelompok.

## Alternatif Terminal Laragon (CMD)
Dari folder Perpus-11 yang berisi index.php, jalankan perintah berikut untuk instalasi baru.

~~~bat
mysql -u root < database\perpustakaan.sql
php tests/cek.php
~~~

Bila MySQL meminta sandi gunakan mysql -u root -p dan atur DB_PASS untuk Apache serta terminal. Jika sudah memakai database proyek yang sama, periksa struktur tabel sebelum impor. Cadangkan data lama. Impor tidak mengubah kolom tabel yang sudah ada.

Jika menggunakan satu repositori untuk beberapa pertemuan, abaikan langkah git init di atas. Salin folder Perpus-11 ke direktori utama repositori. Dari direktori utama jalankan git add Perpus-11 lalu git commit -m "Pertemuan 11 PDO" dan git push. Ulangi dengan Perpus-12 untuk tahap MVC.
