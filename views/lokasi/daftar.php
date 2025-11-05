<h3><?= $page_title ?></h3>
<p><a href="index.php?c=lokasi&a=form">+ Tambah Lokasi</a> | <a href="index.php?c=lokasi&a=recycle" style="color: red; font-size: 0.9em;">Recycle Bin Lokasi</a></p>
<table>
    <thead>
        <tr><th>No</th><th>Kecamatan</th><th>Kota</th><th>Provinsi</th><th>Aksi</th></tr>
    </thead>
    <tbody>
        <?php $no = 1; if (!empty($data)): foreach ($data as $l): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($l['kecamatan']) ?></td>
            <td><?= htmlspecialchars($l['kota']) ?></td>
            <td><?= htmlspecialchars($l['provinsi']) ?></td>
            <td><a href="index.php?c=lokasi&a=form&id=<?= $l['id_lokasi'] ?>">Edit</a> | <a href="index.php?c=lokasi&a=delete&id=<?= $l['id_lokasi'] ?>" onclick="return confirm('Yakin hapus? (Soft Delete)')">Hapus</a></td>
        </tr>
        <?php endforeach; else: ?>
        <tr><td colspan="5">Data Lokasi belum tersedia.</td></tr>
        <?php endif; ?>
    </tbody>
</table>