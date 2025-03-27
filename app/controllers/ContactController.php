<?php
// Nạp các file cần thiết
require_once('app/config/PlayHouseDBTest.php');
require_once('app/models/ContactModel.php');

class ContactController {
    private $contactModel;
    private $db;

    public function __construct() {
        // Khởi tạo kết nối CSDL từ lớp Database đã cấu hình
        $this->db = (new Database())->getConnection();
        $this->contactModel = new ContactModel($this->db);
    }

    // Hiển thị trang liên hệ
    public function index() {
        include 'app/views/contact.php';
    }

    // Xử lý gửi tin nhắn liên hệ từ form (có thể được gọi qua POST hoặc qua API)
    public function send() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Lấy dữ liệu từ form
            $name    = isset($_POST['name']) ? $_POST['name'] : '';
            $email   = isset($_POST['email']) ? $_POST['email'] : '';
            $phone   = isset($_POST['phone']) ? $_POST['phone'] : '';
            $subject = isset($_POST['subject']) ? $_POST['subject'] : '';
            $message = isset($_POST['message']) ? $_POST['message'] : '';

            // Lấy thông tin người dùng từ session (giả sử đã đăng nhập)
            session_start();
            if (isset($_SESSION['user_id'])) {
                $nguoiDung_id = $_SESSION['user_id'];
            } else {
                // Nếu chưa đăng nhập, sử dụng tài khoản mặc định (chỉ dùng trong môi trường thử nghiệm)
                $nguoiDung_id = 1;
            }
            
            // Lấy thông tin người dùng để điền sẵn nếu cần
            $userInfo = $this->contactModel->getUserInfo($nguoiDung_id);
            if ($userInfo) {
                // Nếu các trường chưa được điền, có thể dùng giá trị từ userInfo
                if (empty($name))  $name  = $userInfo->hoTen;
                if (empty($email)) $email = $userInfo->tk_email;
                if (empty($phone)) $phone = $userInfo->tk_phone;
            }

            // Gọi hàm thêm liên hệ với các tham số tương ứng
            $result = $this->contactModel->addContact($nguoiDung_id, $name, $email, $phone, $subject, $message);
            if ($result) {
                // Nếu thành công, chuyển hướng về trang liên hệ kèm thông báo
                header("Location: /DA_ADMIN_TEST/contact?status=success");
                exit();
            } else {
                // Nếu có lỗi, chuyển hướng về trang liên hệ kèm thông báo lỗi
                header("Location: /DA_ADMIN_TEST/contact?status=error");
                exit();
            }
        } else {
            // Nếu không phải yêu cầu POST thì chuyển hướng về trang liên hệ
            header("Location: /DA_ADMIN_TEST/contact");
            exit();
        }
    }
}
?>
