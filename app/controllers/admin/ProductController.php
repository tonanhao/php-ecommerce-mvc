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
            include 'app/admin/product/showProduct.php';
        } else {
            $this->setError("Không tìm thấy sản phẩm.");
            header('Location: /DA_ADMIN_TEST/Admin/Product');
        }
    }

    public function addProduct()
    {
        $categories = $this->categoryModel->getCategories();
        include_once 'app/admin/product/addProduct.php';
    }

    public function saveProduct()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $tenSanPham = $_POST['tenSanPham'] ?? '';
            $moTaSanPham = $_POST['moTaSanPham'] ?? '';
            $gia = $_POST['gia'] ?? 0;
            $danhMuc_id = $_POST['danhMuc_id'] ?? null;
            $soLuongTon = $_POST['soLuongTon'] ?? 0;

            // Xử lý upload ảnh chính
            $hinhAnh = $this->uploadImage($_FILES['hinhAnh']);


            // Xử lý upload nhiều ảnh phụ
            $hinhAnhChiTiet = [];
            if (!empty($_FILES['hinhAnhChiTiet']['name'][0])) {
                $hinhAnhChiTiet = $this->uploadMultipleImages('hinhAnhChiTiet');
            }

            if ($hinhAnh === false) {
                $errors[] = "Lỗi khi tải lên ảnh chính.";
                $categories = $this->categoryModel->getCategories();
                include 'app/admin/product/addProduct.php';
                return;
            }

            $result = $this->productModel->addProduct(
                $tenSanPham,
                $moTaSanPham,
                $gia,
                $danhMuc_id,
                $hinhAnh,
                $hinhAnhChiTiet,
                $soLuongTon
            );

            if (is_array($result)) {
                $errors = $result;
                $categories = $this->categoryModel->getCategories();
                include 'app/admin/product/addProduct.php';
            } else {
                $this->setSuccess("Thêm sản phẩm thành công!");
                header('Location: /DA_ADMIN_TEST/Admin/Product');
            }
        }
    }

    public function editProduct($id)
    {
        $product = $this->productModel->getProductById($id);
        $categories = $this->categoryModel->getCategories();

        if ($product) {
            include 'app/admin/product/editProduct.php';
        } else {
            $this->setError("Không tìm thấy sản phẩm.");
            header('Location: /DA_ADMIN_TEST/Admin/Product');
        }
    }

    public function updateProduct()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'];
            $tenSanPham = $_POST['tenSanPham'];
            $moTaSanPham = $_POST['moTaSanPham'];
            $gia = $_POST['gia'];
            $danhMuc_id = $_POST['danhMuc_id'];
            $soLuongTon = $_POST['soLuongTon'];

            // Lấy thông tin sản phẩm hiện tại
            $currentProduct = $this->productModel->getProductById($id);

            // Xử lý upload ảnh chính nếu có
            $hinhAnh = $currentProduct['hinhAnh'];
            if (!empty($_FILES['hinhAnh']['name'])) {
                $newMainImage = $this->uploadImage($_FILES['hinhAnh']);
                if ($newMainImage !== false) {
                    // Xóa ảnh cũ nếu tồn tại và không phải ảnh mặc định
                    if (!empty($hinhAnh) && file_exists($hinhAnh) && strpos($hinhAnh, 'default') === false) {
                        unlink($hinhAnh);
                    }
                    $hinhAnh = $newMainImage;
                }
            }

            // Xử lý upload ảnh phụ nếu có
            $hinhAnhChiTiet = json_decode($currentProduct['hinhAnhChiTiet'] ?? '[]', true);
            if (!is_array($hinhAnhChiTiet)) {
                $hinhAnhChiTiet = []; // Đảm bảo $hinhAnhChiTiet luôn là mảng
            }

            // 2a) Xóa ảnh phụ cũ (nếu có deletedImages)
            if (!empty($_POST['deletedImages']) && is_array($_POST['deletedImages'])) {
                rsort($_POST['deletedImages']);  // sắp xếp giảm dần
                foreach ($_POST['deletedImages'] as $indexToRemove) {
                    $indexToRemove = (int) $indexToRemove;
                    if (isset($hinhAnhChiTiet[$indexToRemove])) {
                        $imagePathToRemove = $hinhAnhChiTiet[$indexToRemove];

                        // Xoá file trên server
                        $physicalPath = $_SERVER['DOCUMENT_ROOT']  . $imagePathToRemove;
                        if (file_exists($physicalPath) && strpos($imagePathToRemove, 'default') === false) {
                            unlink($physicalPath);
                        }

                        // Xoá đường dẫn khỏi mảng
                        unset($hinhAnhChiTiet[$indexToRemove]);
                    }
                }
                // dồn mảng về liên tiếp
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
                $hinhAnh,
                $hinhAnhChiTiet,
                $soLuongTon
            );

            if ($edit) {
                $this->setSuccess("Cập nhật sản phẩm thành công!");
                header('Location: /DA_ADMIN_TEST/Admin/Product');
            } else {
                $this->setError("Đã xảy ra lỗi khi lưu sản phẩm.");
                header('Location: /DA_ADMIN_TEST/Admin/Product/editProduct/' . $id);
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
                if (!empty($product['hinhAnh']) && file_exists($product['hinhAnh']) && strpos($product['hinhAnh'], 'default') === false) {
                    unlink($product['hinhAnh']);
                }

                // Xóa các ảnh phụ
                $additionalImages = json_decode($product['hinhAnhChiTiet'] ?? '[]', true);
                foreach ($additionalImages as $imagePath) {
                    if (file_exists($imagePath) && strpos($imagePath, 'default') === false) {
                        unlink($imagePath);
                    }
                }
            }

            $this->setSuccess("Xóa sản phẩm thành công!");
            header('Location: /DA_ADMIN_TEST/Admin/Product');
        } else {
            $this->setError("Đã xảy ra lỗi khi xóa sản phẩm.");
            header('Location: /DA_ADMIN_TEST/Admin/Product');
        }
    }

    // // Hàm upload một ảnh
    // private function uploadImage($file)
    // {
    //     // Thư mục lưu file vật lý
    //     $physicalDir = 'C:/laragon/www/DA_Admin_test/app/uploads/products/';///

    //     // Thư mục (URL) để hiển thị trên trình duyệt
    //     $webDir = '/DA_Admin_test/app/uploads/products/';

    //     // Tạo thư mục nếu chưa có
    //     if (!is_dir($physicalDir)) {
    //         mkdir($physicalDir, 0777, true);
    //     }

    //     // Tạo tên file
    //     $fileName = time() . '_' . basename($file["name"]);
    //     $physicalPath = $physicalDir . $fileName;  // đường dẫn vật lý: C:/laragon/www/DA_ADMIN_test/uploads/products/abc.jpg
    //     $webPath = $webDir . $fileName;       // đường dẫn web: /DA_ADMIN_TEST/uploads/products/abc.jpg

    //     // Kiểm tra file ảnh
    //     $check = getimagesize($file["tmp_name"]);
    //     if ($check === false) {
    //         throw new Exception("File không phải là hình ảnh.");
    //     }

    //     // Kiểm tra kích thước file
    //     if ($file["size"] > 10 * 1024 * 1024) {
    //         throw new Exception("Hình ảnh có kích thước quá lớn.");
    //     }

    //     // Chỉ cho phép 1 số định dạng
    //     $imageFileType = strtolower(pathinfo($physicalPath, PATHINFO_EXTENSION));
    //     if (!in_array($imageFileType, ["jpg", "jpeg", "png", "gif"])) {
    //         throw new Exception("Chỉ cho phép các định dạng JPG, JPEG, PNG và GIF.");
    //     }

    //     // Lưu file
    //     if (!move_uploaded_file($file["tmp_name"], $physicalPath)) {
    //         throw new Exception("Có lỗi xảy ra khi tải lên hình ảnh.");
    //     }

    //     // Trả về đường dẫn web (để lưu DB / hiển thị)
    //     return $webPath;
    // }


    // // Hàm upload nhiều ảnh
    // private function uploadMultipleImages($fieldName)
    // {
    //     $uploadedFiles = [];
    //     $files = $_FILES[$fieldName];

    //     // Thư mục vật lý
    //     $physicalDir = 'C:/laragon/www/DA_Admin_test/app/uploads/products/';///
    //     // Thư mục web
    //     $webDir = '/DA_Admin_test/app/uploads/products/';

    //     if (!is_dir($physicalDir)) {
    //         mkdir($physicalDir, 0777, true);
    //     }

    //     for ($i = 0; $i < count($files['name']); $i++) {
    //         if ($files['error'][$i] !== UPLOAD_ERR_OK || empty($files['name'][$i])) {
    //             continue;
    //         }

    //         // Tạo tên file
    //         $fileName = time() . '_' . mt_rand(1000, 9999) . '_' . basename($files['name'][$i]);
    //         $physicalPath = $physicalDir . $fileName;
    //         $webPath = $webDir . $fileName;

    //         $check = getimagesize($files['tmp_name'][$i]);
    //         if ($check === false) {
    //             continue;
    //         }

    //         if ($files['size'][$i] > 10 * 1024 * 1024) {
    //             continue;
    //         }

    //         $imageFileType = strtolower(pathinfo($physicalPath, PATHINFO_EXTENSION));
    //         if (!in_array($imageFileType, ['jpg', 'jpeg', 'png', 'gif'])) {
    //             continue;
    //         }

    //         if (move_uploaded_file($files['tmp_name'][$i], $physicalPath)) {
    //             // Thêm đường dẫn web
    //             $uploadedFiles[] = $webPath;
    //         }
    //     }

    //     return $uploadedFiles;
    // }

