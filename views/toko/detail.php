<h3>Detail Toko: <?= htmlspecialchars($toko['nama_toko']) ?></h3>

<p><a href="index.php?c=toko&a=index">← Kembali ke Daftar Toko</a></p>

<div style="border: 1px solid #ccc; padding: 15px; margin-bottom: 20px; background-color: #f9f9f9;">
    <h4>Informasi Dasar</h4>
    <p><strong>Owner:</strong> <?= htmlspecialchars($toko['nama_owner'] ?? 'N/A') ?></p>
    <p><strong>Lokasi:</strong> <?= htmlspecialchars($toko['kecamatan']) ?>, <?= htmlspecialchars($toko['kota']) ?></p>
    <p><strong>Alamat Lengkap:</strong> <?= htmlspecialchars($toko['alamat_lengkap']) ?></p>
    <p><strong>Jam Operasional:</strong> <?= htmlspecialchars($toko['jam_buka']) ?> - <?= htmlspecialchars($toko['jam_tutup']) ?></p>
    
    <?php if (!empty($toko['link_maps'])): ?>
        <p><a href="<?= htmlspecialchars($toko['link_maps']) ?>" target="_blank" class="admin-link">🗺️ Lihat di Google Maps</a></p>
    <?php endif; ?>
</div>

<hr>

<h4>Ulasan Pengguna (<?= count($reviews ?? []) ?> Review)</h4>

<div style="max-height: 400px; overflow-y: auto; padding: 10px; border: 1px solid #eee; margin-bottom: 20px;">
    <?php if (!empty($reviews)): foreach ($reviews as $review): ?>
        <div style="border-bottom: 1px dashed #ddd; padding: 10px 0;">
            <p>
                <strong><?= htmlspecialchars($review['nama_pengguna']) ?></strong> 
                <span class="rating-stars"><?= str_repeat('★', $review['rating']) . str_repeat('☆', 5 - $review['rating']) ?></span>
                <span style="font-size: 0.8em; color: #777;">(<?= date('d M Y', strtotime($review['created_at'])) ?>)</span>
            </p>
            <p><?= nl2br(htmlspecialchars($review['komentar'] ?? '-')) ?></p>
        </div>
    <?php endforeach; else: ?>
        <p>Belum ada ulasan untuk toko ini.</p>
    <?php endif; ?>
</div>

<div style="border: 1px solid #4CAF50; padding: 15px; background-color: #e8f5e9; border-radius: 4px;">
    <h4>Beri Ulasan Anda</h4>
    
    <?php if (isset($_GET['review_error'])): ?>
        <p class="error"><?= htmlspecialchars($_GET['review_error']) ?></p>
    <?php endif; ?>

    <form method="POST" action="index.php?c=toko&a=add_review">
        <input type="hidden" name="id_toko" value="<?= $toko['id_toko'] ?>">

        <label for="nama_pengguna">Nama Anda (Wajib):</label>
        <input type="text" id="nama_pengguna" name="nama_pengguna" required>

        <label for="email_pengguna">Email Anda (Wajib, untuk validasi):</label>
        <input type="email" id="email_pengguna" name="email_pengguna" required>
        
        <label for="rating">Rating (1-5, Wajib):</label>
        <input type="number" id="rating" name="rating" min="1" max="5" required>

        <label for="komentar">Komentar:</label>
        <textarea id="komentar" name="komentar"></textarea>

        <button type="submit">Kirim Ulasan</button>
    </form>
</div>