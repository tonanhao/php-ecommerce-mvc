<?php
require_once('app/config/PlayHouseDBTest.php');
require_once('app/models/RequestModel.php');

class RequestController
{
    private $supportRequestModel;
    private $db;

    public function __construct()
    {
        $this->db = (new Database())->getConnection();
        $this->supportRequestModel = new RequestModel($this->db);
    }

    // Hiển thị trang danh sách yêu cầu hỗ trợ
    public function index()
    {
        $page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
        $limit = 10;
        $search = isset($_GET['search']) ? $_GET['search'] : "";
        $statusFilter = isset($_GET['status']) ? $_GET['status'] : "";

        $supportRequests = $this->supportRequestModel->getAllSupportRequests($search, $statusFilter, $page, $limit);
        $totalRequests = $this->supportRequestModel->countAllSupportRequests($search, $statusFilter);
        $totalPages = ceil($totalRequests / $limit);
        $statuses = $this->supportRequestModel->getAllRequestStatuses();

        include 'app/admin/request/listRequest.php';
    }

    // Hiển thị trang chi tiết yêu cầu hỗ trợ
    public function view($requestId)
    {
        $requestId = (int) $requestId;
        $supportRequest = $this->supportRequestModel->getSupportRequestById($requestId);
        
        if (!$supportRequest) {
            $_SESSION['error_message'] = "Không tìm thấy yêu cầu hỗ trợ.";
            header("Location: /DA_ADMIN_TEST/Admin/Request");
            exit();
        }
        
        $responses = $this->supportRequestModel->getResponsesForRequest($requestId);
        $statuses = $this->supportRequestModel->getAllRequestStatuses();
        $supportStaff = $this->supportRequestModel->getSupportStaff();
        
        include 'app/admin/request/showRequest.php';
    }

    // Hiển thị form tạo mới yêu cầu hỗ trợ
    public function create()
    {
        $statuses = $this->supportRequestModel->getAllRequestStatuses();
        include 'app/admin/request/addRequest.php';
    }

    // Xử lý tạo mới yêu cầu hỗ trợ
    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $nguoiDungId = isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : 0;
            $hoTen = isset($_POST['hoTen']) ? $_POST['hoTen'] : "";
            $email = isset($_POST['email']) ? $_POST['email'] : "";
            $soDienThoai = isset($_POST['soDienThoai']) ? $_POST['soDienThoai'] : "";
            $tieuDe = isset($_POST['tieuDe']) ? $_POST['tieuDe'] : "";
            $noiDung = isset($_POST['noiDung']) ? $_POST['noiDung'] : "";
            $trangThaiId = isset($_POST['trangThaiId']) ? (int) $_POST['trangThaiId'] : 1;

            // Kiểm tra dữ liệu đầu vào
            if (empty($hoTen) || empty($email) || empty($tieuDe) || empty($noiDung)) {
                $_SESSION['error_message'] = "Vui lòng điền đầy đủ thông tin bắt buộc.";
                header("Location: /DA_ADMIN_TEST/Admin/Request/create");
                exit();
            }

            $result = $this->supportRequestModel->createSupportRequest(
                $nguoiDungId, $hoTen, $email, $soDienThoai, $tieuDe, $noiDung, $trangThaiId
            );

