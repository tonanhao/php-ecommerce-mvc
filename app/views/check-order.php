<?php
include 'app/views/templates/header.php';
?>
<div class="breadcrumb">
    <div class="container">
        <ul>
            <li><a href="index.html">Trang chủ</a></li>
            <li>Kiểm tra đơn hàng</li>
        </ul>
    </div>
</div>
<main>
    <div class="container">
        <div class="check-page-title">
            <h1>Hướng dẫn kiểm tra đơn hàng</h1>
        </div>
        <div class="check-order-content">
            <div class="check-order-search">
                <div class="check-search-form">
                    <div class="check-form-header">
                        <i class="material-icons">inventory_2</i>
                        <h2>Kiểm tra đơn hàng của bạn</h2>
                    </div>
                    <!-- Form gửi số điện thoại theo phương thức POST -->
                    <form method="POST" action="/DA_ADMIN_TEST/kiem-tra-don-hang/check">
                        <div class="check-order-form-row">
                            <div class="check-order-form-group">
                                <label for="phone">Nhập số điện thoại đặt hàng</label>
                                <input type="tel" name="phone" placeholder="Nhập số điện thoại" required>
                            </div>
                        </div>
                        <button type="submit" class="check-order-search-btn" id="trackButton">
                            <i class="material-icons">search</i>
                            Kiểm tra đơn hàng
                        </button>
                        <p class="form-note">
                            <span class="check-order-reque">*</span> Vui lòng nhập chính xác số điện thoại đặt hàng
                        </p>
                    </form>
                </div>
            </div>
            <div class="check-order-details">
                <?php if (isset($_SESSION['order_message']) && !empty($_SESSION['order_message'])): ?>
                    <div class="alert">
                        <?php 
                            echo $_SESSION['order_message'];
                            unset($_SESSION['order_message']);
                        ?>
                    </div>
                <?php endif; ?>

                <?php if (isset($order) && $order): ?>
                    <div class="check-order-search-results found" id="foundResult">
                        <div class="check-order-result-header">
                            <h4  style="font-weight: bold;">THÔNG TIN ĐƠN HÀNG</h4>
                            <div class="check-order-info-content">
                                <div>
                                    <span class="check-order-info-label">Mã đơn hàng:</span>
                                    <span class="check-order-info-value" style="font-weight: bold;">
                                        <?php echo htmlspecialchars($order['maVanDon'] ?? ''); ?>
                                    </span>
                                </div>
                                <div class="check-order-info-item">
                                    <span class="check-order-info-label">Ngày đặt:</span>
                                    <span class="check-order-info-value" style="font-weight: bold;">
                                        <?php echo htmlspecialchars($order['ngayDat'] ?? ''); ?>
                                    </span>
                                </div>
                                <div class="check-order-info-item">
                                    <span class="check-order-info-label">Họ tên người nhận:</span>
                                    <span class="check-order-info-value" style="font-weight: bold;">
                                        <?php echo htmlspecialchars($order['hoTen'] ?? ''); ?>
                                    </span>
                                </div>
                                <div class="check-order-info-item">
                                    <span class="check-order-info-label">Số điện thoại:</span>
                                    <span class="check-order-info-value" style="font-weight: bold;">
                                        <?php echo htmlspecialchars($order['soDienThoai'] ?? ''); ?>
                                    </span>
                                </div>
                                <div class="check-order-info-item">
                                    <span class="check-order-info-label">Địa chỉ giao nhận:</span>
                                    <span class="check-order-info-value" style="font-weight: bold;">
                                        <?php echo htmlspecialchars($order['diaChiGiaoNhan'] ?? ''); ?>
                                    </span>
                                </div>
                                <?php if (isset($order['items']) && is_array($order['items'])): ?>
                                    <div class="check-order-info-item">
                                        <span class="check-order-info-label">Sản phẩm:</span>
                                        <div class="order-items">
                                            <?php foreach ($order['items'] as $item): ?>
                                                <div class="item">
                                                    <div class="item-info">
                                                        <div class="item-image">
                                                            <img src="<?php echo htmlspecialchars($item['hinhAnh']); ?>" alt="<?php echo htmlspecialchars($item['tenSanPham']); ?>">
                                                        </div>
                                                        <div class="item-details">
                                                            <span style="font-weight: bold;"><?php echo htmlspecialchars($item['tenSanPham']); ?></span>
                                                            <div class="quantity">x <?php echo htmlspecialchars($item['soLuong']); ?></div>
                                                        </div>
                                                    </div>
                                                    <div class="item-price">
                                                        <?php echo number_format($item['gia'], 0, ',', '.'); ?> đ
                                                    </div>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                <div class="check-order-info-item">
                                    <span class="check-order-info-label">Tổng tiền sản phẩm:</span>
                                    <span class="check-order-info-value">
                                        <?php echo number_format($order['tongTienSanPham'] ?? 0, 0, ',', '.'); ?> đ
                                    </span>
                                </div>
                                <div class="check-order-info-item">
                                    <span class="check-order-info-label">Phương thức thanh toán:</span>
                                    <span class="check-order-info-value" style="font-weight: bold;">
                                        <?php echo htmlspecialchars($order['phuongThucThanhToan'] ?? ''); ?>
                                    </span>
                                </div>
                                <div class="check-order-info-item">
                                    <span class="check-order-info-label">Phí vận chuyển:</span>
                                    <span class="check-order-info-value">
                                        <?php echo number_format($order['phiVanChuyen'] ?? 0, 0, ',', '.'); ?> đ
                                    </span>
                                </div>
                                <div class="check-order-info-item">
                                    <span class="check-order-info-label">Ngày giao dự kiến:</span>
                                    <span class="check-order-info-value" style="font-weight: bold;">
                                        <?php echo htmlspecialchars($order['ngayGiaoDuKien'] ?? ''); ?>
                                    </span>
                                </div>
                                <div class="check-order-info-item">
                                    <span class="check-order-info-label">Mã giảm giá:</span>
                                    <span class="check-order-info-value" style="color: red; font-weight: bold;">
                                        - <?php echo number_format($order['tongTienDonHang'] ?? 0, 0, ',', '.'); ?> đ
                                    </span>
                                </div>
                                <div class="check-order-info-item">
                                    <span class="check-order-info-label">Trạng thái thanh toán:</span>
                                    <span class="check-order-info-value tt">
                                        <?php echo htmlspecialchars($order['trangThaiThanhToan'] ?? ''); ?>
                                    </span>
                                </div>
                                <div class="check-order-info-item">
                                    <span class="check-order-info-label">Tổng tiền đơn hàng:</span>
                                    <span class="check-order-info-value" style="font-weight: bold;">
                                        <?php echo number_format($order['soTien'] ?? 0, 0, ',', '.'); ?> đ
                                    </span>
                                </div>
                            </div>
                            <span class="check-order-page-status">
                                <?php echo htmlspecialchars($order['trangThaiDonHang'] ?? ''); ?>
                            </span>
                        </div>
                    </div>
                <?php elseif ($_SERVER['REQUEST_METHOD'] == 'POST'): ?>
                    <div class="check-search-results not-found" id="notFoundResult">
                        <div class="check-error-message">
                            <div class="check-error-icon">
                                <i class="material-icons">error</i>
                            </div>
                            <h3 class="check-error-title">Không tìm thấy đơn hàng</h3>
                            <p class="check-error-description">
                                Chúng tôi không thể tìm thấy đơn hàng nào khớp với thông tin bạn cung cấp.
                            </p>
                            <p class="check-error-note">
                                Vui lòng kiểm tra lại thông tin hoặc liên hệ hỗ trợ khách hàng.
                            </p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>
<?php include 'app/views/templates/footer.php'; ?>