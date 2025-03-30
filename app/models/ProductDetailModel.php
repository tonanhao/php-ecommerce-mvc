<?php
class ProductDetailModel
{
    private $conn;
    private $tableSanPham = "SanPham";
    private $tableDanhMuc = "DanhMucSanPham";
    private $tableKhuyenMai = "KhuyenMai";
    private $tableBadges = "Badges";
    private $tableDanhGia = "DanhGiaSanPham";
    private $tableNguoiDung = "NguoiDung";
    private $tableYeuThich = "YeuThich";
    private $tableChiTietYeuThich = "ChiTietYeuThich";

    public function __construct($db)
    {
        $this->conn = $db;
    }

    /**
     * Lấy thông tin chi tiết của sản phẩm
     * 
     * @param int $productId - ID của sản phẩm
     * @return array|false - Thông tin chi tiết của sản phẩm hoặc false nếu không tìm thấy
     */
    public function getProductDetail($productId)
    {
        $query = "SELECT 
                    sp.id, 
                    sp.tenSanPham, 
                    sp.moTaSanPham, 
                    sp.gia, 
                    sp.soLuongTon, 
                    sp.hinhAnh, 
                    sp.hinhAnhChiTiet,
                    sp.luotXem,
                    sp.danhMuc_id,
                    sp.khuyenMai_id,
                    sp.badges_id,
                    dm.tenDanhMuc,
                    km.giaTriGiamGia,
                    b.tenTag,
                    b.mauHienThi,
                    b.moTa AS moTaTag
                FROM " . $this->tableSanPham . " sp
                LEFT JOIN " . $this->tableDanhMuc . " dm ON sp.danhMuc_id = dm.id
                LEFT JOIN " . $this->tableKhuyenMai . " km ON sp.khuyenMai_id = km.id AND km.trangThai = 'Đang áp dụng' AND CURRENT_DATE BETWEEN km.ngayBatDau AND km.ngayKetThuc
                LEFT JOIN " . $this->tableBadges . " b ON sp.badges_id = b.id
                WHERE sp.id = :productId";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':productId', $productId, PDO::PARAM_INT);
        $stmt->execute();

        $product = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($product) {
            // Cập nhật lượt xem sản phẩm
            $this->incrementViewCount($productId);
            
            // Tính giá sau khi giảm giá (nếu có)
            if (isset($product['giaTriGiamGia']) && $product['giaTriGiamGia'] > 0) {
                $product['giaSauGiam'] = $product['gia'] * (1 - $product['giaTriGiamGia'] / 100);
            }
            
            // Xử lý hình ảnh chi tiết nếu có
            if (!empty($product['hinhAnhChiTiet'])) {
                $product['galleryImages'] = json_decode($product['hinhAnhChiTiet'], true);
            } else {
                $product['galleryImages'] = [];
            }
            
            // Tạo mã sản phẩm (có thể là SP + ID hoặc logic khác)
            $product['productCode'] = 'SP' . str_pad($product['id'], 5, '0', STR_PAD_LEFT);
        }
        
        return $product;
    }

    /**
     * Cập nhật lượt xem sản phẩm
     * 
     * @param int $productId - ID của sản phẩm
     * @return boolean - true nếu cập nhật thành công, ngược lại false
     */
    private function incrementViewCount($productId)
    {
        $query = "UPDATE " . $this->tableSanPham . " 
                  SET luotXem = luotXem + 1 
                  WHERE id = :productId";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':productId', $productId, PDO::PARAM_INT);
        return $stmt->execute();
    }

