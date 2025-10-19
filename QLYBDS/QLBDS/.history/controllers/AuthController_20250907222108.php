<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/User.php';

class AuthController {
    private $db;
    private $userModel;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
        $this->userModel = new User();
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $identifier = $_POST['identifier'] ?? '';
            $password = $_POST['password'] ?? '';
            $remember = isset($_POST['remember']);

            $result = $this->userModel->login($identifier, $password);
            if (isset($result['error'])) {
                $error = $result['error'];
                require_once __DIR__ . '/../views/account/login.php';
            } else {
                $_SESSION['user_id'] = $result['id'];
                $_SESSION['fullname'] = $result['fullname'];
                $_SESSION['role'] = $result['role'];
                if ($remember) {
                    $token = bin2hex(random_bytes(16));
                    $this->userModel->setRememberToken($result['id'], $token);
                    setcookie('remember_token', $token, time() + 30 * 24 * 3600, '/');
                }
                header('Location: /QLBDS/rd/list');
                exit;
            }
        } else {
            require_once __DIR__ . '/../views/account/login.php';
        }
    }

    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'] ?? '';
            $email = $_POST['email'] ?? '';
            $fullname = $_POST['fullname'] ?? '';
            $password = $_POST['password'] ?? '';
            $confirm_password = $_POST['confirm_password'] ?? '';

            $errors = [];
            if (empty($username) || strlen($username) < 3) {
                $errors[] = 'Tên đăng nhập phải có ít nhất 3 ký tự.';
            }
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Email không hợp lệ.';
            }
            if (empty($fullname) || strlen($fullname) < 3) {
                $errors[] = 'Họ tên phải có ít nhất 3 ký tự.';
            }
            if (strlen($password) < 6) {
                $errors[] = 'Mật khẩu phải có ít nhất 6 ký tự.';
            }
            if ($password !== $confirm_password) {
                $errors[] = 'Mật khẩu xác nhận không khớp.';
            }

            if (empty($errors)) {
                if ($this->userModel->register($username, $email, $fullname, $password)) {
                    header('Location: /QLBDS/account/login');
                    exit;
                } else {
                    $errors[] = 'Đăng ký thất bại. Vui lòng thử lại.';
                }
            }
            $error = implode('<br>', $errors);
            require_once __DIR__ . '/../views/account/register.php';
        } else {
            require_once __DIR__ . '/../views/account/register.php';
        }
    }

    public function forgotPassword() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            if ($this->userModel->generateResetToken($email)) {
                $message = 'Link đặt lại mật khẩu đã được gửi đến email của bạn.';
            } else {
                $error = 'Email không tồn tại hoặc lỗi khi gửi link.';
            }
            require_once __DIR__ . '/../views/account/forgot_password.php';
        } else {
            require_once __DIR__ . '/../views/account/forgot_password.php';
        }
    }

    public function resetPassword() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $token = $_POST['token'] ?? '';
            $password = $_POST['password'] ?? '';
            $confirm_password = $_POST['confirm_password'] ?? '';

            if ($password !== $confirm_password) {
                $error = 'Mật khẩu xác nhận không khớp.';
            } elseif (strlen($password) < 6) {
                $error = 'Mật khẩu phải có ít nhất 6 ký tự.';
            } elseif ($this->userModel->resetPassword($token, $password)) {
                $message = 'Đặt lại mật khẩu thành công. Vui lòng đăng nhập.';
                require_once __DIR__ . '/../views/account/login.php';
                exit;
            } else {
                $error = 'Token không hợp lệ hoặc đã hết hạn.';
            }
            require_once __DIR__ . '/../views/account/reset_password.php';
        } else {
            $token = $_GET['token'] ?? '';
            require_once __DIR__ . '/../views/account/reset_password.php';
        }
    }

    public function logout() {
        session_destroy();
        setcookie('remember_token', '', time() - 3600, '/');
        header('Location: /QLBDS/account/login');
        exit;
    }
}
?>