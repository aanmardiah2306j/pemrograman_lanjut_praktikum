C:\xampp\htdocs\skincare_bpn_app - Copy\config\db.php
```php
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
```
---

C:\xampp\htdocs\skincare_bpn_app - Copy\controllers\Lokasi_Controller.php
```php
<?php

require_once __DIR__ . '/../models/Lokasi_Model.php';
require_once __DIR__ . '/../views/View_Helper.php';

class Lokasi_Controller {
    private $model;

    public function __construct() {
        $this->model = new Lokasi_Model();
    }

    public function index() {
        $data = $this->model->getAllSimple();
        View_Helper::render('lokasi/daftar', ['data' => $data, 'page_title' => 'Admin: Daftar Lokasi Balikpapan']);
    }

    public function form() {
        $id = $_GET['id'] ?? null;
        $data = $id ? $this->model->getById($id) : ['id_lokasi' => null, 'kecamatan' => '', 'kota' => 'Balikpapan', 'provinsi' => 'Kalimantan Timur'];
        View_Helper::render('lokasi/form', ['data' => $data, 'page_title' => $id ? 'Edit Lokasi' : 'Tambah Lokasi']);
    }

    public function save() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id_lokasi'] ?? null;
            
           
            $error = null;
            if (empty($_POST['kecamatan']) || empty($_POST['kota']) || empty($_POST['provinsi'])) {
                $error = 'Kecamatan, Kota, dan Provinsi wajib diisi!';
            }
            
            if ($error) {
                View_Helper::render('lokasi/form', ['data' => $_POST, 'page_title' => $id ? 'Edit Lokasi' : 'Tambah Lokasi', 'error' => $error]);
                return;
            }
            
            $this->model->save($_POST);
        }
        header('Location: index.php?c=lokasi&a=index');
        exit;
    }

    public function delete() {
        $id = $_GET['id'] ?? null;
        if ($id) { $this->model->softDelete($id); }
        header('Location: index.php?c=lokasi&a=index');
        exit;
    }
    
    public function recycle() {
        $data = $this->model->getDeleted();
        View_Helper::render('lokasi/recycle', ['data' => $data, 'page_title' => 'Admin: Recycle Bin Lokasi']);
    }

    public function restore() {
        $id = $_GET['id'] ?? null;
        if ($id) { $this->model->restore($id); }
        header('Location: index.php?c=lokasi&a=recycle');
        exit;
    }
}
?>
```

---


C:\xampp\htdocs\skincare_bpn_app - Copy\controllers\Pemilik_Controller.php
```php
<?php

require_once __DIR__ . '/../models/Pemilik_Model.php';
require_once __DIR__ . '/../views/View_Helper.php';

class Pemilik_Controller {
    private $model;

    public function __construct() {
        $this->model = new Pemilik_Model();
    }

    public function index() {
        $data = $this->model->getAllSimple();
        View_Helper::render('pemilik/daftar', ['data' => $data, 'page_title' => 'Admin: Daftar Pemilik Skincare']);
    }

    public function form() {
        $id = $_GET['id'] ?? null;
        $data = $id ? $this->model->getById($id) : ['id_pemilik' => null, 'nama_owner' => '', 'kontak_pemilik' => '', 'email_pemilik' => ''];
        View_Helper::render('pemilik/form', ['data' => $data, 'page_title' => $id ? 'Edit Pemilik' : 'Tambah Pemilik']);
    }

    public function save() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id_pemilik'] ?? null;
            
            $error = null;
            if (empty($_POST['nama_owner']) || empty($_POST['kontak_pemilik']) || empty($_POST['email_pemilik'])) {
                $error = 'Nama Owner, Kontak, dan Email wajib diisi!';
            } elseif (!filter_var($_POST['email_pemilik'], FILTER_VALIDATE_EMAIL)) {
                $error = 'Format email tidak valid!';
            }
            
            if ($error) {
                View_Helper::render('pemilik/form', ['data' => $_POST, 'page_title' => $id ? 'Edit Pemilik' : 'Tambah Pemilik', 'error' => $error]);
                return;
            }
            
            $this->model->save($_POST);
        }
        header('Location: index.php?c=pemilik&a=index');
        exit;
    }

    public function delete() {
        $id = $_GET['id'] ?? null;
        if ($id) { $this->model->softDelete($id); }
        header('Location: index.php?c=pemilik&a=index');
        exit;
    }
    
    public function recycle() {
        $data = $this->model->getDeleted();
        View_Helper::render('pemilik/recycle', ['data' => $data, 'page_title' => 'Admin: Recycle Bin Pemilik']);
    }

    public function restore() {
        $id = $_GET['id'] ?? null;
        if ($id) { $this->model->restore($id); }
        header('Location: index.php?c=pemilik&a=recycle');
        exit;
    }
}
?>
```

---


