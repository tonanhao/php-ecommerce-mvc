<?php
class CheckOrderModel
{
    private $db;
    
    public function __construct() {
        // Kết nối database
        require_once 'app/config/PlayHouseDBTest.php';
        $database = new Database();
        $this->db = $database->getConnection();
    }
    
    /**
     * Tìm kiếm đơn hàng theo số điện thoại nhận hàng
     * 
     * @param string $phone Số điện thoại nhận hàng
     * @return array|bool Thông tin đơn hàng hoặc false nếu không tìm thấy
     */
    public function findOrderByPhone($phone) {
        // Kiểm tra dữ liệu đầu vào
        if (empty($phone)) {
            return false;
        }
        
        // Lấy thông tin đơn hàng từ bảng ThongTinVanChuyen và các bảng liên quan
        $query = "SELECT 
                    dh.id AS donHang_id,
                    dh.maVanDon,
                    ANY_VALUE(ttvc.hoTenNguoiNhan) AS hoTen,
                    ANY_VALUE(ttvc.soDienThoaiNhanHang) AS soDienThoai,
                    ANY_VALUE(ttvc.diaChiGiaoNhan) AS diaChiGiaoNhan,
                    ANY_VALUE(ttvc.phiVanChuyen) AS phiVanChuyen,
                    ANY_VALUE(ttvc.ngayGiaoDuKien) AS ngayGiaoDuKien,
                    ANY_VALUE(tttt.phuongThucThanhToan) AS phuongThucThanhToan,
                    ANY_VALUE(tttt.soTien) AS soTien,
                    ANY_VALUE(tttt.ngayThanhToan) AS ngayThanhToan,
                    ANY_VALUE(ttttt.tenTrangThai) AS trangThaiThanhToan,
                    ANY_VALUE(ttdh.tenTrangThai) AS trangThaiDonHang,
                    MIN(ctdh.ngayTao) AS ngayDat
                FROM 
                    ThongTinVanChuyen ttvc
                JOIN 
                    DonHang dh ON ttvc.donHang_id = dh.id
                JOIN 
                    ChiTietDonHang ctdh ON ctdh.donHang_id = dh.id
                JOIN 
                    TrangThaiDonHang ttdh ON ttvc.trangThaiDonHang_id = ttdh.id
                LEFT JOIN 
                    ThongTinThanhToan tttt ON tttt.donHang_id = dh.id
                LEFT JOIN 
                    TrangThaiThanhToan ttttt ON tttt.trangThaiThanhToan_id = ttttt.id
                WHERE 
                    ttvc.soDienThoaiNhanHang = :phone
                GROUP BY 
                    dh.id";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':phone', $phone);
        $stmt->execute();
        
        $order = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$order) {
            return false;
        }
        
        // Lấy thông tin chi tiết sản phẩm trong đơn hàng
        $order['items'] = $this->getOrderItems($order['donHang_id']);
        
        // Tính tổng tiền sản phẩm
        $order['tongTienSanPham'] = 0;
        foreach ($order['items'] as $item) {
            $order['tongTienSanPham'] += $item['gia'] * $item['soLuong'];
        }
        
        // Tính tổng tiền đơn hàng (tổng tiền sản phẩm cộng phí vận chuyển trừ đi số tiền)
        $order['tongTienDonHang'] = $order['tongTienSanPham'] + $order['phiVanChuyen'] - (!empty($order['soTien'])? $order['soTien'] : 0);
        
        //$order['tongTienDonHang'] = $order['tongTienSanPham'] + $order['phiVanChuyen'] - soTien;
        
        return $order;
    }
    
    /**
     * Lấy thông tin chi tiết các sản phẩm trong đơn hàng
     * 
     * @param int $orderId ID của đơn hàng
     * @return array Danh sách sản phẩm trong đơn hàng
     */
    private function getOrderItems($orderId) {
        $query = "SELECT 
                    ctdh.soLuong,
                    ctdh.gia,
                    ctdh.tongTien,
                    sp.tenSanPham,
                    sp.hinhAnh
                FROM 
                    ChiTietDonHang ctdh
                JOIN 
                    SanPham sp ON ctdh.sanPham_id = sp.id
                WHERE 
                    ctdh.donHang_id = :orderId";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':orderId', $orderId);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Lấy tất cả các đơn hàng của một khách hàng theo số điện thoại
     * 
     * @param string $phone Số điện thoại nhận hàng
     * @return array Danh sách đơn hàng
     */
    public function getAllOrdersByPhone($phone) {
        $query = "SELECT 
                    dh.id AS donHang_id,
                    dh.maVanDon,
                    ANY_VALUE(ttvc.hoTenNguoiNhan) AS hoTen,
                    ANY_VALUE(ttvc.soDienThoaiNhanHang) AS soDienThoai,
                    ANY_VALUE(ttvc.ngayGiaoDuKien) AS ngayGiaoDuKien,
                    ANY_VALUE(ttdh.tenTrangThai) AS trangThaiDonHang,
                    MIN(ctdh.ngayTao) AS ngayDat,
                    SUM(ctdh.tongTien) + ANY_VALUE(ttvc.phiVanChuyen) AS tongTienDonHang
                FROM 
                    ThongTinVanChuyen ttvc
                JOIN 
                    DonHang dh ON ttvc.donHang_id = dh.id
                JOIN 
                    ChiTietDonHang ctdh ON ctdh.donHang_id = dh.id
                JOIN 
                    TrangThaiDonHang ttdh ON ttvc.trangThaiDonHang_id = ttdh.id
                WHERE 
                    ttvc.soDienThoaiNhanHang = :phone
                GROUP BY 
                    dh.id
                ORDER BY 
                    ngayDat DESC";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':phone', $phone);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
