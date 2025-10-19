<?php
require_once __DIR__ . '/../models/User.php';

class AuthController {
    private $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    // public function login() {
    //     // Khởi động session nếu chưa có
    //     if (session_status() === PHP_SESSION_NONE) {
    //         session_start();
    //     }

    //     // Nếu đã đăng nhập, chuyển hướng đến danh sách bất động sản
    //     if (isset($_SESSION['user_id'])) {
    //         header('Location: /QLBDS/rd/list');
    //         exit;
    //     }

    //     if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    //         // Kiểm tra CSRF token
    //         if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== ($_SESSION['csrf_token'] ?? '')) {
    //             $error = 'Lỗi bảo mật: CSRF token không hợp lệ.';
    //             // Tạo lại CSRF token cho form mới
    //             $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    //             require_once __DIR__ . '/../views/login.php';
    //             return;
    //         }

    //         // Xóa CSRF token sau khi sử dụng$isAdminOrManager
    //         unset($_SESSION['csrf_token']);

    //         // Lọc và xử lý đầu vào
    //         $identifier = filter_input(INPUT_POST, 'UName', FILTER_SANITIZE_STRING);
    //         $password = filter_input(INPUT_POST, 'Pwd', FILTER_SANITIZE_STRING);
    //         $remember = isset($_POST['ck']) && in_array($_POST['ck'], ['true', 'on', '1']);

    //         if (empty($identifier) || empty($password)) {
    //             $error = 'Vui lòng nhập đầy đủ tên đăng nhập và mật khẩu.';
    //             // Tạo lại CSRF token
    //             $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    //             require_once __DIR__ . '/../views/login.php';
    //             return;
    //         }

    //         $result = $this->userModel->login($identifier, $password);
    //         if (is_array($result) && isset($result['error'])) {
    //             $error = $result['error'];
    //             // Tạo lại CSRF token cho form mới
    //             $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    //             require_once __DIR__ . '/../views/login.php';
    //         } else {
    //             session_regenerate_id(true);
    //             $_SESSION['user_id'] = $result['id'];
    //             $_SESSION['role'] = $result['role'];
    //             $_SESSION['fullname'] = $result['fullname'];

    //             if ($remember) {
    //                 $token = bin2hex(random_bytes(32));
    //                 $this->userModel->setRememberToken($result['id'], $token);
    //                 setcookie('remember_token', $token, time() + 3600 * 24 * 30, '/', '', true, true);
    //             }

    //             header('Location: /QLBDS/rd/list');
    //             exit;
    //         }
    //     } else {
    //         // Kiểm tra cookie nhớ tài khoản
    //         if (isset($_COOKIE['remember_token'])) {
    //             $user = $this->userModel->getUserByRememberToken($_COOKIE['remember_token']);
    //             if ($user) {
    //                 session_regenerate_id(true);
    //                 $_SESSION['user_id'] = $user['id'];
    //                 $_SESSION['role'] = $user['role'];
    //                 $_SESSION['fullname'] = $user['fullname'];
    //                 header('Location: /QLBDS/rd/list');
    //                 exit;
    //             } else {
    //                 // Xóa cookie không hợp lệ
    //                 setcookie('remember_token', '', time() - 3600, '/', '', true, true);
    //             }
    //         }

    //         // Tạo CSRF token cho form GET
    //         $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    //         require_once __DIR__ . '/../views/login.php';
    //     }
    // }

    public function login() {
    // Khởi động session nếu chưa có
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    // Nếu đã đăng nhập → redirect
    if (isset($_SESSION['user_id'])) {
        header('Location: /QLBDS/rd/list');
        exit;
    }

    $error = null;

    // Nếu POST → xử lý đăng nhập
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Kiểm tra CSRF token
        if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== ($_SESSION['csrf_token'] ?? '')) {
            $error = 'Lỗi bảo mật: CSRF token không hợp lệ.';
            // Sinh lại CSRF mới
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            require __DIR__ . '/../views/login.php';
            return;
        }

        // Xóa CSRF token sau khi sử dụng
        unset($_SESSION['csrf_token']);

        // Lọc dữ liệu đầu vào
        $identifier = trim($_POST['UName'] ?? '');
        $password   = trim($_POST['Pwd'] ?? '');
        $remember = isset($_POST['ck']) && $_POST['ck'] === '1'; // chỉ true khi tick

