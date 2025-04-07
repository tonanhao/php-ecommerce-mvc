<?php
require_once 'app/models/UserModel.php';
require_once 'app/config/PlayHouseDBTest.php';
require_once 'app/helper/Response.php';
require_once 'app/helper/Authorization.php';
require_once 'app/models/OrderModel.php';

class UserAPIController
{
    private $userModel;
    private $auth;
    private $response;
    private $orderModel;
    public function __construct()
    {
        // Database connection
        $database = new Database();
        $db = $database->getConnection();

        // Initialize model
        $this->userModel = new UserModel($db);
        $this->orderModel = new OrderModel($db);
        // Initialize auth helper
        $this->auth = new Authorization();

        // Initialize response helper
        $this->response = new Response();
    }

    // Xử lý đăng ký tài khoản
    public function register()
    {
        // Kiểm tra phương thức request
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->response->sendError('Phương thức không được hỗ trợ', 405);
            return;
        }

        // Lấy dữ liệu từ request
        $data = json_decode(file_get_contents("php://input"));

        // Kiểm tra dữ liệu bắt buộc
        if (
            empty($data->hoTen) ||
            empty($data->ngaySinh) ||
            empty($data->diaChi) ||
            empty($data->tenDangNhap) ||
            empty($data->matKhau) ||
            empty($data->email) ||
            empty($data->soDienThoai)
        ) {
            $this->response->sendError('Vui lòng điền đầy đủ thông tin', 400);
            return;
        }

        // Xử lý đăng ký
        $result = $this->userModel->register(
            $data->hoTen,
            $data->ngaySinh,
            $data->diaChi,
            $data->tenDangNhap,
            $data->matKhau,
            $data->email,
            $data->soDienThoai,
            isset($data->vaiTro_id) ? $data->vaiTro_id : 3, // Mặc định là khách hàng (ID: 3)
            isset($data->anhDaiDien) ? $data->anhDaiDien : null
        );

