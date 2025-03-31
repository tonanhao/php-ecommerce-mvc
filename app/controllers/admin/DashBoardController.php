<?php
// Nạp các file cần thiết
require_once('app/config/PlayHouseDBTest.php');
require_once('app/models/DashBoardModel.php');
require_once('vendor/autoload.php');
class DashBoardController {
    private $dashboardModel;
    private $db;

    public function __construct() {
        // Khởi tạo kết nối CSDL từ lớp Database đã cấu hình
        $this->db = (new Database())->getConnection();
        $this->dashboardModel = new DashBoardModel($this->db);
    }

    // Hiển thị trang dashboard chính
    public function index() {
        // Lấy dữ liệu tổng quan
        $overviewStats = $this->dashboardModel->getOverviewStatistics();
        
        
        // Lấy dữ liệu thống kê gần đây
        $currentDate = date('Y-m-d');
        $lastMonth = date('Y-m-d', strtotime('-30 days'));
        
        $revenueStats = $this->dashboardModel->getRevenueStatistics($lastMonth, $currentDate);
        $topProducts = $this->dashboardModel->getTopSellingProducts($lastMonth, $currentDate, 5);
        $orderStats = $this->dashboardModel->getOrderStatisticsByStatus($lastMonth, $currentDate);
        $lowStockItems = $this->dashboardModel->getInventoryStatistics(5);
        
        // Truyền dữ liệu đến view
        $data = [
            'overviewStats' => $overviewStats,
            'revenueStats' => $revenueStats,
            'topProducts' => $topProducts,
            'orderStats' => $orderStats,
            'lowStockItems' => $lowStockItems
        ];
        
        include 'app/admin/dashboard/viewDashBoard.php';
    }
    // Action xuất báo cáo PDF
    public function exportPdf() {
        // Lấy dữ liệu báo cáo (bạn có thể điều chỉnh theo nhu cầu)
        $overviewStats = $this->dashboardModel->getOverviewStatistics();
        // Ví dụ: lấy thêm thống kê doanh thu trong 30 ngày gần nhất
        $currentDate = date('Y-m-d');
        $lastMonth = date('Y-m-d', strtotime('-30 days'));
        $revenueStats = $this->dashboardModel->getRevenueStatistics($lastMonth, $currentDate);

        // Tạo nội dung HTML cho báo cáo
        $html = '
            <h1>Báo cáo Tổng quan</h1>
            <table border="1" cellpadding="10" cellspacing="0" width="100%">
                <tr>
                    <th>Tổng Người Dùng</th>
                    <th>Tổng Sản Phẩm</th>
                    <th>Tổng Đơn Hàng</th>
                    <th>Tổng Doanh Thu</th>
                </tr>
                <tr>
                    <td>' . $overviewStats['tongNguoiDung'] . '</td>
                    <td>' . $overviewStats['tongSanPham'] . '</td>
                    <td>' . $overviewStats['tongDonHang'] . '</td>
                    <td>' . number_format($overviewStats['tongDoanhThu'] ?? 0, 0, ',', '.') . ' VND</td>
                </tr>
            </table>
            <br>
            <h2>Doanh thu 30 ngày gần nhất</h2>
            <table border="1" cellpadding="10" cellspacing="0" width="100%">
                <tr>
                    <th>Ngày</th>
                    <th>Doanh Thu</th>
                </tr>';
        foreach ($revenueStats as $item) {
            $html .= '<tr>
                        <td>' . $item['ngay'] . '</td>
                        <td>' . number_format($item['doanhThuNgay'], 0, ',', '.') . ' VND</td>
                      </tr>';
        }
        $html .= '</table>';

        // Khởi tạo mPDF và tạo file PDF từ HTML
        $mpdf = new \Mpdf\Mpdf();
        $mpdf->WriteHTML($html);
        
        // Xuất file PDF và thiết lập header để tải xuống
        $pdfFileName = 'baocao_' . date('Ymd_His') . '.pdf';
        $mpdf->Output($pdfFileName, \Mpdf\Output\Destination::INLINE);
        exit;
    }    
    // Quản lý báo cáo
    public function reports() {
        // Lấy danh sách báo cáo
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $offset = ($page - 1) * $limit;
        
        $reports = $this->dashboardModel->getReports($limit, $offset);
        
        // Truyền dữ liệu đến view
        $data = [
            'reports' => $reports,
            'page' => $page,
            'limit' => $limit
        ];
        
        include 'app/views/dashboard/reports.php';
    }
    
