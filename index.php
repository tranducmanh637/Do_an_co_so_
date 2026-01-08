<?php
// index.php
session_start();

// Mặc định vào trang login
$url = isset($_GET['url']) ? $_GET['url'] : 'auth/login';

// Tách url thành mảng [Controller, Action]
$urlParts = explode('/', rtrim($url, '/'));

// Xác định tên Controller
$controllerName = isset($urlParts[0]) ? ucfirst($urlParts[0]) . 'Controller' : 'AuthController';
// Xác định tên Action (hàm)
$actionName = isset($urlParts[1]) ? $urlParts[1] : 'index';

// Đường dẫn file Controller
$controllerPath = './app/controllers/' . $controllerName . '.php';

if (file_exists($controllerPath)) {
    require_once $controllerPath;
    
    // Khởi tạo Controller
    $controller = new $controllerName();
    
    // Kiểm tra action có tồn tại không
    if (method_exists($controller, $actionName)) {
        $controller->$actionName();
    } else {
        echo "Lỗi: Action '$actionName' không tồn tại.";
    }
} else {
    echo "Lỗi: Controller '$controllerName' không tồn tại.";
}
?>