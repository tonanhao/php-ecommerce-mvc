<?php
class WishListModel
{
    private $conn;
    private $tableWishlist = "YeuThich";
    private $tableWishlistDetail = "ChiTietYeuThich";
    private $tableProduct = "SanPham";

    public function __construct($db)
    {
        $this->conn = $db;
    }

    // Lấy ID danh sách yêu thích của người dùng; nếu chưa có thì tạo mới
    public function getWishlistId($userId)
    {
        $query = "SELECT id FROM " . $this->tableWishlist . " WHERE nguoiDung_id = :userId LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':userId', $userId, PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($result) {
            return $result['id'];
        } else {
            $query = "INSERT INTO " . $this->tableWishlist . " (nguoiDung_id) VALUES (:userId)";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':userId', $userId, PDO::PARAM_INT);
            if ($stmt->execute()) {
                return $this->conn->lastInsertId();
            } else {
                return false;
            }
        }
    }

    // Thêm sản phẩm vào danh sách yêu thích (nếu chưa có)
    public function addToWishlist($userId, $productId)
    {
        $wishlistId = $this->getWishlistId($userId);
        if (!$wishlistId) {
            return false;
        }

        // Kiểm tra xem sản phẩm đã có trong danh sách chưa
        $query = "SELECT * FROM " . $this->tableWishlistDetail . "
                  WHERE yeuThich_id = :wishlistId AND sanPham_id = :productId";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':wishlistId', $wishlistId, PDO::PARAM_INT);
        $stmt->bindParam(':productId', $productId, PDO::PARAM_INT);
        $stmt->execute();
        if ($stmt->rowCount() > 0) {
            return true; // Sản phẩm đã có trong danh sách yêu thích
        }

        // Chèn sản phẩm mới vào danh sách yêu thích
        $query = "INSERT INTO " . $this->tableWishlistDetail . " (yeuThich_id, sanPham_id)
                  VALUES (:wishlistId, :productId)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':wishlistId', $wishlistId, PDO::PARAM_INT);
        $stmt->bindParam(':productId', $productId, PDO::PARAM_INT);
        return $stmt->execute();
    }

    // Xoá sản phẩm khỏi danh sách yêu thích
    public function removeFromWishlist($userId, $productId)
    {
        $wishlistId = $this->getWishlistId($userId);
        if (!$wishlistId) {
            return false;
        }

        $query = "DELETE FROM " . $this->tableWishlistDetail . "
                  WHERE yeuThich_id = :wishlistId AND sanPham_id = :productId";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':wishlistId', $wishlistId, PDO::PARAM_INT);
        $stmt->bindParam(':productId', $productId, PDO::PARAM_INT);
        return $stmt->execute();
    }

    // Lấy danh sách sản phẩm yêu thích (bao gồm thông tin sản phẩm, danh mục và badges)
    public function getWishlistItems($userId)
    {
        $wishlistId = $this->getWishlistId($userId);
        if (!$wishlistId) {
            return [];
        }

        $query = "SELECT
                    wd.sanPham_id,
                    sp.tenSanPham,
                    sp.moTaSanPham,
                    sp.gia,
                    sp.soLuongTon,
                    sp.hinhAnh,
                    sp.hinhAnhChiTiet,
                    c.tenDanhMuc AS category_name,
                    b.tenTag AS badge_name,
                    b.mauHienThi AS badgeColor
                  FROM " . $this->tableWishlistDetail . " wd
                  JOIN " . $this->tableProduct . " sp ON wd.sanPham_id = sp.id
                  LEFT JOIN DanhMucSanPham c ON sp.danhMuc_id = c.id
                  LEFT JOIN Badges b ON sp.badges_id = b.id
                  WHERE wd.yeuThich_id = :wishlistId";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':wishlistId', $wishlistId, PDO::PARAM_INT);
        $stmt->execute();
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Xử lý mảng hình ảnh (tránh dùng &product)
        foreach ($products as $key => $prod) {
            $products[$key]['images'] = [
                'main' => $prod['hinhAnh'] ?: '/DA_ADMIN_TEST/app/uploads/products/default.png',
                'additional' => is_string($prod['hinhAnhChiTiet'])
                    ? json_decode($prod['hinhAnhChiTiet'], true)
                    : []
            ];
        }

        return $products;
    }
    // Đếm số lượng sản phẩm có trong wishlist của người dùng
    public function getWishlistCount($userId)
    {
        $wishlistId = $this->getWishlistId($userId);
        if (!$wishlistId) {
            return 0;
        }
        $query = "SELECT COUNT(*) AS count FROM " . $this->tableWishlistDetail . " WHERE yeuThich_id = :wishlistId";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':wishlistId', $wishlistId, PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ? (int) $result['count'] : 0;
    }
        /**
     * Toggle favorite: nếu sản phẩm đã có trong wishlist thì xoá, nếu chưa có thì thêm.
     * @param int $userId
     * @param int $productId
     * @return bool
     */
    public function toggleFavorite($userId, $productId)
    {
        $wishlistId = $this->getWishlistId($userId);
        if (!$wishlistId) {
            return false;
        }
        
        // Kiểm tra xem sản phẩm đã có trong danh sách yêu thích chưa
        $query = "SELECT * FROM " . $this->tableWishlistDetail . " 
                  WHERE yeuThich_id = :wishlistId AND sanPham_id = :productId";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':wishlistId', $wishlistId, PDO::PARAM_INT);
        $stmt->bindParam(':productId', $productId, PDO::PARAM_INT);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            // Nếu đã có, xoá sản phẩm khỏi wishlist
            return $this->removeFromWishlist($userId, $productId);
        } else {
            // Nếu chưa có, thêm sản phẩm vào wishlist
            return $this->addToWishlist($userId, $productId);
        }
    }

}
