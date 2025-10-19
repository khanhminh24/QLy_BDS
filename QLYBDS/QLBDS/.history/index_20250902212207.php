<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/controllers/BatDongSanController.php';

$controller = new BatDongSanController();
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri = trim($uri, '/');

echo "URI: $uri<br>"; // Debug
echo "Action: " . ($_GET['action'] ?? 'none') . "<br>"; // Debug

if ($uri === 'admin/add' || $uri === 'add' || ($uri === 'index.php' && ($_GET['action'] ?? 'add') === 'add')) {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $controller->add();
    } else {
        require_once __DIR__ . '/views/layouts/header.php';
        require_once __DIR__ . '/views/batdongsan/add.php';
        require_once __DIR__ . '/views/layouts/footer.php';
    }
} elseif (preg_match('/^detail\/(\d+)$/', $uri, $matches) || ($uri === 'index.php' && $_GET['action'] === 'detail' && isset($_GET['id']))) {
    $id = $matches[1] ?? $_GET['id'];
    require_once __DIR__ . '/views/layouts/header.php';
    $controller->detail($id);
    require_once __DIR__ . '/views/layouts/footer.php';
} else {
    http_response_code(404);
    echo "404 Not Found: Action không hợp lệ.";
}
?>