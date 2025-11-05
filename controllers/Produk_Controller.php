<?php
require_once __DIR__ . '/../models/Produk_Model.php';
require_once __DIR__ . '/../models/Toko_Model.php';
require_once __DIR__ . '/../views/View_Helper.php';
require_once __DIR__ . '/../helpers/Validator.php';
require_once __DIR__ . '/../helpers/Csrf.php';
require_once __DIR__ . '/../helpers/Sanitizer.php';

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
            // CSRF Verification
            Csrf::verifyOrFail($_POST['csrf_token'] ?? '');

            // HAPUS csrf_token dari POST data
            unset($_POST['csrf_token']);
            
            $id = $_POST['id_produk'] ?? null;
            
            // Sanitasi
            $_POST['nama_produk'] = Sanitizer::string($_POST['nama_produk'] ?? '');
            
            // Validasi
            $validator = new Validator($_POST);
            $validator->validate('nama_produk', ['required'])
                      ->validate('harga', ['required', 'numeric', ['between' => [0, 99999999]]])
                      ->validate('stok', ['required', 'numeric', ['between' => [0, 999999]]]);
            
            if ($validator->fails()) {
                $toko_list = $this->toko_model->getAllSimple();
                View_Helper::render('produk/form', [
                    'data' => $_POST,
                    'toko_list' => $toko_list,
                    'page_title' => $id ? 'Edit Produk' : 'Tambah Produk',
                    'error' => $validator->getFirstError()
                ]);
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

    public function autoDelete() {
        $deleted_count = $this->model->autoDeleteOld(30);
        $_SESSION['flash_message'] = "Berhasil menghapus permanen {$deleted_count} produk.";
        header('Location: index.php?c=produk&a=recycle');
        exit;
    }

    public function bulkRestore() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ids = $_POST['selected_ids'] ?? [];
            if (!empty($ids) && is_array($ids)) {
                $count = $this->model->restoreBulk($ids);
                $_SESSION['flash_message'] = "Berhasil restore {$count} produk.";
            }
        }
        header('Location: index.php?c=produk&a=recycle');
        exit;
    }

    public function bulkDelete() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ids = $_POST['selected_ids'] ?? [];
            if (!empty($ids) && is_array($ids)) {
                $count = $this->model->forceDeleteBulk($ids);
                $_SESSION['flash_message'] = "Berhasil hapus permanen {$count} produk.";
            }
        }
        header('Location: index.php?c=produk&a=recycle');
        exit;
    }
}
?>