        if ($identifier === '' || $password === '') {
            $error = 'Vui lòng nhập đầy đủ tên đăng nhập và mật khẩu.';
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            require __DIR__ . '/../views/login.php';
            return;
        }

        // Kiểm tra user trong DB
        $result = $this->userModel->login($identifier, $password);
        if (!$result || isset($result['error'])) {
            $error = $result['error'] ?? 'Sai tài khoản hoặc mật khẩu.';
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            require __DIR__ . '/../views/login.php';
            return;
        }

        // Đăng nhập thành công → set session
        session_regenerate_id(true);
        $_SESSION['user_id']   = $result['id'];
        $_SESSION['role']      = $result['role'];
        $_SESSION['fullname']  = $result['fullname'];

        // Nếu có "Remember me"
        if ($remember) {
            $token = bin2hex(random_bytes(32));
            $this->userModel->setRememberToken($result['id'], $token);

            // Cookie 30 ngày
            setcookie(
                'remember_token',
                $token,
                [
                    'expires'  => time() + 3600 * 24 * 30,
                    'path'     => '/',
                    'secure'   => isset($_SERVER['HTTPS']), // chỉ bật nếu có HTTPS
                    'httponly' => true, // chống JS đọc cookie
                    'samesite' => 'Lax'
                ]
            );
        } else {
            // Không tích "Nhớ tài khoản" → xóa token trong DB và cookie
                $this->userModel->clearRememberToken($result['id']);
                setcookie('remember_token', '', [
                    'expires' => time() - 3600,
                    'path' => '/',
                    'secure' => isset($_SERVER['HTTPS']),
                    'httponly' => true,
                    'samesite' => 'Lax'
                ]);
        }

        header('Location: /QLBDS/rd/list');
        exit;
    }

    // Nếu GET → thử auto login bằng remember_token
    if (isset($_COOKIE['remember_token'])) {
        $user = $this->userModel->getUserByRememberToken($_COOKIE['remember_token']);
        if ($user) {
            session_regenerate_id(true);
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['role']      = $user['role'];
            $_SESSION['fullname']  = $user['fullname'];

            header('Location: /QLBDS/rd/list');
            exit;
        } else {
            // Token sai → xóa cookie
            setcookie('remember_token', '', time() - 3600, '/');
        }
    }

    // Tạo CSRF token cho form GET
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    require __DIR__ . '/../views/login.php';
}

// public function login()
// {
//     if (session_status() === PHP_SESSION_NONE) {
//         session_start();
//     }

//     // Nếu đã đăng nhập → redirect
//     if (isset($_SESSION['user_id'])) {
//         header('Location: /QLBDS/rd/list');
//         exit;
//     }

//     $error = null;

//     // Nếu POST → xử lý đăng nhập
//     if ($_SERVER['REQUEST_METHOD'] === 'POST') {
//         // Kiểm tra CSRF token
//         if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== ($_SESSION['csrf_token'] ?? '')) {
//             $error = 'Lỗi bảo mật: CSRF token không hợp lệ.';
//             $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
//             require __DIR__ . '/../views/login.php';
//             return;
//         }

//         // Xóa CSRF token sau khi sử dụng
//         unset($_SESSION['csrf_token']);

//         // Lọc dữ liệu đầu vào
//         $identifier = trim($_POST['UName'] ?? '');
//         $password   = trim($_POST['Pwd'] ?? '');
//         $remember   = isset($_POST['ck']) && $_POST['ck'] === '1'; // chỉ true khi tick

//         if ($identifier === '' || $password === '') {
//             $error = 'Vui lòng nhập đầy đủ tên đăng nhập và mật khẩu.';
//             $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
//             require __DIR__ . '/../views/login.php';
//             return;
//         }

//         // Kiểm tra user trong DB
//         $result = $this->userModel->login($identifier, $password);
//         if (!$result || isset($result['error'])) {
//             $error = $result['error'] ?? 'Sai tài khoản hoặc mật khẩu.';
//             $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
//             require __DIR__ . '/../views/login.php';
//             return;
//         }

//         // Đăng nhập thành công → set session
//         session_regenerate_id(true);
//         $_SESSION['user_id']   = $result['id'];
//         $_SESSION['role']      = $result['role'];
//         $_SESSION['fullname']  = $result['fullname'];

