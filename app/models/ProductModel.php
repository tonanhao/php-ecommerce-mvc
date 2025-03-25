<?php
class ProductModel
{
    private $conn;
    private $table = 'SanPham';

    public function __construct($db)
    {
        $this->conn = $db;
    }

    // Lấy danh sách sản phẩm với thông tin danh mục, badges và khuyến mãi (nếu có)
    public function getProducts()
    {
        try {
            $query = "SELECT 
                        p.id, 
                        p.tenSanPham, 
                        p.moTaSanPham, 
                        p.gia, 
                        p.soLuongTon, 
                        p.hinhAnh, 
                        p.hinhAnhChiTiet, 
                        c.tenDanhMuc as category_name,
                        b.tenTag as badge_name,
                        b.mauHienThi as badgeColor
                        -- p.khuyenMai_id
                      FROM " . $this->table . " p
                      LEFT JOIN DanhMucSanPham c ON p.danhMuc_id = c.id
                      LEFT JOIN Badges b ON p.badges_id = b.id
                      ORDER BY p.id DESC";

            $stmt = $this->conn->prepare($query);
            $stmt->execute();

            $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Xử lý thông tin ảnh
            foreach ($products as &$product) {
                $product['images'] = [
                    'main' => $product['hinhAnh'] ?? 'app/uploads/products/default.png',
                    'additional' => is_string($product['hinhAnhChiTiet'])
                        ? json_decode($product['hinhAnhChiTiet'], true)
                        : []
                ];
            }

            return $products;
        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            return [];
        }
    }

