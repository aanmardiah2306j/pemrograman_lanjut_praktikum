<?php
require_once __DIR__ . '/../models/Toko_Model.php';
require_once __DIR__ . '/../models/Pemilik_Model.php';
require_once __DIR__ . '/../models/Lokasi_Model.php';
require_once __DIR__ . '/../models/Review_Model.php';
require_once __DIR__ . '/../views/View_Helper.php';
require_once __DIR__ . '/../helpers/Validator.php';
require_once __DIR__ . '/../helpers/Csrf.php';
require_once __DIR__ . '/../helpers/Sanitizer.php';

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
            'id_toko' => null, 'nama_toko' => '', 'alamat_lengkap' => '',
            'link_maps' => '',
            'jam_buka' => '09:00', 'jam_tutup' => '21:00', 'id_pemilik' => '',
            'id_lokasi' => ''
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
            // CSRF Verification
            Csrf::verifyOrFail($_POST['csrf_token'] ?? '');

            // HAPUS csrf_token dari POST data
            unset($_POST['csrf_token']);
            
            $id = $_POST['id_toko'] ?? null;
            
            // Sanitasi
            $_POST['nama_toko'] = Sanitizer::string($_POST['nama_toko'] ?? '');
            $_POST['alamat_lengkap'] = Sanitizer::string($_POST['alamat_lengkap'] ?? '');
            
            // Validasi
            $validator = new Validator($_POST);
            $validator->validate('nama_toko', ['required'])
                      ->validate('alamat_lengkap', ['required'])
                      ->validate('id_lokasi', ['required', 'numeric']);
            
            if ($validator->fails()) {
                $pemilik_list = $this->pemilik_model->getAllSimple();
                $lokasi_list = $this->lokasi_model->getAllSimple();
                View_Helper::render('toko/form', [
                    'data' => $_POST,
                    'pemilik_list' => $pemilik_list,
                    'lokasi_list' => $lokasi_list,
                    'page_title' => $id ? 'Edit Data Toko' : 'Rekomendasikan Toko Baru',
                    'error' => $validator->getFirstError()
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

            // Validasi
            $validator = new Validator($data);
            $validator->validate('nama_pengguna', ['required'])
                      ->validate('email_pengguna', ['required', 'email'])
                      ->validate('rating', ['required', 'numeric', ['between' => [1, 5]]]);
            
            if (!$validator->fails()) {
                $this->review_model->save($data);
                header('Location: index.php?c=toko&a=detail&id=' . $id_toko);
                exit;
            } else {
                header('Location: index.php?c=toko&a=detail&id=' . $id_toko . '&review_error=' . urlencode($validator->getFirstError()));
                exit;
            }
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

    public function autoDelete() {
        $deleted_count = $this->model->autoDeleteOld(30);
        $_SESSION['flash_message'] = "Berhasil menghapus permanen {$deleted_count} toko.";
        header('Location: index.php?c=toko&a=recycle');
        exit;
    }

    public function bulkRestore() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ids = $_POST['selected_ids'] ?? [];
            if (!empty($ids) && is_array($ids)) {
                $count = $this->model->restoreBulk($ids);
                $_SESSION['flash_message'] = "Berhasil restore {$count} toko.";
            }
        }
        header('Location: index.php?c=toko&a=recycle');
        exit;
    }

    public function bulkDelete() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ids = $_POST['selected_ids'] ?? [];
            if (!empty($ids) && is_array($ids)) {
                $count = $this->model->forceDeleteBulk($ids);
                $_SESSION['flash_message'] = "Berhasil hapus permanen {$count} toko.";
            }
        }
        header('Location: index.php?c=toko&a=recycle');
        exit;
    }
}
?>