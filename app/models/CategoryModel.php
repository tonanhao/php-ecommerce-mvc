<?php
class CategoryModel
{
    private $conn;
    private $table_name = "DanhMucSanPham";

    public function __construct($db)
    {
        $this->conn = $db;
    }

    // Lấy danh sách danh mục (bao gồm cả ảnh)
    public function getCategories()
    {
        $query = "SELECT id, tenDanhMuc, moTa, anhDanhMuc FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    // Lấy thông tin danh mục theo ID
    public function getCategoryById($id)
    {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    // Thêm danh mục mới, bao gồm ảnh danh mục
    public function addCategory($tenDanhMuc, $moTa, $anhDanhMuc)
    {
        $query = "INSERT INTO " . $this->table_name . " (tenDanhMuc, moTa, anhDanhMuc) VALUES (:tenDanhMuc, :moTa, :anhDanhMuc)";
        $stmt = $this->conn->prepare($query);

        // Xử lý dữ liệu đầu vào
        $tenDanhMuc = htmlspecialchars(strip_tags($tenDanhMuc));
        $moTa = htmlspecialchars(strip_tags($moTa));
        $anhDanhMuc = htmlspecialchars(strip_tags($anhDanhMuc));

        $stmt->bindParam(':tenDanhMuc', $tenDanhMuc);
        $stmt->bindParam(':moTa', $moTa);
        $stmt->bindParam(':anhDanhMuc', $anhDanhMuc);

        return $stmt->execute();
    }

    // Cập nhật danh mục, bao gồm cả ảnh danh mục
    public function updateCategory($id, $tenDanhMuc, $moTa, $anhDanhMuc)
    {
        $query = "UPDATE " . $this->table_name . " SET tenDanhMuc = :tenDanhMuc, moTa = :moTa, anhDanhMuc = :anhDanhMuc WHERE id = :id";
        $stmt = $this->conn->prepare($query);

        $tenDanhMuc = htmlspecialchars(strip_tags($tenDanhMuc));
        $moTa = htmlspecialchars(strip_tags($moTa));
        $anhDanhMuc = htmlspecialchars(strip_tags($anhDanhMuc));

        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->bindParam(':tenDanhMuc', $tenDanhMuc);
        $stmt->bindParam(':moTa', $moTa);
        $stmt->bindParam(':anhDanhMuc', $anhDanhMuc);

        return $stmt->execute();
    }

    // Xóa danh mục
    public function deleteCategory($id)
    {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
?>
