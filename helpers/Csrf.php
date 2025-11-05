<?php
// helpers/Csrf.php
class Csrf {
    
    // Generate CSRF token
    public static function generate() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        
        return $_SESSION['csrf_token'];
    }
    
    // Generate hidden input field dengan token
    public static function field() {
        $token = self::generate();
        return '<input type="hidden" name="csrf_token" value="' . $token . '">';
    }
    
    // Verifikasi token atau throw 403
    public static function verifyOrFail($token) {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (!isset($_SESSION['csrf_token']) || $token !== $_SESSION['csrf_token']) {
            http_response_code(403);
            die('<h1>403 Forbidden</h1><p>CSRF token tidak valid. Permintaan ditolak.</p>');
        }
        
        return true;
    }
    
    // Verifikasi token (return boolean)
    public static function verify($token) {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        return isset($_SESSION['csrf_token']) && $token === $_SESSION['csrf_token'];
    }
}
?>