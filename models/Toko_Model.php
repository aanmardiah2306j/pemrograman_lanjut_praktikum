<?php

require_once 'Base_Model.php';

class Toko_Model extends Base_Model {

    public function __construct() {
        parent::__construct('toko_skincare', 'id_toko');
    }


    public function getAllWithRelations($limit = null, $offset = 0, $search_query = null) {
        $query = "SELECT
                    ts.id_toko,
                    ts.nama_toko,
                    p.nama_owner,
                    lt.kecamatan,
                    lt.kota,

                    IFNULL(AVG(rr.rating), 0) AS rating_rata,
                    COUNT(rr.id_review) AS total_review
                  FROM toko_skincare ts
                  LEFT JOIN pemilik p ON ts.id_pemilik = p.id_pemilik
                  JOIN lokasi_toko lt ON ts.id_lokasi = lt.id_lokasi

                  LEFT JOIN review_rating rr ON ts.id_toko = rr.id_toko AND rr.deleted_at IS NULL
                  WHERE ts.deleted_at IS NULL";
                  

        if (!empty($search_query)) {
             $search_term = "%" . $this->conn->real_escape_string($search_query) . "%";
             $query .= " AND (ts.nama_toko LIKE '$search_term' 
                            OR p.nama_owner LIKE '$search_term' 
                            OR lt.kecamatan LIKE '$search_term')";
        }

        $query .= " GROUP BY ts.id_toko";
        $query .= " ORDER BY ts.nama_toko ASC";

        if ($limit !== null) {
             $query .= " LIMIT " . (int)$limit . " OFFSET " . (int)$offset;
        }

        $result = $this->conn->query($query);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    // Menghitung total record untuk Pagination DENGAN Search
    public function countAllWithRelations($search_query = null) {
        // Query hanya untuk menghitung total baris yang TIDAK dihapus
        $query = "SELECT COUNT(*) 
                  FROM toko_skincare ts
                  LEFT JOIN pemilik p ON ts.id_pemilik = p.id_pemilik
                  JOIN lokasi_toko lt ON ts.id_lokasi = lt.id_lokasi
                  WHERE ts.deleted_at IS NULL";
                  
        if (!empty($search_query)) {
             $search_term = "%" . $this->conn->real_escape_string($search_query) . "%";
             $query .= " AND (ts.nama_toko LIKE '$search_term' 
                            OR p.nama_owner LIKE '$search_term' 
                            OR lt.kecamatan LIKE '$search_term')";
        }

        $result = $this->conn->query($query);
        return $result ? $result->fetch_row()[0] : 0;
    }
    
    // Mendapatkan detail Toko (untuk Halaman Detail)
    public function getDetailToko($id_toko) {
        $stmt = $this->conn->prepare("SELECT
                    ts.*,
                    p.nama_owner,
                    lt.kecamatan,
                    lt.kota
                  FROM toko_skincare ts
                  LEFT JOIN pemilik p ON ts.id_pemilik = p.id_pemilik
                  JOIN lokasi_toko lt ON ts.id_lokasi = lt.id_lokasi
                  WHERE ts.id_toko = ? AND ts.deleted_at IS NULL");
        $stmt->bind_param("i", $id_toko);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
}
?>