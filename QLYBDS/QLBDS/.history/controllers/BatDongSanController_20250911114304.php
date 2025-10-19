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

    public function delete($bdsId = 0) {
        if ($bdsId <= 0) {
        $_SESSION['flash_error'] = "ID bất động sản không hợp lệ.";
        header('Location: /QLBDS/rd/list');
        exit;
        }

        // Xóa trong DB
        $stmt = $this->db->prepare("DELETE FROM batdongsan WHERE id = ?");
        $success = $stmt->execute([$bdsId]);

        if ($success) {
            $_SESSION['flash_success'] = "Xóa bất động sản thành công!";
        } else {
            $_SESSION['flash_error'] = "Không thể xóa bất động sản.";
        }

        header('Location: /QLBDS/rd/list');
        exit;
    }

    public function list() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    // Kiểm tra quyền truy cập
    if (!isset($_SESSION['user_id'])) {
        header('Location: /QLBDS/account/login');
        exit;
    }

    // Lấy và chuẩn hóa tham số lọc
    $filter = $_GET;
    $filter['keyword'] = isset($filter['keyword']) ? trim($filter['keyword']) : '';
    $filter['staId'] = isset($filter['staId']) && is_numeric($filter['staId']) ? (int)$filter['staId'] : '';
    $filter['districtId'] = isset($filter['districtId']) && is_numeric($filter['districtId']) ? (int)$filter['districtId'] : '';
    $filter['mina'] = isset($filter['mina']) && is_numeric($filter['mina']) ? (float)$filter['mina'] : '';
    $filter['maxa'] = isset($filter['maxa']) && is_numeric($filter['maxa']) ? (float)$filter['maxa'] : '';
    $filter['minp'] = isset($filter['minp']) && is_numeric($filter['minp']) ? (float)$filter['minp'] : '';
    $filter['maxp'] = isset($filter['maxp']) && is_numeric($filter['maxp']) ? (float)$filter['maxp'] : '';
    $filter['nfo'] = isset($filter['nfo']) && is_numeric($filter['nfo']) ? (int)$filter['nfo'] : '';
    $filter['nfo2'] = isset($filter['nfo2']) && is_numeric($filter['nfo2']) ? (int)$filter['nfo2'] : '';
    $filter['wb'] = isset($filter['wb']) && is_numeric($filter['wb']) ? (float)$filter['wb'] : '';
    $filter['wb2'] = isset($filter['wb2']) && is_numeric($filter['wb2']) ? (float)$filter['wb2'] : '';
    $filter['ato'] = isset($filter['ato']) ? trim($filter['ato']) : '';

    $page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
    $perPage = 50;

    // Lấy dữ liệu từ model
    $result = $this->batDongSanModel->getFiltered($filter, $page, $perPage);
    $properties = $result['data'];
    $total = $result['total'];
    $totalPages = ceil($total / $perPage);

    // Lấy danh sách quận/huyện, trạng thái, phụ trách
    $quanHuyenList = $this->quanHuyenModel->getAll();
    $trangThaiList = $this->trangThaiModel->getAll();
    $phuTrachList = $this->userModel->getAllAdminManager();
    $isAdminOrManager = isset($_SESSION['role']) && in_array($_SESSION['role'], ['admin', 'manager']);
    $base_url = '/QLBDS';

    // Load view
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

    // public function add() {
    //     if (session_status() === PHP_SESSION_NONE) {
    //         session_start();
    //     }

    //     // Kiểm tra quyền admin/manager
    //     if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['admin', 'manager'])) {
    //         require_once __DIR__ . '/../views/401.php';
    //         return;
    //     }

    //     $quanHuyenList = $this->quanHuyenModel->getAll();
    //     $trangThaiList = $this->trangThaiModel->getAll();

    //     if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    //         $data = [
    //             'diaChi' => $_POST['diaChi'],
    //             'quanHuyen_id' => $_POST['quanHuyen'],
    //             'tenChuNha' => $_POST['tenChuNha'] ?: null,
    //             'soDienThoai' => $_POST['sdtChuNha'] ?: null,
    //             'dienTich' => $_POST['dienTich'],
    //             'soTang' => $_POST['soTang'],
    //             'matTien' => $_POST['matTien'],
    //             'giaThue' => $_POST['giaThue'],
    //             'hoaHong' => $_POST['hoaHong'] ?: 0,
    //             'thongTin' => $_POST['thongTin'] ?: null,
    //             'trangThai_id' => $_POST['trangThai'] === 'con_hang' ? 1 : 2,
    //             'cheDoHienThi' => $_POST['cheDoHienThi'],
    //             'nguonHang' => 'Admin'
    //         ];

    //         $errors = $this->validate($data);
    //         if (empty($errors)) {
    //             $batDongSanId = $this->batDongSanModel->create($data);
    //             if ($batDongSanId) {
    //                 if (!empty($_FILES['images']['name'][0])) {
    //                     $uploadDir = __DIR__ . '/../public/uploads/rd/imgs/' . date('Ymd') . '/';
    //                     if (!is_dir($uploadDir)) {
    //                         mkdir($uploadDir, 0777, true);
    //                     }
    //                     foreach ($_FILES['images']['tmp_name'] as $key => $tmpName) {
    //                         $fileName = uniqid() . '.' . pathinfo($_FILES['images']['name'][$key], PATHINFO_EXTENSION);
    //                         $filePath = $uploadDir . $fileName;
    //                         $relativePath = "/QLBDS/public/uploads/rd/imgs/" . date('Ymd') . "/" . $fileName;
    //                         if (move_uploaded_file($tmpName, $filePath)) {
    //                             $this->hinhAnhModel->create($batDongSanId, $relativePath);
    //                         }
    //                     }
    //                 }
    //                 header('Location: /QLBDS/index.php?action=detail&id=' . $batDongSanId);
    //                 exit;
    //             } else {
    //                 echo "Lỗi khi tạo bất động sản.";
    //             }
    //         } else {
    //             require_once __DIR__ . '/../views/layouts/header.php';
    //             echo '<div class="alert alert-danger">' . implode('<br>', $errors) . '</div>';
    //             require_once __DIR__ . '/../views/batdongsan/add.php';
    //             require_once __DIR__ . '/../views/layouts/footer.php';
    //         }
    //     } else {
    //         require_once __DIR__ . '/../views/layouts/header.php';
    //         require_once __DIR__ . '/../views/batdongsan/add.php';
    //         require_once __DIR__ . '/../views/layouts/footer.php';
    //     }
    // }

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


    public function add() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Kiểm tra quyền admin/manager
        if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['admin', 'manager'])) {
            require_once __DIR__ . '/../views/401.php';
            return;
        }

        $errors = [];
        $formData = [];
        $fields = ['diaChi', 'quanHuyen', 'tenChuNha', 'sdtChuNha', 'dienTich', 'soTang', 'matTien', 'giaThue', 'hoaHong', 'trangThai', 'cheDoHienThi', 'thongTin'];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Sanitize and store form data
            foreach ($fields as $field) {
                $formData[$field] = isset($_POST[$field]) ? htmlspecialchars(trim($_POST[$field])) : '';
            }

            // Validate fields
            if (empty($_POST['diaChi'])) {
                $errors['diaChi'] = 'Vui lòng nhập địa chỉ';
            } elseif (strlen($_POST['diaChi']) < 5) {
                $errors['diaChi'] = 'Địa chỉ phải có ít nhất 5 ký tự';
            }

            if (empty($_POST['quanHuyen'])) {
                $errors['quanHuyen'] = 'Vui lòng chọn quận/huyện';
            }

            if (!empty($_POST['tenChuNha']) && strlen($_POST['tenChuNha']) > 100) {
                $errors['tenChuNha'] = 'Tên chủ nhà không được vượt quá 100 ký tự';
            }

            if (!empty($_POST['sdtChuNha']) && !preg_match('/^(\+84|0)\d{9,10}$/', $_POST['sdtChuNha'])) {
                $errors['sdtChuNha'] = 'Số điện thoại không hợp lệ (0912345678 hoặc +84912345678)';
            }

            if (empty($_POST['dienTich'])) {
                $errors['dienTich'] = 'Vui lòng nhập diện tích';
            } elseif (!is_numeric($_POST['dienTich']) || $_POST['dienTich'] < 1) {
                $errors['dienTich'] = 'Diện tích phải là số và lớn hơn 0';
            }

            if (empty($_POST['soTang'])) {
                $errors['soTang'] = 'Vui lòng nhập số tầng';
            } elseif (!ctype_digit($_POST['soTang']) || $_POST['soTang'] < 1) {
                $errors['soTang'] = 'Số tầng phải là số nguyên và >= 1';
            }

            if (empty($_POST['matTien'])) {
                $errors['matTien'] = 'Vui lòng nhập mặt tiền';
            } elseif (!is_numeric($_POST['matTien']) || $_POST['matTien'] < 0.5) {
                $errors['matTien'] = 'Mặt tiền phải là số và >= 0.5m';
            }

            if (empty($_POST['giaThue'])) {
                $errors['giaThue'] = 'Vui lòng nhập giá thuê';
            } elseif (!is_numeric($_POST['giaThue']) || $_POST['giaThue'] < 0.1) {
                $errors['giaThue'] = 'Giá thuê phải là số và > 0';
            }

            if (!empty($_POST['hoaHong']) && (!is_numeric($_POST['hoaHong']) || $_POST['hoaHong'] < 0 || $_POST['hoaHong'] > 100)) {
                $errors['hoaHong'] = 'Hoa hồng phải là số từ 0 đến 100';
            }

            if (empty($_POST['trangThai'])) {
                $errors['trangThai'] = 'Vui lòng chọn trạng thái';
            }

            if (empty($_POST['cheDoHienThi'])) {
                $errors['cheDoHienThi'] = 'Vui lòng chọn chế độ hiển thị';
            }

            // Validate image uploads (if any)
            if (!empty($_FILES['images']['name'][0])) {
                $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
                $max_size = 5 * 1024 * 1024; // 5MB
                foreach ($_FILES['images']['name'] as $key => $name) {
                    if (!empty($name)) {
                        $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
                        if (!in_array($ext, $allowed_extensions)) {
                            $errors['images'] = 'Chỉ cho phép ảnh JPG, JPEG, PNG, GIF';
                            break;
                        }
                        if ($_FILES['images']['size'][$key] > $max_size) {
                            $errors['images'] = 'Mỗi ảnh không được vượt quá 5MB';
                            break;
                        }
                    }
                }
            }

            // If no errors, process the form (e.g., save to database)
            if (empty($errors)) {
                try {
                    $data = [
                        'diaChi' => $formData['diaChi'],
                        'quanHuyen_id' => $formData['quanHuyen'],
                        'tenChuNha' => $formData['tenChuNha'],
                        'soDienThoai' => $formData['sdtChuNha'],
                        'dienTich' => $formData['dienTich'],
                        'soTang' => $formData['soTang'],
                        'matTien' => $formData['matTien'],
                        'giaThue' => $formData['giaThue'],
                        'hoaHong' => $formData['hoaHong'] ?: 0,
                        'trangThai_id' => $formData['trangThai'] === 'con_hang' ? 1 : 2, // Giả định ID 1 là "Còn hàng", 2 là "Hết hàng"
                        'cheDoHienThi' => $formData['cheDoHienThi'],
                        'thongTin' => $formData['thongTin'],
                        'nguonHang' => $_SESSION['fullname'],
                        'ngayTao' => date('Y-m-d H:i:s'),
                        'capNhat' => date('Y-m-d H:i:s'),
                        'user_id' => $_SESSION['user_id']
                    ];

                    $batDongSanId = $this->batDongSanModel->create($data);

                    // Handle file uploads
                    if (!empty($_FILES['images']['name'][0])) {
                        $uploadDir = __DIR__ . '/../public/uploads/rd/imgs/' . date('Ymd') . '/';
                        if (!is_dir($uploadDir)) {
                            mkdir($uploadDir, 0777, true);
                        }
                        foreach ($_FILES['images']['tmp_name'] as $key => $tmp_name) {
                            if ($_FILES['images']['error'][$key] === UPLOAD_ERR_OK) {
                                $fileName = uniqid() . '.' . pathinfo($_FILES['images']['name'][$key], PATHINFO_EXTENSION);
                                $filePath = $uploadDir . $fileName;
                                move_uploaded_file($tmp_name, $filePath);
                                $this->hinhAnhModel->create($batDongSanId, "/QLBDS/public/uploads/rd/imgs/" . date('Ymd') . "/" . $fileName);
                            }
                        }
                    }

                    header('Location: /QLBDS/rd/list');
                    exit;
                } catch (Exception $e) {
                    $errors['general'] = 'Lỗi khi lưu bất động sản: ' . $e->getMessage();
                }
            }
        }

        // Load data for form
        $quanHuyenList = $this->quanHuyenModel->getAll();
        $trangThaiList = $this->trangThaiModel->getAll();
        $base_url = '/QLBDS';

        require_once __DIR__ . '/../views/layouts/header.php';
        require_once __DIR__ . '/../views/batdongsan/add.php';
        require_once __DIR__ . '/../views/layouts/footer.php';
    }
    

