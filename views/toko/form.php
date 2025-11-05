<?php
require_once __DIR__ . '/../../helpers/Csrf.php';
?>

<h3><?= $page_title ?></h3>

<?php if (isset($error)): ?>
<p class="error"><?= $error ?></p>
<?php endif; ?>

<form method="POST" action="index.php?c=toko&a=save">
    <?= Csrf::field() ?>
    
    <input type="hidden" name="id_toko" value="<?= htmlspecialchars($data['id_toko'] ?? '') ?>">
    
    <label for="nama_toko">Nama Toko (Wajib):</label>
    <input type="text" id="nama_toko" name="nama_toko" value="<?= htmlspecialchars($data['nama_toko'] ?? '') ?>" required>
    
    <label for="id_lokasi">Lokasi (Kecamatan, Wajib):</label>
    <select id="id_lokasi" name="id_lokasi" required>
        <option value="">-- Pilih Lokasi --</option>
        <?php foreach ($lokasi_list as $lokasi): ?>
        <option value="<?= $lokasi['id_lokasi'] ?>" <?= (($data['id_lokasi'] ?? '') == $lokasi['id_lokasi']) ? 'selected' : '' ?>>
            <?= htmlspecialchars($lokasi['kecamatan']) ?>
        </option>
        <?php endforeach; ?>
    </select>
    
    <label for="alamat_lengkap">Alamat Lengkap (Wajib):</label>
    <textarea id="alamat_lengkap" name="alamat_lengkap" required><?= htmlspecialchars($data['alamat_lengkap'] ?? '') ?></textarea>
    
    <label for="id_pemilik">Pemilik/Owner (Opsional):</label>
    <select id="id_pemilik" name="id_pemilik">
        <option value="">-- Pilih Owner --</option>
        <?php foreach ($pemilik_list as $pemilik): ?>
        <option value="<?= $pemilik['id_pemilik'] ?>" <?= (($data['id_pemilik'] ?? '') == $pemilik['id_pemilik']) ? 'selected' : '' ?>>
            <?= htmlspecialchars($pemilik['nama_owner']) ?>
        </option>
        <?php endforeach; ?>
    </select>
    
    <label for="jam_buka">Jam Buka:</label>
    <input type="time" id="jam_buka" name="jam_buka" value="<?= htmlspecialchars($data['jam_buka'] ?? '09:00') ?>">
    
    <label for="jam_tutup">Jam Tutup:</label>
    <input type="time" id="jam_tutup" name="jam_tutup" value="<?= htmlspecialchars($data['jam_tutup'] ?? '21:00') ?>">
    
    <label for="link_maps">Link Google Maps (URL):</label>
    <input type="text" id="link_maps" name="link_maps" value="<?= htmlspecialchars($data['link_maps'] ?? '') ?>">
    
    <button type="submit">Simpan Data Toko</button>
</form>