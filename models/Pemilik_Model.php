<?php

require_once 'Base_Model.php';

class Pemilik_Model extends Base_Model {
    public function __construct() {
        parent::__construct('pemilik', 'id_pemilik');
    }
}
?>