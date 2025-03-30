<?php
require_once 'app/config/PlayHouseDBTest.php';
require_once 'app/models/ProductDetailModel.php';
require_once 'app/models/CartModel.php';

class ProductDetailController {
    private $productDetailModel;
    private $conn;
    private $cartModel;
    
    public function __construct() {
        // Khởi tạo kết nối CSDL
        $database = new Database();
        $db = $database->getConnection();
        $this->conn = $db;
        
        // Khởi tạo model sản phẩm chi tiết
        $this->productDetailModel = new ProductDetailModel($db);
        
        // Khởi tạo model giỏ hàng
        $this->cartModel = new CartModel($db);
    }
    
    /**
     * Phương thức index nhận tham số từ URL
     */
    public function index(...$params) {
        if (isset($params[0]) && !empty($params[0])) {
            $id = $params[0];
            $this->viewProductDetail($id);
        } else {
            header("Location: /DA_ADMIN_TEST/trang-chu");
            exit();
        }
    }
    
    /**
     * Lấy dữ liệu sản phẩm, đánh giá, sản phẩm liên quan và trạng thái yêu thích,
     * sau đó gọi view hiển thị trang chi tiết sản phẩm.
     */
    public function viewProductDetail($id) {
        // Lấy thông tin chi tiết sản phẩm từ model
        $product = $this->productDetailModel->getProductDetail($id);
        if (!$product) {
            header("Location: /DA_ADMIN_TEST/trang-chu");
            exit();
        }
        
        // Lấy mã sản phẩm từ mảng $product (đã được tính trong model)
        $productCode = isset($product['productCode']) ? $product['productCode'] : '';
        
        // Lấy danh sách đánh giá của sản phẩm
        $reviews = $this->productDetailModel->getProductReviews($id);
        
        // Lấy sản phẩm liên quan: lưu ý tham số thứ nhất là id sản phẩm hiện tại, thứ hai là id danh mục
        $relatedProducts = $this->productDetailModel->getRelatedProducts($id, $product['danhMuc_id']);
        
        // Kiểm tra trạng thái "yêu thích" nếu người dùng đã đăng nhập
        $isFavorited = false;
        if (isset($_SESSION['user_id'])) {
            $isFavorited = $this->productDetailModel->isProductFavorited($_SESSION['user_id'], $id);
        }
        
        // Gọi file view và truyền dữ liệu thông qua biến $data
        $data = [
            'product'         => $product,
            'productCode'     => $productCode,
            'reviews'         => $reviews,
            'relatedProducts' => $relatedProducts,
            'isFavorited'     => $isFavorited
        ];
        require_once 'app/views/product-details.php';
    }
    
    /**
     * Xử lý thêm sản phẩm vào giỏ hàng.
     * Dữ liệu được nhận từ POST: 'sanPham_id', 'quantity', 'price'
     */
    public function add()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Debug: ghi log dữ liệu POST
            error_log("POST data: " . print_r($_POST, true));
    
            $productId = isset($_POST['sanPham_id']) ? (int) $_POST['sanPham_id'] : 0;
            $quantity = isset($_POST['quantity']) ? (int) $_POST['quantity'] : 1;
            $price = isset($_POST['price']) ? (float) $_POST['price'] : 0;
            
            session_start();
            $userId = isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : 1;
            
            if ($productId <= 0 || $price <= 0) {
                $_SESSION['cart_message'] = "Dữ liệu sản phẩm không hợp lệ.";
                error_log("Invalid product data: productId={$productId}, price={$price}");
                header("Location: " . $_SERVER['HTTP_REFERER']);
                exit();
            }
    
            // Debug: ghi log thông tin giỏ hàng sẽ thêm
            error_log("Thêm sản phẩm: userId={$userId}, productId={$productId}, quantity={$quantity}, price={$price}");
    
            $result = $this->cartModel->addToCart($userId, $productId, $quantity, $price);
            $_SESSION['cart_message'] = $result ? "Sản phẩm đã được thêm vào giỏ hàng." : "Không thể thêm sản phẩm vào giỏ hàng.";
            
            // Debug: ghi log kết quả thêm giỏ hàng
            error_log("Kết quả thêm giỏ hàng: " . ($result ? "Thành công" : "Thất bại"));
    
            header("Location: " . $_SERVER['HTTP_REFERER']);
            exit();
        } else {
            header("Location: /DA_ADMIN_TEST/gio-hang");
            exit();
        }
    }
    
    
    /**
     * Xử lý thêm sản phẩm vào danh sách yêu thích (wishlist)
     */
    public function addToFavorites($id) {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        // Nếu người dùng chưa đăng nhập, chuyển hướng đến trang đăng nhập
        if (!isset($_SESSION['user_id'])) { 
            header("Location: /DA_ADMIN_TEST/dang-nhap"); 
            exit(); 
        }
        
        require_once 'app/models/WishListModel.php';
        $favoriteModel = new WishListModel($this->conn);
        $favoriteModel->toggleFavorite($_SESSION['user_id'], $id);
        
        header("Location: /DA_ADMIN_TEST/san-pham/chi-tiet-san-pham/{$id}");
        exit();
    }
}
?>
