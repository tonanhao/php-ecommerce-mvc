<?php
class DashBoardModel
{
    private $conn;
    private $tableBaoCao = "BaoCaoThongKe";
    private $tableQuanTriVien = "QuanTriVien";
    private $tableNguoiDung = "NguoiDung";
    private $tableSanPham = "SanPham";
    private $tableDonHang = "DonHang";
    private $tableChiTietDonHang = "ChiTietDonHang";
    private $tableThongTinThanhToan = "ThongTinThanhToan";
    private $tableDanhMucSanPham = "DanhMucSanPham";
    private $tableKhuyenMai = "KhuyenMai";
    private $tableThongTinVanChuyen = "ThongTinVanChuyen";
    private $tableTrangThaiDonHang = "TrangThaiDonHang";

    public function __construct($db)
    {
        $this->conn = $db;
    }

    /**
     * Tạo báo cáo thống kê mới
     * 
     * @param int $quanTriVienId ID của quản trị viên
     * @param string $tieuDe Tiêu đề báo cáo
     * @param string $noiDung Nội dung báo cáo
     * @return int|bool ID của báo cáo nếu thành công, false nếu thất bại
     */
    public function createReport($quanTriVienId, $tieuDe, $noiDung)
    {
        $query = "INSERT INTO " . $this->tableBaoCao . " 
                  (quanTriVien_id, tieuDe, noiDung, thoiGianBaoCao) 
                  VALUES (:quanTriVienId, :tieuDe, :noiDung, NOW())";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':quanTriVienId', $quanTriVienId, PDO::PARAM_INT);
        $stmt->bindParam(':tieuDe', $tieuDe);
        $stmt->bindParam(':noiDung', $noiDung);
        
        if ($stmt->execute()) {
            return $this->conn->lastInsertId();
        }
        
        return false;
    }