//         // Nếu có "Remember me"
//         if ($remember) {
//             $token = bin2hex(random_bytes(32));
//             $this->userModel->setRememberToken($result['id'], $token);

//             // Cookie 30 ngày
//             setcookie(
//                 'remember_token',
//                 $token,
//                 [
//                     'expires'  => time() + 3600 * 24 * 30,
//                     'path'     => '/',
//                     'secure'   => !empty($_SERVER['HTTPS']), // chỉ bật nếu có HTTPS
//                     'httponly' => true,
//                     'samesite' => 'Lax'
//                 ]
//             );
//         } else {
//             // ❌ Không tick → xoá token nếu còn sót
//             $this->userModel->clearRememberToken($result['id']);
//             setcookie('remember_token', '', time() - 3600, '/');
//         }

//         header('Location: /QLBDS/rd/list');
//         exit;
//     }

//     // Nếu GET → thử auto login bằng remember_token
//     if (isset($_COOKIE['remember_token'])) {
//         $user = $this->userModel->getUserByRememberToken($_COOKIE['remember_token']);
//         if ($user) {
//             session_regenerate_id(true);
//             $_SESSION['user_id']   = $user['id'];
//             $_SESSION['role']      = $user['role'];
//             $_SESSION['fullname']  = $user['fullname'];

//             header('Location: /QLBDS/rd/list');
//             exit;
//         } else {
//             // Token sai → xóa cookie
//             setcookie('remember_token', '', time() - 3600, '/');
//         }
//     }

