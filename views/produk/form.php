<h3><?= $page_title ?></h3>
<?php if (isset($error)): ?><p class="error"><?= $error ?></p><?php endif; ?>

<form method="POST" action="index.php?c=produk&a=save">
    <?= Csrf::field() ?>
    <input type="hidden" name="id_produk" value="<?= htmlspecialchars($data['id_produk'] ?? '') ?>">
    
    <label for="id_toko">Toko (Wajib):</label>
    <select id="id_toko" name="id_toko" required>
        <option value="">-- Pilih Toko --</option>
        <?php foreach ($toko_list as $toko): ?>
        <option value="<?= $toko['id_toko'] ?>" <?= (($data['id_toko'] ?? '') == $toko['id_toko']) ? 'selected' : '' ?>>
            <?= htmlspecialchars($toko['nama_toko']) ?>
        </option>
        <?php endforeach; ?>
    </select>
    
    <label for="nama_produk">Nama Produk (Wajib):</label>
    <input type="text" id="nama_produk" name="nama_produk" value="<?= htmlspecialchars($data['nama_produk'] ?? '') ?>" required>
    
    <label for="harga">Harga (Wajib):</label>
    <input type="number" id="harga" name="harga" value="<?= htmlspecialchars($data['harga'] ?? '') ?>" required>
    
    <label for="stok">Stok (Wajib):</label>
    <input type="number" id="stok" name="stok" value="<?= htmlspecialchars($data['stok'] ?? '') ?>" required>
    
    <button type="submit">Simpan Data Produk</button>
</form>