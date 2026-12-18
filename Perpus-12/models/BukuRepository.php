<?php
declare(strict_types=1);
class BukuRepository {
    public function __construct(private PDO $db) {}
    public function daftar(string $q): array {
        $stmt = $this->db->prepare('SELECT isbn, judul, stok FROM buku
            WHERE judul LIKE ? OR isbn LIKE ? ORDER BY judul');
        $stmt->execute(["%$q%", "%$q%"]);
        return $stmt->fetchAll();
    }
}
