<h3><?= $page_title ?></h3>
<p><a href="index.php?c=pemilik&a=form">+ Tambah Pemilik</a> | <a href="index.php?c=pemilik&a=recycle" style="color: red; font-size: 0.9em;">Recycle Bin Pemilik</a></p>
<table>
    <thead>
        <tr><th>No</th><th>Nama Owner</th><th>Kontak</th><th>Email</th><th>Aksi</th></tr>
    </thead>
    <tbody>
        <?php $no = 1; if (!empty($data)): foreach ($data as $p): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($p['nama_owner']) ?></td>
            <td><?= htmlspecialchars($p['kontak_pemilik']) ?></td>
            <td><?= htmlspecialchars($p['email_pemilik']) ?></td>
            <td><a href="index.php?c=pemilik&a=form&id=<?= $p['id_pemilik'] ?>">Edit</a> | <a href="index.php?c=pemilik&a=delete&id=<?= $p['id_pemilik'] ?>" onclick="return confirm('Yakin hapus? (Soft Delete)')">Hapus</a></td>
        </tr>
        <?php endforeach; else: ?>
        <tr><td colspan="5">Data Pemilik belum tersedia.</td></tr>
        <?php endif; ?>
    </tbody>
</table>