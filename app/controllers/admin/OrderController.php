<?php
// Require necessary files 
require_once('app/config/PlayHouseDBTest.php');
require_once('app/models/OrderModel.php');

class OrderController
{
    private $orderModel;
    private $db;

    public function __construct()
    {
        $this->db = (new Database())->getConnection();
        $this->orderModel = new OrderModel($this->db);
    }

    // Hiển thị danh sách đơn hàng
    public function index()
    {
        $orders = $this->orderModel->getOrders();
        include 'app/admin/order/listOrder.php';
    }

    // Hiển thị chi tiết đơn hàng
    public function viewOrder($id)
    {
        $order = $this->orderModel->getOrderById($id);
        $orderItems = $this->orderModel->getOrderItems($id);
        $orderStatuses = $this->orderModel->getOrderStatuses();
        $paymentStatuses = $this->orderModel->getPaymentStatuses();

        if ($order) {
            include 'app/admin/order/showOrder.php';
        } else {
            echo "<script>alert('Không tìm thấy đơn hàng!'); window.location.href='/DA_ADMIN_TEST/Admin/Order';</script>";
        }
    }
    // Trong OrderController.php
    public function editOrder($id)
    {
        // Lấy thông tin đơn hàng dựa theo $id
        $order = $this->orderModel->getOrderById($id);
        // Lấy danh sách trạng thái đơn hàng và thanh toán để hiển thị trong form chỉnh sửa
        $orderStatuses = $this->orderModel->getOrderStatuses();
        $paymentStatuses = $this->orderModel->getPaymentStatuses();

        if ($order) {
            // Hiển thị view editOrder.php
            include 'app/admin/order/editOrder.php';
        } else {
            echo "<script>alert('Không tìm thấy đơn hàng!'); window.location.href='/DA_ADMIN_TEST/Admin/Order';</script>";
        }
    }

    // Cập nhật trạng thái đơn hàng
    public function updateOrderStatus()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $donHang_id = $_POST['donHang_id'] ?? '';
            $trangThaiDonHang_id = $_POST['trangThaiDonHang_id'] ?? '';

            if (empty($donHang_id) || empty($trangThaiDonHang_id)) {
                echo "<script>alert('Thông tin không hợp lệ!'); window.history.back();</script>";
                exit;
            }

            $result = $this->orderModel->updateOrderStatus($donHang_id, $trangThaiDonHang_id);

            if ($result) {
                header('Location: /DA_ADMIN_TEST/Admin/Order/editOrder/' . $donHang_id);
                exit;
            } else {
                echo "<script>alert('Không thể cập nhật trạng thái đơn hàng!'); window.history.back();</script>";
            }
        }
    }

    // Cập nhật trạng thái thanh toán
    public function updatePaymentStatus()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $donHang_id = $_POST['donHang_id'] ?? '';
            $trangThaiThanhToan_id = $_POST['trangThaiThanhToan_id'] ?? '';
            $maGiaoDich = $_POST['maGiaoDich'] ?? null;

            if (empty($donHang_id) || empty($trangThaiThanhToan_id)) {
                echo "<script>alert('Thông tin không hợp lệ!'); window.history.back();</script>";
                exit;
            }

            $result = $this->orderModel->updatePaymentStatus($donHang_id, $trangThaiThanhToan_id, $maGiaoDich);

            if ($result) {
                header('Location: /DA_ADMIN_TEST/Admin/Order/editOrder/' . $donHang_id);
                exit;
            } else {
                echo "<script>alert('Không thể cập nhật trạng thái thanh toán!'); window.history.back();</script>";
            }
        }
    }

    // Cập nhật mã vận đơn
    public function updateTrackingCode()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $donHang_id = $_POST['donHang_id'] ?? '';
            $maVanDon = $_POST['maVanDon'] ?? '';

            if (empty($donHang_id) || empty($maVanDon)) {
                echo "<script>alert('Thông tin không hợp lệ!'); window.history.back();</script>";
                exit;
            }

            $result = $this->orderModel->updateTrackingCode($donHang_id, $maVanDon);

            if ($result) {
                header('Location: /DA_ADMIN_TEST/Admin/Order/editOrder/' . $donHang_id);
                exit;
            } else {
                echo "<script>alert('Không thể cập nhật mã vận đơn!'); window.history.back();</script>";
            }
        }
    }

    // Xóa đơn hàng
    public function deleteOrder($id)
    {
        if ($this->orderModel->deleteOrder($id)) {
            header('Location: /DA_ADMIN_TEST/Admin/Order');
            exit;
        } else {
            echo "<script>alert('Không thể xóa đơn hàng!'); window.location.href='/DA_ADMIN_TEST/Admin/Order';</script>";
        }
    }

    // Tìm kiếm đơn hàng
    public function searchOrders()
    {
        $keyword = $_GET['keyword'] ?? '';
        $status = $_GET['status'] ?? null;
        $startDate = $_GET['startDate'] ?? null;
        $endDate = $_GET['endDate'] ?? null;

        $orders = $this->orderModel->searchOrders($keyword, $status, $startDate, $endDate);
        $orderStatuses = $this->orderModel->getOrderStatuses();

        include 'app/admin/order/listOrder.php';
    }

    // Hiển thị trang thống kê đơn hàng
    public function statistics()
    {
        $orderStats = $this->orderModel->getOrderStatistics();
        include 'app/admin/order/statistics.php';
    }
}
?>