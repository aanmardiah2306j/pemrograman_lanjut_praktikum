<?php
// factories/ReviewFactory.php
require_once __DIR__ . '/../config/db.php';

class ReviewFactory {
    private $conn;
    
    // Data dummy untuk reviewer skincare
    private $userNames = [
        'Bella', 'Citra', 'Diana', 'Elvira', 'Fanny', 'Gina', 'Hani', 'Indah', 'Jessica', 'Kirana',
        'Luna', 'Mila', 'Nadia', 'Olivia', 'Putri', 'Qiana', 'Rara', 'Sinta', 'Tasya', 'Una',
        'Vina', 'Winda', 'Xena', 'Yuni', 'Zahra'
    ];
    
    private $positiveComments = [
        'Produk skincare-nya lengkap banget! Dari Korean brand sampai lokal semua ada.',
        'Pelayanannya ramah, konsultasi gratis, cocok buat pemula yang bingung pilih produk.',
        'Harga terjangkau, sering ada promo menarik. Recommended!',
        'Packaging rapi, pengiriman cepat, produk original semua.',
        'Tempatnya bersih dan nyaman, ownernya friendly banget.',
        'Cocok banget buat yang punya kulit sensitif, banyak pilihan hypoallergenic.',
        'Produknya authentic, ada BPOM semua. Aman deh pokoknya!',
        'Fast response kalau chat, helpful banget kasih rekomendasi.',
        'Suka banget sama customer service-nya yang sabar jelasin step by step.',
        'Produknya berkualitas, harga sebanding dengan kualitas. Worth it!'
    ];
    
    private $neutralComments = [
        'Tokonya lumayan lengkap, tapi kadang stok produk tertentu habis.',
        'Pelayanan oke, cuma kadang antri kalau weekend.',
        'Harga standar pasaran, tidak terlalu murah tapi juga tidak mahal.',
        'Tempatnya agak kecil tapi produknya cukup lengkap.',
        'Lumayan bagus untuk toko skincare di daerah ini.'
    ];
    
    private $mixedComments = [
        'Produk bagus, cuma wishlist saya kadang kosong. Semoga restocknya cepat!',
        'Pelayanan ramah, tapi parkir agak susah kalau rame.',
        'Harga oke, pilihan banyak, tapi kadang harus nunggu lama saat weekend.',
        'Overall bagus, cuma harap bisa ada diskon member di masa depan.'
    ];
    
    public function __construct() {
        global $db_conn;
        $this->conn = $db_conn;
    }
    
    // Create single review
    public function create() {
        $tokoIds = $this->getAllTokoIds();
        if (empty($tokoIds)) return null;
        
        $idToko = $tokoIds[array_rand($tokoIds)];
        $name = $this->userNames[array_rand($this->userNames)] . rand(10, 99);
        $email = strtolower(str_replace(' ', '', $name)) . '@gmail.com';
        $rating = rand(3, 5); // Rating realistis 3-5
        
        // Pilih komentar sesuai rating
        if ($rating === 5) {
            $comment = $this->positiveComments[array_rand($this->positiveComments)];
        } elseif ($rating === 4) {
            $commentPool = array_merge($this->positiveComments, $this->mixedComments);
            $comment = $commentPool[array_rand($commentPool)];
        } else {
            $commentPool = array_merge($this->neutralComments, $this->mixedComments);
            $comment = $commentPool[array_rand($commentPool)];
        }
        
        $stmt = $this->conn->prepare("INSERT INTO review_rating (id_toko, nama_pengguna, email_pengguna, rating, komentar) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("issis", $idToko, $name, $email, $rating, $comment);
        
        if ($stmt->execute()) {
            return $this->conn->insert_id;
        }
        return null;
    }
    
    // Create many reviews
    public function createMany($count = 100) {
        $ids = [];
        for ($i = 0; $i < $count; $i++) {
            $id = $this->create();
            if ($id) $ids[] = $id;
        }
        return $ids;
    }
    
    // Create review untuk toko tertentu (untuk testing toko spesifik)
    public function createForToko($tokoId, $count = 5) {
        $ids = [];
        for ($i = 0; $i < $count; $i++) {
            $name = $this->userNames[array_rand($this->userNames)] . rand(10, 99);
            $email = strtolower(str_replace(' ', '', $name)) . '@gmail.com';
            $rating = rand(3, 5);
            
            if ($rating === 5) {
                $comment = $this->positiveComments[array_rand($this->positiveComments)];
            } elseif ($rating === 4) {
                $commentPool = array_merge($this->positiveComments, $this->mixedComments);
                $comment = $commentPool[array_rand($commentPool)];
            } else {
                $comment = $this->neutralComments[array_rand($this->neutralComments)];
            }
            
            $stmt = $this->conn->prepare("INSERT INTO review_rating (id_toko, nama_pengguna, email_pengguna, rating, komentar) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("issis", $tokoId, $name, $email, $rating, $comment);
            
            if ($stmt->execute()) {
                $ids[] = $this->conn->insert_id;
            }
        }
        return $ids;
    }
    
    // Create review dengan rating tertentu (untuk testing rating tinggi/rendah)
    public function createWithRating($rating = 5) {
        $tokoIds = $this->getAllTokoIds();
        if (empty($tokoIds)) return null;
        
        $idToko = $tokoIds[array_rand($tokoIds)];
        $name = $this->userNames[array_rand($this->userNames)] . rand(10, 99);
        $email = strtolower(str_replace(' ', '', $name)) . '@gmail.com';
        
        if ($rating === 5) {
            $comment = $this->positiveComments[array_rand($this->positiveComments)];
        } elseif ($rating === 4) {
            $commentPool = array_merge($this->positiveComments, $this->mixedComments);
            $comment = $commentPool[array_rand($commentPool)];
        } else {
            $comment = $this->neutralComments[array_rand($this->neutralComments)];
        }
        
        $stmt = $this->conn->prepare("INSERT INTO review_rating (id_toko, nama_pengguna, email_pengguna, rating, komentar) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("issis", $idToko, $name, $email, $rating, $comment);
        
        if ($stmt->execute()) {
            return $this->conn->insert_id;
        }
        return null;
    }
    
    // Create review dalam rentang tanggal (simulasi dengan created_at)
    public function createInDateRange($startDate, $endDate, $count = 10) {
        // Simplified: create normal reviews (created_at otomatis)
        // Bisa ditambahkan logic manual insert dengan timestamp custom jika perlu
        return $this->createMany($count);
    }
    
    // Helper: Get all active toko IDs
    private function getAllTokoIds() {
        $result = $this->conn->query("SELECT id_toko FROM toko_skincare WHERE deleted_at IS NULL");
        $ids = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $ids[] = $row['id_toko'];
            }
        }
        return $ids;
    }
}
?>