<?php
/**
 * Model Sistem Informasi Peminjaman Buku Perpustakaan Kampus.
 * Kompatibel dengan PHP 8.3.
 */

abstract class Pengguna
{
    protected int $idPengguna;
    protected string $nama;
    protected string $email;

    public function __construct(int $idPengguna, string $nama, string $email)
    {
        $this->idPengguna = $idPengguna;
        $this->nama = $nama;
        $this->email = $email;
    }

    public function login(): bool
    {
        return $this->email !== '';
    }

    public function getNama(): string
    {
        return $this->nama;
    }
}

// Generalization: Anggota mewarisi kelas Pengguna.
class Anggota extends Pengguna
{
    private string $nim;

    public function __construct(
        int $idPengguna,
        string $nama,
        string $email,
        string $nim
    ) {
        parent::__construct($idPengguna, $nama, $email);
        $this->nim = $nim;
    }

    public function ajukanPeminjaman(): string
    {
        return $this->nama . ' mengajukan peminjaman buku.';
    }
}

// Generalization: Petugas mewarisi kelas Pengguna.
class Petugas extends Pengguna
{
    private string $idPetugas;

    public function __construct(
        int $idPengguna,
        string $nama,
        string $email,
        string $idPetugas
    ) {
        parent::__construct($idPengguna, $nama, $email);
        $this->idPetugas = $idPetugas;
    }

    public function verifikasiPeminjaman(): bool
    {
        return true;
    }
}

// Interface yang direalisasikan oleh kelas Buku.
interface DapatDipinjam
{
    public function cekKetersediaan(): bool;
}

// Realization: Buku mengimplementasikan DapatDipinjam.
class Buku implements DapatDipinjam
{
    private string $isbn;
    private string $judul;
    private int $stok;

    public function __construct(string $isbn, string $judul, int $stok)
    {
        $this->isbn = $isbn;
        $this->judul = $judul;
        $this->stok = $stok;
    }

    public function cekKetersediaan(): bool
    {
        return $this->stok > 0;
    }

    public function kurangiStok(int $jumlah = 1): void
    {
        if ($jumlah < 1) {
            throw new InvalidArgumentException('Jumlah peminjaman minimal 1.');
        }

        if ($this->stok < $jumlah) {
            throw new DomainException('Stok buku tidak mencukupi.');
        }

        $this->stok -= $jumlah;
    }

    public function getJudul(): string
    {
        return $this->judul;
    }

    public function getStok(): int
    {
        return $this->stok;
    }
}

class DetailPeminjaman
{
    // Association: setiap detail mengacu pada satu objek Buku.
    private Buku $buku;
    private int $jumlah;
    private string $statusKembali;

    public function __construct(Buku $buku, int $jumlah = 1)
    {
        if ($jumlah < 1) {
            throw new InvalidArgumentException('Jumlah buku minimal 1.');
        }

        if (!$buku->cekKetersediaan() || $buku->getStok() < $jumlah) {
            throw new DomainException('Buku tidak tersedia dalam jumlah tersebut.');
        }

        $this->buku = $buku;
        $this->jumlah = $jumlah;
        $this->statusKembali = 'Belum dikembalikan';
        $this->buku->kurangiStok($jumlah);
    }

    public function hitungSubtotal(): int
    {
        return $this->jumlah;
    }

    public function getNamaBuku(): string
    {
        return $this->buku->getJudul();
    }
}

class Peminjaman
{
    private int $idPeminjaman;
    private DateTime $tanggalPinjam;
    private DateTime $tanggalKembali;
    private string $status;

    // Aggregation: Anggota dan Petugas dibuat di luar Peminjaman.
    private Anggota $anggota;
    private Petugas $petugas;

    // Composition: Peminjaman membuat dan mengelola detail transaksinya.
    /** @var DetailPeminjaman[] */
    private array $detail = [];

    public function __construct(
        int $idPeminjaman,
        Anggota $anggota,
        Petugas $petugas
    ) {
        $this->idPeminjaman = $idPeminjaman;
        $this->anggota = $anggota;
        $this->petugas = $petugas;
        $this->tanggalPinjam = new DateTime();
        $this->tanggalKembali = (new DateTime())->modify('+7 days');
        $this->status = 'Diproses';
    }

    public function tambahDetail(Buku $buku, int $jumlah = 1): void
    {
        $this->detail[] = new DetailPeminjaman($buku, $jumlah);
    }

    public function hitungDenda(int $hariTerlambat): float
    {
        $tarifPerHari = 1000;
        return max(0, $hariTerlambat) * $tarifPerHari;
    }

    public function getRingkasan(): string
    {
        $namaBuku = [];

        foreach ($this->detail as $item) {
            $namaBuku[] = $item->getNamaBuku() . ' (' . $item->hitungSubtotal() . ')';
        }

        return sprintf(
            "Peminjaman #%d | Anggota: %s | Petugas: %s | Buku: %s | Status: %s",
            $this->idPeminjaman,
            $this->anggota->getNama(),
            $this->petugas->getNama(),
            implode(', ', $namaBuku),
            $this->status
        );
    }
}
?>
