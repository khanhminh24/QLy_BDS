<?php
// require_once __DIR__ . '/../config/database.php';
require_once 'config/database.php';
require_once 'models/BatDongSan.php';
require_once 'models/QuanHuyen.php';
require_once 'models/TrangThai.php';
require_once 'models/HinhAnhBatDongSan.php';

class BatDongSanController {
    private $db;
    private $batDongSanModel;
    private $quanHuyenModel;
    private $trangThaiModel;
    private $hinhAnhModel;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getInstance();
        $this->batDongSanModel = new BatDongSan();
        $this->quanHuyenModel = new QuanHuyen();
        $this->trangThaiModel = new TrangThai();
        $this->hinhAnhModel = new HinhAnhBatDongSan();
    }

    public function detail($id) {
        $property = $this->batDongSanModel->getById($id);
        $images = $this->hinhAnhModel->getByBatDongSanId($id);
        require 'views/layouts/main.php';
        require 'views/batdongsan/detail.php';
    }

    public function add() {
        $quanHuyenList = $this->quanHuyenModel->getAll();
        $trangThaiList = $this->trangThaiModel->getAll();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'diaChi' => $_POST['diaChi'],
                'quanHuyen_id' => $_POST['quanHuyen'],
                'tenChuNha' => $_POST['tenChuNha'] ?: null,
                'soDienThoai' => $_POST['sdtChuNha'] ?: null,
                'dienTich' => $_POST['dienTich'],
                'soTang' => $_POST['soTang'],
                'matTien' => $_POST['matTien'],
                'giaThue' => $_POST['giaThue'],
                'hoaHong' => $_POST['hoaHong'] ?: 0,
                'thongTin' => $_POST['thongTin'] ?: null,
                'trangThai_id' => $_POST['trangThai'] === 'con_hang' ? 1 : 2,
                'cheDoHienThi' => $_POST['cheDoHienThi']
            ];

            // Server-side validation
            $errors = $this->validate($data);
            if (empty($errors)) {
                $this->batDongSanModel->create($data);
                $batDongSanId = $this->db->lastInsertId();

                // Handle file uploads
                if (!empty($_FILES['images']['name'][0])) {
                    $uploadDir = "public/uploads/rd/imgs/" . date('Ym') . "/";
                    if (!is_dir($uploadDir)) {
                        mkdir($uploadDir, 0777, true);
                    }
                    foreach ($_FILES['images']['tmp_name'] as $key => $tmpName) {
                        $fileName = uniqid() . '.' . pathinfo($_FILES['images']['name'][$key], PATHINFO_EXTENSION);
                        $filePath = $uploadDir . $fileName;
                        if (move_uploaded_file($tmpName, $filePath)) {
                            $this->hinhAnhModel->create($batDongSanId, $filePath);
                        }
                    }
                }

                header('Location: /rd/list');
                exit;
            }
        }

        require 'views/layouts/main.php';
        require 'views/batdongsan/add.php';
    }

    private function validate($data) {
        $errors = [];
        if (empty($data['diaChi']) || strlen($data['diaChi']) < 5) {
            $errors[] = 'Địa chỉ phải có ít nhất 5 ký tự.';
        }
        if (empty($data['quanHuyen_id'])) {
            $errors[] = 'Vui lòng chọn quận/huyện.';
        }
        if ($data['soDienThoai'] && !preg_match('/^(\+84|0)\d{9,10}$/', $data['soDienThoai'])) {
            $errors[] = 'Số điện thoại không hợp lệ.';
        }
        if ($data['dienTich'] <= 0) {
            $errors[] = 'Diện tích phải lớn hơn 0.';
        }
        if ($data['soTang'] <= 0) {
            $errors[] = 'Số tầng phải lớn hơn hoặc bằng 1.';
        }
        if ($data['matTien'] <= 0.5) {
            $errors[] = 'Mặt tiền phải lớn hơn hoặc bằng 0.5m.';
        }
        if ($data['giaThue'] <= 0) {
            $errors[] = 'Giá thuê phải lớn hơn 0.';
        }
        if ($data['hoaHong'] < 0 || $data['hoaHong'] > 100) {
            $errors[] = 'Hoa hồng phải từ 0 đến 100%.';
        }
        return $errors;
    }
}
?>