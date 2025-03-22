<?php
// Yêu cầu các tệp cần thiết
require_once 'app/controllers/UserController.php';

// Khởi tạo controller
$userController = new UserController();

// URL cơ sở của API
$baseUrl = '/api/users';

// Lấy phần đường dẫn từ URL
$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Loại bỏ các tham số truy vấn và lấy phần đường dẫn
$uri = strtok($_SERVER['REQUEST_URI'], '?');

// Định nghĩa các route
if ($uri == "$baseUrl/register") {
    // Đăng ký tài khoản
    $userController->register();
    
} elseif ($uri == "$baseUrl/login") {
    // Đăng nhập
    $userController->login();
    
} elseif ($uri == "$baseUrl/profile") {
    // Lấy thông tin cá nhân
    $userController->getUserProfile();
    
} elseif ($uri == "$baseUrl/updateProfile") {
    // Cập nhật thông tin cá nhân
    $userController->updateProfile();
    
} elseif ($uri == "$baseUrl/changePassword") {
    // Đổi mật khẩu
    $userController->changePassword();
    
} elseif ($uri == "$baseUrl") {
    // Lấy danh sách người dùng (chỉ Admin)
    $userController->getAllUsers();
    
} elseif (preg_match("#^$baseUrl/(\d+)$#", $uri, $matches)) {
    // Lấy thông tin người dùng theo ID
    $id = $matches[1];
    $userController->getUserById($id);
    
} elseif (preg_match("#^$baseUrl/(\d+)/status$#", $uri, $matches)) {
    // Cập nhật trạng thái tài khoản
    $id = $matches[1];
    $userController->updateAccountStatus($id);
    
} elseif (preg_match("#^$baseUrl/(\d+)/role$#", $uri, $matches)) {
    // Cập nhật vai trò người dùng
    $id = $matches[1];
    $userController->updateUserRole($id);
    
} elseif ($uri == "$baseUrl/roles") {
    // Lấy danh sách vai trò
    $userController->getAllRoles();
    
} elseif ($uri == "$baseUrl/statuses") {
    // Lấy danh sách trạng thái tài khoản
    $userController->getAllAccountStatuses();
    
} else {
    // Route không tồn tại
    header("HTTP/1.1 404 Not Found");
    echo json_encode(['status' => 'error', 'message' => 'Route không tồn tại']);
}