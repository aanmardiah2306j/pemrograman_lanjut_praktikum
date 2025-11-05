<?php
// views/View_Helper.php
class View_Helper {
    public static function render($view_name, $data = []) {
        // Ekstrak data menjadi variabel
        extract($data);
        
        // Load header
        include __DIR__ . '/layouts/header.php';
        
        // Load content
        $view_file = __DIR__ . '/' . $view_name . '.php';
        if (file_exists($view_file)) {
            include $view_file;
        } else {
            echo "<h1>View '$view_name' tidak ditemukan.</h1>";
        }
        
        // Load footer
        include __DIR__ . '/layouts/footer.php';
    }
}
?>