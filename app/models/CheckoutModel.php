<?php
// Model cho thanh toán đơn hàng
class CheckoutModel
{
    private $conn;
    private $userTable = "NguoiDung";
    private $cartTable = "GioHang";
    private $cartDetailTable = "ChiTietGioHang";
    private $orderTable = "DonHang";
    private $orderDetailTable = "ChiTietDonHang";
    private $productTable = "SanPham";
    private $shippingTable = "ThongTinVanChuyen";
    private $paymentTable = "ThongTinThanhToan";
    private $orderStatusTable = "TrangThaiDonHang";
    private $paymentStatusTable = "TrangThaiThanhToan";
    private $promotionTable = "KhuyenMai";

    public function __construct($db)
    {
        $this->conn = $db;
    }

    // Lấy thông tin giỏ hàng của người dùng
    public function getCartItems($userId)
    {
        $query = "SELECT c.id as cartId, cg.sanPham_id, cg.soLuong, cg.gia, cg.tongTien, 
                         sp.tenSanPham, sp.hinhAnh, sp.gia as giaGoc, dm.tenDanhMuc
                  FROM " . $this->cartTable . " c
                  JOIN " . $this->cartDetailTable . " cg ON c.id = cg.gioHang_id
                  JOIN " . $this->productTable . " sp ON cg.sanPham_id = sp.id
                  JOIN DanhMucSanPham dm ON sp.danhMuc_id = dm.id
                  WHERE c.nguoiDung_id = :userId";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':userId', $userId, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    // Tính tổng tiền trong giỏ hàng
    public function getCartTotal($userId)
    {
        $query = "SELECT SUM(cg.tongTien) as total
                  FROM " . $this->cartTable . " c
                  JOIN " . $this->cartDetailTable . " cg ON c.id = cg.gioHang_id
                  WHERE c.nguoiDung_id = :userId";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':userId', $userId, PDO::PARAM_INT);
        $stmt->execute();

        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'] ?? 0;
    }

    // Kiểm tra và áp dụng mã giảm giá
    public function applyPromoCode($promoCode)
    {
        $currentDate = date('Y-m-d');
        $query = "SELECT * FROM " . $this->promotionTable . " 
                  WHERE maKhuyenMai = :promoCode 
                  AND ngayBatDau <= :currentDate 
                  AND ngayKetThuc >= :currentDate 
                  AND trangThai = 'Hoạt động'";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':promoCode', $promoCode);
        $stmt->bindParam(':currentDate', $currentDate);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    // Tạo đơn hàng mới
    public function createOrder($userId, $shippingTrackingNumber)
    {
        try {
            $this->conn->beginTransaction();

            // Tạo đơn hàng mới
            $orderQuery = "INSERT INTO " . $this->orderTable . " (nguoiDung_id, maVanDon) 
                           VALUES (:userId, :shippingTrackingNumber)";
            $orderStmt = $this->conn->prepare($orderQuery);
            $orderStmt->bindParam(':userId', $userId, PDO::PARAM_INT);
            $orderStmt->bindParam(':shippingTrackingNumber', $shippingTrackingNumber);
            $orderStmt->execute();
            
            $orderId = $this->conn->lastInsertId();

            // Lấy sản phẩm từ giỏ hàng
            $cartItems = $this->getCartItems($userId);
            
            // Thêm chi tiết đơn hàng
            $orderDetailQuery = "INSERT INTO " . $this->orderDetailTable . " 
                                 (donHang_id, sanPham_id, soLuong, gia, tongTien, ghiChu, ngayTao) 
                                 VALUES (:orderId, :productId, :quantity, :price, :total, :note, :createdDate)";
            $orderDetailStmt = $this->conn->prepare($orderDetailQuery);
            
            $today = date('Y-m-d');
            $note = ''; // Ghi chú có thể được cập nhật sau
            
            foreach ($cartItems as $item) {
                $orderDetailStmt->bindParam(':orderId', $orderId, PDO::PARAM_INT);
                $orderDetailStmt->bindParam(':productId', $item->sanPham_id, PDO::PARAM_INT);
                $orderDetailStmt->bindParam(':quantity', $item->soLuong, PDO::PARAM_INT);
                $orderDetailStmt->bindParam(':price', $item->gia);
                $orderDetailStmt->bindParam(':total', $item->tongTien);
                $orderDetailStmt->bindParam(':note', $note);
                $orderDetailStmt->bindParam(':createdDate', $today);
                $orderDetailStmt->execute();
                
                // Cập nhật số lượng tồn kho
                $this->updateProductStock($item->sanPham_id, $item->soLuong);
            }
            
            // Xóa giỏ hàng sau khi tạo đơn hàng
            $this->clearCart($userId);
            
            $this->conn->commit();
            return $orderId;
        } catch (Exception $e) {
            $this->conn->rollBack();
            return false;
        }
    }

    // Cập nhật số lượng tồn kho sản phẩm
    private function updateProductStock($productId, $quantity)
    {
        $query = "UPDATE " . $this->productTable . " 
                  SET soLuongTon = soLuongTon - :quantity 
                  WHERE id = :productId";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':quantity', $quantity, PDO::PARAM_INT);
        $stmt->bindParam(':productId', $productId, PDO::PARAM_INT);
        return $stmt->execute();
    }

    // Xóa giỏ hàng sau khi đặt hàng thành công
    private function clearCart($userId)
    {
        // Lấy ID giỏ hàng
        $cartQuery = "SELECT id FROM " . $this->cartTable . " WHERE nguoiDung_id = :userId";
        $cartStmt = $this->conn->prepare($cartQuery);
        $cartStmt->bindParam(':userId', $userId, PDO::PARAM_INT);
        $cartStmt->execute();
        $cart = $cartStmt->fetch(PDO::FETCH_OBJ);
        
        if ($cart) {
            // Xóa chi tiết giỏ hàng
            $deleteDetailsQuery = "DELETE FROM " . $this->cartDetailTable . " WHERE gioHang_id = :cartId";
            $deleteDetailsStmt = $this->conn->prepare($deleteDetailsQuery);
            $deleteDetailsStmt->bindParam(':cartId', $cart->id, PDO::PARAM_INT);
            return $deleteDetailsStmt->execute();
        }
        
        return true;
    }

    // Lưu thông tin vận chuyển
    public function saveShippingInfo($orderId, $receiverName, $phone, $address, $shippingFee, $note, $shippingTrackingNumber)
    {
        // Mặc định trạng thái đơn hàng là "Chờ xác nhận" (ID = 1)
        $statusId = 1;
        $expectedDate = date('Y-m-d', strtotime('+3 days'));
        
        $query = "INSERT INTO " . $this->shippingTable . " 
                  (donHang_id, trangThaiDonHang_id, hoTenNguoiNhan, soDienThoaiNhanHang, 
                   diaChiGiaoNhan, phiVanChuyen, ngayGiaoDuKien, maVanDon) 
                  VALUES (:orderId, :statusId, :receiverName, :phone, :address, :shippingFee, :expectedDate, :shippingTrackingNumber)";
                   
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':orderId', $orderId, PDO::PARAM_INT);
        $stmt->bindParam(':statusId', $statusId, PDO::PARAM_INT);
        $stmt->bindParam(':receiverName', $receiverName);
        $stmt->bindParam(':phone', $phone);
        $stmt->bindParam(':address', $address);
        $stmt->bindParam(':shippingFee', $shippingFee);
        $stmt->bindParam(':expectedDate', $expectedDate);
        $stmt->bindParam(':shippingTrackingNumber', $shippingTrackingNumber);
        
        return $stmt->execute();
    }
    

    // Lưu thông tin thanh toán
    public function savePaymentInfo($orderId, $paymentMethod, $shippingFee, $discount)
    {
        // Nếu thanh toán khi nhận hàng, trạng thái là "Chưa thanh toán" (ID = 1)
        // Nếu thanh toán trực tuyến, trạng thái là "Đang xử lý" (ID = 3)
        $statusId = ($paymentMethod == 'offline') ? 1 : 3;
        // Cộng phí vận chuyển vào tổng tiền sản phẩm
        $amount = $this->getOrderTotal($orderId) + $shippingFee - $discount;
        $date = ($paymentMethod == 'online') ? date('Y-m-d H:i:s') : null;
        $transactionCode = ($paymentMethod == 'online') ? $this->generateTransactionCode() : null;
        
        $query = "INSERT INTO " . $this->paymentTable . " 
                  (donHang_id, trangThaiThanhToan_id, phuongThucThanhToan, soTien, ngayThanhToan, maGiaoDich) 
                  VALUES (:orderId, :statusId, :paymentMethod, :amount, :date, :transactionCode)";
                  
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':orderId', $orderId, PDO::PARAM_INT);
        $stmt->bindParam(':statusId', $statusId, PDO::PARAM_INT);
        $stmt->bindParam(':paymentMethod', $paymentMethod);
        $stmt->bindParam(':amount', $amount);
        $stmt->bindParam(':date', $date);
        $stmt->bindParam(':transactionCode', $transactionCode);
        
        return $stmt->execute();
    }
    
    

    // Lấy tổng tiền đơn hàng
    private function getOrderTotal($orderId)
    {
        $query = "SELECT SUM(tongTien) as total FROM " . $this->orderDetailTable . " WHERE donHang_id = :orderId";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':orderId', $orderId, PDO::PARAM_INT);
        $stmt->execute();
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'] ?? 0;
    }

    // Tạo mã giao dịch ngẫu nhiên
    private function generateTransactionCode()
    {
        return 'TX' . strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 8));
    }

    // Tạo mã vận đơn ngẫu nhiên
    public function generateShippingCode()
    {
        return 'SH' . strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 8));
    }

    // Lấy thông tin người dùng
    public function getUserInfo($userId)
    {
        $query = "SELECT nd.*, tk.email, tk.soDienThoai 
                  FROM " . $this->userTable . " nd
                  JOIN TaiKhoan tk ON nd.id = tk.nguoiDung_id
                  WHERE nd.id = :userId";
                  
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':userId', $userId, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_OBJ);
    }
}