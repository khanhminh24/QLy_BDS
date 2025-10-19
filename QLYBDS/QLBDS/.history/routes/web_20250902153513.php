<?php
class Router {
    private $routes = [];

    public function get($path, $callback) {
        $this->routes['GET'][$path] = $callback;
    }

    public function post($path, $callback) {
        $this->routes['POST'][$path] = $callback;
    }

    public function dispatch() {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        foreach ($this->routes[$method] ?? [] as $route => $callback) {
            $pattern = preg_replace('#:([\w]+)#', '([^/]+)', $route);
            $pattern = "#^$pattern$#";
            if (preg_match($pattern, $uri, $matches)) {
                array_shift($matches);
                call_user_func_array($callback, $matches);
                return;
            }
        }
        http_response_code(404);
        echo "404 Not Found";
    }
}

$router = new Router();
$router->get('/rd/detail/:id', function($id) {
    $controller = new BatDongSanController();
    $controller->detail($id);
});
$router->get('/admin/add', function() {
    $controller = new BatDongSanController();
    $controller->add();
});
$router->post('/admin/add', function() {
    $controller = new BatDongSanController();
    $controller->add();
});
?>