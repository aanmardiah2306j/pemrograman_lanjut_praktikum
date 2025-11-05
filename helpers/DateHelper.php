<?php
// helpers/DateHelper.php
class DateHelper {
    
    // Format tanggal sesuai format yang diinginkan
    public static function format($date, $format = 'd M Y') {
        if (empty($date)) return '-';
        
        try {
            $dt = new DateTime($date);
            return $dt->format($format);
        } catch (Exception $e) {
            return '-';
        }
    }
    
    // Hitung umur dari tanggal lahir
    public static function age($birthdate) {
        if (empty($birthdate)) return 0;
        
        try {
            $birth = new DateTime($birthdate);
            $now = new DateTime();
            $age = $now->diff($birth);
            return $age->y;
        } catch (Exception $e) {
            return 0;
        }
    }
    
    // Format "manusiawi" (2 hari yang lalu)
    public static function diffHuman($date) {
        if (empty($date)) return '-';
        
        try {
            $past = new DateTime($date);
            $now = new DateTime();
            $diff = $now->diff($past);
            
            if ($diff->y > 0) {
                return $diff->y . ' tahun yang lalu';
            } elseif ($diff->m > 0) {
                return $diff->m . ' bulan yang lalu';
            } elseif ($diff->d > 0) {
                return $diff->d . ' hari yang lalu';
            } elseif ($diff->h > 0) {
                return $diff->h . ' jam yang lalu';
            } elseif ($diff->i > 0) {
                return $diff->i . ' menit yang lalu';
            } else {
                return 'Baru saja';
            }
        } catch (Exception $e) {
            return '-';
        }
    }
    
    // Convert ke format MySQL (Y-m-d H:i:s)
    public static function toMysql($date) {
        if (empty($date)) return null;
        
        try {
            $dt = new DateTime($date);
            return $dt->format('Y-m-d H:i:s');
        } catch (Exception $e) {
            return null;
        }
    }
    
    // Cek apakah hari weekend
    public static function isWeekend($date) {
        if (empty($date)) return false;
        
        try {
            $dt = new DateTime($date);
            $dayOfWeek = $dt->format('N'); // 1 (Monday) to 7 (Sunday)
            return ($dayOfWeek == 6 || $dayOfWeek == 7); // Saturday or Sunday
        } catch (Exception $e) {
            return false;
        }
    }
}
?>