            if ($result) {
                $_SESSION['success_message'] = "Tạo mới yêu cầu hỗ trợ thành công.";
                header("Location: /DA_ADMIN_TEST/Admin/Request");
            } else {
                $_SESSION['error_message'] = "Không thể tạo yêu cầu hỗ trợ.";
                header("Location: /DA_ADMIN_TEST/Admin/Request/create");
            }
            exit();
        } else {
            header("Location: /DA_ADMIN_TEST/Admin/Request/create");
            exit();
        }
    }

    // Hiển thị form chỉnh sửa yêu cầu hỗ trợ
    public function edit($requestId)
    {
        $requestId = (int) $requestId;
        $supportRequest = $this->supportRequestModel->getSupportRequestById($requestId);
        
        if (!$supportRequest) {
            $_SESSION['error_message'] = "Không tìm thấy yêu cầu hỗ trợ.";
            header("Location: /DA_ADMIN_TEST/Admin/Request");
            exit();
        }
        
        $statuses = $this->supportRequestModel->getAllRequestStatuses();
        
        include 'app/admin/request/editRequest.php';
    }

    // Xử lý cập nhật yêu cầu hỗ trợ
    public function update($requestId)
    {
        $requestId = (int) $requestId;
        
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $tieuDe = isset($_POST['tieuDe']) ? $_POST['tieuDe'] : "";
            $noiDung = isset($_POST['noiDung']) ? $_POST['noiDung'] : "";
            $trangThaiId = isset($_POST['trangThaiId']) ? (int) $_POST['trangThaiId'] : 1;

            // Kiểm tra dữ liệu đầu vào
            if (empty($tieuDe) || empty($noiDung)) {
                $_SESSION['error_message'] = "Vui lòng điền đầy đủ thông tin bắt buộc.";
                header("Location: /DA_ADMIN_TEST/Admin/Request/edit/" . $requestId);
                exit();
            }

            $result = $this->supportRequestModel->updateSupportRequest(
                $requestId, $tieuDe, $noiDung, $trangThaiId
            );

            if ($result) {
                $_SESSION['success_message'] = "Cập nhật yêu cầu hỗ trợ thành công.";
                header("Location: /DA_ADMIN_TEST/Admin/Request/view/" . $requestId);
            } else {
                $_SESSION['error_message'] = "Không thể cập nhật yêu cầu hỗ trợ.";
                header("Location: /DA_ADMIN_TEST/Admin/Request/edit/" . $requestId);
            }
            exit();
        } else {
            header("Location: /DA_ADMIN_TEST/Admin/Request/edit/" . $requestId);
            exit();
        }
    }

    // Xử lý cập nhật trạng thái yêu cầu hỗ trợ
    public function updateStatus($requestId)
    {
        $requestId = (int) $requestId;
        
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $trangThaiId = isset($_POST['trangThaiId']) ? (int) $_POST['trangThaiId'] : 1;

            $result = $this->supportRequestModel->updateRequestStatus($requestId, $trangThaiId);

            if ($result) {
                $_SESSION['success_message'] = "Cập nhật trạng thái yêu cầu thành công.";
            } else {
                $_SESSION['error_message'] = "Không thể cập nhật trạng thái yêu cầu.";
            }
            header("Location: /DA_ADMIN_TEST/Admin/Request");
            exit();
        } else {
            header("Location: /DA_ADMIN_TEST/Admin/Request");
            exit();
        }
    }

    // Xử lý thêm phản hồi cho yêu cầu hỗ trợ
    public function addResponse($requestId)
    {
        $requestId = (int) $requestId;
        
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $nguoiDungId = isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : 0;
            $nhanVienId = isset($_POST['nhanVienId']) ? (int) $_POST['nhanVienId'] : 0;
            $noiDung = isset($_POST['noiDung']) ? $_POST['noiDung'] : "";

            // Kiểm tra dữ liệu đầu vào
            if (empty($noiDung) || $nhanVienId <= 0) {
                $_SESSION['error_message'] = "Vui lòng điền đầy đủ thông tin phản hồi.";
                header("Location: /DA_ADMIN_TEST/Admin/Request/view/" . $requestId);
                exit();
            }

            $result = $this->supportRequestModel->addResponse(
                $requestId, $nguoiDungId, $nhanVienId, $noiDung
            );

            if ($result) {
                $_SESSION['success_message'] = "Thêm phản hồi thành công.";
            } else {
                $_SESSION['error_message'] = "Không thể thêm phản hồi.";
            }
            header("Location: /DA_ADMIN_TEST/Admin/Request/view/" . $requestId);
            exit();
        } else {
            header("Location: /DA_ADMIN_TEST/Admin/Request/view/" . $requestId);
            exit();
        }
    }

    // Xử lý xóa yêu cầu hỗ trợ
    public function delete($requestId)
    {
        $requestId = (int) $requestId;
        
        $result = $this->supportRequestModel->deleteSupportRequest($requestId);

        if ($result) {
            $_SESSION['success_message'] = "Xóa yêu cầu hỗ trợ thành công.";
        } else {
            $_SESSION['error_message'] = "Không thể xóa yêu cầu hỗ trợ.";
        }
        header("Location: /DA_ADMIN_TEST/Admin/Request");
        exit();
    }

    // Hiển thị các yêu cầu hỗ trợ của người dùng hiện tại
    public function myRequests()
    {
        $userId = isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : 0;
        
        if ($userId <= 0) {
            $_SESSION['error_message'] = "Vui lòng đăng nhập để xem yêu cầu hỗ trợ của bạn.";
            header("Location: /DA_ADMIN_TEST/dang-nhap");
            exit();
        }
        
        $userRequests = $this->supportRequestModel->getUserSupportRequests($userId);
        
        include 'app/views/user/supportRequests/my-requests.php';
    }

    // Hiển thị thống kê yêu cầu hỗ trợ cho dashboard
    public function statistics()
    {
        $requestsByStatus = $this->supportRequestModel->countRequestsByStatus();
        
        // Có thể thêm các thống kê khác ở đây
        
        include 'app/admin/request/statistics.php';
    }
}
?>