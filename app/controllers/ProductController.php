<?php
// Require các file cần thiết
require_once('app/config/PlayHouseDBTest.php');
require_once('app/models/ProductModel.php');
require_once('app/models/CategoryModel.php');
require_once('app/models/WishListModel.php');

class ProductController
{
    private $productModel;
    private $categoryModel;
    private $wishListModel;

    public function __construct()
    {
        // Khởi tạo kết nối DB và model
        $database = new Database();
        $db = $database->getConnection();
        $this->productModel = new ProductModel($db);
        $this->categoryModel = new CategoryModel($db);
        $this->wishListModel = new WishListModel($db);
    }

    // Action hiển thị tất cả sản phẩm theo danh mục
    public function index()
    {

        // Lấy tham số danh mục từ URL, mặc định là 'all'
        $categorySlug = isset($_GET['category']) ? $_GET['category'] : 'all';

        // Mapping slug sang ID danh mục
        $categoryMapping = [
            'labubu' => 1,       // Thay số 1 bằng ID thực tế của danh mục Labubu
            'babythree' => 3,    // Thay số 3 bằng ID thực tế của danh mục BabyThree
            'lego' => 2,         // Thay số 2 bằng ID thực tế của danh mục Lego
            'mo-hinh-anime' => 4 // Thay số 4 bằng ID thực tế của danh mục Mô Hình Anime
        ];

        // Xác định ID danh mục dựa trên slug
        $categoryId = $categorySlug === 'all' ? 'all' : ($categoryMapping[$categorySlug] ?? 'all');

        // Lấy danh sách sản phẩm theo danh mục
        $products = $this->productModel->getProductsByCategory($categoryId);

        // Lấy danh sách sản phẩm yêu thích của user hiện tại
        $userId = isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : 1;
        $wishlistItems = $this->wishListModel->getWishlistItems($userId);
        // Tạo mảng các ID sản phẩm có trong wishlist
        $wishlistProductIds = array_column($wishlistItems, 'sanPham_id');

        // Gán thuộc tính wishlist cho từng sản phẩm
        foreach ($products as &$product) {
            $product['wishlist'] = in_array($product['id'], $wishlistProductIds);
        }
        unset($product);

        // Lấy danh sách badge nếu cần (theo cách bạn đã định nghĩa trong ProductModel)
        $badges = $this->productModel->getAllBadges();

        // Render view, truyền dữ liệu $products (và $badges nếu cần)
        include 'app/views/colections.php';
    }

    // Action tìm kiếm sản phẩm
    public function search()
    {

        // Lấy từ khóa tìm kiếm và ID danh mục (nếu có)
        $searchTerm = isset($_GET['q']) ? trim($_GET['q']) : '';
        $categoryId = isset($_GET['category']) && !empty($_GET['category'])
                        ? (int)$_GET['category'] : null;

        // Tìm kiếm sản phẩm theo từ khóa (và danh mục nếu có)
        $products = $this->productModel->searchProducts($searchTerm, $categoryId);

        // Lấy danh sách sản phẩm yêu thích của user hiện tại
        $userId = isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : 1;
        $wishlistItems = $this->wishListModel->getWishlistItems($userId);
        $wishlistProductIds = array_column($wishlistItems, 'sanPham_id');

        // Gán thuộc tính wishlist cho từng sản phẩm
        foreach ($products as &$product) {
            $product['wishlist'] = in_array($product['id'], $wishlistProductIds);
        }
        unset($product);

        // Render view hiển thị kết quả tìm kiếm
        include 'app/views/colections.php';
    }
}
?>
