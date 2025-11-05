<?php

require_once 'Base_Model.php';

class Produk_Model extends Base_Model {

    public function __construct() {
        parent::__construct('produk', 'id_produk');
    }
    

    public function getAllWithRelations() {
        $query = "SELECT
                    pd.*,
                    ts.nama_toko
                  FROM produk pd
                  JOIN toko_skincare ts ON pd.id_toko = ts.id_toko
                  WHERE pd.deleted_at IS NULL";

        $result = $this->conn->query($query);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }
}
?>