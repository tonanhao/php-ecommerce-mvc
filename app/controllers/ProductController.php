<?php
// Require SessionHelper and other necessary files
require_once('app/config/PlayHouseDBTest.php');
require_once('app/models/ProductModel.php');
require_once('app/models/CategoryModel.php');

class ProductController
{
    private $productModel;
    private $categoryModel;

    public function __construct()
    {
        // Khởi tạo kết nối DB và model
        $database = new Database();
        $db = $database->getConnection();
        $this->productModel = new ProductModel($db);
        $this->categoryModel = new CategoryModel($db);
    }

    // Action hiển thị tất cả sản phẩm
    public function index()
    {
        // Lấy tham số danh mục từ URL, mặc định là 'all'
        $categorySlug = isset($_GET['category']) ? $_GET['category'] : 'all';

        // Mapping slug sang ID danh mục
        $categoryMapping = [
            'labubu' => 1,     // Thay số 1 bằng ID thực tế của danh mục Labubu
            'babythree' => 2,  // Thay số 2 bằng ID thực tế của danh mục BabyThree
            'lego' => 3,       // Thay số 3 bằng ID thực tế của danh mục Lego
            'mo-hinh-anime' => 4 // Thay số 4 bằng ID thực tế của danh mục Mô Hình Anime
        ];

        // Xác định ID danh mục dựa trên slug
        $categoryId = $categorySlug === 'all' ? 'all' : ($categoryMapping[$categorySlug] ?? 'all');

        // Lấy danh sách sản phẩm theo danh mục
        $products = $this->productModel->getProductsByCategory($categoryId);
        
        // Lấy danh sách badge
        $badges = $this->productModel->getAllBadges();

        // Render view, truyền biến $products
        include 'app/views/colections.php';
    }

    // Phương thức lọc sản phẩm theo danh mục (có thể bỏ qua nếu index() đã xử lý)
    public function filterByCategory() {
        // Lấy tham số lọc từ URL, mặc định là 'all'    
        $categorySlug = isset($_GET['category']) ? $_GET['category'] : 'all';

        // Mapping slug sang ID danh mục
        $categoryMapping = [
            'labubu' => 1,     // Thay số 1 bằng ID thực tế của danh mục Labubu
            'babythree' => 2,  // Thay số 2 bằng ID thực tế của danh mục BabyThree
            'lego' => 3,       // Thay số 3 bằng ID thực tế của danh mục Lego
            'mo-hinh-anime' => 4 // Thay số 4 bằng ID thực tế của danh mục Mô Hình Anime
        ];

        // Xác định ID danh mục dựa trên slug
        $categoryId = $categorySlug === 'all' ? 'all' : ($categoryMapping[$categorySlug] ?? 'all');

        // Lấy danh sách sản phẩm theo danh mục
        $products = $this->productModel->getProductsByCategory($categoryId);

        // Render view và truyền dữ liệu
        include 'app/views/colections.php';
    }
}
?>