//     // Tạo CSRF token cho form GET
//     $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
//     require __DIR__ . '/../views/login.php';
// }

    // public function register() {
    //     session_start();
    //     if (isset($_SESSION['user_id'])) {
    //         header('Location: /QLBDS/rd/list');
    //         exit;
    //     }

    //     if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    //         if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] != $_SESSION['csrf_token']) {
    //             die('CSRF token mismatch');
    //         }

    //         $username = filter_input(INPUT_POST, 'username', FILTER_SANITIZE_STRING);
    //         $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    //         $fullname = filter_input(INPUT_POST, 'fullname', FILTER_SANITIZE_STRING);
    //         $password = $_POST['password'];
    //         $confirm_password = $_POST['confirm_password'];

    //         $errors = [];
    //         if (empty($username) || strlen($username) < 3) {
    //             $errors[] = "Tên đăng nhập phải có ít nhất 3 ký tự.";
    //         }
    //         if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    //             $errors[] = "Email không hợp lệ.";
    //         }
    //         if (empty($fullname) || strlen($fullname) < 2) {
    //             $errors[] = "Họ tên phải có ít nhất 2 ký tự.";
    //         }
    //         if (strlen($password) < 6) {
    //             $errors[] = "Mật khẩu phải có ít nhất 6 ký tự.";
    //         }
    //         if ($password !== $confirm_password) {
    //             $errors[] = "Mật khẩu xác nhận không khớp.";
    //         }

    //         if (empty($errors)) {
    //             if ($this->userModel->register($username, $email, $fullname, $password)) {
    //                 $message = "Đăng ký thành công. Vui lòng đăng nhập.";
    //                 require_once __DIR__ . '/../views/login.php';
    //             } else {
    //                 $error = "Lỗi khi đăng ký. Vui lòng thử lại.";
    //                 require_once __DIR__ . '/../views/account/register.php';
    //             }
    //         } else {
    //             $error = implode('<br>', $errors);
    //             require_once __DIR__ . '/../views/account/register.php';
    //         }
    //     } else {
    //         $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    //         require_once __DIR__ . '/../views/account/register.php';
    //     }
    // }

    
    public function register() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    // Chỉ admin mới được thêm tài khoản
    if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
        require_once __DIR__ . '/../views/401.php'; // trang không có quyền
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] != $_SESSION['csrf_token']) {
            die('CSRF token mismatch');
        }

        $username = filter_input(INPUT_POST, 'username', FILTER_SANITIZE_STRING);
        $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
        $fullname = filter_input(INPUT_POST, 'fullname', FILTER_SANITIZE_STRING);
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];
        $role = $_POST['role'] ?? 'user';

        $errors = [];
        if (empty($username) || strlen($username) < 3) {
            $errors[] = "Tên đăng nhập phải có ít nhất 3 ký tự.";
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Email không hợp lệ.";
        }
        if (empty($fullname) || strlen($fullname) < 2) {
            $errors[] = "Họ tên phải có ít nhất 2 ký tự.";
        }
        if (strlen($password) < 6) {
            $errors[] = "Mật khẩu phải có ít nhất 6 ký tự.";
        }
        if ($password !== $confirm_password) {
            $errors[] = "Mật khẩu xác nhận không khớp.";
        }
        if (!in_array($role, ['admin','manager','user'])) {
            $errors[] = "Vai trò không hợp lệ.";
        }

        if (empty($errors)) {
            if ($this->userModel->register($username, $email, $fullname, $password, $role)) {
                $message = "Tạo tài khoản thành công.";
                require_once __DIR__ . '/../views/account/user_add.php';
            } else {
                $error = "Lỗi khi thêm tài khoản. Vui lòng thử lại.";
                require_once __DIR__ . '/../views/account/user_add.php';
            }
        } else {
            $error = implode('<br>', $errors);
            require_once __DIR__ . '/../views/account/user_add.php';
        }
    } else {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        require_once __DIR__ . '/../views/account/user_add.php';
    }
}

    public function logout() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    // Nếu có user đang đăng nhập → xóa token trong DB
    if (!empty($_SESSION['user_id'])) {
        $userId = $_SESSION['user_id'];

        // Xóa remember_token trong DB (để token cũ vô hiệu hóa)
        $stmt = Database::getInstance()->getConnection()
            ->prepare("UPDATE users SET remember_token = NULL WHERE id = :id");
        $stmt->bindParam(':id', $userId);
        $stmt->execute();
    }

    // Xóa toàn bộ session
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params["path"],
            $params["domain"],
            $params["secure"],
            $params["httponly"]
        );
    }
    session_destroy();

    // Xóa cookie remember_token ở client
    setcookie('remember_token', '', [
        'expires'  => time() - 3600,
        'path'     => '/',
        'secure'   => isset($_SERVER['HTTPS']),
        'httponly' => true,
        'samesite' => 'Lax'
    ]);

    // Redirect về login
    header('Location: /QLBDS/account/login');
    exit;
}


    public function forgotPassword() {
        session_start();
        if (isset($_SESSION['user_id'])) {
            header('Location: /QLBDS/rd/list');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] != $_SESSION['csrf_token']) {
                die('CSRF token mismatch');
            }
            $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
            if ($this->userModel->generateResetToken($email)) {
                $message = "Link đặt lại mật khẩu đã được gửi tới email của bạn.";
            } else {
                $error = "Email không tồn tại.";
            }
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            require_once __DIR__ . '/../views/forgot_password.php';
        } else {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            require_once __DIR__ . '/../views/forgot_password.php';
        }
    }

    public function changePassword() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Nếu chưa đăng nhập thì chuyển về login
        if (!isset($_SESSION['user_id'])) {
            header("Location: /QLBDS/account/login");
            exit;
        }

        $errors = [];
        $success = "";

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $current_password = $_POST['current_password'] ?? '';
            $new_password = $_POST['new_password'] ?? '';
            $confirm_password = $_POST['confirm_password'] ?? '';

            // Kiểm tra input
            if (strlen($new_password) < 6) {
                $errors[] = "Mật khẩu mới phải có ít nhất 6 ký tự.";
            }
            if ($new_password !== $confirm_password) {
                $errors[] = "Xác nhận mật khẩu không khớp.";
            }

            if (empty($errors)) {
                // Lấy user hiện tại từ DB
                $user = $this->userModel->getUserById($_SESSION['user_id']);
                if ($user && password_verify($current_password, $user['password'])) {
                    
                    // Kiểm tra mật khẩu mới có trùng mật khẩu cũ không
                    if (password_verify($new_password, $user['password'])) {
                        $errors[] = "Mật khẩu mới không được trùng với mật khẩu cũ.";
                    } else {
                        // Update mật khẩu mới
                        $hashed = password_hash($new_password, PASSWORD_BCRYPT);
                        if ($this->userModel->updatePassword($_SESSION['user_id'], $hashed)) {
                            $success = "Đổi mật khẩu thành công!";
                        } else {
                            $errors[] = "Có lỗi xảy ra, vui lòng thử lại.";
                        }
                    }

                } else {
                    $errors[] = "Mật khẩu hiện tại không đúng.";
                }
            }
        }

        require_once __DIR__ . '/../views/account/change_password.php';
    }
}
?>