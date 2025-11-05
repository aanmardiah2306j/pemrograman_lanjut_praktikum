<h3><?= $page_title ?></h3>
<?php if (isset($error)): ?><p class="error"><?= $error ?></p><?php endif; ?>

<form method="POST" action="index.php?c=lokasi&a=save">
    <?= Csrf::field() ?>
    <input type="hidden" name="id_lokasi" value="<?= htmlspecialchars($data['id_lokasi'] ?? '') ?>">
    
    <label for="kecamatan">Kecamatan (Wajib):</label>
    <input type="text" id="kecamatan" name="kecamatan" value="<?= htmlspecialchars($data['kecamatan'] ?? '') ?>" required>
    
    <label for="kota">Kota (Wajib):</label>
    <input type="text" id="kota" name="kota" value="<?= htmlspecialchars($data['kota'] ?? 'Balikpapan') ?>" required>
    
    <label for="provinsi">Provinsi (Wajib):</label>
    <input type="text" id="provinsi" name="provinsi" value="<?= htmlspecialchars($data['provinsi'] ?? 'Kalimantan Timur') ?>" required>
    
    <button type="submit">Simpan Data Lokasi</button>
</form>