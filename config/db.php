<?php

$db_host = 'localhost';
$db_user = 'root';              
$db_pass = '';
$db_name = 'skincare_bpn_app';  


$db_conn = null;


try {
    $db_conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

    if ($db_conn->connect_error) {
        die("Koneksi Database Gagal: " . $db_conn->connect_error);
    }
    
    $db_conn->set_charset("utf8mb4");
    
} catch (Exception $e) {
    die("Error saat inisialisasi koneksi: " . $e->getMessage());
}


?>