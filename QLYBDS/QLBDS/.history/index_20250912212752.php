<?php
session_start();
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/BatDongSanController.php';
require_once __DIR__ . '/controllers/UserController.php';

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri = str_replace('/QLBDS', '', $uri);
$action = $_GET['action'] ?? '';
$batDongSanController = new BatDongSanController();
$authController = new AuthController();
$userController = new UserController();
$db = Database::getInstance()->getConnection();

$publicRoutes = ['/account/login', '/account/register', '/account/forgot', '/account/reset'];

if (!isset($_SESSION['user_id']) && !in_array($uri, $publicRoutes)) {
    header('Location: /QLBDS/account/login');
    exit;
}

if (isset($_SESSION['user_id']) && in_array($uri, ['/account/login', '/account/register'])) {
    header('Location: /QLBDS/rd/list');
    exit;
}

switch ($uri) {
    case '/rd/list':
        $batDongSanController->list();
        break;

    case '/rd/details':
    case (preg_match('/\/rd\/details\/(\d+)/', $uri, $matches) ? true : false):
        $id = $matches[1] ?? $_GET['id'] ?? 0;
        if ($id) {
            $batDongSanController->detail($id);
        } else {
            require_once __DIR__ . '/views/404.php';
        }
        break;

    case '/rd/screate':
    case '/admin/add':
        if (in_array($_SESSION['role'] ?? '', ['admin', 'manager'])) {
            $batDongSanController->add();
        } else {
            require_once __DIR__ . '/views/401.php';
        }
        break;

    case '/rd/edit':
    case '/admin/edit':
        if (in_array($_SESSION['role'] ?? '', ['admin', 'manager'])) {
            // $id = $_GET['id'] ?? 0;
            // if ($id) {
            //     $batDongSanController->edit($id);
            // } else {
            //     require_once __DIR__ . '/views/404.php';
            // }
            $batDongSanController->edit();
        } else {
            require_once __DIR__ . '/views/401.php';
        }
        break;

    case (preg_match('/\/rd\/edit\/(\d+)/', $uri, $matches) ? true : false):
        if (in_array($_SESSION['role'] ?? '', ['admin', 'manager'])) {
            $id = (int)$matches[1];
            $batDongSanController->edit($id);
        } else {
            require_once __DIR__ . '/views/401.php';
        }
    break;


    case (preg_match('/\/rd\/delete\/(\d+)/', $uri, $matches) ? true : false):
        if (in_array($_SESSION['role'] ?? '', ['admin'])) {
            $id = (int)$matches[1];
            if ($id) {
                $batDongSanController->delete($id);
            } else {
                require_once __DIR__ . '/views/404.php';
            }
        } else {
            require_once __DIR__ . '/views/401.php';
        }
        break;

    case '/account/login':
        $authController->login();
        break;

    case '/admin/user/add':
        if (($_SESSION['role'] ?? '') === 'admin') {
            $authController->register();
        } else {
            require_once __DIR__ . '/views/401.php';
        }
        break;

    case '/account/register':
        $authController->register();
        break;

    case '/account/forgot':
        $authController->forgotPassword();
        break;

    case '/account/change_password':
        $authController->changePassword();
        break;

    case '/account/logout':
        $authController->logout();
        break;

    case '/users/list':
        $userController->listUsers();
        break;

    case (preg_match('/\/users\/change_password\/(\d+)/', $uri, $matches) ? true : false):
        if (in_array($_SESSION['role'] ?? '', ['admin'])) {
            $id = (int)$matches[1];
            $userController->changePassword($id);
        } else {
            require_once __DIR__ . '/views/401.php';
        }
        break;

    case '/users/delete':
        if (in_array($_SESSION['role'] ?? '', ['admin'])) {
            $id = (int)$matches[1];
            $userController->deleteUser();
        } else {
            require_once __DIR__ . '/views/401.php';
        }
        break;

    default:
        require_once __DIR__ . '/views/404.php';
        break;
}