<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/controllers/BatDongSanController.php';

$controller = new BatDongSanController();

// Lấy action từ query string
$action = $_GET['action'] ?? 'home';
$id = $_GET['id'] ?? null;

echo "Action: $action<br>"; // Debug

switch ($action) {
    case 'add':
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $controller->add();
        } else {
            require_once __DIR__ . '/views/layouts/header.php';
            require_once __DIR__ . '/views/batdongsan/add.php';
            require_once __DIR__ . '/views/layouts/footer.php';
        }
        break;

    case 'detail':
        if ($id) {
            require_once __DIR__ . '/views/layouts/header.php';
            $controller->detail($id);
            require_once __DIR__ . '/views/layouts/footer.php';
        } else {
            echo "Thiếu ID!";
        }
        break;

    default:
        echo "404 Not Found: Action không hợp lệ.";
        break;
}
