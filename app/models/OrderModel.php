<?php
class OrderModel
{
    private $conn;
    private $table_name = "DonHang";
    private $detail_table = "ChiTietDonHang";
    private $shipping_table = "ThongTinVanChuyen";
    private $payment_table = "ThongTinThanhToan";
    private $order_status_table = "TrangThaiDonHang";
    private $payment_status_table = "TrangThaiThanhToan";
    private $user_table = "NguoiDung";
    private $product_table = "SanPham";
    private $account_table = "TaiKhoan";
    public function __construct($db)
    {
        $this->conn = $db;
    }

    // Lấy danh sách đơn hàng với thông tin cơ bản
    public function getOrders()
    {
        $query = "SELECT dh.id, dh.maVanDon, nd.hoTen,ttvc.hoTenNguoiNhan,tt.phuongThucThanhToan,  
                  ct.ngayTao AS ngayDat, 
                  ttdh.tenTrangThai AS trangThaiDonHang, 
                  tttt.tenTrangThai AS trangThaiThanhToan,
                  tt.soTien AS tongTien
                  FROM " . $this->table_name . " dh
                  LEFT JOIN " . $this->user_table . " nd ON dh.nguoiDung_id = nd.id
                  JOIN " . $this->shipping_table . " ttvc ON ttvc.donHang_id = dh.id
                  JOIN " . $this->detail_table . " ct ON ct.donHang_id = dh.id
                  LEFT JOIN " . $this->payment_table . " tt ON tt.donHang_id = dh.id
                  LEFT JOIN " . $this->order_status_table . " ttdh ON ttvc.trangThaiDonHang_id = ttdh.id
                  LEFT JOIN " . $this->payment_status_table . " tttt ON tt.trangThaiThanhToan_id = tttt.id
                  ORDER BY dh.id DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Lấy thông tin chi tiết đơn hàng theo ID
    public function getOrderById($id)
    {
        $query = "SELECT dh.id, dh.maVanDon, dh.nguoiDung_id, 
                  nd.hoTen, nd.diaChi, tk.soDienThoai,
                  ttvc.hoTenNguoiNhan, ttvc.soDienThoaiNhanHang, ttvc.diaChiGiaoNhan, 
                  ttvc.phiVanChuyen, ttvc.ngayGiaoDuKien,
                  ttdh.id AS trangThai_id, ttdh.tenTrangThai AS trangThaiDonHang,
                  tt.phuongThucThanhToan, tt.soTien, tt.ngayThanhToan, tt.maGiaoDich,
                  tttt.id AS trangThaiTT_id, tttt.tenTrangThai AS trangThaiThanhToan
                  FROM " . $this->table_name . " dh
                  LEFT JOIN " . $this->user_table . " nd ON dh.nguoiDung_id = nd.id
                  LEFT JOIN " . $this->shipping_table . " ttvc ON ttvc.donHang_id = dh.id
                  LEFT JOIN " . $this->payment_table . " tt ON tt.donHang_id = dh.id
                  LEFT JOIN " . $this->order_status_table . " ttdh ON ttvc.trangThaiDonHang_id = ttdh.id
                  LEFT JOIN " . $this->payment_status_table . " tttt ON tt.trangThaiThanhToan_id = tttt.id
                  JOIN " . $this->account_table . " tk ON nd.id = tk.nguoiDung_id
                  WHERE dh.id = :id LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Lấy chi tiết các sản phẩm trong đơn hàng
    public function getOrderItems($orderId)
    {
        $query = "SELECT ct.*, sp.tenSanPham, sp.hinhAnh, tttt.soTien
                  FROM " . $this->detail_table . " ct
                  LEFT JOIN " . $this->product_table . " sp ON ct.sanPham_id = sp.id
                  JOIN " . $this->payment_table . " tttt ON ct.donHang_id = tttt.donHang_id
                  WHERE ct.donHang_id = :orderId";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':orderId', $orderId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Tạo đơn hàng mới
    public function createOrder($nguoiDung_id, $maVanDon = null)
    {
        $this->conn->beginTransaction();

        try {
            $query = "INSERT INTO " . $this->table_name . " (nguoiDung_id, maVanDon) VALUES (:nguoiDung_id, :maVanDon)";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':nguoiDung_id', $nguoiDung_id, PDO::PARAM_INT);
            $stmt->bindParam(':maVanDon', $maVanDon);
            $stmt->execute();

            $orderId = $this->conn->lastInsertId();
            $this->conn->commit();
            return $orderId;
        } catch (Exception $e) {
            $this->conn->rollBack();
            return false;
        }
    }

    // Thêm sản phẩm vào đơn hàng
    public function addOrderItem($donHang_id, $sanPham_id, $soLuong, $gia, $ghiChu = null)
    {
        $tongTien = $soLuong * $gia;
        $ngayTao = date('Y-m-d');

        $query = "INSERT INTO " . $this->detail_table . " 
                  (donHang_id, sanPham_id, soLuong, gia, tongTien, ghiChu, ngayTao) 
                  VALUES (:donHang_id, :sanPham_id, :soLuong, :gia, :tongTien, :ghiChu, :ngayTao)";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':donHang_id', $donHang_id, PDO::PARAM_INT);
        $stmt->bindParam(':sanPham_id', $sanPham_id, PDO::PARAM_INT);
        $stmt->bindParam(':soLuong', $soLuong, PDO::PARAM_INT);
        $stmt->bindParam(':gia', $gia, PDO::PARAM_STR);
        $stmt->bindParam(':tongTien', $tongTien, PDO::PARAM_STR);
        $stmt->bindParam(':ghiChu', $ghiChu);
        $stmt->bindParam(':ngayTao', $ngayTao);

        return $stmt->execute();
    }

    // Thêm thông tin vận chuyển
    public function addShippingInfo($donHang_id, $trangThaiDonHang_id, $hoTenNguoiNhan, $soDienThoaiNhanHang, $diaChiGiaoNhan, $phiVanChuyen, $ngayGiaoDuKien, $maVanDon = null)
    {
        $query = "INSERT INTO " . $this->shipping_table . " 
                  (donHang_id, trangThaiDonHang_id, hoTenNguoiNhan, soDienThoaiNhanHang, diaChiGiaoNhan, phiVanChuyen, ngayGiaoDuKien, maVanDon) 
                  VALUES (:donHang_id, :trangThaiDonHang_id, :hoTenNguoiNhan, :soDienThoaiNhanHang, :diaChiGiaoNhan, :phiVanChuyen, :ngayGiaoDuKien, :maVanDon)";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':donHang_id', $donHang_id, PDO::PARAM_INT);
        $stmt->bindParam(':trangThaiDonHang_id', $trangThaiDonHang_id, PDO::PARAM_INT);
        $stmt->bindParam(':hoTenNguoiNhan', $hoTenNguoiNhan);
        $stmt->bindParam(':soDienThoaiNhanHang', $soDienThoaiNhanHang);
        $stmt->bindParam(':diaChiGiaoNhan', $diaChiGiaoNhan);
        $stmt->bindParam(':phiVanChuyen', $phiVanChuyen, PDO::PARAM_STR);
        $stmt->bindParam(':ngayGiaoDuKien', $ngayGiaoDuKien);
        $stmt->bindParam(':maVanDon', $maVanDon);

        return $stmt->execute();
    }

    // Thêm thông tin thanh toán
    public function addPaymentInfo($donHang_id, $trangThaiThanhToan_id, $phuongThucThanhToan, $soTien, $maGiaoDich = null)
    {
        $ngayThanhToan = date('Y-m-d H:i:s');

        $query = "INSERT INTO " . $this->payment_table . " 
                  (donHang_id, trangThaiThanhToan_id, phuongThucThanhToan, soTien, ngayThanhToan, maGiaoDich) 
                  VALUES (:donHang_id, :trangThaiThanhToan_id, :phuongThucThanhToan, :soTien, :ngayThanhToan, :maGiaoDich)";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':donHang_id', $donHang_id, PDO::PARAM_INT);
        $stmt->bindParam(':trangThaiThanhToan_id', $trangThaiThanhToan_id, PDO::PARAM_INT);
        $stmt->bindParam(':phuongThucThanhToan', $phuongThucThanhToan);
        $stmt->bindParam(':soTien', $soTien, PDO::PARAM_STR);
        $stmt->bindParam(':ngayThanhToan', $ngayThanhToan);
        $stmt->bindParam(':maGiaoDich', $maGiaoDich);

        return $stmt->execute();
    }

    // Cập nhật trạng thái đơn hàng
    public function updateOrderStatus($donHang_id, $trangThaiDonHang_id)
    {
        $query = "UPDATE " . $this->shipping_table . " 
                  SET trangThaiDonHang_id = :trangThaiDonHang_id 
                  WHERE donHang_id = :donHang_id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':donHang_id', $donHang_id, PDO::PARAM_INT);
        $stmt->bindParam(':trangThaiDonHang_id', $trangThaiDonHang_id, PDO::PARAM_INT);

        return $stmt->execute();
    }

    // Cập nhật trạng thái thanh toán
    public function updatePaymentStatus($donHang_id, $trangThaiThanhToan_id, $maGiaoDich = null)
    {
        $query = "UPDATE " . $this->payment_table . " 
                  SET trangThaiThanhToan_id = :trangThaiThanhToan_id";

        if ($maGiaoDich) {
            $query .= ", maGiaoDich = :maGiaoDich, ngayThanhToan = NOW()";
        }

        $query .= " WHERE donHang_id = :donHang_id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':donHang_id', $donHang_id, PDO::PARAM_INT);
        $stmt->bindParam(':trangThaiThanhToan_id', $trangThaiThanhToan_id, PDO::PARAM_INT);

        if ($maGiaoDich) {
            $stmt->bindParam(':maGiaoDich', $maGiaoDich);
        }

        return $stmt->execute();
    }

    // Lấy danh sách trạng thái đơn hàng
    public function getOrderStatuses()
    {
        $query = "SELECT id, tenTrangThai FROM " . $this->order_status_table;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Lấy danh sách trạng thái thanh toán
    public function getPaymentStatuses()
    {
        $query = "SELECT id, tenTrangThai FROM " . $this->payment_status_table;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Cập nhật mã vận đơn
    public function updateTrackingCode($orderId, $maVanDon)
    {
        // Cập nhật trong bảng DonHang
        $query1 = "UPDATE " . $this->table_name . " SET maVanDon = :maVanDon WHERE id = :id";
        $stmt1 = $this->conn->prepare($query1);
        $stmt1->bindParam(':id', $orderId, PDO::PARAM_INT);
        $stmt1->bindParam(':maVanDon', $maVanDon);
        $result1 = $stmt1->execute();

        // Cập nhật trong bảng ThongTinVanChuyen
        $query2 = "UPDATE " . $this->shipping_table . " SET maVanDon = :maVanDon WHERE donHang_id = :donHang_id";
        $stmt2 = $this->conn->prepare($query2);
        $stmt2->bindParam(':donHang_id', $orderId, PDO::PARAM_INT);
        $stmt2->bindParam(':maVanDon', $maVanDon);
        $result2 = $stmt2->execute();

        return ($result1 && $result2);
    }

    // Xóa đơn hàng (có thể triển khai tùy theo yêu cầu thực tế)
    public function deleteOrder($id)
    {
        $this->conn->beginTransaction();

        try {
            // Xóa thông tin thanh toán
            $query1 = "DELETE FROM " . $this->payment_table . " WHERE donHang_id = :donHang_id";
            $stmt1 = $this->conn->prepare($query1);
            $stmt1->bindParam(':donHang_id', $id, PDO::PARAM_INT);
            $stmt1->execute();

            // Xóa thông tin vận chuyển
            $query2 = "DELETE FROM " . $this->shipping_table . " WHERE donHang_id = :donHang_id";
            $stmt2 = $this->conn->prepare($query2);
            $stmt2->bindParam(':donHang_id', $id, PDO::PARAM_INT);
            $stmt2->execute();

            // Xóa chi tiết đơn hàng
            $query3 = "DELETE FROM " . $this->detail_table . " WHERE donHang_id = :donHang_id";
            $stmt3 = $this->conn->prepare($query3);
            $stmt3->bindParam(':donHang_id', $id, PDO::PARAM_INT);
            $stmt3->execute();

            // Xóa đơn hàng chính
            $query4 = "DELETE FROM " . $this->table_name . " WHERE id = :id";
            $stmt4 = $this->conn->prepare($query4);
            $stmt4->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt4->execute();

            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            $this->conn->rollBack();
            return false;
        }
    }

    // Tìm kiếm đơn hàng theo các tiêu chí khác nhau
    public function searchOrders($keyword, $status = null, $startDate = null, $endDate = null)
    {
        $query = "SELECT dh.id, dh.maVanDon, nd.hoTen, 
                  ttvc.ngayGiaoDuKien AS ngayDat, 
                  ttdh.tenTrangThai AS trangThaiDonHang, 
                  tttt.tenTrangThai AS trangThaiThanhToan,
                  tt.soTien AS tongTien
                  FROM " . $this->table_name . " dh
                  LEFT JOIN " . $this->user_table . " nd ON dh.nguoiDung_id = nd.id
                  LEFT JOIN " . $this->shipping_table . " ttvc ON ttvc.donHang_id = dh.id
                  LEFT JOIN " . $this->payment_table . " tt ON tt.donHang_id = dh.id
                  LEFT JOIN " . $this->order_status_table . " ttdh ON ttvc.trangThaiDonHang_id = ttdh.id
                  LEFT JOIN " . $this->payment_status_table . " tttt ON tt.trangThaiThanhToan_id = tttt.id
                  WHERE 1=1";

        $params = array();

        if (!empty($keyword)) {
            $query .= " AND (dh.maVanDon LIKE :keyword OR nd.hoTen LIKE :keyword)";
            $keywordParam = "%" . $keyword . "%";
            $params[':keyword'] = $keywordParam;
        }

        if (!empty($status)) {
            $query .= " AND ttvc.trangThaiDonHang_id = :status";
            $params[':status'] = $status;
        }

        if (!empty($startDate)) {
            $query .= " AND ttvc.ngayGiaoDuKien >= :startDate";
            $params[':startDate'] = $startDate;
        }

        if (!empty($endDate)) {
            $query .= " AND ttvc.ngayGiaoDuKien <= :endDate";
            $params[':endDate'] = $endDate;
        }

        $query .= " ORDER BY dh.id DESC";

        $stmt = $this->conn->prepare($query);

        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Lấy thống kê đơn hàng theo trạng thái
    public function getOrderStatistics()
    {
        $query = "SELECT ttdh.tenTrangThai, COUNT(ttvc.donHang_id) AS soLuong
                  FROM " . $this->order_status_table . " ttdh
                  LEFT JOIN " . $this->shipping_table . " ttvc ON ttvc.trangThaiDonHang_id = ttdh.id
                  GROUP BY ttdh.id, ttdh.tenTrangThai";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    // Lấy danh sách đơn hàng của 1 người dùng dựa theo nguoiDung_id
    public function getOrdersByUser($nguoiDung_id)
    {
        try {
            $query = "SELECT 
                        dh.id AS order_id,
                        dh.maVanDon,
                        MIN(ctd.ngayTao) AS order_date,
                        SUM(ctd.tongTien) AS total_amount,
                        ttvc.hoTenNguoiNhan AS nguoiNhan,
                        ttdh.tenTrangThai AS trangThaiDonHang,
                        tttt.tenTrangThai AS trangThaiThanhToan,
                        tt.phuongThucThanhToan
                        FROM DonHang dh
                        LEFT JOIN ChiTietDonHang ctd ON dh.id = ctd.donHang_id
                        LEFT JOIN ThongTinVanChuyen ttvc ON dh.id = ttvc.donHang_id
                        LEFT JOIN TrangThaiDonHang ttdh ON ttvc.trangThaiDonHang_id = ttdh.id
                        LEFT JOIN ThongTinThanhToan tt ON dh.id = tt.donHang_id
                        LEFT JOIN TrangThaiThanhToan tttt ON tt.trangThaiThanhToan_id = tttt.id
                        WHERE dh.nguoiDung_id = :nguoiDung_id
                        GROUP BY dh.id, dh.maVanDon, ttvc.hoTenNguoiNhan, ttdh.tenTrangThai, tttt.tenTrangThai, tt.phuongThucThanhToan
                        ORDER BY order_date DESC
                        ";

            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':nguoiDung_id', $nguoiDung_id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            error_log("Database error in getOrdersByUser: " . $e->getMessage());
            return [];
        }
    }

}
?>