<?php

require_once 'Base_Model.php';

class Review_Model extends Base_Model {

    public function __construct() {
        parent::__construct('review_rating', 'id_review');
    }
    

    public function getReviewsByTokoId($id_toko) {
        $stmt = $this->conn->prepare("SELECT * FROM review_rating WHERE id_toko = ? AND deleted_at IS NULL ORDER BY created_at DESC");
        $stmt->bind_param("i", $id_toko);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
?>