    // Tạo báo cáo mới
    public function createReport() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Lấy dữ liệu từ form
            $tieuDe = isset($_POST['tieuDe']) ? $_POST['tieuDe'] : '';
            $noiDung = isset($_POST['noiDung']) ? $_POST['noiDung'] : '';
            
            // Lấy thông tin người dùng từ session
            session_start();
            if (isset($_SESSION['admin_id'])) {
                $quanTriVienId = $_SESSION['admin_id'];
                
                // Gọi model để thêm báo cáo
                $result = $this->dashboardModel->createReport($quanTriVienId, $tieuDe, $noiDung);
                
                if ($result) {
                    header("Location: /dashboard/reports?status=success");
                    exit();
                } else {
                    header("Location: /dashboard/create-report?status=error");
                    exit();
                }
            } else {
                header("Location: /admin/login");
                exit();
            }
        } else {
            // Hiển thị form tạo báo cáo
            include 'app/views/dashboard/create-report.php';
        }
    }
    
    // Xem chi tiết báo cáo
    public function viewReport($id = null) {
        if ($id === null && isset($_GET['id'])) {
            $id = $_GET['id'];
        }
        
        $report = $this->dashboardModel->getReportById($id);
        
        if ($report) {
            $data = [
                'report' => $report
            ];
            include 'app/views/dashboard/view-report.php';
        } else {
            header("Location: /dashboard/reports?status=not_found");
            exit();
        }
    }
    
    // Cập nhật báo cáo
    public function updateReport() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $reportId = isset($_POST['reportId']) ? $_POST['reportId'] : '';
            $tieuDe = isset($_POST['tieuDe']) ? $_POST['tieuDe'] : '';
            $noiDung = isset($_POST['noiDung']) ? $_POST['noiDung'] : '';
            
            $result = $this->dashboardModel->updateReport($reportId, $tieuDe, $noiDung);
            
            if ($result) {
                header("Location: /dashboard/reports?status=updated");
                exit();
            } else {
                header("Location: /dashboard/edit-report?id=" . $reportId . "&status=error");
                exit();
            }
        } else if (isset($_GET['id'])) {
            $reportId = $_GET['id'];
            $report = $this->dashboardModel->getReportById($reportId);
            
            if ($report) {
                $data = [
                    'report' => $report
                ];
                include 'app/views/dashboard/edit-report.php';
            } else {
                header("Location: /dashboard/reports?status=not_found");
                exit();
            }
        } else {
            header("Location: /dashboard/reports");
            exit();
        }
    }
    
    // Xoá báo cáo
    public function deleteReport() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['reportId'])) {
            $reportId = $_POST['reportId'];
            
            $result = $this->dashboardModel->deleteReport($reportId);
            
            if ($result) {
                header("Location: /dashboard/reports?status=deleted");
                exit();
            } else {
                header("Location: /dashboard/reports?status=delete_error");
                exit();
            }
        } else {
            header("Location: /dashboard/reports");
            exit();
        }
    }
    
    // Xem thống kê doanh thu
    public function revenueStatistics() {
        // Lấy khoảng thời gian từ request
        $fromDate = isset($_GET['fromDate']) ? $_GET['fromDate'] : date('Y-m-d', strtotime('-30 days'));
        $toDate = isset($_GET['toDate']) ? $_GET['toDate'] : date('Y-m-d');
        
        // Lấy dữ liệu thống kê doanh thu
        $revenueStats = $this->dashboardModel->getRevenueStatistics($fromDate, $toDate);
        
        $data = [
            'fromDate' => $fromDate,
            'toDate' => $toDate,
            'revenueStats' => $revenueStats
        ];
        
        include 'app/views/dashboard/revenue-statistics.php';
    }
    
    // Xem thống kê đơn hàng
    public function orderStatistics() {
        // Lấy khoảng thời gian từ request
        $fromDate = isset($_GET['fromDate']) ? $_GET['fromDate'] : date('Y-m-d', strtotime('-30 days'));
        $toDate = isset($_GET['toDate']) ? $_GET['toDate'] : date('Y-m-d');
        
        // Lấy dữ liệu thống kê đơn hàng
        $orderStats = $this->dashboardModel->getOrderStatisticsByStatus($fromDate, $toDate);
        
        $data = [
            'fromDate' => $fromDate,
            'toDate' => $toDate,
            'orderStats' => $orderStats
        ];
        
        include 'app/views/dashboard/order-statistics.php';
    }
    
    // Xem sản phẩm bán chạy
    public function topSellingProducts() {
        // Lấy khoảng thời gian và giới hạn từ request
        $fromDate = isset($_GET['fromDate']) ? $_GET['fromDate'] : date('Y-m-d', strtotime('-30 days'));
        $toDate = isset($_GET['toDate']) ? $_GET['toDate'] : date('Y-m-d');
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
        
        // Lấy dữ liệu thống kê sản phẩm bán chạy
        $topProducts = $this->dashboardModel->getTopSellingProducts($fromDate, $toDate, $limit);
        
        $data = [
            'fromDate' => $fromDate,
            'toDate' => $toDate,
            'limit' => $limit,
            'topProducts' => $topProducts
        ];
        
        include 'app/views/dashboard/top-selling-products.php';
    }
    
    // Xem thống kê danh mục
    public function categoryStatistics() {
        // Lấy khoảng thời gian từ request
        $fromDate = isset($_GET['fromDate']) ? $_GET['fromDate'] : date('Y-m-d', strtotime('-30 days'));
        $toDate = isset($_GET['toDate']) ? $_GET['toDate'] : date('Y-m-d');
        
        // Lấy dữ liệu thống kê danh mục
        $categoryStats = $this->dashboardModel->getCategoryStatistics($fromDate, $toDate);
        
        $data = [
            'fromDate' => $fromDate,
            'toDate' => $toDate,
            'categoryStats' => $categoryStats
        ];
        
        include 'app/views/dashboard/category-statistics.php';
    }
    
    // Xem hiệu quả khuyến mãi
    public function promotionEffectiveness() {
        // Lấy khoảng thời gian từ request
        $fromDate = isset($_GET['fromDate']) ? $_GET['fromDate'] : date('Y-m-d', strtotime('-30 days'));
        $toDate = isset($_GET['toDate']) ? $_GET['toDate'] : date('Y-m-d');
        
        // Lấy dữ liệu thống kê khuyến mãi
        $promotionStats = $this->dashboardModel->getPromotionEffectiveness($fromDate, $toDate);
        
        $data = [
            'fromDate' => $fromDate,
            'toDate' => $toDate,
            'promotionStats' => $promotionStats
        ];
        
        include 'app/views/dashboard/promotion-effectiveness.php';
    }
    
    // Xem thống kê người dùng mới
    public function newUserStatistics() {
        // Lấy khoảng thời gian từ request
        $fromDate = isset($_GET['fromDate']) ? $_GET['fromDate'] : date('Y-m-d', strtotime('-30 days'));
        $toDate = isset($_GET['toDate']) ? $_GET['toDate'] : date('Y-m-d');
        
        // Lấy dữ liệu thống kê người dùng mới
        $newUserStats = $this->dashboardModel->getNewUserStatistics($fromDate, $toDate);
        
        $data = [
            'fromDate' => $fromDate,
            'toDate' => $toDate,
            'newUserStats' => $newUserStats
        ];
        
        include 'app/views/dashboard/new-user-statistics.php';
    }
    
    // Xem sản phẩm được xem nhiều
    public function mostViewedProducts() {
        // Lấy giới hạn từ request
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
        
        // Lấy dữ liệu thống kê sản phẩm được xem nhiều
        $mostViewedProducts = $this->dashboardModel->getMostViewedProducts($limit);
        
        $data = [
            'limit' => $limit,
            'mostViewedProducts' => $mostViewedProducts
        ];
        
        include 'app/views/dashboard/most-viewed-products.php';
    }
    
    // Xem thống kê tồn kho
    public function inventoryStatistics() {
        // Lấy giới hạn từ request
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
        
        // Lấy dữ liệu thống kê tồn kho
        $inventoryStats = $this->dashboardModel->getInventoryStatistics($limit);
        
        $data = [
            'limit' => $limit,
            'inventoryStats' => $inventoryStats
        ];
        
        include 'app/views/dashboard/inventory-statistics.php';
    }
    
    // Xem thống kê đánh giá sản phẩm
    public function productRatings() {
        // Lấy giới hạn từ request
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
        
        // Lấy dữ liệu thống kê đánh giá sản phẩm
        $productRatings = $this->dashboardModel->getProductRatings($limit);
        
        $data = [
            'limit' => $limit,
            'productRatings' => $productRatings
        ];
        
        include 'app/views/dashboard/product-ratings.php';
    }
    
    // Xem sản phẩm yêu thích
    public function favoriteProducts() {
        // Lấy giới hạn từ request
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
        
        // Lấy dữ liệu thống kê sản phẩm yêu thích
        $favoriteProducts = $this->dashboardModel->getFavoriteProducts($limit);
        
        $data = [
            'limit' => $limit,
            'favoriteProducts' => $favoriteProducts
        ];
        
        include 'app/views/dashboard/favorite-products.php';
    }
    
    // Xem thống kê doanh số nhân viên
    public function staffSalesStatistics() {
        // Lấy khoảng thời gian từ request
        $fromDate = isset($_GET['fromDate']) ? $_GET['fromDate'] : date('Y-m-d', strtotime('-30 days'));
        $toDate = isset($_GET['toDate']) ? $_GET['toDate'] : date('Y-m-d');
        
        // Lấy dữ liệu thống kê doanh số nhân viên
        $staffStats = $this->dashboardModel->getStaffSalesStatistics($fromDate, $toDate);
        
        $data = [
            'fromDate' => $fromDate,
            'toDate' => $toDate,
            'staffStats' => $staffStats
        ];
        
        include 'app/views/dashboard/staff-sales-statistics.php';
    }
    
    // Xuất báo cáo dạng JSON
    public function exportReport() {
        if (isset($_GET['type']) && isset($_GET['fromDate']) && isset($_GET['toDate'])) {
            $type = $_GET['type'];
            $fromDate = $_GET['fromDate'];
            $toDate = $_GET['toDate'];
            $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
            
            $data = [];
            
            // Lấy dữ liệu theo loại báo cáo
            switch ($type) {
                case 'revenue':
                    $data = $this->dashboardModel->getRevenueStatistics($fromDate, $toDate);
                    break;
                case 'orders':
                    $data = $this->dashboardModel->getOrderStatisticsByStatus($fromDate, $toDate);
                    break;
                case 'top_products':
                    $data = $this->dashboardModel->getTopSellingProducts($fromDate, $toDate, $limit);
                    break;
                case 'categories':
                    $data = $this->dashboardModel->getCategoryStatistics($fromDate, $toDate);
                    break;
                case 'promotions':
                    $data = $this->dashboardModel->getPromotionEffectiveness($fromDate, $toDate);
                    break;
                case 'new_users':
                    $data = $this->dashboardModel->getNewUserStatistics($fromDate, $toDate);
                    break;
                case 'staff_sales':
                    $data = $this->dashboardModel->getStaffSalesStatistics($fromDate, $toDate);
                    break;
                default:
                    $data = ['error' => 'Loại báo cáo không hợp lệ'];
            }
            
            // Xuất dữ liệu dạng JSON
            header('Content-Type: application/json; charset=utf-8');
            echo $this->dashboardModel->exportReportAsJson($data);
            exit();
        } else {
            // Hiển thị form xuất báo cáo
            include 'app/views/dashboard/export-report.php';
        }
    }
}
?>