// Hàm upload một ảnh
// Hàm upload 1 ảnh
// Hàm upload một ảnh
private function uploadImage($file)
{
    // Đường dẫn vật lý dựa trên document root
    $physicalDir = $_SERVER['DOCUMENT_ROOT'] . '/DA_ADMIN_test/app/uploads/products/';
    // Đường dẫn (URL) để hiển thị trên trình duyệt
    $webDir = '/DA_ADMIN_test/app/uploads/products/';

    // Tạo thư mục nếu chưa có
    if (!is_dir($physicalDir)) {
        mkdir($physicalDir, 0777, true);
    }

    // Tạo tên file với timestamp để tránh trùng lặp
    $fileName = time() . '_' . basename($file["name"]);
    $physicalPath = $physicalDir . $fileName;
    $webPath = $webDir . $fileName;

    // Kiểm tra file ảnh
    $check = getimagesize($file["tmp_name"]);
    if ($check === false) {
        throw new Exception("File không phải là hình ảnh.");
    }

    // Kiểm tra kích thước file (giới hạn 10 MB)
    if ($file["size"] > 10 * 1024 * 1024) {
        throw new Exception("Hình ảnh có kích thước quá lớn.");
    }

    // Chỉ cho phép các định dạng JPG, JPEG, PNG và GIF
    $imageFileType = strtolower(pathinfo($physicalPath, PATHINFO_EXTENSION));
    if (!in_array($imageFileType, ["jpg", "jpeg", "png", "gif"])) {
        throw new Exception("Chỉ cho phép các định dạng JPG, JPEG, PNG và GIF.");
    }

    // Lưu file vào thư mục đích
    if (!move_uploaded_file($file["tmp_name"], $physicalPath)) {
        throw new Exception("Có lỗi xảy ra khi tải lên hình ảnh.");
    }

    // Trả về đường dẫn web để lưu vào CSDL / hiển thị
    return $webPath;
}

// Hàm upload nhiều ảnh
private function uploadMultipleImages($fieldName)
{
    $uploadedFiles = [];
    $files = $_FILES[$fieldName];

    // Đường dẫn vật lý dựa trên document root
    $physicalDir = $_SERVER['DOCUMENT_ROOT'] . '/DA_ADMIN_test/app/uploads/products/';
    // Đường dẫn (URL) để hiển thị trên trình duyệt
    $webDir = '/DA_ADMIN_test/app/uploads/products/';

    if (!is_dir($physicalDir)) {
        mkdir($physicalDir, 0777, true);
    }

    for ($i = 0; $i < count($files['name']); $i++) {
        if ($files['error'][$i] !== UPLOAD_ERR_OK || empty($files['name'][$i])) {
            continue;
        }

        // Tạo tên file với timestamp và số ngẫu nhiên để tránh trùng lặp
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
            // Thêm đường dẫn web vào mảng kết quả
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