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

            // Xử lý upload ảnh danh mục
            $anhDanhMuc = null;
            if (isset($_FILES['anhDanhMuc']) && $_FILES['anhDanhMuc']['error'] == 0) {
                // Đường dẫn tuyệt đối để lưu file (đảm bảo thư mục đã tồn tại và có quyền ghi)
                $targetDir = $_SERVER['DOCUMENT_ROOT'] . '/DA_ADMIN_TEST/app/uploads/categories/';
                // Đường dẫn hiển thị ảnh là đường dẫn tương đối từ web root
                $relativeDir = '/DA_ADMIN_TEST/app/uploads/categories/';
                $fileName = basename($_FILES["anhDanhMuc"]["name"]);
                $targetFilePath = $targetDir . $fileName;
                $fileType = pathinfo($targetFilePath, PATHINFO_EXTENSION);

                // Kiểm tra loại file cho phép
                $allowTypes = array('jpg', 'png', 'jpeg', 'gif');
                if (in_array(strtolower($fileType), $allowTypes)) {
                    // Upload file
                    if (move_uploaded_file($_FILES["anhDanhMuc"]["tmp_name"], $targetFilePath)) {
                        // Lưu đường dẫn tương đối để hiển thị ảnh
                        $anhDanhMuc = $relativeDir . $fileName;
                    } else {
                        $errors[] = "Không thể upload ảnh.";
                    }
                } else {
                    $errors[] = "Chỉ cho phép upload các định dạng JPG, PNG, JPEG, GIF.";
                }
            } else {
                $errors[] = "Ảnh danh mục không được để trống.";
            }

            if (empty($errors)) {
                $result = $this->categoryModel->addCategory($tenDanhMuc, $moTa, $anhDanhMuc);

                if ($result) {
                    header('Location: /DA_ADMIN_TEST/Admin/Category');
                    exit;
                } else {
                    $errors[] = "Lỗi khi thêm danh mục.";
                }
            }

            // Nếu có lỗi, load lại trang add với danh sách lỗi
            include 'app/admin/category/addCategory.php';
        }
    }

    // Hiển thị form chỉnh sửa danh mục
    public function editCategory($id)
    {
        $category = $this->categoryModel->getCategoryById($id);

        if ($category) {
            include 'app/admin/category/editCategory.php';
        } else {
            echo "<script>alert('Không tìm thấy danh mục!'); window.location.href='/DA_ADMIN_TEST/Admin/Category';</script>";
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

            // Lấy thông tin danh mục cũ để dùng nếu không cập nhật ảnh
            $categoryOld = $this->categoryModel->getCategoryById($id);
            $anhDanhMuc = $categoryOld->anhDanhMuc; // giá trị mặc định là ảnh cũ

            // Xử lý upload ảnh nếu có file mới
            if (isset($_FILES['anhDanhMuc']) && $_FILES['anhDanhMuc']['error'] == 0) {
                $targetDir = $_SERVER['DOCUMENT_ROOT'] . '/DA_ADMIN_TEST/app/uploads/categories/';
                $relativeDir = '/DA_ADMIN_TEST/app/uploads/categories/';
                $fileName = basename($_FILES["anhDanhMuc"]["name"]);
                $targetFilePath = $targetDir . $fileName;
                $fileType = pathinfo($targetFilePath, PATHINFO_EXTENSION);

                $allowTypes = array('jpg', 'png', 'jpeg', 'gif');
                if (in_array(strtolower($fileType), $allowTypes)) {
                    if (move_uploaded_file($_FILES["anhDanhMuc"]["tmp_name"], $targetFilePath)) {
                        $anhDanhMuc = $relativeDir . $fileName;
                    } else {
                        $errors[] = "Không thể upload ảnh.";
                    }
                } else {
                    $errors[] = "Chỉ cho phép upload các định dạng JPG, PNG, JPEG, GIF.";
                }
            }

            if (empty($errors)) {
                $update = $this->categoryModel->updateCategory($id, $tenDanhMuc, $moTa, $anhDanhMuc);

                if ($update) {
                    header('Location: /DA_ADMIN_TEST/Admin/Category');
                    exit;
                } else {
                    $errors[] = "Lỗi khi cập nhật danh mục.";
                }
            }

            // Nếu có lỗi, load lại form edit với thông tin cũ và danh sách lỗi
            $category = $this->categoryModel->getCategoryById($id);
            include 'app/admin/category/editCategory.php';
        }
    }

    // Xóa danh mục
    public function deleteCategory($id)
    {
        if ($this->categoryModel->deleteCategory($id)) {
            header('Location: /DA_ADMIN_TEST/Admin/Category');
            exit;
        } else {
            echo "<script>alert('Không thể xóa danh mục. Có thể danh mục này đang được sử dụng!'); window.location.href='/DA_ADMIN_TEST/Admin/Category';</script>";
        }
    }
}
?>
