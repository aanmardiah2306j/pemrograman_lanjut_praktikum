<?php
// seed.php - Run dari browser: http://localhost/skincare_bpn_app/seed.php

require_once 'config/db.php';
require_once 'factories/PemilikFactory.php';
require_once 'factories/ReviewFactory.php';

echo "<h2>🌱 Seeding Database Toko Skincare...</h2>";

// 1. Seed Lokasi dulu (manual, karena sederhana)
echo "<p>📌 Seeding Lokasi Balikpapan...</p>";
$kecamatanList = ['Balikpapan Utara', 'Balikpapan Timur', 'Balikpapan Selatan', 'Balikpapan Barat', 'Balikpapan Tengah', 'Balikpapan Kota'];
foreach ($kecamatanList as $kec) {
    $stmt = $db_conn->prepare("INSERT IGNORE INTO lokasi_toko (kecamatan, kota, provinsi) VALUES (?, 'Balikpapan', 'Kalimantan Timur')");
    $stmt->bind_param("s", $kec);
    $stmt->execute();
}
echo "<p>✅ Berhasil: " . count($kecamatanList) . " lokasi ditambahkan.</p>";

// 2. Seed 20 Pemilik
echo "<p>📌 Seeding 20 Pemilik Toko...</p>";
$pemilikFactory = new PemilikFactory();
$pemilikIds = $pemilikFactory->createMany(20);
echo "<p>✅ Berhasil: " . count($pemilikIds) . " pemilik ditambahkan.</p>";

// 3. Seed 50 Toko
echo "<p>📌 Seeding 50 Toko Skincare...</p>";
$lokasiIds = [];
$lokasiResult = $db_conn->query("SELECT id_lokasi FROM lokasi_toko WHERE deleted_at IS NULL");
if ($lokasiResult) {
    while ($row = $lokasiResult->fetch_assoc()) {
        $lokasiIds[] = $row['id_lokasi'];
    }
}

if (empty($lokasiIds)) {
    echo "<p>⚠️ Tidak ada lokasi! Tambahkan lokasi dulu.</p>";
} else {
    $tokoNames = [
        'Glow Skincare', 'Radiant Beauty', 'Fresh Face Store', 'Beauty Paradise', 'Skin Haven',
        'Luminous Skin', 'Pure Glow', 'Dewi Beauty', 'Bella Skin Care', 'Aura Beauty Shop',
        'Glowing Skin', 'Beauty Bliss', 'Skin Essentials', 'Natural Glow', 'Beauty Haven',
        'Skincare Plaza', 'Glow Lab', 'Beauty Corner', 'Radiant Skin', 'Fresh Beauty'
    ];
    
    $addresses = [
        'Ruko Boulevard', 'Jl. MT Haryono', 'Jl. Jenderal Sudirman', 'Plaza Balikpapan',
        'Jl. Ahmad Yani', 'Balikpapan Superblock', 'Jl. Marsma R. Iswahyudi',
        'E-Walk Supermall', 'Jl. Soekarno Hatta', 'Big Mall Balikpapan'
    ];
    
    for ($i = 1; $i <= 50; $i++) {
        $namaToko = $tokoNames[array_rand($tokoNames)] . " " . $i;
        $alamat = $addresses[array_rand($addresses)] . " No. " . rand(1, 150) . ", Balikpapan";
        $idLokasi = $lokasiIds[array_rand($lokasiIds)];
        $idPemilik = !empty($pemilikIds) ? $pemilikIds[array_rand($pemilikIds)] : null;
        
        // Jam operasional realistis
        $jamBukaHour = rand(8, 10);
        $jamTutupHour = rand(19, 22);
        $jamBuka = sprintf("%02d:00", $jamBukaHour);
        $jamTutup = sprintf("%02d:00", $jamTutupHour);
        
        $linkMaps = "https://maps.google.com/?q=Toko+Skincare+Balikpapan+" . $i;
        
        $stmt = $db_conn->prepare("INSERT INTO toko_skincare (nama_toko, alamat_lengkap, link_maps, id_lokasi, id_pemilik, jam_buka, jam_tutup) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssiiss", $namaToko, $alamat, $linkMaps, $idLokasi, $idPemilik, $jamBuka, $jamTutup);
        $stmt->execute();
    }
    echo "<p>✅ Berhasil: 50 toko ditambahkan.</p>";
}

// 4. Seed 100 Reviews
echo "<p>📌 Seeding 100 Review Pengguna...</p>";
$reviewFactory = new ReviewFactory();
$reviewIds = $reviewFactory->createMany(100);
echo "<p>✅ Berhasil: " . count($reviewIds) . " review ditambahkan.</p>";

// 5. Bonus: Seed beberapa produk dummy
echo "<p>📌 Seeding Produk Dummy...</p>";
$tokoIdsForProduct = [];
$tokoResult = $db_conn->query("SELECT id_toko FROM toko_skincare WHERE deleted_at IS NULL LIMIT 20");
if ($tokoResult) {
    while ($row = $tokoResult->fetch_assoc()) {
        $tokoIdsForProduct[] = $row['id_toko'];
    }
}

$produkNames = [
    'Serum Vitamin C', 'Moisturizer Hydrating', 'Sunscreen SPF 50', 'Toner BHA/AHA',
    'Cleansing Foam', 'Sleeping Mask', 'Eye Cream', 'Sheet Mask Aloe Vera',
    'Essence Niacinamide', 'Face Wash Acne Care', 'Retinol Serum', 'Lip Balm SPF',
    'Micellar Water', 'Clay Mask', 'Face Oil Rosehip', 'Peeling Gel', 'BB Cream',
    'Cushion Foundation', 'Setting Spray', 'Facial Mist'
];

if (!empty($tokoIdsForProduct)) {
    for ($i = 0; $i < 50; $i++) {
        $namaProduk = $produkNames[array_rand($produkNames)] . " " . rand(1, 99);
        $harga = rand(50, 500) * 1000; // 50rb - 500rb
        $stok = rand(10, 100);
        $idToko = $tokoIdsForProduct[array_rand($tokoIdsForProduct)];
        
        $stmt = $db_conn->prepare("INSERT INTO produk (nama_produk, harga, stok, id_toko) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sdii", $namaProduk, $harga, $stok, $idToko);
        $stmt->execute();
    }
    echo "<p>✅ Berhasil: 50 produk ditambahkan.</p>";
}

echo "<h3>🎉 Seeding Selesai!</h3>";
echo "<p><strong>Summary:</strong></p>";
echo "<ul>
    <li>✅ 6 Lokasi (Kecamatan Balikpapan)</li>
    <li>✅ 20 Pemilik Toko</li>
    <li>✅ 50 Toko Skincare</li>
    <li>✅ 100 Review Pengguna</li>
    <li>✅ 50 Produk Skincare</li>
</ul>";
echo "<p><a href='index.php' style='padding: 10px 20px; background-color: maroon; color: white; text-decoration: none; border-radius: 5px;'>← Kembali ke Aplikasi</a></p>";
?>