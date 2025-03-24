<?php
// Require SessionHelper and other necessary files
require_once('app/config/PlayHouseDBTest.php');
require_once('app/models/ProductModel.php');
require_once('app/models/CategoryModel.php');

class ProductController
{
    private $productModel;
    private $categoryModel;
    private $db;
    private $uploadDir;

    public function __construct()
    {
        $this->db = (new Database())->getConnection();
        $this->productModel = new ProductModel($this->db);
        $this->categoryModel = new CategoryModel($this->db);
        $this->uploadDir = 'app/uploads/products/';

        // Tạo thư mục uploads nếu chưa tồn tại
        if (!file_exists($this->uploadDir)) {
            mkdir($this->uploadDir, 0777, true);
        }
    }

    public function index()
    {
        $products = $this->productModel->getProducts();
        $categories = $this->categoryModel->getCategories();
        include 'app/admin/product/listProducts.php';
    }

    public function showProduct($id)
    {
        $product = $this->productModel->getProductById($id);
        if ($product) {
            $categories = $this->categoryModel->getCategories();
            $badges = $this->productModel->getAllBadges();
            include 'app/admin/product/showProduct.php';
        } else {
            $this->setError("Không tìm thấy sản phẩm.");
            header('Location: /DA_ADMIN_TEST/Admin/Product');
            exit;
        }
    }

    public function addProduct()
    {
        $categories = $this->categoryModel->getCategories();
        $badges = $this->productModel->getAllBadges();
        include_once 'app/admin/product/addProduct.php';
    }

    public function saveProduct()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $tenSanPham   = $_POST['tenSanPham'] ?? '';
            $moTaSanPham  = $_POST['moTaSanPham'] ?? '';
            $gia          = $_POST['gia'] ?? 0;
            $danhMuc_id   = $_POST['danhMuc_id'] ?? null;
            $soLuongTon   = $_POST['soLuongTon'] ?? 0;
            $badges_id    = $_POST['badges_id'] ?? null; // Lấy trường badges nếu có

            $errors = [];

            // Xử lý upload ảnh chính
            try {
                $hinhAnh = $this->uploadImage($_FILES['hinhAnh']);
            } catch (Exception $ex) {
                $errors[] = $ex->getMessage();
                $hinhAnh = false;
            }

            // Xử lý upload nhiều ảnh phụ
            $hinhAnhChiTiet = [];
            if (!empty($_FILES['hinhAnhChiTiet']['name'][0])) {
                $hinhAnhChiTiet = $this->uploadMultipleImages('hinhAnhChiTiet');
            }

            if ($hinhAnh === false) {
                $errors[] = "Lỗi khi tải lên ảnh chính.";
                $categories = $this->categoryModel->getCategories();
                $badges = $this->productModel->getAllBadges();
                include 'app/admin/product/addProduct.php';
                return;
            }

            $result = $this->productModel->addProduct(
                $tenSanPham,
                $moTaSanPham,
                $gia,
                $danhMuc_id,
                $badges_id,
                $hinhAnh,
                $hinhAnhChiTiet,
                $soLuongTon
            );