C:\xampp\htdocs\skincare_bpn_app - Copy\controllers\Produk_Controller.php
```php
<?php

require_once __DIR__ . '/../models/Produk_Model.php';
require_once __DIR__ . '/../models/Toko_Model.php';
require_once __DIR__ . '/../views/View_Helper.php';

class Produk_Controller {
    private $model;
    private $toko_model;

    public function __construct() {
        $this->model = new Produk_Model();
        $this->toko_model = new Toko_Model();
    }

    public function index() {
        $data = $this->model->getAllWithRelations();
        View_Helper::render('produk/daftar', ['data' => $data, 'page_title' => 'Admin: Daftar Produk']);
    }

    public function form() {
        $id = $_GET['id'] ?? null;
        $data = $id ? $this->model->getById($id) : ['id_produk' => null, 'nama_produk' => '', 'harga' => '', 'stok' => '', 'id_toko' => ''];
        $toko_list = $this->toko_model->getAllSimple();
        View_Helper::render('produk/form', ['data' => $data, 'toko_list' => $toko_list, 'page_title' => $id ? 'Edit Produk' : 'Tambah Produk']);
    }

    public function save() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id_produk'] ?? null;
            
            
            $error = null;
            if (empty($_POST['nama_produk']) || empty($_POST['harga']) || empty($_POST['stok'])) {
                $error = 'Nama Produk, Harga, dan Stok wajib diisi!';
            } elseif (!is_numeric($_POST['harga']) || !is_numeric($_POST['stok'])) {
                $error = 'Harga dan Stok harus berupa angka yang valid!';
            }
            
            if ($error) {
                $toko_list = $this->toko_model->getAllSimple();
                View_Helper::render('produk/form', ['data' => $_POST, 'toko_list' => $toko_list, 'page_title' => $id ? 'Edit Produk' : 'Tambah Produk', 'error' => $error]);
                return;
            }
            
            $this->model->save($_POST);
        }
        header('Location: index.php?c=produk&a=index');
        exit;
    }

    public function delete() {
        $id = $_GET['id'] ?? null;
        if ($id) { $this->model->softDelete($id); }
        header('Location: index.php?c=produk&a=index');
        exit;
    }
    
    public function recycle() {
        $data = $this->model->getDeleted();
        View_Helper::render('produk/recycle', ['data' => $data, 'page_title' => 'Admin: Recycle Bin Produk']);
    }

    public function restore() {
        $id = $_GET['id'] ?? null;
        if ($id) { $this->model->restore($id); }
        header('Location: index.php?c=produk&a=recycle');
        exit;
    }
}
?>
```

---

C:\xampp\htdocs\skincare_bpn_app - Copy\controllers\Toko_Controller.php
```php
<?php

require_once __DIR__ . '/../models/Toko_Model.php';
require_once __DIR__ . '/../models/Pemilik_Model.php'; 
require_once __DIR__ . '/../models/Lokasi_Model.php';  
require_once __DIR__ . '/../models/Review_Model.php'; 
require_once __DIR__ . '/../views/View_Helper.php';

class Toko_Controller {
    private $model;
    private $pemilik_model;
    private $lokasi_model;
    private $review_model;
    private $records_per_page = 5;

    public function __construct() {
        $this->model = new Toko_Model();
        $this->pemilik_model = new Pemilik_Model();
        $this->lokasi_model = new Lokasi_Model();
        $this->review_model = new Review_Model();
    }


    public function index() {
        $search_query = $_GET['q'] ?? ''; 
        $search_query = trim($search_query);
        
        $current_page = $_GET['page'] ?? 1;
        $current_page = max(1, (int)$current_page); 
        $limit = $this->records_per_page;
        $offset = ($current_page - 1) * $limit;

        $total_records = $this->model->countAllWithRelations($search_query); 
        $total_pages = ceil($total_records / $limit);

        $data = $this->model->getAllWithRelations($limit, $offset, $search_query); 
        
        View_Helper::render('toko/daftar', [
            'data' => $data, 
            'page_title' => 'List Toko Skincare Balikpapan',
            'current_page' => $current_page,
            'total_pages' => $total_pages,
            'q' => $search_query,
        ]);
    }
    
    public function detail() {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header('Location: index.php?c=toko&a=index');
            exit;
        }
        
        $toko = $this->model->getDetailToko($id);
        if (!$toko) {
            header("HTTP/1.0 404 Not Found");
            echo "<h1>404 Toko Tidak Ditemukan</h1>";
            exit;
        }
        
        $reviews = $this->review_model->getReviewsByTokoId($id);
        
        View_Helper::render('toko/detail', [
            'toko' => $toko,
            'reviews' => $reviews,
            'page_title' => 'Detail ' . $toko['nama_toko']
        ]);
    }
    
    public function form() {
        $id = $_GET['id'] ?? null;
        $data = $id ? $this->model->getById($id) : [
            'id_toko' => null, 'nama_toko' => '', 'alamat_lengkap' => '', 'link_maps' => '', 
            'jam_buka' => '09:00', 'jam_tutup' => '21:00', 'id_pemilik' => '', 'id_lokasi' => ''
        ];
        
        $pemilik_list = $this->pemilik_model->getAllSimple(); 
        $lokasi_list = $this->lokasi_model->getAllSimple();
        
        View_Helper::render('toko/form', [
            'data' => $data, 
            'pemilik_list' => $pemilik_list,
            'lokasi_list' => $lokasi_list,
            'page_title' => $id ? 'Edit Data Toko' : 'Rekomendasikan Toko Baru'
        ]);
    }

    public function save() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id_toko'] ?? null;
            
            $error = null;
            if (empty($_POST['nama_toko']) || empty($_POST['alamat_lengkap']) || empty($_POST['id_lokasi'])) {
                $error = 'Nama Toko, Alamat, dan Lokasi wajib diisi!';
            }
            
            if ($error) {
                $pemilik_list = $this->pemilik_model->getAllSimple(); 
                $lokasi_list = $this->lokasi_model->getAllSimple();
                View_Helper::render('toko/form', [
                    'data' => $_POST, 
                    'pemilik_list' => $pemilik_list,
                    'lokasi_list' => $lokasi_list,
                    'page_title' => $id ? 'Edit Data Toko' : 'Rekomendasikan Toko Baru', 
                    'error' => $error
                ]);
                return;
            }
            
            $this->model->save($_POST);
        }
        header('Location: index.php?c=toko&a=index');
        exit;
    }
    
    public function add_review() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id_toko = $_POST['id_toko'] ?? null;
            $data = [
                'id_toko' => $id_toko,
                'nama_pengguna' => $_POST['nama_pengguna'] ?? '',
                'email_pengguna' => $_POST['email_pengguna'] ?? '',
                'rating' => (int)($_POST['rating'] ?? 0),
                'komentar' => $_POST['komentar'] ?? ''
            ];
            
            $error = null;
            if (empty($data['nama_pengguna']) || empty($data['email_pengguna']) || $data['rating'] < 1 || $data['rating'] > 5) {
                $error = "Nama, Email, dan Rating (1-5) wajib diisi.";
            } elseif (!filter_var($data['email_pengguna'], FILTER_VALIDATE_EMAIL)) {
                $error = "Format email tidak valid.";
            }

            if (!$error) {
                $this->review_model->save($data);
            }
            
            header('Location: index.php?c=toko&a=detail&id=' . $id_toko . ($error ? '&review_error=' . urlencode($error) : ''));
            exit;
        }
        header('Location: index.php?c=toko&a=index');
        exit;
    }

    public function delete() {
        $id = $_GET['id'] ?? null;
        if ($id) { $this->model->softDelete($id); }
        header('Location: index.php?c=toko&a=index');
        exit;
    }
    
    public function recycle() {
        $data = $this->model->getDeleted();
        View_Helper::render('toko/recycle', ['data' => $data, 'page_title' => 'Recycle Bin Toko']);
    }

    public function restore() {
        $id = $_GET['id'] ?? null;
        if ($id) { $this->model->restore($id); }
        header('Location: index.php?c=toko&a=recycle');
        exit;
    }
}
?>
```

