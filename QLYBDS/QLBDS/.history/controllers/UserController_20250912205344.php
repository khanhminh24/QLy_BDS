```php
<?php
require_once __DIR__ . '/../models/User.php';

class UserController {
    private $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    public function listUsers() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Kiểm tra quyền admin
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            $_SESSION['flash_error'] = 'Bạn không có quyền truy cập trang này.';
            header('Location: /QLBDS/account/login');
            exit;
        }

        $page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
        $perPage = 50;

        $users = $this->userModel->getAllUsers($page, $perPage);
        $total = $this->userModel->getTotalUsers();
        $totalPages = ceil($total / $perPage);

        $base_url = '/QLBDS';
        $isAdmin = true;

        require_once __DIR__ . '/../views/layouts/header.php';
        require_once __DIR__ . '/../views/users/list.php';
        require_once __DIR__ . '/../views/layouts/footer.php';
    }

    public function changePassword($id) {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Kiểm tra quyền admin
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            $_SESSION['flash_error'] = 'Bạn không có quyền truy cập trang này.';
            header('Location: /QLBDS/account/login');
            exit;
        }

        $user = $this->userModel->getUserById($id);
        if (!$user) {
            $_SESSION['flash_error'] = 'Nhân viên không tồn tại.';
            header('Location: /QLBDS/users/list');
            exit;
        }

        $errors = [];
        $success = "";

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Kiểm tra CSRF token
            if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== ($_SESSION['csrf_token'] ?? '')) {
                $errors[] = 'Lỗi bảo mật: CSRF token không hợp lệ.';
            } else {
                $new_password = $_POST['new_password'] ?? '';
                $confirm_password = $_POST['confirm_password'] ?? '';

                if (strlen($new_password) < 6) {
                    $errors[] = "Mật khẩu mới phải có ít nhất 6 ký tự.";
                }
                if ($new_password !== $confirm_password) {
                    $errors[] = "Xác nhận mật khẩu không khớp.";
                }

                if (empty($errors)) {
                    $hashed = password_hash($new_password, PASSWORD_BCRYPT);
                    if ($this->userModel->updatePassword($id, $hashed)) {
                        $success = "Đổi mật khẩu thành công cho nhân viên " . htmlspecialchars($user['fullname']);
                        $_SESSION['flash_success'] = $success;
                        header('Location: /QLBDS/users/list');
                        exit;
                    } else {
                        $errors[] = "Có lỗi xảy ra khi cập nhật mật khẩu.";
                    }
                }
            }
            // Tạo lại CSRF token cho form
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        } else {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        $base_url = '/QLBDS';

        require_once __DIR__ . '/../views/layouts/header.php';
        require_once __DIR__ . '/../views/users/change_password.php';
        require_once __DIR__ . '/../views/layouts/footer.php';
    }

    public function deleteUser() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Kiểm tra quyền admin
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            echo json_encode(['success' => false, 'message' => 'Chỉ admin mới có quyền xóa nhân viên']);
            exit;
        }

        $userId = isset($_POST['id']) && is_numeric($_POST['id']) ? (int)$_POST['id'] : 0;
        if ($userId <= 0) {
            echo json_encode(['success' => false, 'message' => 'ID nhân viên không hợp lệ']);
            exit;
        }

        if ($userId == $_SESSION['user_id']) {
            echo json_encode(['success' => false, 'message' => 'Không thể xóa tài khoản của chính mình']);
            exit;
        }

        try {
            $deleted = $this->userModel->deleteUser($userId);
            if ($deleted) {
                echo json_encode(['success' => true, 'message' => 'Xóa nhân viên thành công']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Không thể xóa nhân viên']);
            }
        } catch (Exception $e) {
            error_log('Delete user error for ID ' . $userId . ': ' . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'Lỗi khi xóa nhân viên: ' . $e->getMessage()]);
        }
        exit;
    }
}
?>