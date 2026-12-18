# Catatan verifikasi paket
- MySQL Community 8.4.13 memakai init-file pada database baru. Lima tabel dibuat dan perintah contoh tambah, ubah, hapus dijalankan tanpa galat. Koneksi PDO ke layanan MySQL biasa belum teruji karena soket lokal di lingkungan verifikasi dibatasi.
- PHP 8.4.28, PDO SQLite, mode demo. Delapan pemeriksaan terminal lulus. Chromium berhasil menambah, mencari, mengubah, dan menghapus anggota. Form menolak duplikat dan menampilkan karakter khusus sebagai teks.
- Pengujian ini tidak menggantikan bukti dari Laragon. Jalankan mulai.bat di Terminal Laragon dan ambil tangkapan layar keluaran driver mysql serta tampilan browser. Peluncur Windows belum dijalankan di Windows.
- Pada versi MVC, filter UML menampilkan stok 3. GET hapus menghasilkan 404 dan POST tanpa token menghasilkan 403.