---


C:\xampp\htdocs\skincare_bpn_app - Copy\models\Base_Model.php
```php
<?php

require_once __DIR__ . '/../config/db.php'; 

abstract class Base_Model {
    protected $conn;
    protected $table_name;
    protected $primary_key;

    public function __construct($table_name, $primary_key) {
        global $db_conn; 
        
        if ($db_conn === null) {

            die("Fatal Error: Koneksi database tidak terinisialisasi. Cek config/db.php.");
        }
        
        $this->conn = $db_conn; 
        $this->table_name = $table_name;
        $this->primary_key = $primary_key;
    }


    public function getAllSimple() {
        $query = "SELECT * FROM $this->table_name WHERE deleted_at IS NULL";
        $result = $this->conn->query($query);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }
    

    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM $this->table_name WHERE $this->primary_key = ? AND deleted_at IS NULL");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    
   
    public function save($data) {
        $id = $data[$this->primary_key] ?? null;
        unset($data[$this->primary_key]);

        $fields = array_keys($data);
        $values = array_values($data);
        

        $types = '';
        foreach($values as $value) {
           
            if (is_int($value) || is_numeric($value)) {
                $types .= 'i';
                $value = (int) $value;
            } else {
                $types .= 's';
            }
        }

        if ($id) {

            $set_clauses = implode(" = ?, ", $fields) . " = ?";
            $query = "UPDATE $this->table_name SET $set_clauses WHERE $this->primary_key = ?";
            
            $stmt = $this->conn->prepare($query);
            $values[] = $id; 
            $types .= 'i';
            
            
            $bind_params = array_merge([$types], $values);
            call_user_func_array([$stmt, 'bind_param'], $this->refValues($bind_params));
        } else {
            
            $placeholders = str_repeat('?,', count($fields) - 1) . '?';
            $field_names = implode(", ", $fields);
            $query = "INSERT INTO $this->table_name ($field_names) VALUES ($placeholders)";

            $stmt = $this->conn->prepare($query);
            
            $bind_params = array_merge([$types], $values);
            call_user_func_array([$stmt, 'bind_param'], $this->refValues($bind_params));
        }

        return $stmt->execute();
    }
    
    
    private function refValues($arr){
        $refs = array();
        foreach($arr as $key => $value)
            $refs[$key] = &$arr[$key];
        return $refs; 
    }

    
    public function softDelete($id) {
        $current_time = date('Y-m-d H:i:s');
        $stmt = $this->conn->prepare("UPDATE $this->table_name SET deleted_at = ? WHERE $this->primary_key = ?");
        $stmt->bind_param("si", $current_time, $id);
        return $stmt->execute();
    }

    
    public function getDeleted() {
        $query = "SELECT * FROM $this->table_name WHERE deleted_at IS NOT NULL";
        $result = $this->conn->query($query);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

   
    public function restore($id) {
        $stmt = $this->conn->prepare("UPDATE $this->table_name SET deleted_at = NULL WHERE $this->primary_key = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
?>
```

---

C:\xampp\htdocs\skincare_bpn_app - Copy\models\Lokasi_Model.php
```php
<?php

require_once 'Base_Model.php';

class Lokasi_Model extends Base_Model {
    public function __construct() {
        parent::__construct('lokasi_toko', 'id_lokasi');
    }
}
?>
```

---

C:\xampp\htdocs\skincare_bpn_app - Copy\models\Pemilik_Model.php
```php
<?php

require_once 'Base_Model.php';

class Pemilik_Model extends Base_Model {
    public function __construct() {
        parent::__construct('pemilik', 'id_pemilik');
    }
}
?>
```

---

C:\xampp\htdocs\skincare_bpn_app - Copy\models\Produk_Model.php
```php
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
```

---

C:\xampp\htdocs\skincare_bpn_app - Copy\models\Review_Model.php
```php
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
```

---

