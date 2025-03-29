<?php
require_once 'app/models/ProductDetailModel.php';
require_once 'app/config/PlayHouseDBTest.php';

class ProductDetailController {
    private $productDetailModel;
    private $conn;
    
    public function __construct() {
        $database = new Database();
        $db = $database->getConnection();
        $this->conn = $db;
        $this->productDetailModel = new ProductDetailModel($db);
    }
    /**
     * Phương thức index: nhận tham số ID (nếu có) và hiển thị trang chi tiết sản phẩm.
     * Nếu không có ID, chuyển hướng về trang chủ.
     * 
     * @param mixed ...$params Mảng các tham số, trong đó phần tử đầu tiên sẽ là ID sản phẩm.
     */
    public function index(...$params) {
        if (isset($params[0]) && !empty($params[0])) {
            $id = $params[0];
            $this->viewProductDetail($id);
        } else {
            // Nếu không có ID thì chuyển hướng về trang chủ
            header("Location: /DA_ADMIN_TEST/trang-chu");
            exit();
        }
    }
    
    /**
     * Hiển thị trang chi tiết sản phẩm
     * @param int $id ID của sản phẩm
     */
    /**
     * Hiển thị trang chi tiết sản phẩm
     * @param int $id ID của sản phẩm
     */
    public function viewProductDetail($id) {
        // Lấy thông tin chi tiết sản phẩm
        $product = $this->productDetailModel->getProductDetail($id);
        
        if (!$product) {
            // Redirect hoặc hiển thị trang lỗi nếu không tìm thấy sản phẩm
            header("Location: /DA_ADMIN_TEST/trang-chu");
            exit();
        }
        
        // Lấy mã sản phẩm
        $productCode = $this->productDetailModel->getProductCode($id);
        
        // Lấy danh sách đánh giá
        $reviews = $this->productDetailModel->getProductReviews($id);
        
        // Lấy sản phẩm liên quan
        $relatedProducts = $this->productDetailModel->getRelatedProducts($product['danhMuc_id'], $id);
        
        // Kiểm tra trạng thái yêu thích (nếu người dùng đã đăng nhập)
        $isFavorited = false;
        if (isset($_SESSION['user_id'])) {
            $isFavorited = $this->productDetailModel->isProductFavorited($_SESSION['user_id'], $id);
        }
        
        // Tăng lượt xem cho sản phẩm
        $this->productDetailModel->increaseProductViews($id);
        
        // Truyền dữ liệu cho view
        $data = [
            'product' => $product,
            'productCode' => $productCode,
            'reviews' => $reviews,
            'relatedProducts' => $relatedProducts,
            'isFavorited' => $isFavorited
        ];
        
        // Hiển thị view
        require_once 'app/views/product-details.php';
    }
    
    /**
     * Thêm sản phẩm vào giỏ hàng
     * @param int $id ID của sản phẩm
     * @param int $quantity Số lượng sản phẩm
     */
    public function addToCart($id, $quantity = 1) {
        // Nếu cần kiểm tra đăng nhập, uncomment đoạn dưới đây:
        // if (!isset($_SESSION['user_id'])) {
        //     header("Location: /DA_ADMIN_TEST/dang-nhap");
        //     exit();
        // }
        
        // Lấy thông tin sản phẩm
        $product = $this->productDetailModel->getProductDetail($id);
        
        if (!$product) {
            // Redirect nếu không tìm thấy sản phẩm
            header("Location: /DA_ADMIN_TEST/trang-chu");
            exit();
        }
        
        // Xử lý thêm vào giỏ hàng (giả sử có một class CartModel để xử lý giỏ hàng)
        require_once 'app/models/CartModel.php';
        $cartModel = new CartModel($this->conn);
        $cartModel->addToCart($_SESSION['user_id'], $id, $quantity, $product['giaSauGiam']);
        
        // Redirect về trang chi tiết sản phẩm
        header("Location: /DA_ADMIN_TEST/san-pham/chi-tiet-san-pham/{$id}?added=1");
        exit();
    }
    
    /**
     * Thêm sản phẩm vào danh sách yêu thích
     * @param int $id ID của sản phẩm
     */
    public function addToFavorites($id) {
        // Nếu cần kiểm tra đăng nhập, uncomment đoạn dưới đây:
        // if (!isset($_SESSION['user_id'])) {
        //     header("Location: /DA_ADMIN_TEST/dang-nhap");
        //     exit();
        // }
        
        // Xử lý thêm/xoá sản phẩm khỏi danh sách yêu thích (giả sử có một method toggleFavorite)
        require_once 'app/models/WishListModel.php';
        $favoriteModel = new WishListModel($this->conn);
        
        // Giả sử toggleFavorite sẽ kiểm tra nếu sản phẩm đã có trong wishlist thì xoá, nếu chưa có thì thêm vào.
        $favoriteModel->toggleFavorite($_SESSION['user_id'], $id);
        
        // Redirect về trang chi tiết sản phẩm
        header("Location: /DA_ADMIN_TEST/san-pham/chi-tiet-san-pham/{$id}");
        exit();
    }
}
?>
