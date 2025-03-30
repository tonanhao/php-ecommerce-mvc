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
    // Phương thức hiển thị trang thanh toán cho đơn hàng (cho cả giỏ hàng và mua ngay)
    // Trong trường hợp mua ngay, chúng ta sẽ lấy thông tin đơn hàng từ session 'mua_ngay_item'
    public function thanhToan()
    {
        // Nếu có đơn hàng "MUA NGAY" đã được lưu vào session
        if (isset($_SESSION['mua_ngay_item'])) {
            // Lấy thông tin đơn hàng mua ngay từ session
            $item = $_SESSION['mua_ngay_item'];
            // Tạo biến $cartItems chứa một phần tử (theo kiểu object để view hiển thị)
            $cartItems = [ (object)$item ];
            $cartTotal = $item['tongTien'];
            // Trong mua ngay, thường không áp dụng mã giảm giá
            $discount = 0;
            $promoCode = isset($_SESSION['promo_code']) ? $_SESSION['promo_code'] : null;
            if ($promoCode) {
                $promotion = $this->checkoutModel->applyPromoCode($promoCode);
                if ($promotion) {
                    $discount = $cartTotal * ($promotion->giaTriGiamGia / 100);
                }
            }
            $grandTotal = $cartTotal + $this->shippingFee - $discount;
            
            // Giả sử thông tin người dùng được lấy từ UserModel (hoặc từ session)
            //$userModel = new UserModel($this->db);
            //$userInfo = $userModel->getUserInfo($_SESSION['user_id']);
        }
        // Nếu không có mua ngay, có thể là thanh toán giỏ hàng (nếu cần xử lý riêng)
        else {
            $userId = $_SESSION['user_id'];
            $cartItems = $this->checkoutModel->getCartItems($userId);
            if (empty($cartItems)) {
                header('Location: /DA_ADMIN_TEST/gio-hang');
                exit;
            }
            $cartTotal = $this->checkoutModel->getCartTotal($userId);
            $discount = 0;
            $promoCode = isset($_SESSION['promo_code']) ? $_SESSION['promo_code'] : null;
            if ($promoCode) {
                $promotion = $this->checkoutModel->applyPromoCode($promoCode);
                if ($promotion) {
                    $discount = $cartTotal * ($promotion->giaTriGiamGia / 100);
                }
            }
            $grandTotal = $cartTotal + $this->shippingFee - $discount;
            
            // Lấy thông tin người dùng
            //$userModel = new UserModel($this->db);
            //$userInfo = $userModel->getUserInfo($userId);
        }

        include 'app/views/checkout.php';
    }

    // Phương thức xử lý "MUA NGAY" từ trang chi tiết sản phẩm
    public function buyNow()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userId = $_SESSION['user_id'];
            $productId = $_POST['product_id'] ?? null;
            $quantity = intval($_POST['quantity'] ?? 1);

            if (!$productId) {
                $_SESSION['error_message'] = "Sản phẩm không tồn tại.";
                header("Location: /DA_ADMIN_TEST/trang-chu");
                exit;
            }

            // Lấy thông tin sản phẩm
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

            // Xác định giá sản phẩm (nếu có giảm giá)
            $price = $product['gia'];
            if (isset($product['giaTriGiamGia']) && $product['giaTriGiamGia'] > 0) {
                $price = $product['giaSauGiam'];
            }
            $total = $price * $quantity;

            // Tạo mã vận đơn
            $shippingTrackingNumber = $this->checkoutModel->generateShippingCode();

            try {
                $this->db->beginTransaction();

                // Tạo đơn hàng mới
                $orderQuery = "INSERT INTO DonHang (nguoiDung_id, maVanDon) VALUES (:userId, :shippingTrackingNumber)";
                $orderStmt = $this->db->prepare($orderQuery);
                $orderStmt->bindParam(':userId', $userId, PDO::PARAM_INT);
                $orderStmt->bindParam(':shippingTrackingNumber', $shippingTrackingNumber);
                $orderStmt->execute();
                $orderId = $this->db->lastInsertId();

                // Thêm chi tiết đơn hàng cho sản phẩm được mua ngay
                $orderDetailQuery = "INSERT INTO ChiTietDonHang 
                    (donHang_id, sanPham_id, soLuong, gia, tongTien, ghiChu, ngayTao)
                    VALUES (:orderId, :productId, :quantity, :price, :total, '', :createdDate)";
                $orderDetailStmt = $this->db->prepare($orderDetailQuery);
                $today = date('Y-m-d');
                $orderDetailStmt->bindParam(':orderId', $orderId, PDO::PARAM_INT);
                $orderDetailStmt->bindParam(':productId', $productId, PDO::PARAM_INT);
                $orderDetailStmt->bindParam(':quantity', $quantity, PDO::PARAM_INT);
                $orderDetailStmt->bindParam(':price', $price);
                $orderDetailStmt->bindParam(':total', $total);
                $orderDetailStmt->bindParam(':createdDate', $today);
                $orderDetailStmt->execute();

                // Cập nhật số lượng tồn kho
                $updateQuery = "UPDATE SanPham SET soLuongTon = soLuongTon - :quantity WHERE id = :productId";
                $updateStmt = $this->db->prepare($updateQuery);
                $updateStmt->bindParam(':quantity', $quantity, PDO::PARAM_INT);
                $updateStmt->bindParam(':productId', $productId, PDO::PARAM_INT);
                $updateStmt->execute();

                // Lưu thông tin vận chuyển (sử dụng thông tin mặc định)
                $receiverName = "Người mua";
                $phone = "0000000000";
                $address = "Địa chỉ mặc định";
                $expectedDate = date('Y-m-d', strtotime('+3 days'));
                $shippingQuery = "INSERT INTO ThongTinVanChuyen 
                    (donHang_id, trangThaiDonHang_id, hoTenNguoiNhan, soDienThoaiNhanHang, 
                     diaChiGiaoNhan, phiVanChuyen, ngayGiaoDuKien, maVanDon)
                    VALUES (:orderId, 1, :receiverName, :phone, :address, :shippingFee, :expectedDate, :shippingTrackingNumber)";
                $shippingStmt = $this->db->prepare($shippingQuery);
                $shippingStmt->bindParam(':orderId', $orderId, PDO::PARAM_INT);
                $shippingStmt->bindParam(':receiverName', $receiverName);
                $shippingStmt->bindParam(':phone', $phone);
                $shippingStmt->bindParam(':address', $address);
                $shippingStmt->bindParam(':shippingFee', $this->shippingFee);
                $shippingStmt->bindParam(':expectedDate', $expectedDate);
                $shippingStmt->bindParam(':shippingTrackingNumber', $shippingTrackingNumber);
                $shippingStmt->execute();

                // Lưu thông tin thanh toán (mặc định thanh toán khi nhận hàng)
                $paymentMethod = 'offline';
                $orderTotal = $total + $this->shippingFee;
                $paymentStatusId = ($paymentMethod == 'offline') ? 1 : 3;
                $paymentQuery = "INSERT INTO ThongTinThanhToan 
                    (donHang_id, trangThaiThanhToan_id, phuongThucThanhToan, soTien, ngayThanhToan, maGiaoDich)
                    VALUES (:orderId, :paymentStatusId, :paymentMethod, :amount, null, null)";
                $paymentStmt = $this->db->prepare($paymentQuery);
                $paymentStmt->bindParam(':orderId', $orderId, PDO::PARAM_INT);
                $paymentStmt->bindParam(':paymentStatusId', $paymentStatusId, PDO::PARAM_INT);
                $paymentStmt->bindParam(':paymentMethod', $paymentMethod);
                $paymentStmt->bindParam(':amount', $orderTotal);
                $paymentStmt->execute();

                $this->db->commit();

                // Lưu thông tin đơn hàng "MUA NGAY" vào session để hiển thị trong view thanh toán
                $_SESSION['order_success'] = true;
                $_SESSION['order_id'] = $orderId;
                $_SESSION['mua_ngay_item'] = [
                    'id' => $productId,
                    'tenSanPham' => $product['tenSanPham'],
                    'hinhAnh' => $product['hinhAnh'],
                    'soLuong' => $quantity,
                    'gia' => $price,
                    'tongTien' => $total
                ];

                // Chuyển hướng đến trang thanh toán cho đơn hàng "MUA NGAY"
                header("Location: /DA_ADMIN_TEST/san-pham/mua-ngay/thanh-toan");
                exit;
            } catch (Exception $e) {
                $this->db->rollBack();
                $_SESSION['error_message'] = "Có lỗi khi xử lý đơn hàng: " . $e->getMessage();
                header("Location: /DA_ADMIN_TEST/san-pham/" . $productId);
                exit;
            }
        } else {
            header("Location: /DA_ADMIN_TEST/trang-chu");
            exit;
        }
    }

}
