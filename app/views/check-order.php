<?php
include 'app/views/templates/header.php';
?>
    <div class="breadcrumb">
        <div class="container">
            <ul>
                <li><a href="index.html">Trang chủ</a></li>
                <li>Kiểm tra đơn hàng</li>
                <li></li>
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
                        <form id="check-trackingForm">
                            <div class="check-order-form-row">
                                <div class="check-order-form-group">
                                    <label for="phone-search" id="phone-search">Nhập số điện thoại đặt hàng</label>
                                    <input type="tel" id="phone-search" placeholder="Nhập số điện thoại">
                                </div>
                            </div>
                            <button type="submit" class="check-order-search-btn" id="trackButton">
                                <i class="material-icons">search</i>
                                Kiểm tra đơn hàng
                            </button>
                            <p class="form-note"><span class="check-order-reque">*</span> Vui lòng nhập chính xác số điện thoại đặt hàng</p>
                        </form>
                    </div>
                </div>
                <div class="check-order-details">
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
                    <div class="check-order-search-results found" id="foundResult">
                        <div class="check-order-result-header">
                            <h4>THÔNG TIN ĐƠN HÀNG</h4>
                            <div class="check-order-info-content">
                                <div>
                                    <span class="check-order-info-label">Mã đơn hàng:</span>
                                    <span class="check-order-info-value">#PH-123456</span>
                                </div>
                                <div class="check-order-info-item">
                                    <span class="check-order-info-label">Ngày đặt:</span>
                                    <span class="check-order-info-value">${order.date}</span>
                                </div>
                                <div class="check-order-info-item">
                                    <span class="check-order-info-label">Họ tên:</span>
                                    <span class="check-order-info-value">${order.name}</span>
                                </div>
                                <div class="check-order-info-item">
                                    <span class="check-order-info-label">Số điện thoại:</span>
                                    <span class="check-order-info-value">${order.phone}</span>
                                </div>
                                <div class="check-order-info-item">
                                    <span class="check-order-info-label">Địa chỉ:</span>
                                    <span class="check-order-info-value">${order.address}</span>
                                </div>
                                <div class="check-order-info-item">
                                    <span class="check-order-info-label">Tổng tiền:</span>
                                    <span class="check-order-info-value">${order.total}</span>
                                </div>
                            </div>
                            <span class="check-order-page-status">Đang giao hàng</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <?php include 'app/views/templates/footer.php'; ?>