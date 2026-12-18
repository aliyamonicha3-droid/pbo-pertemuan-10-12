<section class="page-heading">
    <div>
        <p class="eyebrow">LAB PBO · PERTEMUAN 11</p>
        <h1>Manajemen Data Anggota</h1>
        <p>Pengelolaan data anggota perpustakaan menggunakan PHP OOP dan PDO.</p>
    </div>
    <div class="summary-card">
        <span>Total anggota</span>
        <strong><?= e($total) ?></strong>
    </div>
</section>

<?php if ($flash): ?>
    <div class="alert <?= e($flash['jenis']) ?>"><?= e($flash['pesan']) ?></div>
<?php endif; ?>

<?php if ($errorForm !== ''): ?>
    <div class="alert gagal"><?= e($errorForm) ?></div>
<?php endif; ?>

<section class="content-grid">
    <article class="panel form-panel">
        <div class="panel-heading">
            <div>
                <p class="eyebrow"><?= e($dataEdit ? 'UBAH DATA' : 'DATA BARU') ?></p>
                <h2><?= e($dataEdit ? 'Edit Anggota' : 'Tambah Anggota') ?></h2>
            </div>
        </div>

        <form method="post" action="index.php" class="form-stack">
            <input type="hidden" name="token_csrf" value="<?= e(tokenCsrf()) ?>">
            <input type="hidden" name="aksi" value="simpan">
            <input type="hidden" name="id" value="<?= e((int)($dataEdit['id'] ?? 0)) ?>">

            <label>
                Nomor Induk Mahasiswa
                <input type="text" name="nim" required maxlength="30"
                       value="<?= e($dataEdit['nim'] ?? '') ?>"
                       placeholder="Contoh: 2026001">
            </label>

            <label>
                Nama lengkap
                <input type="text" name="nama" required maxlength="100"
                       value="<?= e($dataEdit['nama'] ?? '') ?>"
                       placeholder="Masukkan nama anggota">
            </label>

            <label>
                Alamat email
                <input type="email" name="email" required maxlength="120"
                       value="<?= e($dataEdit['email'] ?? '') ?>"
                       placeholder="nama@email.com">
            </label>

            <div class="form-actions">
                <button class="button utama" type="submit">
                    <?= e($dataEdit ? 'Simpan Perubahan' : 'Tambah Anggota') ?>
                </button>
                <?php if ($dataEdit): ?>
                    <a class="button sekunder" href="index.php">Batal</a>
                <?php endif; ?>
            </div>
        </form>
    </article>

    <article class="panel table-panel">
        <div class="panel-heading">
            <div>
                <p class="eyebrow">DATABASE ANGGOTA</p>
                <h2>Daftar Anggota</h2>
            </div>
            <span class="count-pill"><?= e(count($daftarAnggota)) ?> data</span>
        </div>

        <form class="filter" method="get" action="index.php">
            <input type="search" aria-label="Cari anggota" name="q" placeholder="Nama, NIM, atau email" value="<?= e($q) ?>">
            <button class="button utama">Cari</button><a href="index.php">Reset</a>
        </form>
        <div class="table-wrap">
            <table>
                <thead>
                <tr>
                    <th>No.</th>
                    <th>NIM</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Aksi</th>
                </tr>
                </thead>
                <tbody>
                <?php if (!$daftarAnggota): ?>
                    <tr><td colspan="5" class="empty">Tidak ada anggota yang sesuai.</td></tr>
                <?php else: ?>
                    <?php foreach ($daftarAnggota as $nomor => $anggota): ?>
                        <tr>
                            <td><?= e($nomor + 1) ?></td>
                            <td><?= e($anggota['nim']) ?></td>
                            <td class="nama-cell"><?= e($anggota['nama']) ?></td>
                            <td><?= e($anggota['email']) ?></td>
                            <td>
                                <div class="aksi-cell">
                                    <a class="button kecil sekunder"
                                       href="index.php?edit=<?= e((int)$anggota['id']) ?>">
                                        Edit
                                    </a>
                                    <form method="post" action="index.php"
                                          onsubmit="return confirm('Hapus data anggota ini?')">
                                        <input type="hidden" name="token_csrf"
                                               value="<?= e(tokenCsrf()) ?>">
                                        <input type="hidden" name="aksi" value="hapus">
                                        <input type="hidden" name="id"
                                               value="<?= e((int)$anggota['id']) ?>">
                                        <button class="button kecil bahaya" type="submit">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </article>
</section>