    /**
     * Lấy đánh giá của sản phẩm
     * 
     * @param int $productId - ID của sản phẩm
     * @return array - Danh sách đánh giá
     */
    public function getProductReviews($productId)
    {
        $query = "SELECT 
                    dg.nguoiDung_id, 
                    dg.soSao, 
                    dg.nhanXet, 
                    dg.ngayTao,
                    nd.hoTen,
                    nd.anhDaiDien
                FROM " . $this->tableDanhGia . " dg
                JOIN " . $this->tableNguoiDung . " nd ON dg.nguoiDung_id = nd.id
                WHERE dg.sanPham_id = :productId
                ORDER BY dg.ngayTao DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':productId', $productId, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Lấy điểm đánh giá trung bình của sản phẩm
     * 
     * @param int $productId - ID của sản phẩm
     * @return float - Điểm đánh giá trung bình
     */
    public function getAverageRating($productId)
    {
        $query = "SELECT AVG(soSao) as averageRating 
                  FROM " . $this->tableDanhGia . " 
                  WHERE sanPham_id = :productId";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':productId', $productId, PDO::PARAM_INT);
        $stmt->execute();
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ? round($result['averageRating'], 1) : 0;
    }

    /**
     * Lấy danh sách sản phẩm liên quan
     * 
     * @param int $productId - ID của sản phẩm
     * @param int $categoryId - ID của danh mục sản phẩm
     * @param int $limit - Số lượng sản phẩm liên quan trả về
     * @return array - Danh sách sản phẩm liên quan
     */
    public function getRelatedProducts($productId, $categoryId, $limit = 4)
    {
        $query = "SELECT 
                    sp.id as sanPham_id, 
                    sp.tenSanPham, 
                    sp.gia, 
                    sp.hinhAnh,
                    sp.danhMuc_id, 
                    dm.tenDanhMuc as category_name,
                    b.tenTag as badge_name,
                    b.mauHienThi as badgeColor
                FROM " . $this->tableSanPham . " sp
                LEFT JOIN " . $this->tableDanhMuc . " dm ON sp.danhMuc_id = dm.id
                LEFT JOIN " . $this->tableBadges . " b ON sp.badges_id = b.id
                WHERE sp.danhMuc_id = :categoryId AND sp.id != :productId
                ORDER BY sp.luotXem DESC
                LIMIT :limit";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':categoryId', $categoryId, PDO::PARAM_INT);
        $stmt->bindParam(':productId', $productId, PDO::PARAM_INT);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        
        $relatedProducts = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Format image information for each product
        foreach ($relatedProducts as &$product) {
            $product['images'] = [
                'main' => $product['hinhAnh']
            ];
        }
        
        return $relatedProducts;
    }

    /**
     * Kiểm tra xem sản phẩm đã được thêm vào danh sách yêu thích chưa
     * 
     * @param int $userId - ID của người dùng
     * @param int $productId - ID của sản phẩm
     * @return boolean - true nếu đã thêm vào danh sách yêu thích, ngược lại false
     */
    public function isProductFavorited($userId, $productId)
    {
        if (!$userId) {
            return false;
        }
        
        $query = "SELECT 1 
                FROM " . $this->tableYeuThich . " yt
                JOIN " . $this->tableChiTietYeuThich . " ctyt ON yt.id = ctyt.yeuThich_id
                WHERE yt.nguoiDung_id = :userId AND ctyt.sanPham_id = :productId
                LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':userId', $userId, PDO::PARAM_INT);
        $stmt->bindParam(':productId', $productId, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchColumn() ? true : false;
    }

    /**
     * Lấy thông tin cho mục "có thể bạn cũng thích"
     * 
     * @param int $excludeProductId - ID của sản phẩm hiện tại (để loại trừ)
     * @param int $limit - Số lượng sản phẩm trả về
     * @return array - Danh sách sản phẩm đề xuất
     */
    public function getRecommendedProducts($excludeProductId, $limit = 4)
    {
        $query = "SELECT 
                    sp.id as sanPham_id, 
                    sp.tenSanPham, 
                    sp.gia, 
                    sp.hinhAnh,
                    sp.danhMuc_id, 
                    dm.tenDanhMuc as category_name,
                    b.tenTag as badge_name,
                    b.mauHienThi as badgeColor
                FROM " . $this->tableSanPham . " sp
                LEFT JOIN " . $this->tableDanhMuc . " dm ON sp.danhMuc_id = dm.id
                LEFT JOIN " . $this->tableBadges . " b ON sp.badges_id = b.id
                WHERE sp.id != :productId
                ORDER BY sp.luotXem DESC
                LIMIT :limit";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':productId', $excludeProductId, PDO::PARAM_INT);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        
        $recommendedProducts = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Format image information for each product
        foreach ($recommendedProducts as &$product) {
            $product['images'] = [
                'main' => $product['hinhAnh']
            ];
        }
        
        return $recommendedProducts;
    }

    /**
     * Kiểm tra tình trạng tồn kho của sản phẩm
     * 
     * @param int $productId - ID của sản phẩm
     * @param int $quantity - Số lượng cần kiểm tra
     * @return boolean - true nếu đủ số lượng, ngược lại false
     */
    public function checkStockAvailability($productId, $quantity)
    {
        $query = "SELECT soLuongTon 
                  FROM " . $this->tableSanPham . " 
                  WHERE id = :productId";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':productId', $productId, PDO::PARAM_INT);
        $stmt->execute();
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($result && $result['soLuongTon'] >= $quantity) {
            return true;
        }
        
        return false;
    }

    /**
     * Tạo đánh giá mới cho sản phẩm
     * 
     * @param int $userId - ID của người dùng
     * @param int $productId - ID của sản phẩm
     * @param float $rating - Số sao đánh giá
     * @param string $comment - Nội dung đánh giá
     * @return boolean - true nếu thành công, ngược lại false
     */
    public function createProductReview($userId, $productId, $rating, $comment)
    {
        $today = date('Y-m-d');
        
        // Kiểm tra xem người dùng đã đánh giá sản phẩm này chưa
        $checkQuery = "SELECT 1 FROM " . $this->tableDanhGia . "
                      WHERE nguoiDung_id = :userId AND sanPham_id = :productId";
        
        $checkStmt = $this->conn->prepare($checkQuery);
        $checkStmt->bindParam(':userId', $userId, PDO::PARAM_INT);
        $checkStmt->bindParam(':productId', $productId, PDO::PARAM_INT);
        $checkStmt->execute();
        
        if ($checkStmt->fetchColumn()) {
            // Nếu đã đánh giá, cập nhật đánh giá
            $query = "UPDATE " . $this->tableDanhGia . "
                      SET soSao = :rating, nhanXet = :comment, ngayTao = :today
                      WHERE nguoiDung_id = :userId AND sanPham_id = :productId";
        } else {
            // Nếu chưa đánh giá, tạo đánh giá mới
            $query = "INSERT INTO " . $this->tableDanhGia . "
                      (nguoiDung_id, sanPham_id, soSao, nhanXet, ngayTao)
                      VALUES (:userId, :productId, :rating, :comment, :today)";
        }
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':userId', $userId, PDO::PARAM_INT);
        $stmt->bindParam(':productId', $productId, PDO::PARAM_INT);
        $stmt->bindParam(':rating', $rating);
        $stmt->bindParam(':comment', $comment);
        $stmt->bindParam(':today', $today);
        
        return $stmt->execute();
    }

    /**
     * Lấy thông tin khuyến mãi của sản phẩm (nếu có)
     * 
     * @param int $khuyenMaiId - ID của khuyến mãi
     * @return array|false - Thông tin khuyến mãi hoặc false nếu không tìm thấy
     */
    public function getProductPromotion($khuyenMaiId)
    {
        if (!$khuyenMaiId) {
            return false;
        }
        
        $query = "SELECT 
                    id, 
                    maKhuyenMai, 
                    tenKhuyenMai, 
                    giaTriGiamGia, 
                    ngayBatDau, 
                    ngayKetThuc, 
                    trangThai
                  FROM " . $this->tableKhuyenMai . "
                  WHERE id = :khuyenMaiId
                  AND trangThai = 'Đang áp dụng'
                  AND CURRENT_DATE BETWEEN ngayBatDau AND ngayKetThuc";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':khuyenMaiId', $khuyenMaiId, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>