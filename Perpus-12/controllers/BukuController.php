<?php
declare(strict_types=1);
class BukuController {
    public function __construct(private BukuRepository $repo) {}
    public function daftar(): void {
        $judulHalaman = 'Katalog Buku | Perpustakaan Kampus';
        $q = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';
        $buku = $this->repo->daftar($q);
        $stok = array_sum(array_column($buku, 'stok'));
        require __DIR__.'/../views/atas.php';
        require __DIR__.'/../views/buku.php';
        require __DIR__.'/../views/bawah.php';
    }
}
