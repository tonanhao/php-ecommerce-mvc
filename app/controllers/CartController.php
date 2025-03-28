<?php
require_once('app/config/PlayHouseDBTest.php');
require_once('app/models/CartModel.php');

class CartController
{
    private $cartModel;
    private $db;

    public function __construct()
    {
        $this->db = (new Database())->getConnection();
        $this->cartModel = new CartModel($this->db);
    }

    // Hiển thị trang giỏ hàng
    public function index()
    {
        // Giả sử user_id được lưu trong session sau khi đăng nhập
        $userId = isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : 1;
        $cartItems = $this->cartModel->getCartItems($userId);
        include 'app/views/cart.php';
    }

    // Xử lý thêm sản phẩm vào giỏ hàng qua form truyền thống
    public function add()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $productId = isset($_POST['productId']) ? (int) $_POST['productId'] : 0;
            $quantity = isset($_POST['quantity']) ? (int) $_POST['quantity'] : 1;
            $price = isset($_POST['price']) ? (float) $_POST['price'] : 0;
            session_start();
            $userId = isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : 1;
            if ($productId <= 0 || $price <= 0) {
                $_SESSION['cart_message'] = "Dữ liệu sản phẩm không hợp lệ.";
                header("Location: " . $_SERVER['HTTP_REFERER']);
                exit();
            }
            $result = $this->cartModel->addToCart($userId, $productId, $quantity, $price);
            $_SESSION['cart_message'] = $result ? "Sản phẩm đã được thêm vào giỏ hàng." : "Không thể thêm sản phẩm vào giỏ hàng.";
            header("Location: " . $_SERVER['HTTP_REFERER']);
            exit();
        } else {
            header("Location: /DA_ADMIN_TEST/gio-hang");
            exit();
        }
    }

    // Xử lý cập nhật số lượng sản phẩm trong giỏ hàng
    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $productId = isset($_POST['productId']) ? (int) $_POST['productId'] : 0;
            $newQuantity = isset($_POST['quantity']) ? (int) $_POST['quantity'] : 0;
            $price = isset($_POST['price']) ? (float) $_POST['price'] : 0;
            session_start();
            $userId = isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : 1;
            if ($productId <= 0 || $price <= 0) {
                $_SESSION['cart_message'] = "Dữ liệu không hợp lệ.";
                header("Location: " . $_SERVER['HTTP_REFERER']);
                exit();
            }
            $result = $this->cartModel->updateCartItem($userId, $productId, $newQuantity, $price);
            $_SESSION['cart_message'] = $result ? "Giỏ hàng đã được cập nhật." : "Không thể cập nhật giỏ hàng.";
            header("Location: " . $_SERVER['HTTP_REFERER']);
            exit();
        } else {
            header("Location: /DA_ADMIN_TEST/gio-hang");
            exit();
        }
    }

    public function removeFromCart()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $productId = isset($_POST['productId']) ? (int) $_POST['productId'] : 0;

            $userId = isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : 1;
    
            if ($productId <= 0) {
                echo json_encode(['success' => false, 'message' => 'Mã sản phẩm không hợp lệ.']);
                return;
            }
    
            $result = $this->cartModel->removeFromCart($userId, $productId);
    
            if ($result) {
                echo json_encode(['success' => true, 'message' => 'Sản phẩm đã được xóa khỏi giỏ hàng.']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Không thể xóa sản phẩm khỏi giỏ hàng.']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Phương thức không hợp lệ.']);
        }
    }
    
}
?>