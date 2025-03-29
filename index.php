<?php
session_start();
require_once 'app/models/ProductModel.php';
require_once 'app/models/UserModel.php';

// Lấy URL và xử lý
$url = $_GET['url'] ?? '';
$url = rtrim($url, '/');
$url = filter_var($url, FILTER_SANITIZE_URL);
$url = explode('/', $url);

// Nếu dự án nằm trong thư mục con, cần RewriteBase: /DA_ADMIN_TEST/

// 1. Trang giới thiệu
if (isset($url[0]) && strtolower($url[0]) === 'gioi-thieu') {
    require_once 'app/views/introduce.php';
    exit;
}

// 2. URL cho trang thanh toán giỏ hàng: /gio-hang/thanh-toan
if (isset($url[0]) && strtolower($url[0]) === 'gio-hang' 
    && isset($url[1]) && strtolower($url[1]) === 'thanh-toan') {
    $controllerName = 'CheckoutController';
    $action = isset($url[2]) && $url[2] != '' ? $url[2] : 'index';
    $controllerPath = 'app/controllers/CheckoutController.php';
}
// 3. URL cho trang giỏ hàng: /gio-hang
else if (isset($url[0]) && strtolower($url[0]) === 'gio-hang') {
    $controllerName = 'CartController';
    $action = 'index';
    $controllerPath = 'app/controllers/CartController.php';
}
// 4. Các xử lý khác ...
else if (isset($url[0]) && strtolower($url[0]) === 'admin') {
    array_shift($url);
    $controllerName = isset($url[0]) && $url[0] != '' 
        ? ucfirst($url[0]) . 'Controller' 
        : 'ProductController';
    $action = isset($url[1]) && $url[1] != '' ? $url[1] : 'index';
    $controllerPath = 'app/controllers/admin/' . $controllerName . '.php';
} 
else if (isset($url[0]) && strtolower($url[0]) === 'san-pham') {
    $controllerName = 'ProductController';
    $action = 'index';
    $controllerPath = 'app/controllers/ProductController.php';
}
// Thêm điều kiện cho trang chủ với đường dẫn: /trang-chu
else if (isset($url[0]) && strtolower($url[0]) === 'trang-chu') {
    $controllerName = 'HomeController';
    $action = 'index';
    $controllerPath = 'app/controllers/HomeController.php';
} 
// Thêm điều kiện cho trang chủ với đường dẫn: /trang-chu
else if (isset($url[0]) && strtolower($url[0]) === 'yeu-thich') {
    $controllerName = 'WishListController';
    $action = 'index';
    $controllerPath = 'app/controllers/WishListController.php';
} 
else if (isset($url[0]) && strtolower($url[0]) === 'kiem-tra-don-hang') {
    $controllerName = 'CheckOrderController';
    $action = isset($url[1]) && $url[1] != '' ? $url[1] : 'index';
    $controllerPath = 'app/controllers/CheckOrderController.php';
}

// Mặc định
else {
    $controllerName = isset($url[0]) && $url[0] != '' 
        ? ucfirst($url[0]) . 'Controller'
        : 'HomeController';
    $action = isset($url[1]) && $url[1] != '' ? $url[1] : 'index';
    $controllerPath = 'app/controllers/' . $controllerName . '.php';
}

if (!file_exists($controllerPath)) {
    die('Controller not found');
}
require_once $controllerPath;
$controller = new $controllerName();

if (!method_exists($controller, $action)) {
    die('Action not found');
}
call_user_func_array([$controller, $action], array_slice($url, 2));
