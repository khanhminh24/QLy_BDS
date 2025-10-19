<?php
session_start();
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/BatDongSanController.php';

$uri = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
$uri = str_replace('QLBDS/', '', $uri);

$authController = new AuthController();
$batDongSanController = new BatDongSanController();
$id = $_GET['id'] ?? null;

if ($uri === 'account/login') {
    $authController->login();
} elseif ($uri === 'account/register') {
    $authController->register();
} elseif ($uri === 'account/logout') {
    $authController->logout();
} elseif ($uri === 'account/forgot') {
    $authController->forgotPassword();
} elseif ($uri === 'account/reset') {
    $authController->resetPassword();
} elseif ($uri === 'rd/list') {
    if (!isset($_SESSION['user_id'])) {
        header('Location: /QLBDS/account/login');
        exit;
    }
    require_once __DIR__ . '/views/batdongsan/list.php';
} elseif (preg_match('/^index\.php$/', $uri) && isset($_GET['action']) && $_GET['action'] === 'detail') {
    if (!isset($_SESSION['user_id'])) {
        header('Location: /QLBDS/account/login');
        exit;
    }
    // require_once __DIR__ . '/views/batdongsan/detail.php';
    if ($id) {
            require_once __DIR__ . '/views/layouts/header.php';
            $batDongSanController->detail($id);
            require_once __DIR__ . '/views/layouts/footer.php';
        } else {
            echo "Thiếu ID!";
        }
} else {
    if (!isset($_SESSION['user_id'])) {
        header('Location: /QLBDS/account/login');
        exit;
    }
    header('Location: /QLBDS/rd/list');
    exit;
}
?>