            if (is_array($result)) {
                $errors = $result;
                $categories = $this->categoryModel->getCategories();
                $badges = $this->productModel->getAllBadges();
                include 'app/admin/product/addProduct.php';
            } else {
                $this->setSuccess("Thêm sản phẩm thành công!");
                header('Location: /DA_ADMIN_TEST/Admin/Product');
                exit;
            }
        }
    }

    public function editProduct($id)
    {
        $product = $this->productModel->getProductById($id);
        $categories = $this->categoryModel->getCategories();
        $badges = $this->productModel->getAllBadges();

        if ($product) {
            include 'app/admin/product/editProduct.php';
        } else {
            $this->setError("Không tìm thấy sản phẩm.");
            header('Location: /DA_ADMIN_TEST/Admin/Product');
            exit;
        }
    }

    public function updateProduct()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id           = $_POST['id'];
            $tenSanPham   = $_POST['tenSanPham'];
            $moTaSanPham  = $_POST['moTaSanPham'];
            $gia          = $_POST['gia'];
            $danhMuc_id   = $_POST['danhMuc_id'];
            $soLuongTon   = $_POST['soLuongTon'];
            $badges_id    = $_POST['badges_id'] ?? null; // Lấy badges nếu có

            // Lấy thông tin sản phẩm hiện tại
            $currentProduct = $this->productModel->getProductById($id);

            // Xử lý upload ảnh chính nếu có
            $hinhAnh = $currentProduct['hinhAnh'];
            if (!empty($_FILES['hinhAnh']['name'])) {
                try {
                    $newMainImage = $this->uploadImage($_FILES['hinhAnh']);
                    if ($newMainImage !== false) {
                        // Xóa ảnh cũ nếu tồn tại và không phải ảnh mặc định
                        $physicalPath = $_SERVER['DOCUMENT_ROOT'] . $hinhAnh;
                        if (!empty($hinhAnh) && file_exists($physicalPath) && strpos($hinhAnh, 'default') === false) {
                            unlink($physicalPath);
                        }
                        $hinhAnh = $newMainImage;
                    }
                } catch (Exception $ex) {
                    $this->setError($ex->getMessage());
                    header('Location: /DA_ADMIN_TEST/Admin/Product/editProduct/' . $id);
                    exit;
                }
            }

            // Xử lý upload ảnh phụ nếu có
            $hinhAnhChiTiet = json_decode($currentProduct['hinhAnhChiTiet'] ?? '[]', true);
            if (!is_array($hinhAnhChiTiet)) {
                $hinhAnhChiTiet = [];
            }

            // Xóa ảnh phụ cũ nếu có (dựa vào mảng deletedImages)
            if (!empty($_POST['deletedImages']) && is_array($_POST['deletedImages'])) {
                rsort($_POST['deletedImages']);  // sắp xếp giảm dần để xóa đúng index
                foreach ($_POST['deletedImages'] as $indexToRemove) {
                    $indexToRemove = (int)$indexToRemove;
                    if (isset($hinhAnhChiTiet[$indexToRemove])) {
                        $imagePathToRemove = $hinhAnhChiTiet[$indexToRemove];
                        $physicalPath = $_SERVER['DOCUMENT_ROOT'] . $imagePathToRemove;
                        if (file_exists($physicalPath) && strpos($imagePathToRemove, 'default') === false) {
                            unlink($physicalPath);
                        }
                        unset($hinhAnhChiTiet[$indexToRemove]);
                    }
                }
                $hinhAnhChiTiet = array_values($hinhAnhChiTiet);
            }

            if (!empty($_FILES['hinhAnhChiTiet']['name'][0])) {
                $newAdditionalImages = $this->uploadMultipleImages('hinhAnhChiTiet');
                if (!empty($newAdditionalImages)) {
                    $hinhAnhChiTiet = array_merge($hinhAnhChiTiet, $newAdditionalImages);
                }
            }

            $edit = $this->productModel->updateProduct(
                $id,
                $tenSanPham,
                $moTaSanPham,
                $gia,
                $danhMuc_id,
                $badges_id,
                $hinhAnh,
                $hinhAnhChiTiet,
                $soLuongTon
            );

            if ($edit) {
                $this->setSuccess("Cập nhật sản phẩm thành công!");
                header('Location: /DA_ADMIN_TEST/Admin/Product');
                exit;
            } else {
                $this->setError("Đã xảy ra lỗi khi lưu sản phẩm.");
                header('Location: /DA_ADMIN_TEST/Admin/Product/editProduct/' . $id);
                exit;
            }
        }
    }

    public function deleteProduct($id)
    {
        // Lấy thông tin sản phẩm để xóa ảnh
        $product = $this->productModel->getProductById($id);

        if ($this->productModel->deleteProduct($id)) {
            // Xóa ảnh liên quan nếu tồn tại
            if ($product) {
                // Xóa ảnh chính
                if (!empty($product['hinhAnh'])) {
                    $physicalPath = $_SERVER['DOCUMENT_ROOT'] . $product['hinhAnh'];
                    if (file_exists($physicalPath) && strpos($product['hinhAnh'], 'default') === false) {
                        unlink($physicalPath);
                    }
                }
                // Xóa ảnh phụ
                $additionalImages = json_decode($product['hinhAnhChiTiet'] ?? '[]', true);
                if (is_array($additionalImages)) {
                    foreach ($additionalImages as $imagePath) {
                        $physicalPath = $_SERVER['DOCUMENT_ROOT'] . $imagePath;
                        if (file_exists($physicalPath) && strpos($imagePath, 'default') === false) {
                            unlink($physicalPath);
                        }
                    }
                }
            }
            $this->setSuccess("Xóa sản phẩm thành công!");
            header('Location: /DA_ADMIN_TEST/Admin/Product');
            exit;
        } else {
            $this->setError("Đã xảy ra lỗi khi xóa sản phẩm.");
            header('Location: /DA_ADMIN_TEST/Admin/Product');
            exit;
        }
    }

    // Hàm upload một ảnh
    private function uploadImage($file)
    {
        $physicalDir = $_SERVER['DOCUMENT_ROOT'] . '/DA_ADMIN_test/app/uploads/products/';
        $webDir = '/DA_ADMIN_test/app/uploads/products/';

        if (!is_dir($physicalDir)) {
            mkdir($physicalDir, 0777, true);
        }

        $fileName = time() . '_' . basename($file["name"]);
        $physicalPath = $physicalDir . $fileName;
        $webPath = $webDir . $fileName;

        $check = getimagesize($file["tmp_name"]);
        if ($check === false) {
            throw new Exception("File không phải là hình ảnh.");
        }

        if ($file["size"] > 10 * 1024 * 1024) {
            throw new Exception("Hình ảnh có kích thước quá lớn.");
        }

        $imageFileType = strtolower(pathinfo($physicalPath, PATHINFO_EXTENSION));
        if (!in_array($imageFileType, ["jpg", "jpeg", "png", "gif"])) {
            throw new Exception("Chỉ cho phép các định dạng JPG, JPEG, PNG và GIF.");
        }

        if (!move_uploaded_file($file["tmp_name"], $physicalPath)) {
            throw new Exception("Có lỗi xảy ra khi tải lên hình ảnh.");
        }

        return $webPath;
    }

    // Hàm upload nhiều ảnh
    private function uploadMultipleImages($fieldName)
    {
        $uploadedFiles = [];
        $files = $_FILES[$fieldName];

        $physicalDir = $_SERVER['DOCUMENT_ROOT'] . '/DA_ADMIN_test/app/uploads/products/';
        $webDir = '/DA_ADMIN_test/app/uploads/products/';

        if (!is_dir($physicalDir)) {
            mkdir($physicalDir, 0777, true);
        }

        for ($i = 0; $i < count($files['name']); $i++) {
            if ($files['error'][$i] !== UPLOAD_ERR_OK || empty($files['name'][$i])) {
                continue;
            }

            $fileName = time() . '_' . mt_rand(1000, 9999) . '_' . basename($files['name'][$i]);
            $physicalPath = $physicalDir . $fileName;
            $webPath = $webDir . $fileName;

            $check = getimagesize($files['tmp_name'][$i]);
            if ($check === false) {
                continue;
            }

            if ($files['size'][$i] > 10 * 1024 * 1024) {
                continue;
            }

            $imageFileType = strtolower(pathinfo($physicalPath, PATHINFO_EXTENSION));
            if (!in_array($imageFileType, ['jpg', 'jpeg', 'png', 'gif'])) {
                continue;
            }

            if (move_uploaded_file($files['tmp_name'][$i], $physicalPath)) {
                $uploadedFiles[] = $webPath;
            }
        }

        return $uploadedFiles;
    }

    // Hàm đặt thông báo lỗi
    private function setError($message)
    {
        $_SESSION['error_message'] = $message;
    }

    // Hàm đặt thông báo thành công
    private function setSuccess($message)
    {
        $_SESSION['success_message'] = $message;
    }
}
?>
