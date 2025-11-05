<?php
require_once __DIR__ . '/../../helpers/DateHelper.php';
if (session_status() === PHP_SESSION_NONE) session_start();
?>

<h3><?= $page_title ?></h3>

<?php if (isset($_SESSION['flash_message'])): ?>
    <p class="success"><?= htmlspecialchars($_SESSION['flash_message']) ?></p>
    <?php unset($_SESSION['flash_message']); ?>
<?php endif; ?>

<p>
    <a href="index.php?c=toko&a=index">← Kembali ke Daftar Toko</a> | 
    <a href="index.php?c=toko&a=autoDelete" onclick="return confirm('Hapus permanen semua toko yang sudah dihapus lebih dari 30 hari?')" style="color: red;">🗑️ Auto Delete (>30 hari)</a>
</p>

<form method="POST" id="bulkForm">
    <table>
        <thead>
            <tr>
                <th><input type="checkbox" id="selectAll"></th>
                <th>No</th>
                <th>Nama Toko</th>
                <th>Dihapus Pada</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; if (!empty($data)): foreach ($data as $toko): ?>
            <tr>
                <td><input type="checkbox" name="selected_ids[]" value="<?= $toko['id_toko'] ?>" class="rowCheckbox"></td>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($toko['nama_toko']) ?></td>
                <td><?= DateHelper::diffHuman($toko['deleted_at']) ?></td>
                <td>
                    <a href="index.php?c=toko&a=restore&id=<?= $toko['id_toko'] ?>" onclick="return confirm('Yakin ingin memulihkan toko ini?')">Restore</a>
                </td>
            </tr>
            <?php endforeach; else: ?>
            <tr><td colspan="5">Tidak ada data toko di Recycle Bin.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <?php if (!empty($data)): ?>
    <div style="margin-top: 15px;">
        <button type="button" onclick="bulkAction('restore')" style="background-color: green; color: white; padding: 10px 15px; border: none; cursor: pointer; border-radius: 4px;">✓ Restore Selected</button>
        <button type="button" onclick="bulkAction('delete')" style="background-color: red; color: white; padding: 10px 15px; border: none; cursor: pointer; border-radius: 4px;">✗ Hapus Permanen Selected</button>
    </div>
    <?php endif; ?>
</form>

<script>
document.getElementById('selectAll').addEventListener('change', function() {
    const checkboxes = document.querySelectorAll('.rowCheckbox');
    checkboxes.forEach(cb => cb.checked = this.checked);
});

function bulkAction(action) {
    const form = document.getElementById('bulkForm');
    const checkboxes = document.querySelectorAll('.rowCheckbox:checked');
    
    if (checkboxes.length === 0) {
        alert('Pilih minimal 1 toko!');
        return;
    }
    
    if (action === 'restore') {
        if (confirm(`Restore ${checkboxes.length} toko?`)) {
            form.action = 'index.php?c=toko&a=bulkRestore';
            form.submit();
        }
    } else if (action === 'delete') {
        if (confirm(`HAPUS PERMANEN ${checkboxes.length} toko? Tidak bisa dibatalkan!`)) {
            form.action = 'index.php?c=toko&a=bulkDelete';
            form.submit();
        }
    }
}
</script>