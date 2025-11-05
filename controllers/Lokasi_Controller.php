<?php
require_once __DIR__ . '/../models/Lokasi_Model.php';
require_once __DIR__ . '/../views/View_Helper.php';
require_once __DIR__ . '/../helpers/Validator.php';
require_once __DIR__ . '/../helpers/Csrf.php';
require_once __DIR__ . '/../helpers/Sanitizer.php';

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
            // CSRF Verification
            Csrf::verifyOrFail($_POST['csrf_token'] ?? '');

            // HAPUS csrf_token dari POST data
            unset($_POST['csrf_token']);
            
            $id = $_POST['id_lokasi'] ?? null;
            
            // Sanitasi
            $_POST['kecamatan'] = Sanitizer::string($_POST['kecamatan'] ?? '');
            $_POST['kota'] = Sanitizer::string($_POST['kota'] ?? '');
            $_POST['provinsi'] = Sanitizer::string($_POST['provinsi'] ?? '');
            
            // Validasi
            $validator = new Validator($_POST);
            $validator->validate('kecamatan', ['required'])
                      ->validate('kota', ['required'])
                      ->validate('provinsi', ['required']);
            
            if ($validator->fails()) {
                View_Helper::render('lokasi/form', [
                    'data' => $_POST,
                    'page_title' => $id ? 'Edit Lokasi' : 'Tambah Lokasi',
                    'error' => $validator->getFirstError()
                ]);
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

    public function autoDelete() {
        $deleted_count = $this->model->autoDeleteOld(30);
        $_SESSION['flash_message'] = "Berhasil menghapus permanen {$deleted_count} record lokasi.";
        header('Location: index.php?c=lokasi&a=recycle');
        exit;
    }

    public function bulkRestore() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ids = $_POST['selected_ids'] ?? [];
            if (!empty($ids) && is_array($ids)) {
                $count = $this->model->restoreBulk($ids);
                $_SESSION['flash_message'] = "Berhasil restore {$count} lokasi.";
            }
        }
        header('Location: index.php?c=lokasi&a=recycle');
        exit;
    }

    public function bulkDelete() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ids = $_POST['selected_ids'] ?? [];
            if (!empty($ids) && is_array($ids)) {
                $count = $this->model->forceDeleteBulk($ids);
                $_SESSION['flash_message'] = "Berhasil hapus permanen {$count} lokasi.";
            }
        }
        header('Location: index.php?c=lokasi&a=recycle');
        exit;
    }
}
?>