<?php
// Controller cho thanh toán đơn hàng
class CheckoutController
{
    private $checkoutModel;
    private $db;
    private $shippingFee = 30000; // Phí vận chuyển mặc định
    private $productModel;

    public function __construct()
    {
        require_once('app/config/PlayHouseDBTest.php');
        require_once('app/models/CheckoutModel.php');
        require_once('app/models/ProductModel.php');

        $this->db = (new Database())->getConnection();
        $this->checkoutModel = new CheckoutModel($this->db);
        $this->productModel = new ProductModel($this->db);

        if (!isset($_SESSION['user_id'])) {
            $_SESSION['user_id'] = 1; // Dành cho thử nghiệm
        }
    }

    /* ==== PHẦN DÀNH CHO THANH TOÁN GIỎ HÀNG ==== */

    // Hiển thị trang thanh toán giỏ hàng
    public function index()
    {
        $userId = $_SESSION['user_id'];
        $cartItems = $this->checkoutModel->getCartItems($userId);

        if (empty($cartItems)) {
            header('Location: /DA_ADMIN_TEST/gio-hang');
            exit;
        }

        $cartTotal = $this->checkoutModel->getCartTotal($userId);
        $discount = 0;
        $promoCode = $_SESSION['promo_code'] ?? null;

        if ($promoCode) {
            $promotion = $this->checkoutModel->applyPromoCode($promoCode);
            if ($promotion) {
                $discount = $cartTotal * ($promotion->giaTriGiamGia / 100);
            }
        }

        $grandTotal = $cartTotal + $this->shippingFee - $discount;
        //$userInfo = $this->checkoutModel->getUserInfo($userId);

        include 'app/views/checkout.php';
    }

