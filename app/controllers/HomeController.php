<?php
// File: app/controllers/HomeController.php

require_once('app/config/PlayHouseDBTest.php');
require_once 'app/models/CategoryModel.php';
require_once 'app/models/ProductModel.php';
require_once('app/models/WishListModel.php');

class HomeController
{
    private $db;
    private $categoryModel;
    private $productModel;
    private $wishListModel;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->getConnection();

        $this->categoryModel = new CategoryModel($this->db);
        $this->productModel = new ProductModel($this->db);
        $this->wishListModel = new WishListModel($this->db);
    }

    public function index()
    {

        // Lấy tham số danh mục từ URL, mặc định là 'all'
        $categorySlug = isset($_GET['category']) ? $_GET['category'] : 'all';

        // Mapping slug sang ID danh mục
        $categoryMapping = [
            'labubu'        => 1,      // Thay số 1 bằng ID thực tế của danh mục Labubu
            'babythree'     => 2,      // Thay số 2 bằng ID thực tế của danh mục BabyThree
            'lego'          => 3,      // Thay số 3 bằng ID thực tế của danh mục Lego
            'mo-hinh-anime' => 4       // Thay số 4 bằng ID thực tế của danh mục Mô Hình Anime
        ];

        // Xác định ID danh mục dựa trên slug
        $categoryId = $categorySlug === 'all' ? 'all' : ($categoryMapping[$categorySlug] ?? 'all');

        // Lấy danh sách sản phẩm theo danh mục
        if ($categoryId === 'all') {
            $products = $this->productModel->getProducts();
        } else {
            $products = $this->productModel->getProductsByCategory($categoryId);
        }

        // Lấy danh sách danh mục (để hiển thị ở view)
        $categories = $this->categoryModel->getCategories();

        // Lấy wishlist của user hiện tại
        $userId = isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : 1;
        $wishlistItems = $this->wishListModel->getWishlistItems($userId);
        // Tạo mảng chứa ID sản phẩm có trong wishlist
        $wishlistProductIds = array_column($wishlistItems, 'sanPham_id');

        // Gán thuộc tính wishlist cho từng sản phẩm
        foreach ($products as &$product) {
            $product['wishlist'] = in_array($product['id'], $wishlistProductIds);
        }
        unset($product);

        require_once 'app/views/home.php';
    }
}
?>