        if ($result['success']) {
            // Tạo token đăng nhập
            $token = $this->auth->generateToken($result['id']);

            $this->response->sendSuccess([
                'message' => 'Đăng ký thành công',
                'user_id' => $result['id'],
                'token' => $token
            ]);
        } else {
            $this->response->sendError($result['message'], 400);
        }
    }

    // Xử lý đăng nhập
    public function login()
    {
        // Kiểm tra phương thức request
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->response->sendError('Phương thức không được hỗ trợ', 405);
            return;
        }
        // Khởi tạo session nếu chưa có
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        // Lấy dữ liệu từ request
        $data = json_decode(file_get_contents("php://input"));

        // Kiểm tra dữ liệu đăng nhập
        if (empty($data->tenDangNhap) || empty($data->matKhau)) {
            $this->response->sendError('Vui lòng nhập tên đăng nhập và mật khẩu', 400);
            return;
        }

        // Xử lý đăng nhập
        $result = $this->userModel->login($data->tenDangNhap, $data->matKhau);

        if ($result['success']) {
            $user = $this->userModel->getUserById($result['user_id']);
            // Lưu thông tin user vào session
            $_SESSION['user_id'] = $result['user_id'];
            $_SESSION['username'] = $data->tenDangNhap;
            $_SESSION['role'] = $result['role'];
            // Tạo token đăng nhập
            $token = $this->auth->generateToken($result['user_id']);
            $avatar = (!empty($user->anhDaiDien)) ? $user->anhDaiDien : '/DA_ADMIN_TEST/app/assets/images/UserDefault.png';
            $this->response->sendSuccess([
                'message' => 'Đăng nhập thành công',
                'user_id' => $result['user_id'],
                'nguoiDung_id' => $result['nguoiDung_id'],
                'role' => $result['role'],
                'anhDaiDien'   => !empty($user->anhDaiDien) 
                ? $user->anhDaiDien 
                : '/DA_ADMIN_TEST/app/assets/images/UserDefault.png',
                'token' => $token
            ]);
        } else {
            $this->response->sendError($result['message'], 401);
        }
    }

    // API: Lấy thông tin profile
    public function profile()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            $this->response->sendError('Phương thức không được hỗ trợ', 405);
            return;
        }

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['user_id'])) {
            $this->response->sendError('Bạn chưa đăng nhập', 401);
            return;
        }

        $userId = $_SESSION['user_id'];
        $user = $this->userModel->getUserById($userId);
        $transactions = $this->orderModel->getOrdersByUser($userId);

        if ($user) {
            unset($user->matKhau); // Ẩn trường mật khẩu

            // Gộp thông tin người dùng và giao dịch thành một mảng
            $data = [
                'user' => $user,
                'transactions' => $transactions
            ];

            $this->response->sendSuccess($data);
        } else {
            $this->response->sendError('Không tìm thấy thông tin người dùng', 404);
        }
    }


    // Hiển thị trang profile
    public function showProfilePage()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION['user_id'])) {
            header("Location: /DA_ADMIN_TEST/account/login");
            exit;
        }
        $user = $this->userModel->getUserById($_SESSION['user_id']);
        if (!$user) {
            echo "Không tìm thấy thông tin người dùng.";
            exit;
        }
        // Lấy lịch sử giao dịch của người dùng
        $transactions = $this->orderModel->getOrdersByUser($_SESSION['user_id']);

        include 'app/views/profile.php';
    }


    // Cập nhật thông tin cá nhân
    public function edit()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }
            if (!isset($_SESSION['user_id'])) {
                header("Location: /DA_ADMIN_TEST/account/login");
                exit;
            }
            $user = $this->userModel->getUserById($_SESSION['user_id']);
            if (!$user) {
                echo "Không tìm thấy thông tin người dùng.";
                exit;
            }
            include 'app/views/edit-profile.php';
            return;
        }
    
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->response->sendError('Phương thức không được hỗ trợ', 405);
            return;
        }
    
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    
        if (!isset($_SESSION['user_id'])) {
            $this->response->sendError('Bạn chưa đăng nhập', 401);
            return;
        }
    
        $userId = $_SESSION['user_id'];
        $currentUser = $this->userModel->getUserById($userId);
        if (!$currentUser) {
            $this->response->sendError('Không tìm thấy thông tin người dùng', 404);
            return;
        }
    
        // Mặc định ảnh đại diện là null (không cập nhật)
        $anhDaiDien = null;
    
        // Nếu có file ảnh được gửi lên (upload truyền thống từ form HTML)
        if (isset($_FILES['anhDaiDien']) && $_FILES['anhDaiDien']['error'] === 0) {
            $targetDir = $_SERVER['DOCUMENT_ROOT'] . '/DA_ADMIN_TEST/app/uploads/users/';
            $relativeDir = '/DA_ADMIN_TEST/app/uploads/users/';
            $fileName = uniqid() . '_' . basename($_FILES["anhDaiDien"]["name"]); // đặt tên file tránh trùng
            $targetFilePath = $targetDir . $fileName;
            $fileType = pathinfo($targetFilePath, PATHINFO_EXTENSION);
            $allowTypes = ['jpg', 'png', 'jpeg', 'gif'];
    
            if (in_array(strtolower($fileType), $allowTypes)) {
                if (move_uploaded_file($_FILES["anhDaiDien"]["tmp_name"], $targetFilePath)) {
                    $anhDaiDien = $relativeDir . $fileName;
                } else {
                    $this->response->sendError('Không thể upload ảnh.', 500);
                    return;
                }
            } else {
                $this->response->sendError('Chỉ chấp nhận các định dạng JPG, JPEG, PNG, GIF.', 400);
                return;
            }
        }
    
        // Nếu form gửi bằng JavaScript + JSON, lấy từ body
        $data = json_decode(file_get_contents("php://input"));
        if ($data !== null) {
            if (isset($data->anhDaiDien)) {
                // Xử lý base64 nếu ảnh được gửi dưới dạng base64
                $base64String = $data->anhDaiDien;
                if (preg_match('/^data:image\/(\w+);base64,/', $base64String, $type)) {
                    $dataDecoded = substr($base64String, strpos($base64String, ',') + 1);
                    $dataDecoded = base64_decode($dataDecoded);
                    $extension = strtolower($type[1]);
                    if (!in_array($extension, ['jpg', 'jpeg', 'png', 'gif'])) {
                        $this->response->sendError('Định dạng ảnh không hợp lệ', 400);
                        return;
                    }
                    $fileName = uniqid() . '.' . $extension;
                    $filePath = $_SERVER['DOCUMENT_ROOT'] . '/DA_ADMIN_TEST/app/uploads/users/' . $fileName;
                    file_put_contents($filePath, $dataDecoded);
                    $anhDaiDien = '/DA_ADMIN_TEST/app/uploads/users/' . $fileName;
                }
            }
        }
    
        // Cập nhật thông tin
        $updateUserResult = $this->userModel->updateUserInfo(
            $currentUser->nguoiDung_id,
            isset($data->hoTen) ? $data->hoTen : $currentUser->hoTen,
            isset($data->ngaySinh) ? $data->ngaySinh : $currentUser->ngaySinh,
            isset($data->diaChi) ? $data->diaChi : $currentUser->diaChi,
            $anhDaiDien ?? $currentUser->anhDaiDien // Nếu không cập nhật, giữ nguyên ảnh cũ
        );
    
        $updateAccountResult = $this->userModel->updateAccountInfo(
            $userId,
            isset($data->email) ? $data->email : $currentUser->email,
            isset($data->soDienThoai) ? $data->soDienThoai : $currentUser->soDienThoai
        );
    
        if ($updateUserResult && $updateAccountResult) {
            $this->response->sendSuccess(['message' => 'Cập nhật thông tin thành công']);
        } else {
            $this->response->sendError('Cập nhật thông tin thất bại', 500);
        }
    }
    

    // Xử lý quên mật khẩu (gửi email với link reset)
    public function forgotPassword()
    {
        // Xử lý gửi yêu cầu quên mật khẩu nếu là phương thức POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->response->sendError('Phương thức không được hỗ trợ', 405);
            return;
        }

        // Kiểm tra dữ liệu từ request
        $contentType = isset($_SERVER['CONTENT_TYPE']) ? $_SERVER['CONTENT_TYPE'] : '';

        if (strpos($contentType, 'application/json') !== false) {
            // Nếu dữ liệu gửi lên là JSON
            $data = json_decode(file_get_contents("php://input"));
            $email = $data->email ?? '';
        } else {
            // Nếu dữ liệu gửi lên là form data
            $email = $_POST['email'] ?? '';
        }

        if (empty($email)) {
            $this->response->sendError('Vui lòng nhập địa chỉ email', 400);
            return;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->response->sendError('Địa chỉ email không hợp lệ', 400);
            return;
        }

        $result = $this->userModel->requestPasswordReset($email);

        if ($result['success']) {
            $this->response->sendSuccess(['message' => $result['message']]);
        } else {
            $this->response->sendError($result['message'], 400);
        }
    }

    // Xử lý yêu cầu đặt lại mật khẩu
    public function resetPassword()
    {
        // Nếu là GET, hiển thị form reset password
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            require_once 'app/views/resetPassword.php';
            return;
        }

        // Chỉ chấp nhận POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->response->sendError('Phương thức không được hỗ trợ', 405);
            return;
        }

        // Lấy Content-Type của request
        $contentType = isset($_SERVER['CONTENT_TYPE']) ? $_SERVER['CONTENT_TYPE'] : '';

        // Lấy token và dữ liệu từ request (JSON hoặc form-data)
        if (strpos($contentType, 'application/json') !== false) {
            $data = json_decode(file_get_contents("php://input"));
            $token = $data->token ?? '';
            $newPassword = $data->newPassword ?? '';
            $confirmPassword = $data->confirmPassword ?? '';
        } else {
            // Lưu ý: trường token được đặt tên là resetToken trong view
            $token = $_POST['resetToken'] ?? '';
            $newPassword = $_POST['newPassword'] ?? '';
            $confirmPassword = $_POST['confirmPassword'] ?? '';
        }

        // Kiểm tra token và các trường bắt buộc
        if (empty($token)) {
            $this->response->sendError('Token không hợp lệ', 400);
            return;
        }
        if (empty($newPassword) || empty($confirmPassword)) {
            $this->response->sendError('Vui lòng nhập đầy đủ thông tin', 400);
            return;
        }
        if ($newPassword !== $confirmPassword) {
            $this->response->sendError('Mật khẩu xác nhận không khớp', 400);
            return;
        }
        if (strlen($newPassword) < 6) {
            $this->response->sendError('Mật khẩu phải có ít nhất 6 ký tự', 400);
            return;
        }

        // Xác thực token bằng cách gọi model
        $validation = $this->userModel->validateResetToken($token);
        if (!$validation['success']) {
            $this->response->sendError($validation['message'], 400);
            return;
        }

        $userId = $validation['user_id'];

        // Gọi model để đặt lại mật khẩu
        $result = $this->userModel->resetPassword($userId, $newPassword);

        if ($result['success']) {
            // Lưu ý: trong model resetPassword() đã xóa token khỏi database
            $this->response->sendSuccess(['message' => $result['message']]);
        } else {
            $this->response->sendError($result['message'], 400);
        }
    }

    // Đổi mật khẩu
    public function changePassword()
    {
        // Nếu là GET mà không có dữ liệu, hiển thị giao diện đổi mật khẩu
        if ($_SERVER['REQUEST_METHOD'] === 'GET' && empty(file_get_contents("php://input"))) {
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }
            if (!isset($_SESSION['user_id'])) {
                header("Location: /DA_ADMIN_TEST/account/login");
                exit;
            }
            include 'app/views/change-pass.php';
            return;
        }
        
        // Nếu không phải POST, trả về lỗi
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->response->sendError('Phương thức không được hỗ trợ', 405);
            return;
        }
    
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION['user_id'])) {
            $this->response->sendError('Bạn chưa đăng nhập', 401);
            return;
        }
        $userId = $_SESSION['user_id'];
    
        $data = json_decode(file_get_contents("php://input"));
        if (empty($data->oldPassword)) {
            $this->response->sendError('Vui lòng nhập đầy đủ mật khẩu cũ và mật khẩu mới', 400);
            return;
        }elseif ( empty($data->newPassword)) {
            $this->response->sendError('Vui lòng nhập mật khẩu mới', 400);
            return;
        }
    
        $result = $this->userModel->changePassword($userId, $data->oldPassword, $data->newPassword);
    
        if ($result['success']) {
            $this->response->sendSuccess(['message' => $result['message']]);
        } else {
            $this->response->sendError($result['message'], 400);
        }
    }
    

    public function logout()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            session_unset();
            session_destroy();
            if (ini_get("session.use_cookies")) {
                $params = session_get_cookie_params();
                setcookie(
                    session_name(), '', time() - 42000,
                    $params["path"], $params["domain"],
                    $params["secure"], $params["httponly"]
                );
            }
            echo json_encode([
                'message' => 'Đăng xuất thành công',
                // Bạn có thể trả về avatar mặc định nếu muốn client hiển thị lại:
                'anhDaiDien' => '/DA_ADMIN_TEST/app/assets/images/UserDefault.png'
            ]);
            exit;
        }
    }
    

    // ----- Các chức năng quản trị -----

    // Lấy danh sách người dùng (chỉ Admin)
    public function getAllUsers()
    {
        // Kiểm tra phương thức request
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            $this->response->sendError('Phương thức không được hỗ trợ', 405);
            return;
        }

        // Kiểm tra xác thực và quyền Admin
        $userId = $this->auth->validateToken();
        if (!$userId || !$this->auth->isAdmin($userId)) {
            $this->response->sendError('Không có quyền truy cập', 403);
            return;
        }

        // Lấy danh sách người dùng
        $users = $this->userModel->getUsers();

        $this->response->sendSuccess($users);
    }

    // Lấy thông tin người dùng theo ID (Admin hoặc chính người dùng đó)
    public function getUserById($id)
    {
        // Kiểm tra phương thức request
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            $this->response->sendError('Phương thức không được hỗ trợ', 405);
            return;
        }

        // Kiểm tra xác thực
        $currentUserId = $this->auth->validateToken();
        if (!$currentUserId) {
            $this->response->sendError('Không có quyền truy cập', 401);
            return;
        }

        // Chỉ Admin hoặc chính người dùng đó mới có quyền xem thông tin
        $isAdmin = $this->auth->isAdmin($currentUserId);
        $userInfo = $this->userModel->getUserById($currentUserId);

        if (!$isAdmin && $id != $currentUserId) {
            $this->response->sendError('Không có quyền truy cập thông tin của người dùng khác', 403);
            return;
        }

        // Lấy thông tin người dùng theo ID
        $user = $this->userModel->getUserById($id);

        if ($user) {
            // Bỏ trường mật khẩu trước khi trả về
            unset($user->matKhau);

            $this->response->sendSuccess($user);
        } else {
            $this->response->sendError('Không tìm thấy thông tin người dùng', 404);
        }
    }

    // Thay đổi trạng thái tài khoản (chỉ Admin)
    public function updateAccountStatus($id)
    {
        // Kiểm tra phương thức request
        if ($_SERVER['REQUEST_METHOD'] !== 'PUT') {
            $this->response->sendError('Phương thức không được hỗ trợ', 405);
            return;
        }

        // Kiểm tra xác thực và quyền Admin
        $userId = $this->auth->validateToken();
        if (!$userId || !$this->auth->isAdmin($userId)) {
            $this->response->sendError('Không có quyền truy cập', 403);
            return;
        }

        // Lấy dữ liệu từ request
        $data = json_decode(file_get_contents("php://input"));

        // Kiểm tra dữ liệu đầu vào
        if (!isset($data->trangThaiTK_id)) {
            $this->response->sendError('Vui lòng chọn trạng thái tài khoản', 400);
            return;
        }

        // Cập nhật trạng thái tài khoản
        $result = $this->userModel->updateAccountStatus($id, $data->trangThaiTK_id);

        if ($result) {
            $statusText = $data->trangThaiTK_id == 1 ? 'kích hoạt' : 'khoá';
            $this->response->sendSuccess(['message' => "Đã $statusText tài khoản thành công"]);
        } else {
            $this->response->sendError('Cập nhật trạng thái tài khoản thất bại', 500);
        }
    }

    // Thay đổi vai trò người dùng (chỉ Admin)
    public function updateUserRole($id)
    {
        // Kiểm tra phương thức request
        if ($_SERVER['REQUEST_METHOD'] !== 'PUT') {
            $this->response->sendError('Phương thức không được hỗ trợ', 405);
            return;
        }

        // Kiểm tra xác thực và quyền Admin
        $userId = $this->auth->validateToken();
        if (!$userId || !$this->auth->isAdmin($userId)) {
            $this->response->sendError('Không có quyền truy cập', 403);
            return;
        }

        // Lấy dữ liệu từ request
        $data = json_decode(file_get_contents("php://input"));

        // Kiểm tra dữ liệu đầu vào
        if (!isset($data->vaiTro_id)) {
            $this->response->sendError('Vui lòng chọn vai trò', 400);
            return;
        }

        // Lấy thông tin người dùng hiện tại
        $user = $this->userModel->getUserById($id);

        if (!$user) {
            $this->response->sendError('Không tìm thấy thông tin người dùng', 404);
            return;
        }

        // Cập nhật vai trò người dùng
        $result = $this->userModel->updateUserRole($user->nguoiDung_id, $data->vaiTro_id);

        if ($result) {
            $this->response->sendSuccess(['message' => 'Cập nhật vai trò thành công']);
        } else {
            $this->response->sendError('Cập nhật vai trò thất bại', 500);
        }
    }

    // Lấy danh sách vai trò
    public function getAllRoles()
    {
        // Kiểm tra phương thức request
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            $this->response->sendError('Phương thức không được hỗ trợ', 405);
            return;
        }

        // Kiểm tra xác thực và quyền Admin
        $userId = $this->auth->validateToken();
        if (!$userId || !$this->auth->isAdmin($userId)) {
            $this->response->sendError('Không có quyền truy cập', 403);
            return;
        }

        // Lấy danh sách vai trò
        $roles = $this->userModel->getAllRoles();

        $this->response->sendSuccess($roles);
    }

    // Lấy danh sách trạng thái tài khoản
    public function getAllAccountStatuses()
    {
        // Kiểm tra phương thức request
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            $this->response->sendError('Phương thức không được hỗ trợ', 405);
            return;
        }

        // Kiểm tra xác thực và quyền Admin
        $userId = $this->auth->validateToken();
        if (!$userId || !$this->auth->isAdmin($userId)) {
            $this->response->sendError('Không có quyền truy cập', 403);
            return;
        }

        // Lấy danh sách trạng thái tài khoản
        $statuses = $this->userModel->getAllAccountStatuses();

        if ($statuses) {
            $this->response->sendSuccess($statuses);
        } else {
            $this->response->sendError('Không lấy được danh sách trạng thái tài khoản', 500);
        }
    }
}