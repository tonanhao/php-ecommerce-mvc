<?php
// Require SessionHelper and other necessary files 
require_once('app/config/PlayHouseDBTest.php');
require_once('app/models/CategoryModel.php');

class CategoryController
{
    private $categoryModel;
    private $db;

    public function __construct()
    {
        $this->db = (new Database())->getConnection();
        $this->categoryModel = new CategoryModel($this->db);
    }

    // Hiển thị danh sách danh mục
    public function index()
    {
        $categories = $this->categoryModel->getCategories();
        include 'app/admin/category/listCategory.php';
    }

    // Hiển thị form thêm danh mục
    public function addCategory()
    {
        include 'app/admin/category/addCategory.php';
    }

    // Xử lý thêm danh mục vào database
    public function saveCategory()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $tenDanhMuc = $_POST['tenDanhMuc'] ?? '';
            $moTa = $_POST['moTa'] ?? '';

            $errors = [];

            // Kiểm tra dữ liệu đầu vào
            if (empty($tenDanhMuc)) {
                $errors[] = "Tên danh mục không được để trống.";
            }

            if (empty($errors)) {
                $result = $this->categoryModel->addCategory($tenDanhMuc, $moTa);

                if ($result) {
                    header('Location: /DA_ADMIN_TEST/Admin/Category');
                } else {
                    $errors[] = "Lỗi khi thêm danh mục.";
                }
            }

            // Nếu có lỗi, load lại trang add với danh sách lỗi
            include 'app/admin/category/addCategory.php';
        }
    }

    public function editCategory($id)
    {
        $category = $this->categoryModel->getCategoryById($id);

        if ($category) {
            include 'app/admin/category/editCategory.php';
        } else {
            echo "<script>alert('Không tìm thấy danh mục!'); window.location.href='/DA_ADMIN_TEST/Category/listCategory';</script>";
        }
    }
    // Xử lý cập nhật danh mục
    public function updateCategory()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'] ?? '';
            $tenDanhMuc = $_POST['tenDanhMuc'] ?? '';
            $moTa = $_POST['moTa'] ?? '';

            $errors = [];

            // Kiểm tra dữ liệu đầu vào
            if (empty($id) || empty($tenDanhMuc)) {
                $errors[] = "Tên danh mục không được để trống.";
            }

            if (empty($errors)) {
                $update = $this->categoryModel->updateCategory($id, $tenDanhMuc, $moTa);

                if ($update) {
                    header('Location: /DA_ADMIN_TEST/Admin/Category');
                } else {
                    $errors[] = "Lỗi khi cập nhật danh mục.";
                }
            }

            $category = $this->categoryModel->getCategoryById($id);
            include 'app/admin/category/editCategory.php';
        }
    }
    public function deleteCategory($id)
    {
        if ($this->categoryModel->deleteCategory($id)) {
            header('Location: /DA_ADMIN_TEST/Admin/Category');
        } else {
            echo "<script>alert('Không thể xóa danh mục. Có thể danh mục này đang được sử dụng!'); window.location.href='/DA_ADMIN_TEST/Category/listCategory';</script>";
        }
    }
}
