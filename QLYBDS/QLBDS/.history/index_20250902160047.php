<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require_once '../config/database.php';
require_once 'controllers/BatDongSanController.php';

$controller = new BatDongSanController();
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri = trim($uri, '/');

// Xử lý URL
if ($uri === 'index.php' && isset($_GET['action'])) {
    $action = $_GET['action'];
    $id = $_GET['id'] ?? null;

    switch ($action) {
        case 'add':
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $controller->add();
            } else {
                require_once 'views/layouts/admin_layout.php';
                require_once 'views/batdongsan/add.php';
            }
            break;
        case 'detail':
            if ($id) {
                $controller->detail($id);
            } else {
                http_response_code(404);
                echo "404 Not Found: Thiếu ID.";
            }
            break;
        default:
            http_response_code(404);
            echo "404 Not Found: Action không hợp lệ.";
    }
} elseif ($uri === 'add') {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $controller->add();
    } else {
        require_once 'views/layouts/admin_layout.php';
        require_once 'views/batdongsan/add.php';
    }
} elseif (preg_match('/^detail\/(\d+)$/', $uri, $matches)) {
    $controller->detail($matches[1]);
} else {
    http_response_code(404);
    echo "404 Not Found";
}
?>