    /**
     * Lấy danh sách báo cáo thống kê
     * 
     * @param int $limit Giới hạn số lượng báo cáo
     * @param int $offset Vị trí bắt đầu
     * @return array Danh sách báo cáo
     */
    public function getReports($limit = 10, $offset = 0)
    {
        $query = "SELECT 
                    bc.id, 
                    bc.tieuDe, 
                    bc.noiDung, 
                    bc.thoiGianBaoCao, 
                    nd.hoTen as tenQuanTriVien
                  FROM " . $this->tableBaoCao . " bc
                  JOIN " . $this->tableQuanTriVien . " qtv ON bc.quanTriVien_id = qtv.id
                  JOIN " . $this->tableNguoiDung . " nd ON qtv.nguoiDung_id = nd.id
                  ORDER BY bc.thoiGianBaoCao DESC
                  LIMIT :limit OFFSET :offset";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Lấy chi tiết một báo cáo theo ID
     * 
     * @param int $reportId ID của báo cáo
     * @return array|bool Thông tin báo cáo nếu thành công, false nếu không tìm thấy
     */
    public function getReportById($reportId)
    {
        $query = "SELECT 
                    bc.id, 
                    bc.tieuDe, 
                    bc.noiDung, 
                    bc.thoiGianBaoCao, 
                    nd.hoTen as tenQuanTriVien
                  FROM " . $this->tableBaoCao . " bc
                  JOIN " . $this->tableQuanTriVien . " qtv ON bc.quanTriVien_id = qtv.id
                  JOIN " . $this->tableNguoiDung . " nd ON qtv.nguoiDung_id = nd.id
                  WHERE bc.id = :reportId";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':reportId', $reportId, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Cập nhật báo cáo
     * 
     * @param int $reportId ID của báo cáo
     * @param string $tieuDe Tiêu đề báo cáo
     * @param string $noiDung Nội dung báo cáo
     * @return bool True nếu thành công, false nếu thất bại
     */
    public function updateReport($reportId, $tieuDe, $noiDung)
    {
        $query = "UPDATE " . $this->tableBaoCao . " 
                  SET tieuDe = :tieuDe, noiDung = :noiDung, thoiGianBaoCao = NOW()
                  WHERE id = :reportId";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':reportId', $reportId, PDO::PARAM_INT);
        $stmt->bindParam(':tieuDe', $tieuDe);
        $stmt->bindParam(':noiDung', $noiDung);
        
        return $stmt->execute();
    }

    /**
     * Xoá báo cáo
     * 
     * @param int $reportId ID của báo cáo
     * @return bool True nếu thành công, false nếu thất bại
     */
    public function deleteReport($reportId)
    {
        $query = "DELETE FROM " . $this->tableBaoCao . " WHERE id = :reportId";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':reportId', $reportId, PDO::PARAM_INT);
        
        return $stmt->execute();
    }

    /**
     * Thống kê doanh thu theo khoảng thời gian
     * 
     * @param string $fromDate Ngày bắt đầu (định dạng Y-m-d)
     * @param string $toDate Ngày kết thúc (định dạng Y-m-d)
     * @return array Dữ liệu thống kê doanh thu
     */
    public function getRevenueStatistics($fromDate, $toDate)
    {
        // Truy vấn sử dụng recursive CTE để tạo dãy ngày liên tục
        $query = "
            WITH RECURSIVE dates AS (
                SELECT :fromDate AS ngay
                UNION ALL
                SELECT DATE_ADD(ngay, INTERVAL 1 DAY) 
                FROM dates 
                WHERE ngay < :toDate
            )
            SELECT 
                dates.ngay,
                COALESCE(SUM(tt.soTien), 0) AS doanhThuNgay
            FROM dates
            LEFT JOIN " . $this->tableThongTinThanhToan . " tt 
                ON DATE(tt.ngayThanhToan) = dates.ngay
                AND tt.trangThaiThanhToan_id = (
                    SELECT id FROM TrangThaiThanhToan WHERE tenTrangThai = 'Đã thanh toán'
                )
            GROUP BY dates.ngay
            ORDER BY dates.ngay
        ";
    
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':fromDate', $fromDate);
        $stmt->bindParam(':toDate', $toDate);
        $stmt->execute();
    
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    

    /**
     * Thống kê đơn hàng theo trạng thái
     * 
     * @param string $fromDate Ngày bắt đầu (định dạng Y-m-d)
     * @param string $toDate Ngày kết thúc (định dạng Y-m-d)
     * @return array Dữ liệu thống kê đơn hàng
     */
    public function getOrderStatisticsByStatus($fromDate, $toDate)
    {
        $query = "SELECT 
                    ttdh.tenTrangThai,
                    COUNT(ttvc.id) as soLuongDonHang
                  FROM " . $this->tableThongTinVanChuyen . " ttvc
                  JOIN " . $this->tableTrangThaiDonHang . " ttdh ON ttvc.trangThaiDonHang_id = ttdh.id
                  JOIN " . $this->tableDonHang . " dh ON ttvc.donHang_id = dh.id
                  JOIN " . $this->tableChiTietDonHang . " ctdh ON dh.id = ctdh.donHang_id
                  WHERE ctdh.ngayTao BETWEEN :fromDate AND :toDate
                  GROUP BY ttdh.tenTrangThai
                  ORDER BY soLuongDonHang DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':fromDate', $fromDate);
        $stmt->bindParam(':toDate', $toDate);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Thống kê sản phẩm bán chạy
     * 
     * @param string $fromDate Ngày bắt đầu (định dạng Y-m-d)
     * @param string $toDate Ngày kết thúc (định dạng Y-m-d)
     * @param int $limit Số lượng sản phẩm hiển thị
     * @return array Dữ liệu thống kê sản phẩm bán chạy
     */
    public function getTopSellingProducts($fromDate, $toDate, $limit = 10)
    {
        $query = "SELECT 
                    sp.id,
                    sp.tenSanPham,
                    sp.hinhAnh,
                    SUM(ctdh.soLuong) as soLuongBan,
                    SUM(tt.soTien) as doanhThu
                  FROM " . $this->tableChiTietDonHang . " ctdh
                  JOIN " . $this->tableSanPham . " sp ON ctdh.sanPham_id = sp.id
                  JOIN " . $this->tableDonHang . " dh ON ctdh.donHang_id = dh.id
                  JOIN " . $this->tableThongTinThanhToan . " tt ON dh.id = tt.donHang_id
                  WHERE ctdh.ngayTao BETWEEN :fromDate AND :toDate
                    AND tt.trangThaiThanhToan_id = (SELECT id FROM TrangThaiThanhToan WHERE tenTrangThai = 'Đã thanh toán')
                  GROUP BY sp.id, sp.tenSanPham, sp.hinhAnh
                  ORDER BY soLuongBan DESC
                  LIMIT :limit";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':fromDate', $fromDate);
        $stmt->bindParam(':toDate', $toDate);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Thống kê theo danh mục sản phẩm
     * 
     * @param string $fromDate Ngày bắt đầu (định dạng Y-m-d)
     * @param string $toDate Ngày kết thúc (định dạng Y-m-d)
     * @return array Dữ liệu thống kê theo danh mục
     */
    public function getCategoryStatistics($fromDate, $toDate)
    {
        $query = "SELECT 
                    dm.id,
                    dm.tenDanhMuc,
                    COUNT(DISTINCT ctdh.sanPham_id) as soLuongSanPham,
                    SUM(ctdh.soLuong) as soLuongBan,
                    SUM(ctdh.tongTien) as doanhThu
                  FROM " . $this->tableDanhMucSanPham . " dm
                  JOIN " . $this->tableSanPham . " sp ON dm.id = sp.danhMuc_id
                  JOIN " . $this->tableChiTietDonHang . " ctdh ON sp.id = ctdh.sanPham_id
                  JOIN " . $this->tableDonHang . " dh ON ctdh.donHang_id = dh.id
                  JOIN " . $this->tableThongTinThanhToan . " tt ON dh.id = tt.donHang_id
                  WHERE ctdh.ngayTao BETWEEN :fromDate AND :toDate
                    AND tt.trangThaiThanhToan_id = (SELECT id FROM TrangThaiThanhToan WHERE tenTrangThai = 'Đã thanh toán')
                  GROUP BY dm.id, dm.tenDanhMuc
                  ORDER BY doanhThu DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':fromDate', $fromDate);
        $stmt->bindParam(':toDate', $toDate);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Thống kê hiệu quả khuyến mãi
     * 
     * @param string $fromDate Ngày bắt đầu (định dạng Y-m-d)
     * @param string $toDate Ngày kết thúc (định dạng Y-m-d)
     * @return array Dữ liệu thống kê khuyến mãi
     */
    public function getPromotionEffectiveness($fromDate, $toDate)
    {
        $query = "SELECT 
                    km.id,
                    km.tenKhuyenMai,
                    km.giaTriGiamGia,
                    COUNT(DISTINCT ctdh.donHang_id) as soLuongDonHang,
                    SUM(ctdh.soLuong) as soLuongSanPham,
                    SUM(ctdh.tongTien) as doanhThu,
                    AVG(ctdh.soLuong) as trungBinhSanPhamMoiDon
                  FROM " . $this->tableKhuyenMai . " km
                  JOIN " . $this->tableSanPham . " sp ON km.id = sp.khuyenMai_id
                  JOIN " . $this->tableChiTietDonHang . " ctdh ON sp.id = ctdh.sanPham_id
                  WHERE ctdh.ngayTao BETWEEN :fromDate AND :toDate
                    AND km.trangThai = 'Đang áp dụng'
                  GROUP BY km.id, km.tenKhuyenMai, km.giaTriGiamGia
                  ORDER BY doanhThu DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':fromDate', $fromDate);
        $stmt->bindParam(':toDate', $toDate);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Thống kê số lượng người dùng mới
     * 
     * @param string $fromDate Ngày bắt đầu (định dạng Y-m-d)
     * @param string $toDate Ngày kết thúc (định dạng Y-m-d)
     * @return array Dữ liệu thống kê người dùng mới
     */
    public function getNewUserStatistics($fromDate, $toDate)
    {
        $query = "SELECT 
                    DATE(tk.ngayTao) as ngay,
                    COUNT(tk.id) as soLuongNguoiDungMoi
                  FROM TaiKhoan tk
                  WHERE tk.ngayTao BETWEEN :fromDate AND :toDate
                  GROUP BY DATE(tk.ngayTao)
                  ORDER BY ngay";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':fromDate', $fromDate);
        $stmt->bindParam(':toDate', $toDate);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Thống kê sản phẩm được xem nhiều nhất
     * 
     * @param int $limit Số lượng sản phẩm hiển thị
     * @return array Dữ liệu thống kê sản phẩm được xem nhiều
     */
    public function getMostViewedProducts($limit = 10)
    {
        $query = "SELECT 
                    sp.id,
                    sp.tenSanPham,
                    sp.hinhAnh,
                    sp.luotXem,
                    sp.gia,
                    dm.tenDanhMuc
                  FROM " . $this->tableSanPham . " sp
                  JOIN " . $this->tableDanhMucSanPham . " dm ON sp.danhMuc_id = dm.id
                  ORDER BY sp.luotXem DESC
                  LIMIT :limit";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Thống kê tồn kho
     * 
     * @param int $limit Số lượng sản phẩm hiển thị
     * @return array Dữ liệu thống kê tồn kho
     */
    public function getInventoryStatistics($limit = 10)
    {
        $query = "SELECT 
                    sp.id,
                    sp.tenSanPham,
                    sp.hinhAnh,
                    sp.soLuongTon,
                    sp.gia,
                    dm.tenDanhMuc
                  FROM " . $this->tableSanPham . " sp
                  JOIN " . $this->tableDanhMucSanPham . " dm ON sp.danhMuc_id = dm.id
                  ORDER BY sp.soLuongTon ASC
                  LIMIT :limit";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Thống kê tổng quan
     * 
     * @return array Dữ liệu thống kê tổng quan
     */
    public function getOverviewStatistics()
    {
        $result = [];
        
        // Tổng số người dùng
        $query = "SELECT COUNT(*) as tongNguoiDung FROM " . $this->tableNguoiDung;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $result['tongNguoiDung'] = $stmt->fetch(PDO::FETCH_ASSOC)['tongNguoiDung'];
        
        // Tổng số sản phẩm
        $query = "SELECT COUNT(*) as tongSanPham FROM " . $this->tableSanPham;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $result['tongSanPham'] = $stmt->fetch(PDO::FETCH_ASSOC)['tongSanPham'];
        
        // Tổng số đơn hàng
        $query = "SELECT COUNT(*) as tongDonHang FROM " . $this->tableDonHang;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $result['tongDonHang'] = $stmt->fetch(PDO::FETCH_ASSOC)['tongDonHang'];
        
        // Tổng doanh thu
        $query = "SELECT SUM(soTien) as tongDoanhThu FROM " . $this->tableThongTinThanhToan . " 
                  WHERE trangThaiThanhToan_id = (SELECT id FROM TrangThaiThanhToan WHERE tenTrangThai = 'Đã thanh toán')";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $result['tongDoanhThu'] = $stmt->fetch(PDO::FETCH_ASSOC)['tongDoanhThu'];
        
        // Đơn hàng trong ngày
        $query = "SELECT COUNT(*) as donHangTrongNgay FROM " . $this->tableDonHang . " dh
                  JOIN " . $this->tableChiTietDonHang . " ctdh ON dh.id = ctdh.donHang_id
                  WHERE DATE(ctdh.ngayTao) = CURRENT_DATE()";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $result['donHangTrongNgay'] = $stmt->fetch(PDO::FETCH_ASSOC)['donHangTrongNgay'];
        
        return $result;
    }

    /**
     * Thống kê đánh giá sản phẩm
     * 
     * @param int $limit Số lượng sản phẩm hiển thị
     * @return array Dữ liệu thống kê đánh giá
     */
    public function getProductRatings($limit = 10)
    {
        $query = "SELECT 
                    sp.id,
                    sp.tenSanPham,
                    sp.hinhAnh,
                    COUNT(dg.nguoiDung_id) as soLuotDanhGia,
                    AVG(dg.soSao) as trungBinhSao
                  FROM SanPham sp
                  LEFT JOIN DanhGiaSanPham dg ON sp.id = dg.sanPham_id
                  GROUP BY sp.id, sp.tenSanPham, sp.hinhAnh
                  HAVING soLuotDanhGia > 0
                  ORDER BY trungBinhSao DESC, soLuotDanhGia DESC
                  LIMIT :limit";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Thống kê sản phẩm yêu thích
     * 
     * @param int $limit Số lượng sản phẩm hiển thị
     * @return array Dữ liệu thống kê sản phẩm yêu thích
     */
    public function getFavoriteProducts($limit = 10)
    {
        $query = "SELECT 
                    sp.id,
                    sp.tenSanPham,
                    sp.hinhAnh,
                    COUNT(cty.yeuThich_id) as soLuotYeuThich
                  FROM SanPham sp
                  JOIN ChiTietYeuThich cty ON sp.id = cty.sanPham_id
                  GROUP BY sp.id, sp.tenSanPham, sp.hinhAnh
                  ORDER BY soLuotYeuThich DESC
                  LIMIT :limit";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Thống kê doanh số theo nhân viên (quản trị viên)
     * 
     * @param string $fromDate Ngày bắt đầu (định dạng Y-m-d)
     * @param string $toDate Ngày kết thúc (định dạng Y-m-d)
     * @return array Dữ liệu thống kê doanh số theo nhân viên
     */
    public function getStaffSalesStatistics($fromDate, $toDate)
    {
        $query = "SELECT 
                    nd.id as nguoiDungId,
                    nd.hoTen,
                    COUNT(dh.id) as soDonHang,
                    SUM(tt.soTien) as doanhSo
                  FROM " . $this->tableNguoiDung . " nd
                  JOIN QuanTriVien qtv ON nd.id = qtv.nguoiDung_id
                  JOIN LichSuHoatDong lshd ON nd.id = lshd.nguoiDung_id
                  JOIN " . $this->tableDonHang . " dh ON lshd.moTa LIKE CONCAT('%', dh.id, '%')
                  JOIN " . $this->tableThongTinThanhToan . " tt ON dh.id = tt.donHang_id
                  WHERE lshd.hanhDong = 'Xử lý đơn hàng'
                    AND lshd.thoiGian BETWEEN :fromDate AND :toDate
                    AND tt.trangThaiThanhToan_id = (SELECT id FROM TrangThaiThanhToan WHERE tenTrangThai = 'Đã thanh toán')
                  GROUP BY nd.id, nd.hoTen
                  ORDER BY doanhSo DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':fromDate', $fromDate);
        $stmt->bindParam(':toDate', $toDate);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Xuất báo cáo dạng JSON
     * 
     * @param array $data Dữ liệu báo cáo
     * @return string Dữ liệu dạng JSON
     */
    public function exportReportAsJson($data)
    {
        return json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }
}
?>