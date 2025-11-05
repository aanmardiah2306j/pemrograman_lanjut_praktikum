<?php
// index.php
session_start(); // TAMBAHKAN INI DI BARIS PALING ATAS

require_once 'views/View_Helper.php';
require_once 'config/db.php';
require_once 'helpers/Csrf.php'; // Load CSRF helper

// -----------------------------------------------------
// 1. AMBIL PARAMETER DARI URL
// -----------------------------------------------------
$controller_name = $_GET['c'] ?? 'toko';
$action_name = $_GET['a'] ?? 'index';

$controller_class = ucfirst(strtolower($controller_name)) . '_Controller';
$controller_file = 'controllers/' . $controller_class . '.php';

// -----------------------------------------------------
// 2. PROSES ROUTING
// -----------------------------------------------------
if (file_exists($controller_file)) {
    require_once $controller_file;
    
    if (class_exists($controller_class)) {
        $controller = new $controller_class();
        
        if (method_exists($controller, $action_name)) {
            $controller->$action_name();
        } else {
            header("HTTP/1.0 404 Not Found");
            echo "<h1>404 Action Tidak Ditemukan</h1><p>Method '{$action_name}' tidak ada di '{$controller_class}'.</p>";
        }
    } else {
        header("HTTP/1.0 500 Internal Server Error");
        echo "<h1>500 Error: Class Controller tidak valid</h1><p>Class '{$controller_class}' tidak ditemukan dalam file.</p>";
    }
} else {
    header("HTTP/1.0 404 Not Found");
    echo "<h1>404 Controller Tidak Ditemukan</h1><p>File '{$controller_file}' tidak ada.</p>";
}
?>