C:\xampp\htdocs\skincare_bpn_app - Copy\models\Toko_Model.php
```php
<?php

require_once 'Base_Model.php';

class Toko_Model extends Base_Model {

    public function __construct() {
        parent::__construct('toko_skincare', 'id_toko');
    }


    public function getAllWithRelations($limit = null, $offset = 0, $search_query = null) {
        $query = "SELECT
                    ts.id_toko,
                    ts.nama_toko,
                    p.nama_owner,
                    lt.kecamatan,
                    lt.kota,

                    IFNULL(AVG(rr.rating), 0) AS rating_rata,
                    COUNT(rr.id_review) AS total_review
                  FROM toko_skincare ts
                  LEFT JOIN pemilik p ON ts.id_pemilik = p.id_pemilik
                  JOIN lokasi_toko lt ON ts.id_lokasi = lt.id_lokasi

                  LEFT JOIN review_rating rr ON ts.id_toko = rr.id_toko AND rr.deleted_at IS NULL
                  WHERE ts.deleted_at IS NULL";
                  

        if (!empty($search_query)) {
             $search_term = "%" . $this->conn->real_escape_string($search_query) . "%";
             $query .= " AND (ts.nama_toko LIKE '$search_term' 
                            OR p.nama_owner LIKE '$search_term' 
                            OR lt.kecamatan LIKE '$search_term')";
        }

        $query .= " GROUP BY ts.id_toko";
        $query .= " ORDER BY ts.nama_toko ASC";

        if ($limit !== null) {
             $query .= " LIMIT " . (int)$limit . " OFFSET " . (int)$offset;
        }

        $result = $this->conn->query($query);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    // Menghitung total record untuk Pagination DENGAN Search
    public function countAllWithRelations($search_query = null) {
        // Query hanya untuk menghitung total baris yang TIDAK dihapus
        $query = "SELECT COUNT(*) 
                  FROM toko_skincare ts
                  LEFT JOIN pemilik p ON ts.id_pemilik = p.id_pemilik
                  JOIN lokasi_toko lt ON ts.id_lokasi = lt.id_lokasi
                  WHERE ts.deleted_at IS NULL";
                  
        if (!empty($search_query)) {
             $search_term = "%" . $this->conn->real_escape_string($search_query) . "%";
             $query .= " AND (ts.nama_toko LIKE '$search_term' 
                            OR p.nama_owner LIKE '$search_term' 
                            OR lt.kecamatan LIKE '$search_term')";
        }

        $result = $this->conn->query($query);
        return $result ? $result->fetch_row()[0] : 0;
    }
    
    // Mendapatkan detail Toko (untuk Halaman Detail)
    public function getDetailToko($id_toko) {
        $stmt = $this->conn->prepare("SELECT
                    ts.*,
                    p.nama_owner,
                    lt.kecamatan,
                    lt.kota
                  FROM toko_skincare ts
                  LEFT JOIN pemilik p ON ts.id_pemilik = p.id_pemilik
                  JOIN lokasi_toko lt ON ts.id_lokasi = lt.id_lokasi
                  WHERE ts.id_toko = ? AND ts.deleted_at IS NULL");
        $stmt->bind_param("i", $id_toko);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
}
?>
```

---

C:\xampp\htdocs\skincare_bpn_app - Copy\views\layouts\footer.php
```php
</div>
    <footer>
        <p style="text-align: center; padding: 10px; margin-top: 20px; border-top: 1px solid #ddd; color: #777;">
            &copy; <?= date('Y') ?> Toko Skincare Balikpapan. | Halaman dirender pada <?= date('Y-m-d H:i:s') ?> WITA
        </p>
    </footer>
</body>
</html>
```

---

C:\xampp\htdocs\skincare_bpn_app - Copy\views\layouts\header.php
```php
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?? 'Direktori Skincare Balikpapan' ?></title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background-color: #f4f4f4; color: #333; }
        .container { width: 90%; max-width: 1200px; margin: 20px auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        header { 
            background-color: maroon; /* UBAH: Hijau ke Maroon */
            color: white; 
            padding: 15px 0; 
            text-align: center; 
            margin-bottom: 20px; 
        }
        header a { color: white; text-decoration: none; padding: 10px 15px; display: inline-block; }
        nav { margin-top: 10px; border-bottom: 1px solid #ddd; padding-bottom: 10px; }
        nav a { margin: 0 10px; }
        nav .admin-link { 
            background-color: maroon; /* UBAH: Biru ke Pink (untuk tombol admin) */
            color: white; 
            padding: 5px 10px; 
            border-radius: 4px; 
            font-size: 0.9em; 
        }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table, th, td { border: 1px solid #ddd; }
        th, td { padding: 12px; text-align: left; }
        th { background-color: #f2f2f2; }
        .error { color: red; background-color: #fdd; padding: 10px; border: 1px solid red; border-radius: 4px; margin-bottom: 15px; }
        .success { color: green; background-color: #dfd; padding: 10px; border: 1px solid green; border-radius: 4px; margin-bottom: 15px; }
        .search-form { display: flex; margin-bottom: 20px; }
        .search-form input[type="text"] { padding: 8px; border: 1px solid #ccc; flex-grow: 1; margin-right: 10px; }
        .search-form button { 
            padding: 8px 15px; 
            background-color: maroon; /* UBAH: Hijau ke Maroon (untuk tombol Cari) */
            color: white; 
            border: none; 
            cursor: pointer; 
            border-radius: 4px; 
        }
        /* Form Styling */
        form label { display: block; margin-top: 10px; font-weight: bold; }
        form input[type="text"], form input[type="number"], form input[type="email"], 
        form input[type="time"], form input[type="date"], form textarea, form select {
            width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ccc; box-sizing: border-box; border-radius: 4px;
        }
        form button[type="submit"] { 
            background-color: burgundy; /* UBAH: Biru ke Pink (untuk tombol Simpan) */
            color: white; 
            padding: 10px 15px; 
            border: none; 
            cursor: pointer; 
            margin-top: 15px; 
            border-radius: 4px; 
        }
        .rating-stars { color: gold; font-size: 1.2em; }
    </style>
</head>
<body>
    <header>
        <h1>Toko Skincare Balikpapan</h1>
        <nav>
            <a href="index.php?c=toko">Daftar Toko</a>
            <a href="index.php?c=toko&a=form">Rekomendasikan Toko</a>
            |
            <a href="index.php?c=pemilik" class="admin-link">Pemilik</a>
            <a href="index.php?c=lokasi" class="admin-link">Lokasi</a>
            <a href="index.php?c=produk" class="admin-link">Produk</a>
        </nav>
    </header>
    <div class="container">

```

