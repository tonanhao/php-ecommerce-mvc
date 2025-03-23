<?php
// Require SessionHelper and other necessary files 
require_once('app/config/PlayHouseDBTest.php');
require_once('app/models/UserModel.php');

class UserController
{
    private $userModel;
    private $db;

    public function __construct()
    {
        $this->db = (new Database())->getConnection();
        $this->userModel = new UserModel($this->db);
    }

    // Hiển thị danh sách tài khoản người dùng
    public function index()
    {
        $users = $this->userModel->getUsers();
        include 'app/admin/user/listUsers.php';
    }

    // Hiển thị form thêm tài khoản
    public function addUser()
    {
        $roles = $this->userModel->getAllRoles();
        include 'app/admin/user/addUsers.php';
    }

    // Xử lý đăng ký tài khoản mới
    public function register()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Thông tin người dùng
            $hoTen = $_POST['hoTen'] ?? '';
            $ngaySinh = $_POST['ngaySinh'] ?? '';
            $diaChi = $_POST['diaChi'] ?? '';

            // Thông tin tài khoản
            $tenDangNhap = $_POST['tenDangNhap'] ?? '';
            $matKhau = $_POST['matKhau'] ?? '';
            $xacNhanMatKhau = $_POST['xacNhanMatKhau'] ?? '';
            $email = $_POST['email'] ?? '';
            $soDienThoai = $_POST['soDienThoai'] ?? '';
            $vaiTro_id = $_POST['vaiTro_id'] ?? 3; // Mặc định: Khách hàng

            // Xử lý ảnh đại diện nếu có
            $anhDaiDien = null;
            if (isset($_FILES['anhDaiDien']) && $_FILES['anhDaiDien']['error'] == 0) {
                // Sử dụng đường dẫn tuyệt đối để lưu file (đảm bảo thư mục đã tồn tại và có quyền ghi)
                $targetDir = $_SERVER['DOCUMENT_ROOT'] . '/DA_ADMIN_TEST/app/uploads/users/';
                // Create directory if it doesn't exist
                if (!file_exists($targetDir)) {
                    mkdir($targetDir, 0777, true);
                }
                // Đường dẫn hiển thị ảnh là đường dẫn tương đối từ web root
                $relativeDir = '/DA_ADMIN_TEST/app/uploads/users/';
                $fileName = basename($_FILES["anhDaiDien"]["name"]);
                $targetFilePath = $targetDir . $fileName;
                $fileType = pathinfo($targetFilePath, PATHINFO_EXTENSION);

                // Kiểm tra loại file cho phép
                $allowTypes = array('jpg', 'png', 'jpeg', 'gif');
                if (in_array(strtolower($fileType), $allowTypes)) {
                    // Upload file
                    if (move_uploaded_file($_FILES["anhDaiDien"]["tmp_name"], $targetFilePath)) {
                        // Lưu đường dẫn tương đối để hiển thị ảnh
                        $anhDaiDien = $relativeDir . $fileName;
                    } else {
                        $errors[] = "Không thể upload ảnh.";
                    }
                } else {
                    $errors[] = "Chỉ cho phép upload các định dạng JPG, PNG, JPEG, GIF.";
                }
            }


            $errors = [];

            // Kiểm tra dữ liệu đầu vào
            if (empty($hoTen)) {
                $errors[] = "Họ tên không được để trống.";
            }
            if (empty($tenDangNhap)) {
                $errors[] = "Tên đăng nhập không được để trống.";
            }
            if (empty($matKhau)) {
                $errors[] = "Mật khẩu không được để trống.";
            }
            if ($matKhau !== $xacNhanMatKhau) {
                $errors[] = "Mật khẩu và xác nhận mật khẩu không khớp.";
            }
            if (empty($email)) {
                $errors[] = "Email không được để trống.";
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = "Email không hợp lệ.";
            }
            if (empty($soDienThoai)) {
                $errors[] = "Số điện thoại không được để trống.";
            } elseif (strlen($soDienThoai) != 10) {
                $errors[] = "Số điện thoại phải gồm 10 chữ số.";
            }
            if (empty($errors)) {
                $result = $this->userModel->register($hoTen, $ngaySinh, $diaChi, $tenDangNhap, $matKhau, $email, $soDienThoai, $vaiTro_id, $anhDaiDien);

                if ($result['success']) {
                    header('Location: /DA_ADMIN_TEST/Admin/User');
                    exit;
                } else {
                    $errors[] = $result['message'] ?? "Lỗi khi đăng ký tài khoản.";
                }
            }

