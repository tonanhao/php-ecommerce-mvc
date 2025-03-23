
<?php
session_start();
require_once 'app/models/ProductModel.php';
require_once 'app/models/UserModel.php';
// Lấy URL và xử lý
$url = $_GET['url'] ?? '';
$url = rtrim($url, '/');
$url = filter_var($url, FILTER_SANITIZE_URL);
$url = explode('/', $url);

// Nếu dự án của bạn nằm trong thư mục con, cần RewriteBase trong .htaccess:
// RewriteBase /DA_ADMIN_TEST/
// Xử lý trang giới thiệu không có controller riêng
if (isset($url[0]) && strtolower($url[0]) === 'gioi-thieu') {
    // Bạn có thể require trực tiếp view của trang giới thiệu
    require_once 'app/views/introduce.php';
    exit;
}
// Kiểm tra xem URL có bắt đầu bằng 'Admin' hay không
if (isset($url[0]) && strtolower($url[0]) === 'admin') {
    // Nếu có, loại bỏ phần 'Admin' khỏi mảng URL
    array_shift($url);
    // Xác định controller: phần tử đầu tiên của URL sẽ xác định tên controller
    $controllerName = isset($url[0]) && $url[0] != '' 
        ? ucfirst($url[0]) . 'Controller' 
        : 'ProductController';
    // Xác định action: phần tử thứ 2 nếu có, nếu không mặc định 'index'
    $action = isset($url[1]) && $url[1] != '' ? $url[1] : 'index';
    // Đường dẫn đến controller trong thư mục admin
    $controllerPath = 'app/controllers/admin/' . $controllerName . '.php';
} else {
    // Đối với phần website thông thường
    if (isset($url[0]) && strtolower($url[0]) === 'san-pham') {
        // Gõ /san-pham => gọi ProductController::index()
        $controllerName = 'ProductController';
        $action = 'index';
        $controllerPath = 'app/controllers/ProductController.php';
    } else {
        // Giữ nguyên logic cũ
        $controllerName = isset($url[0]) && $url[0] != '' 
            ? ucfirst($url[0]) . 'Controller'
            : 'HomeController';

        $action = isset($url[1]) && $url[1] != '' ? $url[1] : 'index';
        $controllerPath = 'app/controllers/' . $controllerName . '.php';
    }
}

// Sau đó load file, tạo controller, gọi action như cũ
if (!file_exists($controllerPath)) {
    die('Controller not found');
}
require_once $controllerPath;
$controller = new $controllerName();

if (!method_exists($controller, $action)) {
    die('Action not found');
}
call_user_func_array([$controller, $action], array_slice($url, 2));