---

C:\xampp\htdocs\skincare_bpn_app - Copy\views\lokasi\daftar.php
```php
<h3><?= $page_title ?></h3>
<p><a href="index.php?c=lokasi&a=form">+ Tambah Lokasi</a> | <a href="index.php?c=lokasi&a=recycle" style="color: red; font-size: 0.9em;">Recycle Bin Lokasi</a></p>
<table>
    <thead>
        <tr><th>No</th><th>Kecamatan</th><th>Kota</th><th>Provinsi</th><th>Aksi</th></tr>
    </thead>
    <tbody>
        <?php $no = 1; if (!empty($data)): foreach ($data as $l): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($l['kecamatan']) ?></td>
            <td><?= htmlspecialchars($l['kota']) ?></td>
            <td><?= htmlspecialchars($l['provinsi']) ?></td>
            <td><a href="index.php?c=lokasi&a=form&id=<?= $l['id_lokasi'] ?>">Edit</a> | <a href="index.php?c=lokasi&a=delete&id=<?= $l['id_lokasi'] ?>" onclick="return confirm('Yakin hapus? (Soft Delete)')">Hapus</a></td>
        </tr>
        <?php endforeach; else: ?>
        <tr><td colspan="5">Data Lokasi belum tersedia.</td></tr>
        <?php endif; ?>
    </tbody>
</table>
```

---

C:\xampp\htdocs\skincare_bpn_app - Copy\views\lokasi\form.php
```php
<h3><?= $page_title ?></h3>
<?php if (isset($error)): ?><p class="error"><?= $error ?></p><?php endif; ?>
<form method="POST" action="index.php?c=lokasi&a=save">
    <input type="hidden" name="id_lokasi" value="<?= htmlspecialchars($data['id_lokasi'] ?? '') ?>">
    <label for="kecamatan">Kecamatan (Wajib):</label><input type="text" id="kecamatan" name="kecamatan" value="<?= htmlspecialchars($data['kecamatan'] ?? '') ?>" required>
    <label for="kota">Kota (Wajib):</label><input type="text" id="kota" name="kota" value="<?= htmlspecialchars($data['kota'] ?? 'Balikpapan') ?>" required>
    <label for="provinsi">Provinsi (Wajib):</label><input type="text" id="provinsi" name="provinsi" value="<?= htmlspecialchars($data['provinsi'] ?? 'Kalimantan Timur') ?>" required>
    <button type="submit">Simpan Data Lokasi</button>
</form>
```

---

C:\xampp\htdocs\skincare_bpn_app - Copy\views\lokasi\recycle.php
```php
<h3><?= $page_title ?></h3>
<p><a href="index.php?c=lokasi&a=index">← Kembali ke Daftar Lokasi</a></p>
<table>
    <thead><tr><th>No</th><th>Kecamatan</th><th>Dihapus Pada</th><th>Aksi</th></tr></thead>
    <tbody>
        <?php $no = 1; if (!empty($data)): foreach ($data as $l): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($l['kecamatan']) ?></td>
            <td><?= htmlspecialchars($l['deleted_at']) ?></td>
            <td><a href="index.php?c=lokasi&a=restore&id=<?= $l['id_lokasi'] ?>" onclick="return confirm('Yakin ingin memulihkan data ini?')">Restore</a></td>
        </tr>
        <?php endforeach; else: ?>
        <tr><td colspan="4">Tidak ada data lokasi di Recycle Bin.</td></tr>
        <?php endif; ?>
    </tbody>
</table>
```

---

C:\xampp\htdocs\skincare_bpn_app - Copy\views\pemilik\daftar.php
```php
<h3><?= $page_title ?></h3>
<p><a href="index.php?c=pemilik&a=form">+ Tambah Pemilik</a> | <a href="index.php?c=pemilik&a=recycle" style="color: red; font-size: 0.9em;">Recycle Bin Pemilik</a></p>
<table>
    <thead>
        <tr><th>No</th><th>Nama Owner</th><th>Kontak</th><th>Email</th><th>Aksi</th></tr>
    </thead>
    <tbody>
        <?php $no = 1; if (!empty($data)): foreach ($data as $p): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($p['nama_owner']) ?></td>
            <td><?= htmlspecialchars($p['kontak_pemilik']) ?></td>
            <td><?= htmlspecialchars($p['email_pemilik']) ?></td>
            <td><a href="index.php?c=pemilik&a=form&id=<?= $p['id_pemilik'] ?>">Edit</a> | <a href="index.php?c=pemilik&a=delete&id=<?= $p['id_pemilik'] ?>" onclick="return confirm('Yakin hapus? (Soft Delete)')">Hapus</a></td>
        </tr>
        <?php endforeach; else: ?>
        <tr><td colspan="5">Data Pemilik belum tersedia.</td></tr>
        <?php endif; ?>
    </tbody>
</table>
```

---

C:\xampp\htdocs\skincare_bpn_app - Copy\views\pemilik\form.php
```php
<h3><?= $page_title ?></h3>
<?php if (isset($error)): ?><p class="error"><?= $error ?></p><?php endif; ?>
<form method="POST" action="index.php?c=pemilik&a=save">
    <input type="hidden" name="id_pemilik" value="<?= htmlspecialchars($data['id_pemilik'] ?? '') ?>">
    <label for="nama_owner">Nama Owner (Wajib):</label><input type="text" id="nama_owner" name="nama_owner" value="<?= htmlspecialchars($data['nama_owner'] ?? '') ?>" required>
    <label for="kontak_pemilik">Kontak (Wajib):</label><input type="text" id="kontak_pemilik" name="kontak_pemilik" value="<?= htmlspecialchars($data['kontak_pemilik'] ?? '') ?>" required>
    <label for="email_pemilik">Email (Wajib):</label><input type="email" id="email_pemilik" name="email_pemilik" value="<?= htmlspecialchars($data['email_pemilik'] ?? '') ?>" required>
    <button type="submit">Simpan Data Pemilik</button>
</form>
```

