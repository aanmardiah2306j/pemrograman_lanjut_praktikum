<?php

require_once 'Base_Model.php';

class Lokasi_Model extends Base_Model {
    public function __construct() {
        parent::__construct('lokasi_toko', 'id_lokasi');
    }
}
?>