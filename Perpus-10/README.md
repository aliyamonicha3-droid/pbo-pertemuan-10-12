# Sistem Informasi Peminjaman Buku Perpustakaan Kampus

Proyek ini disusun untuk Lab Sheet Pertemuan 10: UML Class Diagram dan Relasi Antarkelas.

## Struktur folder

```text
Sistem_Informasi_Peminjaman_Perpus/
├── editor/
│   └── Praktikum.php
├── src/
│   └── Model.php
├── Analisis_Kebutuhan.md
├── Diagram.drawio
├── Diagram.png
├── index.php
└── README.md
```

## Unsur UML

- Enam class: `Pengguna`, `Anggota`, `Petugas`, `Buku`, `Peminjaman`, dan `DetailPeminjaman`.
- Satu interface: `DapatDipinjam`.
- Generalization: `Anggota` dan `Petugas` mewarisi `Pengguna`.
- Realization: `Buku` mengimplementasikan `DapatDipinjam`.
- Aggregation: `Peminjaman` menyimpan referensi ke `Anggota` dan `Petugas`.
- Composition: `Peminjaman` membuat dan mengelola `DetailPeminjaman`.
- Association: `DetailPeminjaman` mengacu pada `Buku`.

Narasi kebutuhan dan noun analysis tersedia di `Analisis_Kebutuhan.md`.

## Menjalankan program

Persyaratan: PHP 8.3 atau versi yang kompatibel. Tidak memerlukan database atau library tambahan.

Dari terminal pada folder proyek:

```bash
php index.php
```

Untuk menjalankan file latihan:

```bash
php editor/Praktikum.php
```

## Mengunggah ke GitHub

Buat repository baru di akun GitHub kelompok. Dari terminal pada folder proyek, jalankan:

```bash
git init
git add .
git commit -m "Initial project UML perpustakaan"
git branch -M main
git remote add origin https://github.com/USERNAME/NAMA-REPOSITORY.git
git push -u origin main
```

Ganti `USERNAME` dan `NAMA-REPOSITORY` dengan alamat repository kelompok yang sebenarnya.

## Catatan pengumpulan

Cantumkan nama 3–4 anggota kelompok pada dokumen atau README sebelum pengumpulan. Sertakan tautan repository GitHub dan unggah file `Diagram.png` serta `Diagram.drawio` pada kolom tautan yang diminta dosen.
