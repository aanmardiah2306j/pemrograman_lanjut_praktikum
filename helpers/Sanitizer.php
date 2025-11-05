<?php
// helpers/Sanitizer.php
class Sanitizer {
    
    // Format nomor telepon ke +62-XXX-XXXX-XXXX
    public static function phone($value) {
        if (empty($value)) return '';
        
        // Hapus semua karakter non-digit
        $cleaned = preg_replace('/[^0-9]/', '', $value);
        
        // Ubah awalan 0 menjadi 62
        if (substr($cleaned, 0, 1) === '0') {
            $cleaned = '62' . substr($cleaned, 1);
        }
        
        // Format: +62-XXX-XXXX-XXXX
        if (strlen($cleaned) >= 10) {
            $formatted = '+62-' . substr($cleaned, 2, 3) . '-' . substr($cleaned, 5, 4) . '-' . substr($cleaned, 9);
            return rtrim($formatted, '-');
        }
        
        return '+' . $cleaned;
    }
    
    // Capitalize nama, hapus angka dan karakter spesial
    public static function name($value) {
        if (empty($value)) return '';
        
        // Hapus angka dan karakter spesial, kecuali spasi, titik, dan koma
        $cleaned = preg_replace('/[^a-zA-Z\s\.,]/', '', $value);
        
        // Capitalize setiap kata
        $cleaned = ucwords(strtolower(trim($cleaned)));
        
        // Hapus spasi ganda
        $cleaned = preg_replace('/\s+/', ' ', $cleaned);
        
        return $cleaned;
    }
    
    // Hanya huruf dan angka
    public static function alphanumeric($value) {
        if (empty($value)) return '';
        
        return preg_replace('/[^a-zA-Z0-9]/', '', $value);
    }
    
    // Existing methods (bonus)
    public static function email($value) {
        return filter_var($value, FILTER_SANITIZE_EMAIL);
    }
    
    public static function string($value) {
        return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
    }
}
?>