public function edit($bdsId = 0) {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    // Kiểm tra quyền truy cập
    if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['admin', 'manager'])) {
        header('Location: /QLBDS/rd/list');
        exit;
    }

    // Lấy ID từ query string
    // $bdsId = isset($_GET['id']) && is_numeric($_GET['id']) ? (int)$_GET['id'] : 0;
    // if ($bdsId <= 0) {
    //     header('Location: /QLBDS/rd/list');
    //     exit;
    // }

    // Khởi tạo biến
    $formData = [];
    $errors = [];
    $images = $this->batDongSanModel->getImages($bdsId);
    $quanHuyenList = $this->quanHuyenModel->getAll();
    $trangThaiList = $this->trangThaiModel->getAll();
    $base_url = '/QLBDS';

    // Xử lý POST (cập nhật dữ liệu)
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        var_dump('POST request received'); // Debug xem có vào POST không
        var_dump($_POST); // Debug dữ liệu POST
        var_dump($_FILES); // Debug dữ liệu file

        $formData = [
            'diaChi' => trim($_POST['diaChi'] ?? ''),
            'quanHuyen' => isset($_POST['quanHuyen']) && is_numeric($_POST['quanHuyen']) ? (int)$_POST['quanHuyen'] : '',
            'tenChuNha' => trim($_POST['tenChuNha'] ?? ''),
            'sdtChuNha' => trim($_POST['sdtChuNha'] ?? ''),
            'dienTich' => isset($_POST['dienTich']) && is_numeric($_POST['dienTich']) ? (float)$_POST['dienTich'] : '',
            'soTang' => isset($_POST['soTang']) && is_numeric($_POST['soTang']) ? (int)$_POST['soTang'] : '',
            'matTien' => isset($_POST['matTien']) && is_numeric($_POST['matTien']) ? (float)$_POST['matTien'] : '',
            'giaThue' => isset($_POST['giaThue']) && is_numeric($_POST['giaThue']) ? (float)$_POST['giaThue'] : '',
            'hoaHong' => isset($_POST['hoaHong']) && is_numeric($_POST['hoaHong']) ? (float)$_POST['hoaHong'] : 0, // Đảm bảo hoaHong không null
            'thongTin' => trim($_POST['thongTin'] ?? ''),
            'trangThai' => $_POST['trangThai'] ?? '',
            'cheDoHienThi' => $_POST['cheDoHienThi'] ?? 'public',
        ];

        // Validate dữ liệu
        if (empty($formData['diaChi'])) {
            $errors['diaChi'] = 'Vui lòng nhập địa chỉ.';
        }
        if (empty($formData['quanHuyen'])) {
            $errors['quanHuyen'] = 'Vui lòng chọn quận/huyện.';
        }
        if (!empty($formData['sdtChuNha']) && !preg_match('/^(\+84|0)\d{9,10}$/', $formData['sdtChuNha'])) {
            $errors['sdtChuNha'] = 'Số điện thoại không hợp lệ.';
        }
        if (empty($formData['dienTich']) || $formData['dienTich'] <= 0) {
            $errors['dienTich'] = 'Diện tích phải lớn hơn 0.';
        }
        if (empty($formData['soTang']) || $formData['soTang'] <= 0) {
            $errors['soTang'] = 'Số tầng phải lớn hơn 0.';
        }
        if (empty($formData['matTien']) || $formData['matTien'] <= 0) {
            $errors['matTien'] = 'Mặt tiền phải lớn hơn 0.';
        }
        if (empty($formData['giaThue']) || $formData['giaThue'] <= 0) {
            $errors['giaThue'] = 'Giá thuê phải lớn hơn 0.';
        }
        if ($formData['hoaHong'] < 0 || $formData['hoaHong'] > 100) {
            $errors['hoaHong'] = 'Hoa hồng phải từ 0 đến 100%.';
        }
        if (empty($formData['trangThai']) || !in_array($formData['trangThai'], ['con_hang', 'het_hang'])) {
            $errors['trangThai'] = 'Vui lòng chọn trạng thái.';
        }
        if (empty($formData['cheDoHienThi']) || !in_array($formData['cheDoHienThi'], ['public', 'private'])) {
            $errors['cheDoHienThi'] = 'Vui lòng chọn chế độ hiển thị.';
        }

        // Debug lỗi validation
        var_dump($errors); // Debug mảng lỗi

        // Nếu không có lỗi, cập nhật dữ liệu
        if (empty($errors)) {
            try {
                $data = [
                    'diaChi' => $formData['diaChi'],
                    'quanHuyen_id' => $formData['quanHuyen'],
                    'tenChuNha' => $formData['tenChuNha'] ?: null,
                    'soDienThoai' => $formData['sdtChuNha'] ?: null,
                    'dienTich' => $formData['dienTich'],
                    'soTang' => $formData['soTang'],
                    'matTien' => $formData['matTien'],
                    'giaThue' => $formData['giaThue'],
                    'hoaHong' => $formData['hoaHong'] ?: 0, // Đảm bảo hoaHong không null
                    'thongTin' => $formData['thongTin'] ?: null,
                    'trangThai_id' => $formData['trangThai'] === 'con_hang' ? 1 : 2,
                    'cheDoHienThi' => $formData['cheDoHienThi'],
                    'capNhat' => date('Y-m-d H:i:s'),
                ];
                var_dump($data); // Debug dữ liệu gửi đến model

                $updated = $this->batDongSanModel->update($bdsId, $data);
                var_dump($updated); // Debug kết quả cập nhật

                if ($updated) {
                    // Thêm ảnh mới (giữ ảnh cũ)
                    $newImages = [];
                    if (!empty($_FILES['images']['name'][0])) {
                        $uploadDir = __DIR__ . '/../public/uploads/rd/imgs/' . date('Ymd') . '/';
                        if (!is_dir($uploadDir)) {
                            mkdir($uploadDir, 0777, true);
                        }
                        foreach ($_FILES['images']['name'] as $key => $name) {
                            if ($_FILES['images']['error'][$key] === UPLOAD_ERR_OK) {
                                $tmpName = $_FILES['images']['tmp_name'][$key];
                                $fileName = uniqid() . '.' . pathinfo($_FILES['images']['name'][$key], PATHINFO_EXTENSION);
                                $filePath = $uploadDir . $fileName;
                                if (move_uploaded_file($tmpName, $filePath)) {
                                    $image_path = "/QLBDS/public/uploads/rd/imgs/" . date('Ymd') . "/" . $fileName;
                                    $newImages[] = ['image_path' => $image_path];
                                } else {
                                    $errors['images'] = 'Lỗi khi tải ảnh lên.';
                                }
                            }
                        }
                        foreach ($newImages as $image) {
                            $this->batDongSanModel->addImage($bdsId, $image['image_path']);
                        }
                    }
                    $_SESSION['message'] = 'Cập nhật bất động sản thành công!';
                    header('Location: /QLBDS/rd/list');
                    exit;
                } else {
                    $errors['general'] = 'Cập nhật thất bại, không có thay đổi nào được lưu.';
                }
            } catch (Exception $e) {
                $errors['general'] = 'Lỗi khi cập nhật bất động sản: ' . $e->getMessage();
            }
        }
        var_dump($errors); // Debug lỗi sau khi xử lý
    } else {
        // GET: Lấy dữ liệu bất động sản để đổ vào form
        $bds = $this->batDongSanModel->getById($bdsId);
        if (!$bds) {
            header('Location: /QLBDS/rd/list');
            exit;
        }
        $formData = [
            'diaChi' => $bds['diaChi'],
            'quanHuyen' => $bds['quanHuyen_id'],
            'tenChuNha' => $bds['tenChuNha'],
            'sdtChuNha' => $bds['soDienThoai'],
            'dienTich' => $bds['dienTich'],
            'soTang' => $bds['soTang'],
            'matTien' => $bds['matTien'],
            'giaThue' => $bds['giaThue'],
            'hoaHong' => $bds['hoaHong'],
            'thongTin' => $bds['thongTin'],
            'trangThai' => $bds['trangThai_id'] == 1 ? 'con_hang' : 'het_hang',
            'cheDoHienThi' => $bds['cheDoHienThi'],
        ];
    }

    // Load view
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

    public function deleteImage() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    // Kiểm tra quyền truy cập
    if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['admin', 'manager'])) {
        echo json_encode(['success' => false, 'message' => 'Không có quyền truy cập']);
        exit;
    }

    $imageId = isset($_POST['imageId']) && is_numeric($_POST['imageId']) ? (int)$_POST['imageId'] : 0;
    if ($imageId <= 0) {
        echo json_encode(['success' => false, 'message' => 'ID ảnh không hợp lệ']);
        exit;
    }

    // Xóa ảnh từ database và file hệ thống
    $image = $this->batDongSanModel->getImageById($imageId);
    if ($image && $this->batDongSanModel->deleteImage($imageId)) {
        $filePath = __DIR__ . '/../public/uploads/' . $image['image_path'];
        if (file_exists($filePath)) {
            unlink($filePath);
        }
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Không tìm thấy hoặc không thể xóa ảnh']);
    }
    exit;
}
}
?>