            // Nếu có lỗi, load lại trang với danh sách lỗi
            $roles = $this->userModel->getAllRoles();
            include 'app/admin/user/addUsers.php';
        }
    }
    // Xử lý lưu thông tin người dùng mới vào database
    public function saveUser()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Thông tin người dùng
            $hoTen = $_POST['hoTen'] ?? '';
            $ngaySinh = $_POST['ngaySinh'] ?? '';
            $diaChi = $_POST['diaChi'] ?? '';

            // Thông tin tài khoản
            $tenDangNhap = $_POST['tenDangNhap'] ?? '';
            $matKhau = $_POST['matKhau'] ?? '';
            $xacNhanMatKhau = $_POST['xacNhanMatKhau'] ?? '';
            $email = $_POST['email'] ?? '';
            $soDienThoai = $_POST['soDienThoai'] ?? '';
            $vaiTro_id = $_POST['vaiTro_id'] ?? 3; // Mặc định: Khách hàng

            // Xử lý ảnh đại diện nếu có
            $anhDaiDien = null;
            if (isset($_FILES['anhDaiDien']) && $_FILES['anhDaiDien']['error'] == 0) {
                // Sử dụng đường dẫn tuyệt đối để lưu file (đảm bảo thư mục đã tồn tại và có quyền ghi)
                $targetDir = $_SERVER['DOCUMENT_ROOT'] . '/DA_ADMIN_TEST/app/uploads/users/';
                // Đường dẫn hiển thị ảnh là đường dẫn tương đối từ web root
                $relativeDir = '/DA_ADMIN_TEST/app/uploads/users/';
                $fileName = basename($_FILES["anhDaiDien"]["name"]);
                $targetFilePath = $targetDir . $fileName;
                $fileType = pathinfo($targetFilePath, PATHINFO_EXTENSION);

                // Kiểm tra loại file cho phép
                $allowTypes = array('jpg', 'png', 'jpeg', 'gif');
                if (in_array(strtolower($fileType), $allowTypes)) {
                    // Upload file
                    if (move_uploaded_file($_FILES["anhDaiDien"]["tmp_name"], $targetFilePath)) {
                        // Lưu đường dẫn tương đối để hiển thị ảnh
                        $anhDaiDien = $relativeDir . $fileName;
                    } else {
                        $errors[] = "Không thể upload ảnh.";
                    }
                } else {
                    $errors[] = "Chỉ cho phép upload các định dạng JPG, PNG, JPEG, GIF.";
                }
            }

            $errors = [];

            // Kiểm tra dữ liệu đầu vào
            if (empty($hoTen)) {
                $errors[] = "Họ tên không được để trống.";
            }
            if (empty($tenDangNhap)) {
                $errors[] = "Tên đăng nhập không được để trống.";
            }
            if (empty($matKhau)) {
                $errors[] = "Mật khẩu không được để trống.";
            }
            if ($matKhau !== $xacNhanMatKhau) {
                $errors[] = "Mật khẩu và xác nhận mật khẩu không khớp.";
            }
            if (empty($email)) {
                $errors[] = "Email không được để trống.";
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = "Email không hợp lệ.";
            }
            if (empty($soDienThoai)) {
                $errors[] = "Số điện thoại không được để trống.";
            } elseif (strlen($soDienThoai) != 10) {
                $errors[] = "Số điện thoại phải gồm 10 chữ số.";
            }
            if (empty($errors)) {
                $result = $this->userModel->register($hoTen, $ngaySinh, $diaChi, $tenDangNhap, $matKhau, $email, $soDienThoai, $vaiTro_id, $anhDaiDien);

                if ($result['success']) {
                    header('Location: /DA_ADMIN_TEST/Admin/User');
                    exit;
                } else {
                    $errors[] = $result['message'] ?? "Lỗi khi thêm người dùng.";
                }
            }

            // Nếu có lỗi, load lại trang với danh sách lỗi
            $roles = $this->userModel->getAllRoles();
            include 'app/admin/user/addUsers.php';
        }
    }

    // Hiển thị chi tiết người dùng
    public function viewUser($id)
    {
        $user = $this->userModel->getUserById($id);

        if ($user) {
            include 'app/admin/user/showUsers.php';
        } else {
            echo "<script>alert('Không tìm thấy người dùng!'); window.location.href='/DA_ADMIN_TEST/Admin/User';</script>";
        }
    }

    // Hiển thị form chỉnh sửa người dùng
    public function editUser($id)
    {
        $user = $this->userModel->getUserById($id);
        $roles = $this->userModel->getAllRoles();
        $accountStatuses = $this->userModel->getAllAccountStatuses();

        if ($user) {
            include 'app/admin/user/editUsers.php';
        } else {
            echo "<script>alert('Không tìm thấy người dùng!'); window.location.href='/DA_ADMIN_TEST/Admin/User';</script>";
        }
    }

    // Xử lý cập nhật thông tin người dùng
    public function updateUser()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'] ?? '';
            $nguoiDung_id = $_POST['nguoiDung_id'] ?? '';

            // Thông tin người dùng
            $hoTen = $_POST['hoTen'] ?? '';
            $ngaySinh = $_POST['ngaySinh'] ?? '';
            $diaChi = $_POST['diaChi'] ?? '';

            // Thông tin tài khoản
            $email = $_POST['email'] ?? '';
            $soDienThoai = $_POST['soDienThoai'] ?? '';
            $trangThaiTK_id = $_POST['trangThaiTK_id'] ?? 1;
            $vaiTro_id = $_POST['vaiTro_id'] ?? 3;

            // Xử lý ảnh đại diện nếu có
            $anhDaiDien = null;
            if (isset($_FILES['anhDaiDien']) && $_FILES['anhDaiDien']['error'] == 0) {
                // Sử dụng đường dẫn tuyệt đối để lưu file (đảm bảo thư mục đã tồn tại và có quyền ghi)
                $targetDir = $_SERVER['DOCUMENT_ROOT'] . '/DA_ADMIN_TEST/app/uploads/users/';
                // Đường dẫn hiển thị ảnh là đường dẫn tương đối từ web root
                $relativeDir = '/DA_ADMIN_TEST/app/uploads/users/';
                $fileName = basename($_FILES["anhDaiDien"]["name"]);
                $targetFilePath = $targetDir . $fileName;
                $fileType = pathinfo($targetFilePath, PATHINFO_EXTENSION);

                // Kiểm tra loại file cho phép
                $allowTypes = array('jpg', 'png', 'jpeg', 'gif');
                if (in_array(strtolower($fileType), $allowTypes)) {
                    // Upload file
                    if (move_uploaded_file($_FILES["anhDaiDien"]["tmp_name"], $targetFilePath)) {
                        // Lưu đường dẫn tương đối để hiển thị ảnh
                        $anhDaiDien = $relativeDir . $fileName;
                    } else {
                        $errors[] = "Không thể upload ảnh.";
                    }
                } else {
                    $errors[] = "Chỉ cho phép upload các định dạng JPG, PNG, JPEG, GIF.";
                }
            }


            $errors = [];

            // Kiểm tra dữ liệu đầu vào
            if (empty($hoTen)) {
                $errors[] = "Họ tên không được để trống.";
            }
            if (empty($email)) {
                $errors[] = "Email không được để trống.";
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = "Email không hợp lệ.";
            }
            if (empty($soDienThoai)) {
                $errors[] = "Số điện thoại không được để trống.";
            } elseif (strlen($soDienThoai) != 10) {
                $errors[] = "Số điện thoại phải gồm 10 chữ số.";
            }
            if (empty($errors)) {
                // Cập nhật thông tin người dùng
                $updateUser = $this->userModel->updateUserInfo($nguoiDung_id, $hoTen, $ngaySinh, $diaChi, $anhDaiDien);

                // Cập nhật thông tin tài khoản
                $updateAccount = $this->userModel->updateAccountInfo($id, $email, $soDienThoai);

                // Cập nhật trạng thái tài khoản
                $updateStatus = $this->userModel->updateAccountStatus($id, $trangThaiTK_id);

                // Cập nhật vai trò người dùng
                $updateRole = $this->userModel->updateUserRole($nguoiDung_id, $vaiTro_id);

                if ($updateUser && $updateAccount) {
                    header('Location: /DA_ADMIN_TEST/Admin/User');
                    exit;
                } else {
                    $errors[] = "Lỗi khi cập nhật thông tin người dùng.";
                }
            }

            // Nếu có lỗi, load lại trang với danh sách lỗi
            $user = $this->userModel->getUserById($id);
            if (!$user) {
                // Không tìm thấy user
                echo "<script>alert('Không tìm thấy người dùng!'); window.location.href='/DA_ADMIN_TEST/Admin/User';</script>";
                return;
            }
            
            $roles = $this->userModel->getAllRoles();
            $accountStatuses = $this->userModel->getAllAccountStatuses();
            include 'app/admin/user/editUsers.php';
        }
    }

    // Xử lý đổi mật khẩu người dùng