    // Xử lý áp dụng mã giảm giá cho giỏ hàng
    public function applyPromoCode()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $promoCode = $_POST['couponInput'] ?? '';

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
            header('Location: /DA_ADMIN_TEST/gio-hang/thanh-toan');
            exit;
        }
    }

    // Xóa mã giảm giá cho giỏ hàng
    public function removePromoCode()
    {
        if (isset($_SESSION['promo_code'])) {
            unset($_SESSION['promo_code']);
            $_SESSION['success_message'] = "Đã bỏ áp dụng mã giảm giá!";
        }
        header('Location: /DA_ADMIN_TEST/gio-hang/thanh-toan');
        exit;
    }

    // Xử lý đặt hàng từ giỏ hàng
    public function placeOrder()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userId = $_SESSION['user_id'];
            $receiverName = $_POST['name'] ?? '';
            $address = $_POST['address'] ?? '';
            $phone = $_POST['phone'] ?? '';
            $note = $_POST['message'] ?? '';
            $paymentMethod = $_POST['pay-method'] ?? 'offline';

            $errors = [];
            if (empty($receiverName)) { $errors[] = "Vui lòng nhập họ tên người nhận"; }
            if (empty($address)) { $errors[] = "Vui lòng nhập địa chỉ nhận hàng"; }
            if (empty($phone)) { $errors[] = "Vui lòng nhập số điện thoại"; }
            elseif (!preg_match('/^[0-9]{10,11}$/', $phone)) { $errors[] = "Số điện thoại không hợp lệ"; }

            if (!empty($errors)) {
                $_SESSION['checkout_errors'] = $errors;
                header('Location: /DA_ADMIN_TEST/gio-hang/thanh-toan');
                exit;
            }

            $discount = 0;
            if (isset($_SESSION['promo_code'])) {
                $promoCode = $_SESSION['promo_code'];
                $promotion = $this->checkoutModel->applyPromoCode($promoCode);
                if ($promotion) {
                    $cartTotal = $this->checkoutModel->getCartTotal($userId);
                    $discount = $cartTotal * ($promotion->giaTriGiamGia / 100);
                }
            }

            $shippingTrackingNumber = $this->checkoutModel->generateShippingCode();
            $orderId = $this->checkoutModel->createOrder($userId, $shippingTrackingNumber);

            if ($orderId) {
                $this->checkoutModel->saveShippingInfo($orderId, $receiverName, $phone, $address, $this->shippingFee, $note, $shippingTrackingNumber);
                $this->checkoutModel->savePaymentInfo($orderId, $paymentMethod, $this->shippingFee, $discount);
                unset($_SESSION['promo_code']);
                $_SESSION['order_success'] = true;
                $_SESSION['order_id'] = $orderId;
                $_SESSION['order_type'] = 'cart';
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

    /* ==== PHẦN DÀNH CHO "MUA NGAY" ==== */

    // Bước 1: Lưu thông tin sản phẩm mua ngay vào session
    public function buyNow()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userId = $_SESSION['user_id'];
            $productId = intval($_POST['product_id'] ?? 0);
            $quantity = intval($_POST['quantity'] ?? 1);

            if (!$productId) {
                $_SESSION['error_message'] = "Sản phẩm không tồn tại.";
                header("Location: /DA_ADMIN_TEST/trang-chu");
                exit;
            }

            $product = $this->productModel->getProductById($productId);
            if (!$product) {
                $_SESSION['error_message'] = "Sản phẩm không tồn tại.";
                header("Location: /DA_ADMIN_TEST/trang-chu");
                exit;
            }

            if ($product['soLuongTon'] < $quantity) {
                $_SESSION['error_message'] = "Số lượng sản phẩm không đủ.";
                header("Location: /DA_ADMIN_TEST/san-pham/" . $productId);
                exit;
            }

            $price = $product['gia'];
            if (isset($product['giaTriGiamGia']) && $product['giaTriGiamGia'] > 0) {
                $price = $product['giaSauGiam'];
            }
            $total = $price * $quantity;

            $_SESSION['mua_ngay_item'] = [
                'id'         => $productId,
                'tenSanPham' => $product['tenSanPham'],
                'hinhAnh'    => $product['hinhAnh'],
                'soLuong'    => $quantity,
                'gia'        => $price,
                'tongTien'   => $total
            ];

            header("Location: /DA_ADMIN_TEST/san-pham/mua-ngay/thanh-toan");
            exit;
        } else {
            header("Location: /DA_ADMIN_TEST/trang-chu");
            exit;
        }
    }

    // Hiển thị trang thanh toán cho mua ngay
    public function thanhToan()
    {
        if (isset($_SESSION['mua_ngay_item'])) {
            $item = $_SESSION['mua_ngay_item'];
            $cartItems = [(object)$item];
            $cartTotal = $item['tongTien'];
    
            $discount = 0;
            $promoCode = $_SESSION['promo_code'] ?? null;
            if ($promoCode) {
                $promotion = $this->checkoutModel->applyPromoCode($promoCode);
                if ($promotion) {
                    $discount = $cartTotal * ($promotion->giaTriGiamGia / 100);
                }
            }
            $grandTotal = $cartTotal + $this->shippingFee - $discount;
            $userId = $_SESSION['user_id'];
            //$userInfo = $this->checkoutModel->getUserInfo($userId);
        } else {
            header('Location: /DA_ADMIN_TEST/gio-hang');
            exit;
        }
        include 'app/views/pay-now.php';
    }
    

    // Xử lý áp dụng mã giảm giá cho mua ngay
    public function applyPromoCodeBuyNow()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $promoCode = $_POST['couponInput'] ?? '';

            if (empty($promoCode)) {
                header('Location: /DA_ADMIN_TEST/san-pham/mua-ngay/thanh-toan');
                exit;
            }

            $promotion = $this->checkoutModel->applyPromoCode($promoCode);
            if ($promotion) {
                $_SESSION['promo_code'] = $promoCode;
                $_SESSION['success_message'] = "Áp dụng mã giảm giá thành công!";
            } else {
                $_SESSION['error_message'] = "Mã giảm giá không hợp lệ hoặc đã hết hạn!";
            }
            header('Location: /DA_ADMIN_TEST/san-pham/mua-ngay/thanh-toan');
            exit;
        }
    }

    // Xóa mã giảm giá cho mua ngay
    public function removePromoCodeBuyNow()
    {
        if (isset($_SESSION['promo_code'])) {
            unset($_SESSION['promo_code']);
            $_SESSION['success_message'] = "Đã bỏ áp dụng mã giảm giá!";
        }
        header('Location: /DA_ADMIN_TEST/san-pham/mua-ngay/thanh-toan');
        exit;
    }

