<h3><?= $page_title ?></h3>

<div class="search-form">
    <form method="GET" action="index.php">
        <input type="hidden" name="c" value="toko">
        <input type="hidden" name="a" value="index">
        <input type="text" name="q" placeholder="Cari Toko/Owner/Kecamatan..." value="<?= htmlspecialchars($q ?? '') ?>">
        <button type="submit">Cari</button>
        <?php if (!empty($q)): ?>
            <a href="index.php?c=toko&a=index" class="admin-link" style="margin-left: 10px;">Reset Pencarian</a>
        <?php endif; ?>
    </form>
</div>

<p>
    <a href="index.php?c=toko&a=form">+ Rekomendasikan Toko Baru</a> | 
    <a href="index.php?c=toko&a=recycle" style="color: red; font-size: 0.9em;">Recycle Bin Toko</a>
</p>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Toko</th>
            <th>Owner</th>
            <th>Lokasi</th>
            <th>Rating Rata-rata</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php $no = (($current_page ?? 1) - 1) * 5 + 1; if (!empty($data)): foreach ($data as $toko): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><a href="index.php?c=toko&a=detail&id=<?= $toko['id_toko'] ?>"><?= htmlspecialchars($toko['nama_toko']) ?></a></td>
            <td><?= htmlspecialchars($toko['nama_owner'] ?? 'N/A') ?></td>
            <td><?= htmlspecialchars($toko['kecamatan']) ?>, <?= htmlspecialchars($toko['kota']) ?></td>
            <td>
                <?php 
                    $rating_val = round($toko['rating_rata'], 1);
                    $stars = str_repeat('★', floor($rating_val)) . str_repeat('☆', 5 - floor($rating_val));
                ?>
                <span class="rating-stars"><?= $stars ?></span> (<?= $rating_val ?> dari <?= $toko['total_review'] ?> review)
            </td>
            <td>
                <a href="index.php?c=toko&a=form&id=<?= $toko['id_toko'] ?>">Edit</a> |
                <a href="index.php?c=toko&a=delete&id=<?= $toko['id_toko'] ?>" onclick="return confirm('Yakin hapus? (Soft Delete)')">Hapus</a>
            </td>
        </tr>
        <?php endforeach; else: ?>
        <tr><td colspan="6">Data Toko belum tersedia atau tidak ditemukan.</td></tr>
        <?php endif; ?>
    </tbody>
</table>

<div style="text-align: center; margin-top: 20px;">
    <?php if (($total_pages ?? 0) > 1): ?>
        <?php if ($current_page > 1): ?>
            <a href="index.php?c=toko&a=index&page=<?= $current_page - 1 ?>&q=<?= $q ?? '' ?>">Prev</a>
        <?php endif; ?>

        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
            <a href="index.php?c=toko&a=index&page=<?= $i ?>&q=<?= $q ?? '' ?>" style="padding: 5px; border: 1px solid #ccc; background-color: <?= $i == $current_page ? '#eee' : 'white' ?>;">
                <?= $i ?>
            </a>
        <?php endfor; ?>

        <?php if ($current_page < $total_pages): ?>
            <a href="index.php?c=toko&a=index&page=<?= $current_page + 1 ?>&q=<?= $q ?? '' ?>">Next</a>
        <?php endif; ?>
    <?php endif; ?>
</div>