// Trong UserController.php
    public function changePassword($id = null)
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int) ($_POST['id'] ?? 0);
            $matKhauCu = $_POST['matKhauCu'] ?? '';
            $matKhauMoi = $_POST['matKhauMoi'] ?? '';
            $xacNhanMatKhau = $_POST['xacNhanMatKhau'] ?? '';

            $errors = [];

            // Kiểm tra dữ liệu đầu vào
            if (empty($matKhauCu)) {
                $errors[] = "Mật khẩu cũ không được để trống.";
            }
            if (empty($matKhauMoi)) {
                $errors[] = "Mật khẩu mới không được để trống.";
            }
            if ($matKhauMoi !== $xacNhanMatKhau) {
                $errors[] = "Mật khẩu mới và xác nhận mật khẩu không khớp.";
            }

            if (empty($errors)) {
                $result = $this->userModel->changePassword($id, $matKhauCu, $matKhauMoi);

                if ($result['success']) {
                    $_SESSION['success_message'] = $result['message'];
                    header('Location: /DA_ADMIN_TEST/Admin/User');
                    exit;
                } else {
                    $errors[] = $result['message'] ?? "Lỗi khi đổi mật khẩu.";
                }
            }

            // Nếu có lỗi, load lại form đổi mật khẩu với thông tin người dùng và danh sách lỗi
            $user = $this->userModel->getUserById($id);
            include 'app/admin/user/changePassword.php';
        } else {
            // Nếu tham số $id được truyền từ URL, dùng luôn
            if ($id === null) {
                $id = (int) ($_GET['id'] ?? 0);
            }
            $user = $this->userModel->getUserById($id);
            if ($user) {
                include 'app/admin/user/changePassword.php';
            } else {
                echo "<script>alert('Không tìm thấy người dùng!'); window.location.href='/DA_ADMIN_TEST/Admin/User';</script>";
            }
        }
    }


    // Xử lý khoá/mở khoá tài khoản
    public function toggleAccountStatus($id, $status)
    {
        $newStatus = ($status == 1) ? 2 : 1; // 1: Hoạt động, 2: Khoá

        if ($this->userModel->updateAccountStatus($id, $newStatus)) {
            header('Location: /DA_ADMIN_TEST/Admin/User');
            exit;
        } else {
            echo "<script>alert('Không thể thay đổi trạng thái tài khoản!'); window.location.href='/DA_ADMIN_TEST/Admin/User';</script>";
        }
    }

    // Xử lý đăng nhập
    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';

            $errors = [];

            if (empty($username) || empty($password)) {
                $errors[] = "Vui lòng nhập đầy đủ tên đăng nhập và mật khẩu.";
            }

            if (empty($errors)) {
                $result = $this->userModel->login($username, $password);

                if ($result['success']) {
                    // Lưu thông tin người dùng vào session
                    $_SESSION['user_id'] = $result['user_id'];
                    $_SESSION['nguoiDung_id'] = $result['nguoiDung_id'];
                    $_SESSION['role'] = $result['role'];

                    // Chuyển hướng đến trang chủ hoặc trang dashboard
                    header('Location: /DA_ADMIN_TEST/Admin/Dashboard');
                    exit;
                } else {
                    $errors[] = $result['message'] ?? "Đăng nhập thất bại.";
                }
            }

            // Nếu có lỗi, load lại trang với danh sách lỗi
            include 'app/admin/auth/login.php';
        } else {
            include 'app/admin/auth/login.php';
        }
    }

    // Xử lý đăng xuất
    public function logout()
    {
        // Huỷ session
        session_start();
        session_unset();
        session_destroy();

        // Chuyển hướng đến trang đăng nhập
        header('Location: /DA_ADMIN_TEST/Admin/User/login');
        exit;
    }

    // Tăng điểm tích luỹ
    public function addPoints()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nguoiDung_id = $_POST['nguoiDung_id'] ?? 0;
            $points = $_POST['points'] ?? 0;

            if (!empty($nguoiDung_id) && $points > 0) {
                if ($this->userModel->increasePoints($nguoiDung_id, $points)) {
                    echo "<script>alert('Cập nhật điểm tích luỹ thành công!'); window.location.href='/DA_ADMIN_TEST/Admin/User/viewUser/" . $nguoiDung_id . "';</script>";
                } else {
                    echo "<script>alert('Lỗi khi cập nhật điểm tích luỹ!'); window.location.href='/DA_ADMIN_TEST/Admin/User/viewUser/" . $nguoiDung_id . "';</script>";
                }
            } else {
                echo "<script>alert('Dữ liệu không hợp lệ!'); window.location.href='/DA_ADMIN_TEST/Admin/User';</script>";
            }
        }
    }
    // Thêm phương thức deleteUser vào UserController
    public function deleteUser($id)
    {
        // Gọi hàm deleteUser trong model với id tài khoản cần xoá
        $result = $this->userModel->deleteUser($id);

        if ($result['success']) {
            // Nếu xoá thành công, chuyển hướng về trang danh sách người dùng
            header('Location: /DA_ADMIN_TEST/Admin/User');
            exit;
        } else {
            // Nếu xoá thất bại, hiển thị thông báo lỗi và chuyển hướng về trang danh sách người dùng
            echo "<script>alert('{$result['message']}'); window.location.href='/DA_ADMIN_TEST/Admin/User';</script>";
        }
    }

}