// Phần của Controller dành cho "Mua Ngay"
public function placeOrderMuaNgay()
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $userId = $_SESSION['user_id'];
        $receiverName = $_POST['name'] ?? '';
        $address      = $_POST['address'] ?? '';
        $phone        = $_POST['phone'] ?? '';
        $note         = $_POST['message'] ?? '';
        $paymentMethod= $_POST['pay-method'] ?? 'offline';

        $errors = [];
        if (empty($receiverName)) { $errors[] = "Vui lòng nhập họ tên người nhận"; }
        if (empty($address)) { $errors[] = "Vui lòng nhập địa chỉ nhận hàng"; }
        if (empty($phone)) { $errors[] = "Vui lòng nhập số điện thoại"; }
        elseif (!preg_match('/^[0-9]{10,11}$/', $phone)) { $errors[] = "Số điện thoại không hợp lệ"; }

        if (!empty($errors)) {
            $_SESSION['checkout_errors'] = $errors;
            header("Location: /DA_ADMIN_TEST/san-pham/mua-ngay/thanh-toan");
            exit;
        }

        if (!isset($_SESSION['mua_ngay_item'])) {
            $_SESSION['error_message'] = "Đơn hàng mua ngay không tồn tại.";
            header("Location: /DA_ADMIN_TEST/trang-chu");
            exit;
        }
        $item = $_SESSION['mua_ngay_item'];
        $total = $item['tongTien'];

        $discount = 0;
        if (isset($_SESSION['promo_code'])) {
            $promoCode = $_SESSION['promo_code'];
            $promotion = $this->checkoutModel->applyPromoCode($promoCode);
            if ($promotion) {
                $discount = $total * ($promotion->giaTriGiamGia / 100);
            }
        }
        $shippingTrackingNumber = $this->checkoutModel->generateShippingCode();

        // Sử dụng phương thức tạo đơn hàng dành riêng cho mua ngay
        $orderId = $this->checkoutModel->createOrderForBuyNow($userId, $shippingTrackingNumber, $item);
        if ($orderId) {
            // Lưu thông tin vận chuyển và thanh toán
            $this->checkoutModel->saveShippingInfo($orderId, $receiverName, $phone, $address, $this->shippingFee, $note, $shippingTrackingNumber);
            $this->checkoutModel->savePaymentInfo($orderId, $paymentMethod, $this->shippingFee, $discount);
            unset($_SESSION['mua_ngay_item']);
            unset($_SESSION['promo_code']);
            $_SESSION['order_success'] = true;
            $_SESSION['order_id'] = $orderId;
            $_SESSION['order_type'] = 'buy_now'; // Đánh dấu đây là đơn mua ngay
            header("Location: /DA_ADMIN_TEST/san-pham/mua-ngay/thanh-toan/confirmation");
            exit;
        } else {
            $_SESSION['error_message'] = "Có lỗi khi xử lý đơn hàng.";
            header("Location: /DA_ADMIN_TEST/san-pham/" . $item['id']);
            exit;
        }
    } else {
        header("Location: /DA_ADMIN_TEST/trang-chu");
        exit;
    }
}

// Phương thức hiển thị trang xác nhận đơn hàng (dùng chung)
public function confirmation()
{
    if (!isset($_SESSION['order_success']) || !$_SESSION['order_success']) {
        // Dựa vào flag order_type để chuyển hướng đúng
        if (isset($_SESSION['order_type']) && $_SESSION['order_type'] === 'buy_now') {
            header('Location: /DA_ADMIN_TEST/san-pham/mua-ngay/thanh-toan');
        } else {
            header('Location: /DA_ADMIN_TEST/gio-hang/thanh-toan');
        }
        exit;
    }
    $orderId = $_SESSION['order_id'] ?? null;
    include 'app/views/orderConfirmation.php';
}

}
?>
