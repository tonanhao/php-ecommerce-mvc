<?php
class ProductDetailModel {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * Lấy thông tin chi tiết sản phẩm theo ID
     * @param int $id ID của sản phẩm
     * @return array|null Thông tin chi tiết sản phẩm hoặc null nếu không tìm thấy
     */
    public function getProductDetail($id) {
        $query = "SELECT 
                    sp.id, 
                    sp.tenSanPham, 
                    sp.moTaSanPham, 
                    sp.gia, 
                    sp.soLuongTon, 
                    sp.hinhAnh, 
                    sp.hinhAnhChiTiet,
                    dm.tenDanhMuc, 
                    dm.id as danhMuc_id,
                    km.maKhuyenMai, 
                    km.tenKhuyenMai, 
                    km.giaTriGiamGia,
                    b.tenTag,
                    b.mauHienThi
                FROM 
                    SanPham sp
                LEFT JOIN 
                    DanhMucSanPham dm ON sp.danhMuc_id = dm.id
                LEFT JOIN 
                    KhuyenMai km ON sp.khuyenMai_id = km.id
                LEFT JOIN 
                    Badges b ON sp.badges_id = b.id
                WHERE 
                    sp.id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $product = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($product) {
            // Xử lý hình ảnh chi tiết (nếu có)
            if ($product['hinhAnhChiTiet']) {
                $product['galleryImages'] = json_decode($product['hinhAnhChiTiet'], true);
            } else {
                $product['galleryImages'] = [];
            }
            
            // Tính giá sau khuyến mãi (nếu có)
            if (isset($product['giaTriGiamGia']) && $product['giaTriGiamGia'] > 0) {
                $product['giaSauGiam'] = $product['gia'] - ($product['gia'] * $product['giaTriGiamGia'] / 100);
            } else {
                $product['giaSauGiam'] = $product['gia'];
            }
            
            return $product;
        }
        
        return null;
    }
    
    /**
     * Lấy danh sách đánh giá của sản phẩm
     * @param int $productId ID của sản phẩm
     * @return array Danh sách đánh giá
     */
    public function getProductReviews($productId) {
        $query = "SELECT 
                    dg.soSao, 
                    dg.nhanXet, 
                    dg.ngayTao,
                    nd.hoTen,
                    nd.anhDaiDien
                FROM 
                    DanhGiaSanPham dg
                JOIN 
                    NguoiDung nd ON dg.nguoiDung_id = nd.id
                WHERE 
                    dg.sanPham_id = :productId
                ORDER BY 
                    dg.ngayTao DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':productId', $productId, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Lấy sản phẩm liên quan dựa trên cùng danh mục
     * @param int $categoryId ID của danh mục
     * @param int $currentProductId ID của sản phẩm hiện tại (để loại trừ)
     * @param int $limit Số lượng sản phẩm cần lấy
     * @return array Danh sách sản phẩm liên quan
     */
    public function getRelatedProducts($categoryId, $currentProductId, $limit = 4) {
        $query = "SELECT 
                    id, 
                    tenSanPham, 
                    gia, 
                    hinhAnh,
                    khuyenMai_id,
                    badges_id
                FROM 
                    SanPham
                WHERE 
                    danhMuc_id = :categoryId 
                    AND id != :currentProductId
                LIMIT :limit";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':categoryId', $categoryId, PDO::PARAM_INT);
        $stmt->bindParam(':currentProductId', $currentProductId, PDO::PARAM_INT);
        // Với LIMIT, PDO cần kiểu dữ liệu integer đặc biệt
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        
        $relatedProducts = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            // Nếu cần, lấy thông tin khuyến mãi cho mỗi sản phẩm
            if ($row['khuyenMai_id']) {
                $kmQuery = "SELECT giaTriGiamGia FROM KhuyenMai WHERE id = :km_id";
                $kmStmt = $this->conn->prepare($kmQuery);
                $kmStmt->bindParam(':km_id', $row['khuyenMai_id'], PDO::PARAM_INT);
                $kmStmt->execute();
                $km = $kmStmt->fetch(PDO::FETCH_ASSOC);
                if ($km) {
                    $row['giaSauGiam'] = $row['gia'] - ($row['gia'] * $km['giaTriGiamGia'] / 100);
                } else {
                    $row['giaSauGiam'] = $row['gia'];
                }
            } else {
                $row['giaSauGiam'] = $row['gia'];
            }
            
            // Lấy thông tin badge nếu có
            if ($row['badges_id']) {
                $badgeQuery = "SELECT tenTag, mauHienThi FROM Badges WHERE id = :badge_id";
                $badgeStmt = $this->conn->prepare($badgeQuery);
                $badgeStmt->bindParam(':badge_id', $row['badges_id'], PDO::PARAM_INT);
                $badgeStmt->execute();
                $badge = $badgeStmt->fetch(PDO::FETCH_ASSOC);
                if ($badge) {
                    $row['badge'] = $badge;
                }
            }
            
            $relatedProducts[] = $row;
        }
        
        return $relatedProducts;
    }
    
    /**
     * Kiểm tra xem sản phẩm có trong danh sách yêu thích của người dùng không
     * @param int $userId ID của người dùng
     * @param int $productId ID của sản phẩm
     * @return bool true nếu sản phẩm đã được yêu thích, ngược lại false
     */
    public function isProductFavorited($userId, $productId) {
        $query = "SELECT 1 
                FROM 
                    YeuThich yt
                JOIN 
                    ChiTietYeuThich cty ON yt.id = cty.yeuThich_id
                WHERE 
                    yt.nguoiDung_id = :userId 
                    AND cty.sanPham_id = :productId";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':userId', $userId, PDO::PARAM_INT);
        $stmt->bindParam(':productId', $productId, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->rowCount() > 0;
    }
    
    /**
     * Tăng lượt xem cho sản phẩm
     * @param int $productId ID của sản phẩm
     * @return void
     */
    public function increaseProductViews($productId) {
        $query = "UPDATE SanPham SET luotXem = luotXem + 1 WHERE id = :productId";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':productId', $productId, PDO::PARAM_INT);
        $stmt->execute();
    }
    
    /**
     * Lấy mã sản phẩm theo ID
     * @param int $productId ID của sản phẩm
     * @return string Mã sản phẩm
     */
    public function getProductCode($productId) {
        // Giả định mã sản phẩm có dạng "Mxxxx" với xxxx là ID của sản phẩm
        return "M" . str_pad($productId, 4, "0", STR_PAD_LEFT);
    }
}
?>
