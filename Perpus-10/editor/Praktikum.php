<?php
/**
 * File latihan untuk mencoba objek dan relasi antarkelas.
 * Jalankan dari terminal: php editor/Praktikum.php
 */
require __DIR__ . '/../src/Model.php';

$anggota = new Anggota(10, 'Siti', 'siti@example.com', '2026002');
$petugas = new Petugas(11, 'Rina', 'rina@example.com', 'PTG002');
$buku = new Buku('978-623-0001', 'Belajar Pemrograman Berorientasi Objek', 4);

$transaksi = new Peminjaman(2001, $anggota, $petugas);
$transaksi->tambahDetail($buku, 1);

echo $transaksi->getRingkasan() . PHP_EOL;
?>
