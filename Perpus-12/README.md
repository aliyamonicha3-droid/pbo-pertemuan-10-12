# Perpus-12 • Mulai dari Terminal Laragon

Ekstrak ZIP ke C:\laragon\www dan klik Start All di Laragon. Buka Terminal Laragon (CMD).

~~~bat
cd /d C:\laragon\www\Perpus-12
dir
mulai.bat
~~~

Pastikan dir menampilkan mulai.bat dan index.php. Jika hanya ada satu subfolder, masuk ke folder tersebut dulu. Tanpa Composer. Buka http://127.0.0.1:8012/ saat terminal menampilkan server berjalan. Biarkan terminal terbuka. Tekan Ctrl+C untuk berhenti.

Mode standar memakai MySQL dan pdo_mysql. Skrip menyiapkan database db_perpustakaan jika kosong, memeriksa kolom lima tabel dan menjalankan 8 tes. Jika database lama berbeda, cadangkan dan cocokkan skema terlebih dahulu. Tidak ada penghapusan tabel lama. Untuk pengumpulan tunjukkan tulisan Driver PDO: mysql dan hasil tes di terminal sendiri.

Jika hanya ingin mencoba antarmuka tanpa MySQL, gunakan `mulai.bat demo` dengan pdo_sqlite aktif. Mode demo hanya berisi anggota dan buku di folder temporer, terpisah per versi. Gunakan data fiktif. Untuk memeriksa ekstensi jalankan `php -m`. Jika port web sibuk, sesudah siapkan.php berhasil, jalankan `php -S 127.0.0.1:8099` untuk mode MySQL lalu buka alamat tersebut. Hindari mengunggah kredensial.

Langkah instalasi manual di bawah merupakan alternatif. Jika memakai mulai.bat, lewati impor manual.

# Perpustakaan Kampus • Pertemuan 12
Versi MVC dari Perpus-11. CRUD utama adalah anggota. Katalog buku menampilkan judul, ISBN, dan stok berdasarkan hasil pencarian.

## Instalasi
Ekstrak folder Perpus-12 ke C:\laragon\www. Aktifkan Apache dan MySQL di Laragon. Gunakan PHP 8.1+ dengan pdo_mysql. Jika sudah menjalankan Perpus-11, gunakan database yang sama tanpa impor ulang. Jika belum, buka Terminal Laragon (CMD) dan jalankan dua perintah berikut.

~~~bat
cd /d C:\laragon\www\Perpus-12
mysql -u root < database\perpustakaan.sql
~~~

Untuk akun bersandi tambahkan -p setelah root. Default di src/Database.php adalah 127.0.0.1 port 3306, db_perpustakaan, root tanpa sandi. Sesuaikan DB_PASS melalui lingkungan Windows dan mulai ulang Laragon bila perlu. Jangan unggah sandi ke GitHub.

Buka http://localhost/Perpus-12/ dan jalankan php tests/cek.php dari direktori Perpus-12 untuk tes repository. Gunakan hanya pada komputer lokal.

## Alur MVC
index.php mendaftarkan rute di src/Router.php. Controller memanggil model di models dan mengirim data ke views. Fungsi e() menggunakan htmlspecialchars. POST memeriksa token CSRF dan mengalihkan pengguna dengan HTTP 303 setelah berhasil.

|Metode|URL|Controller|Fungsi|
|---|---|---|---|
|GET|index.php|AnggotaController|Daftar, cari dan form tambah|
|GET|?edit=1|AnggotaController|Form edit untuk ID yang tersedia|
|POST|?r=simpan|AnggotaController|Tambah atau ubah|
|POST|?r=hapus|AnggotaController|Hapus|
|GET|?r=buku|BukuController|Cari buku dan hitung stok|

## Demo
1. Tambahkan anggota contoh dengan NIM unik, nama Dini & Raka dan email dini@example.test.
2. Cari berdasarkan NIM. Ubah nama, lalu coba gunakan NIM yang sama untuk anggota lain. Sistem harus menolak duplikat.
3. Hapus anggota contoh. Buka ?r=hapus melalui GET dan periksa bahwa halaman tidak ditemukan.
4. Buka Katalog Buku. Pada data awal, stok total 12. Cari UML untuk melihat 3 eksemplar. Klik Reset.
5. Rekam bukti lokal dan unggah folder Perpus-12 ke repositori kelompok.
