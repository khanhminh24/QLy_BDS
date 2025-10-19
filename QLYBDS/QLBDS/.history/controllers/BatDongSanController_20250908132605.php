<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/BatDongSan.php';
require_once __DIR__ . '/../models/QuanHuyen.php';
require_once __DIR__ . '/../models/TrangThai.php';
require_once __DIR__ . '/../models/HinhAnhBatDongSan.php';

class BatDongSanController {
    private $db;
    private $batDongSanModel;
    private $quanHuyenModel;
    private $trangThaiModel;
    private $hinhAnhModel;
    private $userModel; // Giả định bạn có User model để lấy danh sách quản lý

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
        $this->batDongSanModel = new BatDongSan($this->db);
        $this->quanHuyenModel = new QuanHuyen($this->db);
        $this->trangThaiModel = new TrangThai($this->db);
        $this->hinhAnhModel = new HinhAnhBatDongSan($this->db);
        $this->userModel = new User();
    }

    public function getFiltered($filter = [], $page = 1, $perPage = 50) {
        return $this->batDongSanModel->getFiltered($filter, $page, $perPage);
    }

    public function getAll() {
        return $this->getFiltered([], 1, 50); // Gọi getFiltered với filter rỗng
    }

    public function getById($id) {
        return $this->batDongSanModel->getById($id);
    }

    public function create($data, $files) {
        $batDongSanId = $this->batDongSanModel->create($data);
        if ($batDongSanId && !empty($files['images']['name'][0])) {
            $uploadDir = __DIR__ . '/../public/uploads/rd/imgs/' . date('Ymd') . '/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            foreach ($files['images']['tmp_name'] as $key => $tmpName) {
                if ($files['images']['name'][$key]) {
                    $fileName = uniqid() . '.' . pathinfo($files['images']['name'][$key], PATHINFO_EXTENSION);
                    $filePath = $uploadDir . $fileName;
                    $relativePath = "/QLBDS/public/uploads/rd/imgs/" . date('Ymd') . "/" . $fileName;
                    if (move_uploaded_file($tmpName, $filePath)) {
                        $this->hinhAnhModel->create($batDongSanId, $relativePath);
                    }
                }
            }
        }
        return $batDongSanId;
    }

    public function update($id, $data, $files) {
        $success = $this->batDongSanModel->update($id, $data);
        if ($success && !empty($files['images']['name'][0])) {
            $uploadDir = __DIR__ . '/../public/uploads/rd/imgs/' . date('Ymd') . '/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            foreach ($files['images']['tmp_name'] as $key => $tmpName) {
                if ($files['images']['name'][$key]) {
                    $fileName = uniqid() . '.' . pathinfo($files['images']['name'][$key], PATHINFO_EXTENSION);
                    $filePath = $uploadDir . $fileName;
                    $relativePath = "/QLBDS/public/uploads/rd/imgs/" . date('Ymd') . "/" . $fileName;
                    if (move_uploaded_file($tmpName, $filePath)) {
                        $this->hinhAnhModel->create($id, $relativePath);
                    }
                }
            }
        }
        return $success;
    }

    public function delete($id) {
        return $this->batDongSanModel->delete($id);
    }

    public function list() {
        // Khởi động session nếu chưa có
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Lấy filter và page từ query string
        $filter = $_GET;
        $page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
        $perPage = 50;

        // Gọi getFiltered từ chính controller
        $result = $this->getFiltered($filter, $page, $perPage);
        $properties = $result['data'];
        $total = $result['total'];
        $totalPages = ceil($total / $perPage);

        // Lấy danh sách quận huyện, trạng thái và phụ trách
        $quanHuyenList = $this->quanHuyenModel->getAll();
        $trangThaiList = $this->trangThaiModel->getAll();
        $phuTrachList = $this->userModel->getAllAdminManager();


        // Kiểm tra quyền admin/manager
        $isAdminOrManager = isset($_SESSION['role']) && in_array($_SESSION['role'], ['admin', 'manager']);

        // Kiểm tra quyền admin
        $isAdmin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';

        // Định nghĩa base_url
        $base_url = '/QLBDS';

        // Truyền các biến vào view
        require_once __DIR__ . '/../views/layouts/header.php';
        require_once __DIR__ . '/../views/batdongsan/list.php';
        require_once __DIR__ . '/../views/layouts/footer.php';
    }


    public function detail($id) {
        $property = $this->getById($id);
        if (!$property) {
            require_once __DIR__ . '/../views/404.php';
            exit;
        }
        $images = $this->hinhAnhModel->getByBatDongSanId($id);
        require_once __DIR__ . '/../views/layouts/header.php';
        require_once __DIR__ . '/../views/batdongsan/detail.php';
        require_once __DIR__ . '/../views/layouts/footer.php';
    }

    public function getAllQuan() {
        return $this->quanHuyenModel->getAll();
    }

    public function getAllTrangThai() {
        return $this->trangThaiModel->getAll();
    }

    public function add() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Kiểm tra quyền admin/manager
        if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['admin', 'manager'])) {
            require_once __DIR__ . '/../views/401.php';
            return;
        }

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
                'cheDoHienThi' => $_POST['cheDoHienThi'],
                'nguonHang' => 'Admin'
            ];

            $errors = $this->validate($data);
            if (empty($errors)) {
                $batDongSanId = $this->batDongSanModel->create($data);
                if ($batDongSanId) {
                    if (!empty($_FILES['images']['name'][0])) {
                        $uploadDir = __DIR__ . '/../public/uploads/rd/imgs/' . date('Ymd') . '/';
                        if (!is_dir($uploadDir)) {
                            mkdir($uploadDir, 0777, true);
                        }
                        foreach ($_FILES['images']['tmp_name'] as $key => $tmpName) {
                            $fileName = uniqid() . '.' . pathinfo($_FILES['images']['name'][$key], PATHINFO_EXTENSION);
                            $filePath = $uploadDir . $fileName;
                            $relativePath = "/QLBDS/public/uploads/rd/imgs/" . date('Ymd') . "/" . $fileName;
                            if (move_uploaded_file($tmpName, $filePath)) {
                                $this->hinhAnhModel->create($batDongSanId, $relativePath);
                            }
                        }
                    }
                    header('Location: /QLBDS/index.php?action=detail&id=' . $batDongSanId);
                    exit;
                } else {
                    echo "Lỗi khi tạo bất động sản.";
                }
            } else {
                require_once __DIR__ . '/../views/layouts/header.php';
                echo '<div class="alert alert-danger">' . implode('<br>', $errors) . '</div>';
                require_once __DIR__ . '/../views/batdongsan/add.php';
                require_once __DIR__ . '/../views/layouts/footer.php';
            }
        } else {
            require_once __DIR__ . '/../views/layouts/header.php';
            require_once __DIR__ . '/../views/batdongsan/add.php';
            require_once __DIR__ . '/../views/layouts/footer.php';
        }
    }

    // public function add() {
    //     if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    //         $data = [
    //             'diaChi' => $_POST['diaChi'] ?? '',
    //             'quanHuyen_id' => $_POST['quanHuyen'] ?? '',
    //             'tenChuNha' => $_POST['tenChuNha'] ?? null,
    //             'soDienThoai' => $_POST['sdtChuNha'] ?? null,
    //             'dienTich' => $_POST['dienTich'] ?? 0,
    //             'soTang' => $_POST['soTang'] ?? 0,
    //             'matTien' => $_POST['matTien'] ?? 0,
    //             'giaThue' => $_POST['giaThue'] ?? 0,
    //             'hoaHong' => $_POST['hoaHong'] ?? 0,
    //             'thongTin' => $_POST['thongTin'] ?? null,
    //             'trangThai_id' => $_POST['trangThai'] === 'con_hang' ? 1 : ($_POST['trangThai'] === 'het_hang' ? 2 : 0),
    //             'cheDoHienThi' => $_POST['cheDoHienThi'] ?? 'public',
    //             'nguonHang' => $_SESSION['fullname'] ?? 'Admin'
    //         ];
    //         $errors = $this->validate($data);
    //         if (empty($errors)) {
    //             $batDongSanId = $this->create($data, $_FILES);
    //             if ($batDongSanId) {
    //                 header('Location: /QLBDS/rd/list');
    //                 exit;
    //             } else {
    //                 $error = "Lỗi khi tạo bất động sản.";
    //             }
    //         } else {
    //             $error = implode('<br>', $errors);
    //         }
    //     }
    //     $quanHuyenList = $this->quanHuyenModel->getAll();
    //     $trangThaiList = $this->trangThaiModel->getAll();
    //     require_once __DIR__ . '/../views/layouts/header.php';
    //     require_once __DIR__ . '/../views/batdongsan/add.php';
    //     require_once __DIR__ . '/../views/layouts/footer.php';
    // }

    public function edit($id) {
        $property = $this->getById($id);
        if (!$property) {
            require_once __DIR__ . '/../views/404.php';
            exit;
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'diaChi' => $_POST['diaChi'] ?? '',
                'quanHuyen_id' => $_POST['quanHuyen'] ?? '',
                'tenChuNha' => $_POST['tenChuNha'] ?? null,
                'soDienThoai' => $_POST['sdtChuNha'] ?? null,
                'dienTich' => $_POST['dienTich'] ?? 0,
                'soTang' => $_POST['soTang'] ?? 0,
                'matTien' => $_POST['matTien'] ?? 0,
                'giaThue' => $_POST['giaThue'] ?? 0,
                'hoaHong' => $_POST['hoaHong'] ?? 0,
                'thongTin' => $_POST['thongTin'] ?? null,
                'trangThai_id' => $_POST['trangThai'] === 'con_hang' ? 1 : ($_POST['trangThai'] === 'het_hang' ? 2 : 0),
                'cheDoHienThi' => $_POST['cheDoHienThi'] ?? 'public',
                'nguonHang' => $_SESSION['fullname'] ?? 'Admin'
            ];
            $errors = $this->validate($data);
            if (empty($errors)) {
                if ($this->update($id, $data, $_FILES)) {
                    header('Location: /QLBDS/rd/list');
                    exit;
                } else {
                    $error = "Lỗi khi cập nhật bất động sản.";
                }
            } else {
                $error = implode('<br>', $errors);
            }
        }
        $quanHuyenList = $this->quanHuyenModel->getAll();
        $trangThaiList = $this->trangThaiModel->getAll();
        require_once __DIR__ . '/../views/layouts/header.php';
        require_once __DIR__ . '/../views/batdongsan/edit.php';
        require_once __DIR__ . '/../views/layouts/footer.php';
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