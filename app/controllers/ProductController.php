<?php
/* Sửa lỗi trong file ProductController.php */
// Require SessionHelper and other necessary files
require_once('app/config/PlayHouseDBTest.php');
require_once('app/models/ProductModel.php');
require_once('app/models/CategoryModel.php');


class ProductController
{    private $productModel;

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
        // Render view, truyền biến $products
        include 'app/views/colections.php';
    }
}