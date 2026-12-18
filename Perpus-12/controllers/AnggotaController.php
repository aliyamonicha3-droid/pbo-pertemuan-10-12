<?php
declare(strict_types=1);
class AnggotaController
{
    public function __construct(private AnggotaRepository $repo) {}

    public function daftar(): void
    {
        $repo = $this->repo;
        $judulHalaman = 'Data Anggota | Perpustakaan Kampus';
        $errorForm = '';
        $dataEdit = null;

        if (isset($_GET['edit'])) {
            $dataEdit = $repo->cari((int)$_GET['edit']);
            if (!$dataEdit) {
                kembali('Data anggota tidak ditemukan.', 'gagal');
            }
        }

        $q = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';
        $total = $repo->jumlah();
        $daftarAnggota = $repo->semua($q);
        $flash = ambilFlash();

        require __DIR__ . '/../views/atas.php';
        require __DIR__ . '/../views/anggota.php';
        require __DIR__ . '/../views/bawah.php';
    }

    public function simpan(): void { $this->proses('simpan'); }
    public function hapus(): void { $this->proses('hapus'); }

    private function proses(string $aksi): void
    {
        $repo = $this->repo;
        verifikasiCsrf();

        $id = filter_var($_POST['id'] ?? '0', FILTER_VALIDATE_INT);
        if ($id === false || $id < 0 || ($id > 0 && !$repo->cari($id))) {
            kembali('ID anggota tidak ditemukan.', 'gagal');
        }

        try {
            if ($aksi === 'simpan') {
                $data = [
                    'nim' => trim((string)($_POST['nim'] ?? '')),
                    'nama' => trim((string)($_POST['nama'] ?? '')),
                    'email' => trim((string)($_POST['email'] ?? '')),
                ];

                if ($data['nim'] === '' || $data['nama'] === '' || $data['email'] === '') {
                    kembali('Semua kolom wajib diisi.', 'gagal');
                }

                foreach (['nim'=>30, 'nama'=>100, 'email'=>120] as $kolom=>$batas) {
                    if (!preg_match('/^.{1,' . $batas . '}$/usD', $data[$kolom])) {
                        kembali("Panjang $kolom maksimal $batas karakter.", 'gagal');
                    }
                }
                if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
                    kembali('Format email tidak valid.', 'gagal');
                }

                if ($id > 0) {
                    $repo->ubah($id, $data);
                    kembali('Data anggota berhasil diperbarui.');
                }

                $repo->tambah($data);
                kembali('Data anggota berhasil ditambahkan.');
            }

            if ($aksi === 'hapus' && $id > 0) {
                $repo->hapus($id);
                kembali('Data anggota berhasil dihapus.');
            }

            kembali('Aksi tidak dikenali.', 'gagal');
        } catch (PDOException $error) {
            $pesan = match ((int)($error->errorInfo[1] ?? 0)) {
                19, 1062 => 'NIM atau email sudah digunakan.',
                1451 => 'Anggota memiliki riwayat peminjaman sehingga tidak bisa dihapus.',
                default => 'Operasi gagal. Periksa data dan koneksi database.'
            };
            kembali($pesan, 'gagal');
        }
    }
}
