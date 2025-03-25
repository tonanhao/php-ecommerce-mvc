<?php
/* Sửa lỗi trong file ProductController.php */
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
    }

    // Action hiển thị tất cả sản phẩm
    public function index()
    {
        // Lấy danh sách sản phẩm
        $products = $this->productModel->getProducts();
        $badges = $this->productModel->getAllBadges();
        
        // Render view, truyền biến $products
        include 'app/views/colections.php';
    }
    // Phương thức lọc sản phẩm theo danh mục
    public function filterByCategory() {
        // Lấy tham số lọc từ URL, mặc định là 'all'    
        $category = isset($_GET['category']) ? $_GET['category'] : 'all';

        // Lấy danh sách sản phẩm theo danh mục
        $products = $this->productModel->getProductsByCategory($category);

        // (Tùy chọn) Lấy danh sách tất cả danh mục nếu cần hiển thị ở sidebar
        $categories = $this->categoryModel->getCategories();

        // Gọi view và truyền dữ liệu cần thiết
        // Ví dụ, file view ở "app/views/products/index.php" chứa mã HTML và JS của bạn
        include 'app/views/colections.php';
    }
    

}