---

C:\xampp\htdocs\skincare_bpn_app - Copy\views\pemilik\recycle.php
```php
<h3><?= $page_title ?></h3>
<p><a href="index.php?c=pemilik&a=index">← Kembali ke Daftar Pemilik</a></p>
<table>
    <thead><tr><th>No</th><th>Nama Owner</th><th>Dihapus Pada</th><th>Aksi</th></tr></thead>
    <tbody>
        <?php $no = 1; if (!empty($data)): foreach ($data as $p): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($p['nama_owner']) ?></td>
            <td><?= htmlspecialchars($p['deleted_at']) ?></td>
            <td><a href="index.php?c=pemilik&a=restore&id=<?= $p['id_pemilik'] ?>" onclick="return confirm('Yakin ingin memulihkan data ini?')">Restore</a></td>
        </tr>
        <?php endforeach; else: ?>
        <tr><td colspan="4">Tidak ada data pemilik di Recycle Bin.</td></tr>
        <?php endif; ?>
    </tbody>
</table>
```

---

C:\xampp\htdocs\skincare_bpn_app - Copy\views\produk\daftar.php
```php
<h3><?= $page_title ?></h3>
<p><a href="index.php?c=produk&a=form">+ Tambah Produk</a> | <a href="index.php?c=produk&a=recycle" style="color: red; font-size: 0.9em;">Recycle Bin Produk</a></p>
<table>
    <thead>
        <tr><th>No</th><th>Nama Produk</th><th>Harga</th><th>Stok</th><th>Toko</th><th>Aksi</th></tr>
    </thead>
    <tbody>
        <?php $no = 1; if (!empty($data)): foreach ($data as $p): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($p['nama_produk']) ?></td>
            <td>Rp<?= number_format($p['harga'], 3, ',', '.') ?></td>
            <td><?= htmlspecialchars($p['stok']) ?></td>
            <td><?= htmlspecialchars($p['nama_toko']) ?></td>
            <td><a href="index.php?c=produk&a=form&id=<?= $p['id_produk'] ?>">Edit</a> | <a href="index.php?c=produk&a=delete&id=<?= $p['id_produk'] ?>" onclick="return confirm('Yakin hapus? (Soft Delete)')">Hapus</a></td>
        </tr>
        <?php endforeach; else: ?>
        <tr><td colspan="6">Data Produk belum tersedia.</td></tr>
        <?php endif; ?>
    </tbody>
</table>
```

---

C:\xampp\htdocs\skincare_bpn_app - Copy\views\produk\form.php
```php
<h3><?= $page_title ?></h3>
<?php if (isset($error)): ?><p class="error"><?= $error ?></p><?php endif; ?>
<form method="POST" action="index.php?c=produk&a=save">
    <input type="hidden" name="id_produk" value="<?= htmlspecialchars($data['id_produk'] ?? '') ?>">

    <label for="id_toko">Toko (Wajib):</label>
    <select id="id_toko" name="id_toko" required>
        <option value="">-- Pilih Toko --</option>
        <?php foreach ($toko_list as $toko): ?>
            <option 
                value="<?= $toko['id_toko'] ?>" 
                <?= (($data['id_toko'] ?? '') == $toko['id_toko']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($toko['nama_toko']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label for="nama_produk">Nama Produk (Wajib):</label><input type="text" id="nama_produk" name="nama_produk" value="<?= htmlspecialchars($data['nama_produk'] ?? '') ?>" required>
    <label for="harga">Harga (Wajib):</label><input type="number" id="harga" name="harga" value="<?= htmlspecialchars($data['harga'] ?? '') ?>" required>
    <label for="stok">Stok (Wajib):</label><input type="number" id="stok" name="stok" value="<?= htmlspecialchars($data['stok'] ?? '') ?>" required>
    <button type="submit">Simpan Data Produk</button>
</form>
```

---

C:\xampp\htdocs\skincare_bpn_app - Copy\views\produk\recycle.php
```php
<h3><?= $page_title ?></h3>
<p><a href="index.php?c=produk&a=index">← Kembali ke Daftar Produk</a></p>
<table>
    <thead><tr><th>No</th><th>Nama Produk</th><th>Dihapus Pada</th><th>Aksi</th></tr></thead>
    <tbody>
        <?php $no = 1; if (!empty($data)): foreach ($data as $p): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($p['nama_produk']) ?></td>
            <td><?= htmlspecialchars($p['deleted_at']) ?></td>
            <td><a href="index.php?c=produk&a=restore&id=<?= $p['id_produk'] ?>" onclick="return confirm('Yakin ingin memulihkan data ini?')">Restore</a></td>
        </tr>
        <?php endforeach; else: ?>
        <tr><td colspan="4">Tidak ada data produk di Recycle Bin.</td></tr>
        <?php endif; ?>
    </tbody>
</table>
```

---

