<?php
require_once('app/config/PlayHouseDBTest.php');
require_once('app/models/CheckOrderModel.php');

class CheckOrderController {
    private $orderModel;
    
    public function __construct() {
        $this->orderModel = new CheckOrderModel();
    }
    
    /**
     * Hiển thị trang kiểm tra đơn hàng
     */
    public function index() {
        // Hiển thị form tìm kiếm đơn hàng
        require_once 'app/views/check-order.php';
    }
    
    /**
     * Xử lý yêu cầu kiểm tra đơn hàng
     */
    public function check() {
        // Xử lý form khi người dùng submit
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Lấy và làm sạch dữ liệu số điện thoại
            $phone = isset($_POST['phone']) ? $this->sanitizeInput($_POST['phone']) : '';
            
            // Validate số điện thoại
            if (empty($phone) || !$this->validatePhone($phone)) {
                $_SESSION['order_message'] = 'Số điện thoại không hợp lệ. Vui lòng kiểm tra lại.';
                header('Location: /DA_ADMIN_TEST/kiem-tra-don-hang');
                exit;
            }
            
            // Tìm đơn hàng theo số điện thoại
            $order = $this->orderModel->findOrderByPhone($phone);
            
            if (!$order) {
                $_SESSION['order_message'] = 'Không tìm thấy đơn hàng với số điện thoại này.';
            }
            
            // Trả về view với dữ liệu đơn hàng
            require_once 'app/views/check-order.php';
        } else {
            // Redirect về trang form tìm kiếm
            header('Location: /DA_ADMIN_TEST/kiem-tra-don-hang');
            exit;
        }
    }
    
    /**
     * Sanitize dữ liệu đầu vào
     * 
     * @param string $input Dữ liệu cần làm sạch
     * @return string Dữ liệu đã được làm sạch
     */
    private function sanitizeInput($input) {
        $input = trim($input);
        $input = stripslashes($input);
        $input = htmlspecialchars($input);
        return $input;
    }
    
    /**
     * Validate số điện thoại
     * 
     * @param string $phone Số điện thoại cần kiểm tra
     * @return bool True nếu số điện thoại hợp lệ
     */
    private function validatePhone($phone) {
        // Kiểm tra số điện thoại Việt Nam (10-11 số, bắt đầu bằng 0)
        return preg_match('/^0[0-9]{9,10}$/', $phone);
    }
}
?>