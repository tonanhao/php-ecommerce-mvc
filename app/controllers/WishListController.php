<?php
require_once('app/config/PlayHouseDBTest.php');
require_once('app/models/WishListModel.php');

class WishListController {
    private $wishListModel;
    private $db;

    public function __construct() {
        $this->db = (new Database())->getConnection();
        $this->wishListModel = new WishListModel($this->db);
    }

    // Hiển thị trang danh sách yêu thích
    public function index()
    {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }

        $userId = isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : 1;
        $wishlistItems = $this->wishListModel->getWishlistItems($userId);

        // Thay vì dùng foreach (&$product), ta lặp dạng key => item
        foreach ($wishlistItems as $key => $item) {
            $wishlistItems[$key]['in_wishlist'] = true;
        }

        // Pass the wishlist items to the view
        include 'app/views/wishlist.php';
    }

    // Xử lý thêm sản phẩm vào danh sách yêu thích
    public function add() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (session_status() == PHP_SESSION_NONE) {
                session_start();
            }

            $userId = isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : 1;
            $productId = isset($_POST['sanPham_id']) ? (int) $_POST['sanPham_id'] : 0;

            if ($productId <= 0) {
                $_SESSION['wishlist_status'] = 'error';
                $_SESSION['wishlist_message'] = 'Sản phẩm không hợp lệ.';
                header("Location: " . $_SERVER['HTTP_REFERER']);
                exit();
            }

            $result = $this->wishListModel->addToWishlist($userId, $productId);

            if ($result) {
                $_SESSION['wishlist_status'] = 'success';
                $_SESSION['wishlist_message'] = 'Sản phẩm đã được thêm vào danh sách yêu thích.';
            } else {
                $_SESSION['wishlist_status'] = 'error';
                $_SESSION['wishlist_message'] = 'Không thể thêm sản phẩm vào danh sách yêu thích.';
            }

            header("Location: " . $_SERVER['HTTP_REFERER']);
            exit();
        } else {
            $_SESSION['wishlist_status'] = 'error';
            $_SESSION['wishlist_message'] = 'Phương thức không hợp lệ.';
            header("Location: " . $_SERVER['HTTP_REFERER']);
            exit();
        }
    }

    // Xử lý xoá sản phẩm khỏi danh sách yêu thích
    public function remove() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (session_status() == PHP_SESSION_NONE) {
                session_start();
            }

            $userId = isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : 1;
            $productId = isset($_POST['sanPham_id']) ? (int) $_POST['sanPham_id'] : 0;

            if ($productId <= 0) {
                $_SESSION['wishlist_status'] = 'error';
                $_SESSION['wishlist_message'] = 'Sản phẩm không hợp lệ.';
                header("Location: " . $_SERVER['HTTP_REFERER']);
                exit();
            }

            $result = $this->wishListModel->removeFromWishlist($userId, $productId);

            if ($result) {
                $_SESSION['wishlist_status'] = 'success';
                $_SESSION['wishlist_message'] = 'Sản phẩm đã được xoá khỏi danh sách yêu thích.';
            } else {
                $_SESSION['wishlist_status'] = 'error';
                $_SESSION['wishlist_message'] = 'Không thể xoá sản phẩm khỏi danh sách yêu thích.';
            }

            header("Location: " . $_SERVER['HTTP_REFERER']);
            exit();
        } else {
            $_SESSION['wishlist_status'] = 'error';
            $_SESSION['wishlist_message'] = 'Phương thức không hợp lệ.';
            header("Location: " . $_SERVER['HTTP_REFERER']);
            exit();
        }
    }
}
