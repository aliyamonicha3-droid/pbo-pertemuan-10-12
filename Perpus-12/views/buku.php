<section class="page-heading">
    <div><p class="eyebrow">LAB PBO · PERTEMUAN 12</p>
    <h1>Katalog Buku</h1><p>Periksa judul dan stok buku perpustakaan.</p></div>
    <div class="summary-card"><span>Stok hasil pencarian</span><strong><?= e($stok) ?></strong></div>
</section>
<article class="panel">
    <form class="filter" method="get">
        <input type="hidden" name="r" value="buku">
        <input name="q" type="search" value="<?= e($q) ?>" aria-label="Cari buku" placeholder="Judul atau ISBN">
        <button class="button utama">Cari</button><a href="?r=buku">Reset</a>
    </form>
    <div class="table-wrap"><table>
        <thead><tr><th>ISBN</th><th>Judul</th><th>Stok</th></tr></thead>
        <tbody>
        <?php foreach ($buku as $b): ?>
            <tr><td><?= e($b['isbn']) ?></td><td class="nama-cell"><?= e($b['judul']) ?></td>
            <td><span class="count-pill"><?= e($b['stok']) ?> eksemplar</span></td></tr>
        <?php endforeach ?>
        <?php if (!$buku): ?><tr><td colspan="3" class="empty">Buku tidak ditemukan.</td></tr><?php endif ?>
        </tbody>
    </table></div>
</article>
