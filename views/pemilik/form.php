<h3><?= $page_title ?></h3>
<?php if (isset($error)): ?><p class="error"><?= $error ?></p><?php endif; ?>

<form method="POST" action="index.php?c=pemilik&a=save">
    <?= Csrf::field() ?>
    <input type="hidden" name="id_pemilik" value="<?= htmlspecialchars($data['id_pemilik'] ?? '') ?>">
    
    <label for="nama_owner">Nama Owner (Wajib):</label>
    <input type="text" id="nama_owner" name="nama_owner" value="<?= htmlspecialchars($data['nama_owner'] ?? '') ?>" required>
    
    <label for="kontak_pemilik">Kontak (Wajib):</label>
    <input type="text" id="kontak_pemilik" name="kontak_pemilik" value="<?= htmlspecialchars($data['kontak_pemilik'] ?? '') ?>" required>
    
    <label for="email_pemilik">Email (Wajib):</label>
    <input type="email" id="email_pemilik" name="email_pemilik" value="<?= htmlspecialchars($data['email_pemilik'] ?? '') ?>" required>
    
    <button type="submit">Simpan Data Pemilik</button>
</form>