C:\xampp\htdocs\skincare_bpn_app - Copy\views\toko\daftar.php
```php
<h3><?= $page_title ?></h3>

<div class="search-form">
    <form method="GET" action="index.php">
        <input type="hidden" name="c" value="toko">
        <input type="hidden" name="a" value="index">
        <input type="text" name="q" placeholder="Cari Toko/Owner/Kecamatan..." value="<?= htmlspecialchars($q ?? '') ?>">
        <button type="submit">Cari</button>
        <?php if (!empty($q)): ?>
            <a href="index.php?c=toko&a=index" class="admin-link" style="margin-left: 10px;">Reset Pencarian</a>
        <?php endif; ?>
    </form>
</div>

<p>
    <a href="index.php?c=toko&a=form">+ Rekomendasikan Toko Baru</a> | 
    <a href="index.php?c=toko&a=recycle" style="color: red; font-size: 0.9em;">Recycle Bin Toko</a>
</p>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Toko</th>
            <th>Owner</th>
            <th>Lokasi</th>
            <th>Rating Rata-rata</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php $no = (($current_page ?? 1) - 1) * 5 + 1; if (!empty($data)): foreach ($data as $toko): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><a href="index.php?c=toko&a=detail&id=<?= $toko['id_toko'] ?>"><?= htmlspecialchars($toko['nama_toko']) ?></a></td>
            <td><?= htmlspecialchars($toko['nama_owner'] ?? 'N/A') ?></td>
            <td><?= htmlspecialchars($toko['kecamatan']) ?>, <?= htmlspecialchars($toko['kota']) ?></td>
            <td>
                <?php 
                    $rating_val = round($toko['rating_rata'], 1);
                    $stars = str_repeat('★', floor($rating_val)) . str_repeat('☆', 5 - floor($rating_val));
                ?>
                <span class="rating-stars"><?= $stars ?></span> (<?= $rating_val ?> dari <?= $toko['total_review'] ?> review)
            </td>
            <td>
                <a href="index.php?c=toko&a=form&id=<?= $toko['id_toko'] ?>">Edit</a> |
                <a href="index.php?c=toko&a=delete&id=<?= $toko['id_toko'] ?>" onclick="return confirm('Yakin hapus? (Soft Delete)')">Hapus</a>
            </td>
        </tr>
        <?php endforeach; else: ?>
        <tr><td colspan="6">Data Toko belum tersedia atau tidak ditemukan.</td></tr>
        <?php endif; ?>
    </tbody>
</table>

<div style="text-align: center; margin-top: 20px;">
    <?php if (($total_pages ?? 0) > 1): ?>
        <?php if ($current_page > 1): ?>
            <a href="index.php?c=toko&a=index&page=<?= $current_page - 1 ?>&q=<?= $q ?? '' ?>">Prev</a>
        <?php endif; ?>

        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
            <a href="index.php?c=toko&a=index&page=<?= $i ?>&q=<?= $q ?? '' ?>" style="padding: 5px; border: 1px solid #ccc; background-color: <?= $i == $current_page ? '#eee' : 'white' ?>;">
                <?= $i ?>
            </a>
        <?php endfor; ?>

        <?php if ($current_page < $total_pages): ?>
            <a href="index.php?c=toko&a=index&page=<?= $current_page + 1 ?>&q=<?= $q ?? '' ?>">Next</a>
        <?php endif; ?>
    <?php endif; ?>
</div>
```

---

C:\xampp\htdocs\skincare_bpn_app - Copy\views\toko\detail.php
```php
<h3>Detail Toko: <?= htmlspecialchars($toko['nama_toko']) ?></h3>

<p><a href="index.php?c=toko&a=index">← Kembali ke Daftar Toko</a></p>

<div style="border: 1px solid #ccc; padding: 15px; margin-bottom: 20px; background-color: #f9f9f9;">
    <h4>Informasi Dasar</h4>
    <p><strong>Owner:</strong> <?= htmlspecialchars($toko['nama_owner'] ?? 'N/A') ?></p>
    <p><strong>Lokasi:</strong> <?= htmlspecialchars($toko['kecamatan']) ?>, <?= htmlspecialchars($toko['kota']) ?></p>
    <p><strong>Alamat Lengkap:</strong> <?= htmlspecialchars($toko['alamat_lengkap']) ?></p>
    <p><strong>Jam Operasional:</strong> <?= htmlspecialchars($toko['jam_buka']) ?> - <?= htmlspecialchars($toko['jam_tutup']) ?></p>
    
    <?php if (!empty($toko['link_maps'])): ?>
        <p><a href="<?= htmlspecialchars($toko['link_maps']) ?>" target="_blank" class="admin-link">🗺️ Lihat di Google Maps</a></p>
    <?php endif; ?>
</div>

<hr>

<h4>Ulasan Pengguna (<?= count($reviews ?? []) ?> Review)</h4>

<div style="max-height: 400px; overflow-y: auto; padding: 10px; border: 1px solid #eee; margin-bottom: 20px;">
    <?php if (!empty($reviews)): foreach ($reviews as $review): ?>
        <div style="border-bottom: 1px dashed #ddd; padding: 10px 0;">
            <p>
                <strong><?= htmlspecialchars($review['nama_pengguna']) ?></strong> 
                <span class="rating-stars"><?= str_repeat('★', $review['rating']) . str_repeat('☆', 5 - $review['rating']) ?></span>
                <span style="font-size: 0.8em; color: #777;">(<?= date('d M Y', strtotime($review['created_at'])) ?>)</span>
            </p>
            <p><?= nl2br(htmlspecialchars($review['komentar'] ?? '-')) ?></p>
        </div>
    <?php endforeach; else: ?>
        <p>Belum ada ulasan untuk toko ini.</p>
    <?php endif; ?>
</div>

<div style="border: 1px solid #4CAF50; padding: 15px; background-color: #e8f5e9; border-radius: 4px;">
    <h4>Beri Ulasan Anda</h4>
    
    <?php if (isset($_GET['review_error'])): ?>
        <p class="error"><?= htmlspecialchars($_GET['review_error']) ?></p>
    <?php endif; ?>

    <form method="POST" action="index.php?c=toko&a=add_review">
        <input type="hidden" name="id_toko" value="<?= $toko['id_toko'] ?>">

        <label for="nama_pengguna">Nama Anda (Wajib):</label>
        <input type="text" id="nama_pengguna" name="nama_pengguna" required>

        <label for="email_pengguna">Email Anda (Wajib, untuk validasi):</label>
        <input type="email" id="email_pengguna" name="email_pengguna" required>
        
        <label for="rating">Rating (1-5, Wajib):</label>
        <input type="number" id="rating" name="rating" min="1" max="5" required>

        <label for="komentar">Komentar:</label>
        <textarea id="komentar" name="komentar"></textarea>

        <button type="submit">Kirim Ulasan</button>
    </form>
</div>
```

