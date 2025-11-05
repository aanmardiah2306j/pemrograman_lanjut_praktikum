<h3><?= $page_title ?></h3>
<p><a href="index.php?c=produk&a=form">+ Tambah Produk</a> | <a href="index.php?c=produk&a=recycle" style="color: red; font-size: 0.9em;">Recycle Bin Produk</a></p>
<table>
    <thead>
        <tr><th>No</th><th>Nama Produk</th><th>Harga</th><th>Stok</th><th>Toko</th><th>Aksi</th></tr>
    </thead>
    <tbody>
        <?php $no = 1; if (!empty($data)): foreach ($data as $p): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($p['nama_produk']) ?></td>
            <td>Rp<?= number_format($p['harga'], 3, ',', '.') ?></td>
            <td><?= htmlspecialchars($p['stok']) ?></td>
            <td><?= htmlspecialchars($p['nama_toko']) ?></td>
            <td><a href="index.php?c=produk&a=form&id=<?= $p['id_produk'] ?>">Edit</a> | <a href="index.php?c=produk&a=delete&id=<?= $p['id_produk'] ?>" onclick="return confirm('Yakin hapus? (Soft Delete)')">Hapus</a></td>
        </tr>
        <?php endforeach; else: ?>
        <tr><td colspan="6">Data Produk belum tersedia.</td></tr>
        <?php endif; ?>
    </tbody>
</table>