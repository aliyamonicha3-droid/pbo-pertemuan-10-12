<?php
require __DIR__ . '/src/Model.php';

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=utf-8');
}

$anggota = new Anggota(1, 'Andi', 'andi@example.com', '2026001');
$petugas = new Petugas(2, 'Dina', 'dina@example.com', 'PTG001');

$buku1 = new Buku('978-602-0001', 'Pemrograman PHP', 5);
$buku2 = new Buku('978-602-0002', 'Dasar UML', 3);

$peminjaman = new Peminjaman(1001, $anggota, $petugas);
$peminjaman->tambahDetail($buku1, 1);
$peminjaman->tambahDetail($buku2, 1);

echo $anggota->ajukanPeminjaman() . PHP_EOL;
echo 'Verifikasi petugas: ' .
    ($petugas->verifikasiPeminjaman() ? 'Disetujui' : 'Ditolak') . PHP_EOL;
echo $peminjaman->getRingkasan() . PHP_EOL;
echo 'Denda keterlambatan 2 hari: Rp' .
    number_format($peminjaman->hitungDenda(2), 0, ',', '.') . PHP_EOL;
echo 'Sisa stok ' . $buku1->getJudul() . ': ' . $buku1->getStok() . PHP_EOL;
?>