---

C:\xampp\htdocs\skincare_bpn_app - Copy\views\toko\form.php
```php
<h3><?= $page_title ?></h3>

<?php if (isset($error)): ?>
    <p class="error"><?= $error ?></p>
<?php endif; ?>

<form method="POST" action="index.php?c=toko&a=save">
    <input type="hidden" name="id_toko" value="<?= htmlspecialchars($data['id_toko'] ?? '') ?>">

    <label for="nama_toko">Nama Toko (Wajib):</label>
    <input type="text" id="nama_toko" name="nama_toko" value="<?= htmlspecialchars($data['nama_toko'] ?? '') ?>" required>

    <label for="id_lokasi">Lokasi (Kecamatan, Wajib):</label>
    <select id="id_lokasi" name="id_lokasi" required>
        <option value="">-- Pilih Lokasi --</option>
        <?php foreach ($lokasi_list as $lokasi): ?>
            <option 
                value="<?= $lokasi['id_lokasi'] ?>" 
                <?= (($data['id_lokasi'] ?? '') == $lokasi['id_lokasi']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($lokasi['kecamatan']) ?>
            </option>
        <?php endforeach; ?>
    </select>
    
    <label for="alamat_lengkap">Alamat Lengkap (Wajib):</label>
    <textarea id="alamat_lengkap" name="alamat_lengkap" required><?= htmlspecialchars($data['alamat_lengkap'] ?? '') ?></textarea>
    
    <label for="id_pemilik">Pemilik/Owner (Opsional):</label>
    <select id="id_pemilik" name="id_pemilik">
        <option value="">-- Pilih Owner --</option>
        <?php foreach ($pemilik_list as $pemilik): ?>
            <option 
                value="<?= $pemilik['id_pemilik'] ?>" 
                <?= (($data['id_pemilik'] ?? '') == $pemilik['id_pemilik']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($pemilik['nama_owner']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label for="jam_buka">Jam Buka:</label>
    <input type="time" id="jam_buka" name="jam_buka" value="<?= htmlspecialchars($data['jam_buka'] ?? '09:00') ?>">

    <label for="jam_tutup">Jam Tutup:</label>
    <input type="time" id="jam_tutup" name="jam_tutup" value="<?= htmlspecialchars($data['jam_tutup'] ?? '21:00') ?>">

    <label for="link_maps">Link Google Maps (URL):</label>
    <input type="text" id="link_maps" name="link_maps" value="<?= htmlspecialchars($data['link_maps'] ?? '') ?>">

    <button type="submit">Simpan Data Toko</button>
</form>
```

C:\xampp\htdocs\skincare_bpn_app - Copy\views\toko\recycle.php
```php
<h3><?= $page_title ?></h3>

<p><a href="index.php?c=toko&a=index">← Kembali ke Daftar Toko</a></p>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Toko</th>
            <th>Dihapus Pada</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php $no = 1; if (!empty($data)): foreach ($data as $toko): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($toko['nama_toko']) ?></td>
            <td><?= htmlspecialchars($toko['deleted_at']) ?></td>
            <td>
                <a href="index.php?c=toko&a=restore&id=<?= $toko['id_toko'] ?>" onclick="return confirm('Yakin ingin memulihkan data ini?')">Restore</a>
            </td>
        </tr>
        <?php endforeach; else: ?>
        <tr><td colspan="4">Tidak ada data toko di Recycle Bin.</td></tr>
        <?php endif; ?>
    </tbody>
</table>
```

---

C:\xampp\htdocs\skincare_bpn_app - Copy\views\View_Helper.php
```php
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
```

---

C:\xampp\htdocs\skincare_bpn_app - Copy\index.php
```php
<?php
// index.php
require_once 'views/View_Helper.php';
require_once 'config/db.php'; // Pastikan koneksi database terload di awal

// -----------------------------------------------------
// 1. AMBIL PARAMETER DARI URL
// -----------------------------------------------------
// Default controller adalah 'toko'
$controller_name = $_GET['c'] ?? 'toko'; 
// Default action/method adalah 'index'
$action_name = $_GET['a'] ?? 'index';    

// Format nama file dan class (contoh: Toko -> Toko_Controller)
$controller_class = ucfirst(strtolower($controller_name)) . '_Controller';
$controller_file = 'controllers/' . $controller_class . '.php';

// -----------------------------------------------------
// 2. PROSES ROUTING
// -----------------------------------------------------

if (file_exists($controller_file)) {
    require_once $controller_file;

    // Pastikan class controller ada
    if (class_exists($controller_class)) {
        // Inisiasi controller yang diminta
        $controller = new $controller_class();
        
        // Cek apakah method/action ada di controller tersebut
        if (method_exists($controller, $action_name)) {
            // Jalankan method/action
            $controller->$action_name();
        } else {
            // Action/Method tidak ditemukan
            header("HTTP/1.0 404 Not Found");
            echo "<h1>404 Action Tidak Ditemukan</h1><p>Method '{$action_name}' tidak ada di '{$controller_class}'.</p>";
        }
    } else {
        // Class tidak ditemukan (error fatal dalam coding)
        header("HTTP/1.0 500 Internal Server Error");
        echo "<h1>500 Error: Class Controller tidak valid</h1><p>Class '{$controller_class}' tidak ditemukan dalam file.</p>";
    }
} else {
    // Controller file tidak ditemukan
    header("HTTP/1.0 404 Not Found");
    echo "<h1>404 Controller Tidak Ditemukan</h1><p>File '{$controller_file}' tidak ada.</p>";
}
?>
```