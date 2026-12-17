# Analisis Kebutuhan Sistem

## Topik Proyek
**Sistem Informasi Peminjaman Buku Perpustakaan Kampus**

## Narasi Kebutuhan

Sistem Informasi Peminjaman Buku Perpustakaan Kampus dirancang untuk membantu perpustakaan mengelola data anggota, koleksi buku, serta transaksi peminjaman dan pengembalian. Sistem melibatkan anggota, petugas, buku, peminjaman, dan detail peminjaman. Anggota mengajukan permintaan peminjaman kepada petugas. Petugas memeriksa permintaan dan memverifikasi transaksi. Setiap anggota memiliki identitas berupa ID anggota, nama, NIM, dan alamat email. Petugas memiliki ID petugas, nama, dan alamat email. Setiap buku menyimpan ISBN, judul, serta jumlah stok yang tersedia. Transaksi peminjaman mencatat nomor transaksi, tanggal pinjam, tanggal kembali, dan status peminjaman. Satu transaksi dapat memuat beberapa buku sehingga sistem menggunakan detail peminjaman untuk mencatat buku dan jumlah yang dipinjam. Setiap detail peminjaman mengacu pada satu buku. Sebelum transaksi dicatat, sistem memeriksa ketersediaan stok. Sistem juga menghitung denda berdasarkan jumlah hari keterlambatan. Rancangan ini membantu petugas memantau ketersediaan buku dan riwayat transaksi secara lebih teratur.

Jumlah kata: **136 kata**. Narasi berada di sekitar ketentuan ±150 kata.

## Noun Analysis

Noun analysis mengidentifikasi kata benda pada narasi untuk menentukan kandidat kelas, atribut, dan konteks sistem.

| Kata benda dalam narasi | Hasil analisis | Kategori |
|---|---|---|
| Sistem | Sistem perpustakaan | Konteks sistem |
| Anggota | Anggota | Class |
| Petugas | Petugas | Class |
| Buku | Buku | Class |
| Peminjaman | Peminjaman | Class |
| Detail peminjaman | DetailPeminjaman | Class |
| ID anggota | idPengguna | Attribute |
| Nama | nama | Attribute |
| NIM | nim | Attribute |
| Email | email | Attribute |
| ID petugas | idPetugas | Attribute |
| ISBN | isbn | Attribute |
| Judul | judul | Attribute |
| Stok | stok | Attribute |
| Nomor transaksi | idPeminjaman | Attribute |
| Tanggal pinjam | tanggalPinjam | Attribute |
| Tanggal kembali | tanggalKembali | Attribute |
| Status peminjaman | status | Attribute |
| Jumlah buku | jumlah | Attribute |
| Status kembali | statusKembali | Attribute |

## Hasil Identifikasi Kelas

Enam kelas utama yang digunakan adalah `Pengguna`, `Anggota`, `Petugas`, `Buku`, `Peminjaman`, dan `DetailPeminjaman`. Sistem juga menggunakan interface `DapatDipinjam` untuk menunjukkan relasi realization.

## Relasi Antarkelas

1. **Generalization:** `Anggota` dan `Petugas` mewarisi kelas abstrak `Pengguna`.
2. **Realization:** `Buku` mengimplementasikan interface `DapatDipinjam`.
3. **Aggregation:** `Peminjaman` menyimpan referensi ke `Anggota` dan `Petugas`, yang dibuat di luar objek `Peminjaman`.
4. **Composition:** `Peminjaman` membuat dan mengelola objek `DetailPeminjaman` sebagai bagian dari transaksi.
5. **Association:** `DetailPeminjaman` mengacu pada satu objek `Buku`.

## Multiplicity

- Satu `Anggota` dapat memiliki nol atau banyak `Peminjaman`.
- Satu `Petugas` dapat memverifikasi nol atau banyak `Peminjaman`; setiap `Peminjaman` ditangani satu `Petugas`.
- Satu `Peminjaman` terdiri atas satu atau lebih `DetailPeminjaman`.
- Setiap `DetailPeminjaman` mengacu pada satu `Buku`; satu `Buku` dapat muncul pada banyak detail transaksi.
