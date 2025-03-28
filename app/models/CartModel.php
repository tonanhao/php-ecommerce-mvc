<?php
class CartModel
{
    private $conn;
    private $tableCart = "GioHang";
    private $tableCartDetail = "ChiTietGioHang";
    private $tableProduct = "SanPham";

    public function __construct($db)
    {
        $this->conn = $db;
    }

    // Lấy ID giỏ hàng của người dùng; nếu chưa có thì tạo mới
    public function getCartId($userId)
    {
        $query = "SELECT id FROM " . $this->tableCart . " WHERE nguoiDung_id = :userId LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':userId', $userId, PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($result) {
            return $result['id'];
        } else {
            // Tạo giỏ hàng mới cho người dùng
            $query = "INSERT INTO " . $this->tableCart . " (nguoiDung_id) VALUES (:userId)";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':userId', $userId, PDO::PARAM_INT);
            if ($stmt->execute()) {
                return $this->conn->lastInsertId();
            } else {
                return false;
            }
        }
    }

    // Thêm sản phẩm vào giỏ hàng (nếu đã có thì cập nhật số lượng)
    public function addToCart($userId, $productId, $quantity, $price)
    {
        // Lấy giỏ hàng của người dùng
        $cartId = $this->getCartId($userId);
        if (!$cartId) {
            return false;
        }

        // Kiểm tra xem sản phẩm đã có trong giỏ hàng chưa
        $query = "SELECT soLuong FROM " . $this->tableCartDetail . " 
                  WHERE gioHang_id = :cartId AND sanPham_id = :productId";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':cartId', $cartId, PDO::PARAM_INT);
        $stmt->bindParam(':productId', $productId, PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($result) {
            // Nếu đã có, cập nhật số lượng và tổng tiền
            $newQuantity = $result['soLuong'] + $quantity;
            $tongTien = $newQuantity * $price;
            $query = "UPDATE " . $this->tableCartDetail . " 
                      SET soLuong = :newQuantity, tongTien = :tongTien 
                      WHERE gioHang_id = :cartId AND sanPham_id = :productId";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':newQuantity', $newQuantity, PDO::PARAM_INT);
            $stmt->bindParam(':tongTien', $tongTien);
            $stmt->bindParam(':cartId', $cartId, PDO::PARAM_INT);
            $stmt->bindParam(':productId', $productId, PDO::PARAM_INT);
            return $stmt->execute();
        } else {
            // Nếu chưa có, chèn sản phẩm vào giỏ hàng
            $tongTien = $quantity * $price;
            $query = "INSERT INTO " . $this->tableCartDetail . " 
                      (gioHang_id, sanPham_id, soLuong, gia, tongTien) 
                      VALUES (:cartId, :productId, :quantity, :price, :tongTien)";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':cartId', $cartId, PDO::PARAM_INT);
            $stmt->bindParam(':productId', $productId, PDO::PARAM_INT);
            $stmt->bindParam(':quantity', $quantity, PDO::PARAM_INT);
            $stmt->bindParam(':price', $price);
            $stmt->bindParam(':tongTien', $tongTien);
            return $stmt->execute();
        }
    }

    // Lấy thông tin giỏ hàng của người dùng (bao gồm thông tin sản phẩm)
    public function getCartItems($userId)
    {
        $cartId = $this->getCartId($userId);
        if (!$cartId) {
            return [];
        }
        $query = "SELECT 
                    ctd.sanPham_id,
                    ctd.soLuong,
                    ctd.gia,
                    ctd.tongTien,
                    sp.tenSanPham,
                    sp.moTaSanPham,
                    sp.hinhAnh
                  FROM " . $this->tableCartDetail . " ctd
                  JOIN " . $this->tableProduct . " sp ON ctd.sanPham_id = sp.id
                  WHERE ctd.gioHang_id = :cartId";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':cartId', $cartId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Cập nhật số lượng sản phẩm trong giỏ hàng (nếu newQuantity <= 0 thì xoá sản phẩm)
    public function updateCartItem($userId, $productId, $newQuantity, $price)
    {
        $cartId = $this->getCartId($userId);
        if (!$cartId) {
            return false;
        }
        // if ($newQuantity <= 0) {
        //     return $this->deleteCartItem($userId, $productId);
        // }
        $tongTien = $newQuantity * $price;
        $query = "UPDATE " . $this->tableCartDetail . " 
                  SET soLuong = :newQuantity, tongTien = :tongTien 
                  WHERE gioHang_id = :cartId AND sanPham_id = :productId";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':newQuantity', $newQuantity, PDO::PARAM_INT);
        $stmt->bindParam(':tongTien', $tongTien);
        $stmt->bindParam(':cartId', $cartId, PDO::PARAM_INT);
        $stmt->bindParam(':productId', $productId, PDO::PARAM_INT);
        return $stmt->execute();
    }
    // Hàm xóa sản phẩm khỏi giỏ hàng
    public function removeFromCart($userId, $productId)
    {
        $cartId = $this->getCartId($userId);
        if (!$cartId) {
            return false;
        }

        $query = "DELETE FROM " . $this->tableCartDetail . " 
                  WHERE gioHang_id = :cartId AND sanPham_id = :productId";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':cartId', $cartId, PDO::PARAM_INT);
        $stmt->bindParam(':productId', $productId, PDO::PARAM_INT);

        return $stmt->execute();
    }
    // Trong file CartModel.php

    public function countCartItems($userId)
    {
        // Lấy giỏ hàng của người dùng
        $cartId = $this->getCartId($userId);
        if (!$cartId) {
            return 0;
        }

        // Truy vấn tổng số lượng sản phẩm trong giỏ hàng
        $query = "SELECT SUM(soLuong) AS total FROM " . $this->tableCartDetail . " WHERE gioHang_id = :cartId";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':cartId', $cartId, PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        // Nếu chưa có sản phẩm nào, trả về 0
        return $result && $result['total'] ? $result['total'] : 0;
    }

}
?>