<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/controllers/BatDongSanController.php';

$controller = new BatDongSanController();
$action = $_GET['action'] ?? 'add';
$id = $_GET['id'] ?? null;

switch ($action) {
    case 'add':
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $controller->add();
        } else {
            require_once __DIR__ . '/views/layouts/main.php';
            require_once __DIR__ . '/views/batdongsan/add.php';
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
?>