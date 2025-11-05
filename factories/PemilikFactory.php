<?php
// factories/PemilikFactory.php
require_once __DIR__ . '/../config/db.php';

class PemilikFactory {
    private $conn;
    
    // Data dummy realistis untuk pemilik toko skincare
    private $firstNames = ['Siti', 'Dewi', 'Rina', 'Maya', 'Putri', 'Ayu', 'Fitri', 'Linda', 'Novi', 'Wulan', 'Ratna', 'Intan', 'Sari', 'Diah', 'Lina'];
    private $lastNames = ['Permata', 'Cantika', 'Anggraini', 'Lestari', 'Wijaya', 'Kusuma', 'Maharani', 'Puspita', 'Rahayu', 'Safitri'];
    
    public function __construct() {
        global $db_conn;
        $this->conn = $db_conn;
    }
    
    // Create single pemilik
    public function create() {
        $firstName = $this->firstNames[array_rand($this->firstNames)];
        $lastName = $this->lastNames[array_rand($this->lastNames)];
        
        $name = $firstName . ' ' . $lastName;
        $email = strtolower($firstName) . '.' . strtolower($lastName) . rand(1, 99) . '@skincare.id';
        $phone = $this->generateIndonesianPhone();
        
        $stmt = $this->conn->prepare("INSERT INTO pemilik (nama_owner, email_pemilik, kontak_pemilik) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $phone);
        
        if ($stmt->execute()) {
            return $this->conn->insert_id;
        }
        return null;
    }
    
    // Create many pemilik
    public function createMany($count = 20) {
        $ids = [];
        for ($i = 0; $i < $count; $i++) {
            $id = $this->create();
            if ($id) $ids[] = $id;
        }
        return $ids;
    }
    
    // Create pemilik dengan nama spesifik (misalnya untuk owner besar)
    public function createByType($type = 'owner') {
        $firstName = $this->firstNames[array_rand($this->firstNames)];
        $lastName = $this->lastNames[array_rand($this->lastNames)];
        
        if ($type === 'franchise') {
            $name = "PT. " . $lastName . " Beauty Group";
        } elseif ($type === 'personal') {
            $name = $firstName . ' ' . $lastName;
        } else {
            $name = "CV. " . $firstName . ' ' . $lastName;
        }
        
        $email = strtolower(str_replace([' ', '.'], '', $firstName . $lastName)) . rand(100, 999) . '@skincare.id';
        $phone = $this->generateIndonesianPhone();
        
        $stmt = $this->conn->prepare("INSERT INTO pemilik (nama_owner, email_pemilik, kontak_pemilik) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $phone);
        
        if ($stmt->execute()) {
            return $this->conn->insert_id;
        }
        return null;
    }
    
    // Create pemilik dengan data lengkap (untuk testing)
    public function createWithDetails() {
        $id = $this->create();
        
        // Bisa ditambahkan logic untuk insert data tambahan jika ada tabel relasi
        // Untuk sekarang hanya return ID
        
        return $id;
    }
    
    // Helper: Generate Indonesian phone number format
    private function generateIndonesianPhone() {
        $prefixes = ['0812', '0813', '0821', '0822', '0852', '0853', '0856', '0857'];
        $prefix = $prefixes[array_rand($prefixes)];
        $number = str_pad(rand(1000, 9999), 4, '0', STR_PAD_LEFT) . str_pad(rand(1000, 9999), 4, '0', STR_PAD_LEFT);
        return $prefix . $number;
    }
}
?>