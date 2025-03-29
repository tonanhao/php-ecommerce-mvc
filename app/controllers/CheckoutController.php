<?php
// Controller cho thanh toán đơn hàng
class CheckoutController
{
    private $checkoutModel;
    private $db;
    private $shippingFee = 30000; // Phí vận chuyển mặc định

    public function __construct()
    {
        require_once('app/config/PlayHouseDBTest.php');
        require_once('app/models/CheckoutModel.php');

        $this->db = (new Database())->getConnection();
        $this->checkoutModel = new CheckoutModel($this->db);

        // Tạm thời thiết lập user_id nếu chưa có đăng nhập
        if (!isset($_SESSION['user_id'])) {
            $_SESSION['user_id'] = 1; // Đặt cứng user_id = 1 cho mục đích thử nghiệm
        }
    }

    // Hiển thị trang thanh toán
    public function index()
    {
        // Nếu chưa đăng nhập, tạm thời bỏ qua kiểm tra
        // if (!isset($_SESSION['user_id'])) {
        //     header('Location: /DA_ADMIN_TEST/login?redirect=gio-hang/thanh-toan');
        //     exit;
        // }

        $userId = $_SESSION['user_id'];

        // Lấy thông tin giỏ hàng
        $cartItems = $this->checkoutModel->getCartItems($userId);

        // Nếu giỏ hàng trống, chuyển về trang giỏ hàng
        if (empty($cartItems)) {
            header('Location: /DA_ADMIN_TEST/gio-hang');
            exit;
        }

        // Lấy thông tin người dùng để điền sẵn vào form
        //$userInfo = $this->checkoutModel->getUserInfo($userId);

        // Tính tổng tiền giỏ hàng
        $cartTotal = $this->checkoutModel->getCartTotal($userId);

        // Mã giảm giá (nếu có)
        $discount = 0;
        $promoCode = isset($_SESSION['promo_code']) ? $_SESSION['promo_code'] : null;

        if ($promoCode) {
            $promotion = $this->checkoutModel->applyPromoCode($promoCode);
            if ($promotion) {
                $discount = $cartTotal * ($promotion->giaTriGiamGia / 100);
            }
        }

        // Tổng thanh toán
        $grandTotal = $cartTotal + $this->shippingFee - $discount;

        // Hiển thị form thanh toán
        include 'app/views/checkout.php';
    }

    // Xử lý áp dụng mã giảm giá
    public function applyPromoCode()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $promoCode = $_POST['couponInput'] ?? '';

            // Nếu không nhập mã giảm giá thì không thực hiện gì, chuyển về trang thanh toán
            if (empty($promoCode)) {
                header('Location: /DA_ADMIN_TEST/gio-hang/thanh-toan');
                exit;
            }

            $promotion = $this->checkoutModel->applyPromoCode($promoCode);

            if ($promotion) {
                $_SESSION['promo_code'] = $promoCode;
                $_SESSION['success_message'] = "Áp dụng mã giảm giá thành công!";
            } else {
                $_SESSION['error_message'] = "Mã giảm giá không hợp lệ hoặc đã hết hạn!";
            }

            // Quay lại trang thanh toán
            header('Location: /DA_ADMIN_TEST/gio-hang/thanh-toan');
            exit;
        }
    }
    // Thêm phương thức này vào CheckoutController
    public function removePromoCode()
    {
        // Xóa mã giảm giá khỏi session
        if (isset($_SESSION['promo_code'])) {
            unset($_SESSION['promo_code']);
            $_SESSION['success_message'] = "Đã bỏ áp dụng mã giảm giá!";
        }

        // Quay lại trang thanh toán
        header('Location: /DA_ADMIN_TEST/gio-hang/thanh-toan');
        exit;
    }
    // Xử lý đặt hàng
    public function placeOrder()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userId = $_SESSION['user_id'];

            // Lấy dữ liệu từ form
            $receiverName = $_POST['name'] ?? '';
            $address = $_POST['address'] ?? '';
            $phone = $_POST['phone'] ?? '';
            $note = $_POST['message'] ?? '';
            $paymentMethod = $_POST['pay-method'] ?? 'offline';

            // Validate dữ liệu
            $errors = [];
            if (empty($receiverName)) {
                $errors[] = "Vui lòng nhập họ tên người nhận";
            }
            if (empty($address)) {
                $errors[] = "Vui lòng nhập địa chỉ nhận hàng";
            }
            if (empty($phone)) {
                $errors[] = "Vui lòng nhập số điện thoại";
            } elseif (!preg_match('/^[0-9]{10,11}$/', $phone)) {
                $errors[] = "Số điện thoại không hợp lệ";
            }

            // Nếu có lỗi, quay lại trang thanh toán
            if (!empty($errors)) {
                $_SESSION['checkout_errors'] = $errors;
                header('Location: /DA_ADMIN_TEST/gio-hang/thanh-toan');
                exit;
            }
            // Tính lại giảm giá (discount) ngay trong hàm đặt hàng
            $discount = 0;
            if (isset($_SESSION['promo_code'])) {
                $promoCode = $_SESSION['promo_code'];
                $promotion = $this->checkoutModel->applyPromoCode($promoCode);
                if ($promotion) {
                    $cartTotal = $this->checkoutModel->getCartTotal($userId);
                    $discount = $cartTotal * ($promotion->giaTriGiamGia / 100);
                }
            }
            // Tạo mã vận đơn
            $shippingTrackingNumber = $this->checkoutModel->generateShippingCode();

            // Tạo đơn hàng mới
            $orderId = $this->checkoutModel->createOrder($userId, $shippingTrackingNumber);

            if ($orderId) {
                // Lưu thông tin vận chuyển, truyền thêm mã vận đơn
                $this->checkoutModel->saveShippingInfo($orderId, $receiverName, $phone, $address, $this->shippingFee, $note, $shippingTrackingNumber);
                // Lưu thông tin thanh toán
                $this->checkoutModel->savePaymentInfo($orderId, $paymentMethod, $this->shippingFee, $discount);


                // Xóa thông tin mã giảm giá trong session
                unset($_SESSION['promo_code']);

                // Lưu thông tin order id vào session (nếu cần)
                $_SESSION['order_success'] = true;
                $_SESSION['order_id'] = $orderId;

                // Chuyển đến trang xác nhận đơn hàng với đường dẫn cố định
                header('Location: /DA_ADMIN_TEST/gio-hang/thanh-toan/confirmation');
                exit;
            } else {
                $_SESSION['checkout_errors'] = ["Đã xảy ra lỗi khi xử lý đơn hàng, vui lòng thử lại!"];
                header('Location: /DA_ADMIN_TEST/gio-hang/thanh-toan');
                exit;
            }
        } else {
            header('Location: /DA_ADMIN_TEST/gio-hang/thanh-toan');
            exit;
        }
    }
    // Hiển thị trang xác nhận đơn hàng
    public function confirmation()
    {
        // Bạn có thể lấy thông tin đơn hàng từ session hoặc từ cơ sở dữ liệu nếu cần
        if (!isset($_SESSION['order_success']) || !$_SESSION['order_success']) {
            header('Location: /DA_ADMIN_TEST/gio-hang/thanh-toan');
            exit;
        }

        // Ví dụ: lấy order_id từ session
        $orderId = $_SESSION['order_id'] ?? null;

        // Sau khi hiển thị trang xác nhận, có thể xóa bỏ thông tin xác nhận trong session
        // unset($_SESSION['order_success'], $_SESSION['order_id']);

        include 'app/views/orderConfirmation.php';
    }

}
