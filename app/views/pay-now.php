<?php
include 'app/views/templates/header.php';
?>
<main>
    <div class="container">
        <div class="pay-hero-section">
            <div class="back-to-product-section">
                <!-- Chuyển hướng về trang chi tiết sản phẩm -->
                <a href="/DA_ADMIN_TEST/san-pham/<?php echo $cartItems[0]->id ?? ''; ?>" class="pay-cancel-button">
                    <i class="material-icons">arrow_back_ios_new</i> <strong>Quay lại sản phẩm</strong>
                </a>
            </div>
            <div class="pay-container_first">
                <h1>Thanh toán đơn hàng Mua Ngay</h1>
            </div>
        </div>

        <?php if (isset($_SESSION['checkout_errors']) && !empty($_SESSION['checkout_errors'])): ?>
            <div class="alert alert-danger">
                <ul>
                    <?php foreach ($_SESSION['checkout_errors'] as $error): ?>
                        <li><?php echo $error; ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php unset($_SESSION['checkout_errors']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['success_message'])): ?>
            <div class="alert alert-success">
                <?php echo $_SESSION['success_message']; ?>
            </div>
            <?php unset($_SESSION['success_message']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['error_message'])): ?>
            <div class="alert alert-danger">
                <?php echo $_SESSION['error_message']; ?>
            </div>
            <?php unset($_SESSION['error_message']); ?>
        <?php endif; ?>

        <!-- Form thanh toán cho đơn Mua Ngay -->
        <form action="/DA_ADMIN_TEST/san-pham/mua-ngay/thanh-toan/placeOrderMuaNgay" method="POST">
            <div class="pay-section">
                <!-- Phần thông tin nhận hàng -->
                <div class="pay-form">
                    <h2 class="pay-title">Thông tin nhận hàng</h2>
                    <div id="payForm" class="pay-form-container">
                        <div class="pay-form-group">
                            <label for="name" class="pay-form-label">Họ và tên <span class="required">*</span></label>
                            <input type="text" id="name" name="name" placeholder="Nhập họ và tên người nhận" required
                                class="pay-form-input" value="<?php echo $userInfo->hoTen ?? ''; ?>">
                        </div>
                        <div class="pay-form-group">
                            <label for="address" class="pay-form-label">Địa chỉ <span class="required">*</span></label>
                            <input type="text" id="address" name="address" placeholder="Nhập địa chỉ nhận hàng" required
                                class="pay-form-input" value="<?php echo $userInfo->diaChi ?? ''; ?>">
                        </div>
                        <div class="pay-form-group pay-form-row">
                            <div class="pay-form-col">
                                <label for="phone" class="pay-form-label">Số điện thoại <span class="required">*</span></label>
                                <input type="tel" id="phone" name="phone" placeholder="Nhập số điện thoại nhận hàng" required
                                    class="pay-form-input" value="<?php echo $userInfo->soDienThoai ?? ''; ?>">
                            </div>
                        </div>
                        <div class="pay-form-group">
                            <label for="message" class="pay-form-label">Ghi chú đơn hàng</label>
                            <textarea id="message" name="message" rows="5"
                                placeholder="Nhập nội dung ghi chú cho shop..." class="pay-form-textarea"></textarea>
                        </div>
                    </div>
                </div>
                <!-- Phần thông tin đơn hàng -->
                <div class="pay-info">
                    <h2 class="pay-title">Thông Tin đơn hàng</h2>
                    <div class="pay-item">
                        <div class="pay-details">
                            <?php foreach ($cartItems as $item): ?>
                                <div class="item">
                                    <div class="item-info">
                                        <div class="item-image">
                                            <img src="<?php echo $item->hinhAnh; ?>" alt="<?php echo $item->tenSanPham; ?>">
                                        </div>
                                        <div class="item-details">
                                            <?php echo $item->tenSanPham; ?>
                                            <div class="quantity">x <?php echo $item->soLuong; ?></div>
                                        </div>
                                    </div>
                                    <div class="item-price"><?php echo number_format($item->gia, 0, ',', '.'); ?> đ</div>
                                </div>
                            <?php endforeach; ?>

                            <!-- Form xử lý mã giảm giá cho mua ngay -->
                            <div class="coupon-box">
                                <input type="text" id="couponInput" name="couponInput"
                                    placeholder="Nhập mã giảm giá" value="<?php echo $promoCode ?? ''; ?>" />
                                <?php if (isset($promoCode) && !empty($promoCode)): ?>
                                    <button type="button" id="removePromoBtn" class="btn-remove-coupon">Xóa</button>
                                <?php else: ?>
                                    <button type="button" id="applyPromoBtn" class="btn-coupon">Áp dụng</button>
                                <?php endif; ?>
                            </div>

                            <div class="total-temp-row">
                                <div>Tạm tính</div>
                                <div><?php echo number_format($cartTotal, 0, ',', '.'); ?> đ</div>
                            </div>
                            <div class="shipping-row">
                                <div>Phí vận chuyển</div>
                                <div><?php echo number_format($this->shippingFee, 0, ',', '.'); ?> đ</div>
                            </div>
                            <div class="coupon-row">
                                <div>Mã giảm giá</div>
                                <div><?php echo number_format($discount, 0, ',', '.'); ?> đ</div>
                            </div>
                            <div class="total-row">
                                <div>Tổng</div>
                                <div><?php echo number_format($grandTotal, 0, ',', '.'); ?> đ</div>
                            </div>
                        </div>
                    </div>
                    <!-- Phương thức thanh toán -->
                    <div class="pay-hours">
                        <h6 class="pay-subtitle">Phương thức thanh toán: <span class="required">*</span></h6>
                        <div class="payMethod-row">
                            <div class="pay-col">
                                <input type="radio" id="pay-method-1" name="pay-method" value="offline" checked>
                                <label for="pay-method-1">Thanh toán khi nhận hàng</label>
                            </div>
                            <div class="pay-col">
                                <input type="radio" id="pay-method-2" name="pay-method" value="online">
                                <label for="pay-method-2">Thanh toán trực tuyến (momo, zalopay,...)</label>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="pay-submit-button">Đặt hàng</button>
                </div>
            </div>
        </form>
    </div>
