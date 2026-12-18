<?php
declare(strict_types=1);

/**
 * Repository untuk operasi CRUD tabel anggota.
 * Semua input pengguna menggunakan prepared statement PDO.
 */
class AnggotaRepository
{
    public function __construct(private PDO $db)
    {
    }

    public function semua(string $q = ''): array
    {
        if ($q !== '') {
            $stmt = $this->db->prepare(
                'SELECT id, nim, nama, email, created_at FROM anggota
                 WHERE nama LIKE ? OR nim LIKE ? OR email LIKE ? ORDER BY id DESC'
            );
            $kata = "%$q%";
            $stmt->execute([$kata, $kata, $kata]);
            return $stmt->fetchAll();
        }
        $stmt = $this->db->query(
            'SELECT id, nim, nama, email, created_at
             FROM anggota
             ORDER BY id DESC'
        );

        return $stmt->fetchAll();
    }

    public function jumlah(): int
    {
        return (int)$this->db->query('SELECT COUNT(*) FROM anggota')->fetchColumn();
    }

    public function cari(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id, nim, nama, email
             FROM anggota
             WHERE id = :id'
        );
        $stmt->execute(['id' => $id]);

        $data = $stmt->fetch();
        return $data ?: null;
    }

    public function tambah(array $data): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO anggota (nim, nama, email)
             VALUES (:nim, :nama, :email)'
        );

        return $stmt->execute([
            'nim' => trim((string)$data['nim']),
            'nama' => trim((string)$data['nama']),
            'email' => trim((string)$data['email']),
        ]);
    }

    public function ubah(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE anggota
             SET nim = :nim, nama = :nama, email = :email
             WHERE id = :id'
        );

        return $stmt->execute([
            'id' => $id,
            'nim' => trim((string)$data['nim']),
            'nama' => trim((string)$data['nama']),
            'email' => trim((string)$data['email']),
        ]);
    }

    public function hapus(int $id): bool
    {
        $stmt = $this->db->prepare(
            'DELETE FROM anggota WHERE id = :id'
        );

        return $stmt->execute(['id' => $id]);
    }

    public function cariDenganNim(string $nim): array
    {
        $stmt = $this->db->prepare(
            'SELECT id, nim, nama, email
             FROM anggota
             WHERE nim = :nim'
        );
        $stmt->execute(['nim' => $nim]);

        return $stmt->fetchAll();
    }
}
