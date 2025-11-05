<?php
require_once __DIR__ . '/../models/Pemilik_Model.php';
require_once __DIR__ . '/../views/View_Helper.php';
require_once __DIR__ . '/../helpers/Validator.php';
require_once __DIR__ . '/../helpers/Csrf.php';
require_once __DIR__ . '/../helpers/Sanitizer.php';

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
            // CSRF Verification
            Csrf::verifyOrFail($_POST['csrf_token'] ?? '');

            // HAPUS csrf_token dari POST data
            unset($_POST['csrf_token']);
            
            $id = $_POST['id_pemilik'] ?? null;
            
            // Sanitasi input
            $_POST['nama_owner'] = Sanitizer::name($_POST['nama_owner'] ?? '');
            $_POST['kontak_pemilik'] = Sanitizer::phone($_POST['kontak_pemilik'] ?? '');
            $_POST['email_pemilik'] = Sanitizer::email($_POST['email_pemilik'] ?? '');
            
            // Validasi dengan Validator
            $validator = new Validator($_POST);
            $validator->validate('nama_owner', ['required'])
                      ->validate('kontak_pemilik', ['required'])
                      ->validate('email_pemilik', [
                          'required',
                          'email',
                          ['unique' => ['pemilik', 'email_pemilik', $id, 'id_pemilik']]
                      ]);
            
            if ($validator->fails()) {
                View_Helper::render('pemilik/form', [
                    'data' => $_POST,
                    'page_title' => $id ? 'Edit Pemilik' : 'Tambah Pemilik',
                    'error' => $validator->getFirstError()
                ]);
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

    // ========== FITUR BARU: AUTO DELETE OLD ==========
    public function autoDelete() {
        $deleted_count = $this->model->autoDeleteOld(30);
        if (session_status() === PHP_SESSION_NONE) session_start();
        $_SESSION['flash_message'] = "Berhasil menghapus permanen {$deleted_count} record yang sudah dihapus lebih dari 30 hari.";
        header('Location: index.php?c=pemilik&a=recycle');
        exit;
    }

    // ========== FITUR BARU: BULK RESTORE ==========
    public function bulkRestore() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ids = $_POST['selected_ids'] ?? [];
            if (!empty($ids) && is_array($ids)) {
                $count = $this->model->restoreBulk($ids);
                if (session_status() === PHP_SESSION_NONE) session_start();
                $_SESSION['flash_message'] = "Berhasil restore {$count} data.";
            }
        }
        header('Location: index.php?c=pemilik&a=recycle');
        exit;
    }

    // ========== FITUR BARU: BULK DELETE ==========
    public function bulkDelete() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ids = $_POST['selected_ids'] ?? [];
            if (!empty($ids) && is_array($ids)) {
                $count = $this->model->forceDeleteBulk($ids);
                if (session_status() === PHP_SESSION_NONE) session_start();
                $_SESSION['flash_message'] = "Berhasil hapus permanen {$count} data.";
            }
        }
        header('Location: index.php?c=pemilik&a=recycle');
        exit;
    }
}
?>