<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri = trim($uri, '/');

require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/BatDongSanController.php';

$authController = new AuthController();
$batDongSanController = new BatDongSanController();

// Check remember cookie
if (!isset($_SESSION['user_id']) && isset($_COOKIE['remember_token'])) {
    $user = $authController->getUserModel()->getUserByRememberToken($_COOKIE['remember_token']);
    if ($user) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        header('Location: /QLBDS/rd/list');
        exit;
    }
}

if ($uri === 'account/login') {
    $authController->login();
} elseif ($uri === 'account/logout') {
    $authController->logout();
} elseif ($uri === 'account/forgot') {
    $authController->forgotPassword();
} elseif ($uri === 'account/reset' || isset($_GET['token'])) {
    $authController->resetPassword();
} elseif ($uri === 'rd/list') {
    if (isset($_SESSION['user_id'])) {
        require_once __DIR__ . '/views/layouts/header.php';
        require_once __DIR__ . '/views/list_properties.php';
        require_once __DIR__ . '/views/layouts/footer.php';
    } else {
        header('Location: /QLBDS/account/login');
        exit;
    }
} elseif (preg_match('/^detail\/(\d+)$/', $uri, $matches) || ($uri === 'index.php' && $_GET['action'] === 'detail' && isset($_GET['id']))) {
    if (isset($_SESSION['user_id'])) {
        $id = $matches[1] ?? $_GET['id'];
        $batDongSanController->detail($id);
    } else {
        header('Location: /QLBDS/account/login');
        exit;
    }
} elseif ($uri === 'admin/add' || ($uri === 'index.php' && $_GET['action'] === 'add')) {
    if (isset($_SESSION['user_id']) && in_array($_SESSION['role'], ['admin', 'manager'])) {
        $batDongSanController->add();
    } else {
        header('Location: /QLBDS/account/login');
        exit;
    }
} else {
    header('Location: /QLBDS/account/login');
    exit;
}
?>