    // Lấy thông tin sản phẩm theo ID
    public function getProductById($id)
    {
        try {
            $query = "SELECT 
                        p.id, 
                        p.tenSanPham, 
                        p.moTaSanPham, 
                        p.gia, 
                        p.soLuongTon, 
                        p.hinhAnh, 
                        p.hinhAnhChiTiet, 
                        c.tenDanhMuc as category_name,
                        b.tenTag as badge_name,
                        b.mauHienThi as badgeColor
                        -- p.khuyenMai_id
                      FROM " . $this->table . " p
                      LEFT JOIN DanhMucSanPham c ON p.danhMuc_id = c.id
                      LEFT JOIN Badges b ON p.badges_id = b.id
                      WHERE p.id = :id";

            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            $product = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($product) {
                // Xử lý thông tin ảnh
                $product['images'] = [
                    'main' => $product['hinhAnh'] ?? 'app/uploads/products/default.png',
                    'additional' => is_string($product['hinhAnhChiTiet'])
                        ? json_decode($product['hinhAnhChiTiet'], true)
                        : []
                ];
            }

            return $product;
        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            return null;
        }
    }
    // Lấy danh sách tất cả badges
    public function getAllBadges()
    {
        try {
            $query = "SELECT id, tenTag, mauHienThi, moTa FROM Badges";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_OBJ);

        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            return [];
        }
    }

    // Thêm sản phẩm mới, bao gồm thông tin badges và khuyến mãi (nếu có)
    public function addProduct($tenSanPham, $moTaSanPham, $gia, $danhMuc_id, $badges_id = null, $hinhAnh = null, $hinhAnhChiTiet = [], $soLuongTon = 0)
    {
        // Validate input
        $errors = [];

        if (empty($tenSanPham)) {
            $errors[] = "Tên sản phẩm không được để trống";
        }

        if (empty($moTaSanPham)) {
            $errors[] = "Mô tả sản phẩm không được để trống";
        }

        if (empty($gia) || !is_numeric($gia) || $gia <= 0) {
            $errors[] = "Giá sản phẩm phải là số dương";
        }

        if (empty($danhMuc_id)) {
            $errors[] = "Danh mục sản phẩm không được để trống";
        }

        if (count($errors) > 0) {
            return $errors;
        }

        try {
            // Chuyển mảng ảnh phụ thành JSON
            $anhPhuJson = json_encode($hinhAnhChiTiet);

            $query = "INSERT INTO " . $this->table . " 
                      (tenSanPham, moTaSanPham, gia, danhMuc_id, badges_id, hinhAnh, hinhAnhChiTiet, soLuongTon) 
                      VALUES 
                      (:tenSanPham, :moTaSanPham, :gia, :danhMuc_id, :badges_id, :hinhAnh, :hinhAnhChiTiet, :soLuongTon)";

            $stmt = $this->conn->prepare($query);

            $stmt->bindParam(':tenSanPham', $tenSanPham);
            $stmt->bindParam(':moTaSanPham', $moTaSanPham);
            $stmt->bindParam(':gia', $gia);
            $stmt->bindParam(':danhMuc_id', $danhMuc_id);
            $stmt->bindParam(':badges_id', $badges_id);
            // $stmt->bindParam(':khuyenMai_id', $khuyenMai_id);
            $stmt->bindParam(':hinhAnh', $hinhAnh);
            $stmt->bindParam(':hinhAnhChiTiet', $anhPhuJson);
            $stmt->bindParam(':soLuongTon', $soLuongTon);

            $stmt->execute();

            return $this->conn->lastInsertId();
        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            return ["Lỗi khi thêm sản phẩm: " . $e->getMessage()];
        }
    }

    // Cập nhật sản phẩm, bao gồm cập nhật thông tin badges và khuyến mãi (nếu có)
    public function updateProduct($id, $tenSanPham, $moTaSanPham, $gia, $danhMuc_id, $badges_id = null, $hinhAnh = null, $hinhAnhChiTiet = [], $soLuongTon = 0)
    {
        try {
            // Chuyển mảng ảnh phụ thành JSON
            $anhPhuJson = json_encode($hinhAnhChiTiet);

            $query = "UPDATE " . $this->table . " 
                      SET tenSanPham = :tenSanPham, 
                          moTaSanPham = :moTaSanPham, 
                          gia = :gia, 
                          danhMuc_id = :danhMuc_id, 
                          badges_id = :badges_id, 
                          soLuongTon = :soLuongTon";

            // Chỉ cập nhật ảnh nếu có cung cấp
            if ($hinhAnh !== null) {
                $query .= ", hinhAnh = :hinhAnh";
            }

            $query .= ", hinhAnhChiTiet = :hinhAnhChiTiet WHERE id = :id";

            $stmt = $this->conn->prepare($query);

            $stmt->bindParam(':tenSanPham', $tenSanPham);
            $stmt->bindParam(':moTaSanPham', $moTaSanPham);
            $stmt->bindParam(':gia', $gia);
            $stmt->bindParam(':danhMuc_id', $danhMuc_id);
            $stmt->bindParam(':badges_id', $badges_id);
            // $stmt->bindParam(':khuyenMai_id', $khuyenMai_id);
            $stmt->bindParam(':soLuongTon', $soLuongTon);
            $stmt->bindParam(':hinhAnhChiTiet', $anhPhuJson);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);

            if ($hinhAnh !== null) {
                $stmt->bindParam(':hinhAnh', $hinhAnh);
            }

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            return false;
        }
    }

    // Xóa sản phẩm
    public function deleteProduct($id)
    {
        try {
            $query = "DELETE FROM " . $this->table . " WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            return false;
        }
    }

    // Tìm kiếm sản phẩm theo tên và (có thể) danh mục
    public function searchProducts($searchTerm, $categoryId = null)
    {
        try {
            $query = "SELECT 
                        p.id, 
                        p.tenSanPham, 
                        p.moTaSanPham, 
                        p.gia, 
                        p.soLuongTon, 
                        p.hinhAnh, 
                        p.hinhAnhChiTiet, 
                        c.tenDanhMuc as category_name,
                        b.tenTag as badge_name,
                        b.mauHienThi as badgeColor
                        -- p.khuyenMai_id
                      FROM " . $this->table . " p
                      LEFT JOIN DanhMucSanPham c ON p.danhMuc_id = c.id
                      LEFT JOIN Badges b ON p.badges_id = b.id
                      WHERE p.tenSanPham LIKE :searchTerm";

            if ($categoryId) {
                $query .= " AND p.danhMuc_id = :categoryId";
            }

            $query .= " ORDER BY p.id DESC";

            $stmt = $this->conn->prepare($query);

            $searchParam = "%{$searchTerm}%";
            $stmt->bindParam(':searchTerm', $searchParam);

            if ($categoryId) {
                $stmt->bindParam(':categoryId', $categoryId, PDO::PARAM_INT);
            }

            $stmt->execute();

            $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Xử lý thông tin ảnh
            foreach ($products as &$product) {
                $product['images'] = [
                    'main' => $product['hinhAnh'] ?? 'app/uploads/products/default.png',
                    'additional' => json_decode($product['hinhAnhChiTiet'] ?? '[]', true)
                ];
            }

            return $products;
        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            return [];
        }
    }

    // Lấy sản phẩm theo danh mục
    public function getProductsByCategory($categoryId)
    {
        try {
            if ($categoryId === 'all') {
                $query = "SELECT 
                            p.id, 
                            p.tenSanPham, 
                            p.moTaSanPham, 
                            p.gia, 
                            p.soLuongTon, 
                            p.hinhAnh, 
                            p.hinhAnhChiTiet, 
                            c.tenDanhMuc as category_name,
                            b.tenTag as badge_name,
                            b.mauHienThi as badgeColor
                            -- p.khuyenMai_id
                          FROM " . $this->table . " p
                          LEFT JOIN DanhMucSanPham c ON p.danhMuc_id = c.id
                          LEFT JOIN Badges b ON p.badges_id = b.id
                          ORDER BY p.id DESC";
                $stmt = $this->conn->prepare($query);
            } else {
                $query = "SELECT 
                            p.id, 
                            p.tenSanPham, 
                            p.moTaSanPham, 
                            p.gia, 
                            p.soLuongTon, 
                            p.hinhAnh, 
                            p.hinhAnhChiTiet, 
                            c.tenDanhMuc as category_name,
                            b.tenTag as badge_name,
                            b.mauHienThi as badgeColor
                            -- p.khuyenMai_id
                          FROM " . $this->table . " p
                          LEFT JOIN DanhMucSanPham c ON p.danhMuc_id = c.id
                          LEFT JOIN Badges b ON p.badges_id = b.id
                          WHERE p.danhMuc_id = :categoryId
                          ORDER BY p.id DESC";
                $stmt = $this->conn->prepare($query);
                $stmt->bindParam(':categoryId', $categoryId, PDO::PARAM_INT);
            }

            $stmt->execute();
            $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Xử lý thông tin ảnh
            foreach ($products as &$product) {
                $product['images'] = [
                    'main' => $product['hinhAnh'] ?? 'app/uploads/products/default.png',
                    'additional' => json_decode($product['hinhAnhChiTiet'] ?? '[]', true)
                ];
            }

            return $products;
        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            return [];
        }
    }

    
}
?>