</main>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Xử lý nút áp dụng mã giảm giá
        var applyPromoBtn = document.querySelector('.btn-coupon');
        if (applyPromoBtn) {
            applyPromoBtn.addEventListener('click', function () {
                // Lấy giá trị mã giảm giá
                var promoCode = document.getElementById('couponInput').value.trim();

                // Nếu không nhập mã giảm giá, chỉ reload trang
                if (promoCode === '') {
                    window.location.reload();
                    return;
                }

                // Gửi request AJAX đến route riêng của mua ngay
                var xhr = new XMLHttpRequest();
                xhr.open('POST', '/DA_ADMIN_TEST/san-pham/mua-ngay/thanh-toan/applyPromoCodeBuyNow', true);
                xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
                xhr.onreadystatechange = function () {
                    if (xhr.readyState === 4) {
                        window.location.reload();
                    }
                };
                xhr.send('couponInput=' + encodeURIComponent(promoCode));
            });
        }

        // Sự kiện cho nút xóa mã giảm giá
        var removePromoBtn = document.getElementById('removePromoBtn');
        if (removePromoBtn) {
            removePromoBtn.addEventListener('click', function () {
                var xhr = new XMLHttpRequest();
                xhr.open('GET', '/DA_ADMIN_TEST/san-pham/mua-ngay/thanh-toan/removePromoCodeBuyNow', true);
                xhr.onreadystatechange = function () {
                    if (xhr.readyState === 4) {
                        window.location.reload();
                    }
                };
                xhr.send();
            });
        }
    });
</script>

<?php include 'app/views/templates/footer.php'; ?>