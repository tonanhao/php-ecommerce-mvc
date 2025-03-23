<?php
include 'app/views/templates/header.php';
?>
    <main>
        <div class="container">
            <div class="pay-hero-section">
                <div class="back-to-cart-section">
                    <a href="cart.html" class="pay-cancel-button"><i class="material-icons">arrow_back_ios_new</i> <strong>Quay lại giỏ hàng</strong></a>
                </div>
                <div class="pay-container_first ">
                    <h1>Thanh toán đơn hàng</h1>
                </div>
            </div>
            <form action="">
                <div class="pay-section">
                    <!-- pay Form -->
                    <div class="pay-form">
                        <h2 class="pay-title">Thông tin nhận hàng</h2>
                        <div id="payForm" class="pay-form-container">
                            <div class="pay-form-group">
                                <label for="name" class="pay-form-label">Họ và tên <span class="required">*</span></label>
                                <input type="text" id="name" name="name" placeholder="Nhập họ và tên người nhận"
                                    required class="pay-form-input">
                            </div>
                            <div class="pay-form-group">
                                <label for="address" class="pay-form-label">Địa chỉ <span class="required">*</span></label>
                                <input type="text" id="address" name="address" placeholder="Nhập địa chỉ nhận hàng"
                                    required class="pay-form-input">
                            </div>
                            <div class="pay-form-group pay-form-row">
                                <div class="pay-form-col">
                                    <label for="phone" class="pay-form-label">Số điện thoại <span
                                            class="required">*</span></label>
                                    <input type="tel" id="phone" name="phone" placeholder="Nhập số điện thoại nhận hàng"
                                        class="pay-form-input">
                                </div>
                            </div>
                            <div class="pay-form-group">
                                <label for="message" class="pay-form-label">Ghi chú đơn hàng</label>
                                <textarea id="message" name="message" rows="5"
                                    placeholder="Nhập nội dung ghi chú cho shop..." required
                                    class="pay-form-textarea"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="pay-info">
                        <h2 class="pay-title">Thông Tin đơn hàng</h2>
                        <div class="pay-item">
                            <div class="pay-details">
                                <div class="item">
                                    <div class="item-info">
                                        <div class="item-image">
                                            <img src="../assets/images/sanpham/labubu/sanpham-labubu-1.jpg" alt="sanpham-labubu-1">
                                        </div>
                                        <div class="item-details">
                                            LABUBU × PRONOUNCE - WINGS OF FORTUNE
                                            <div class="quantity">x 1</div>
                                        </div>
                                    </div>
                                    <div class="item-price">500,000 đ</div>
                                </div>

                                <div class="item">
                                    <div class="item-info">
                                        <div class="item-image">
                                            <img src="../assets/images/sanpham/labubu/sanpham-labubu-2.jpg" alt="sanpham-labubu-2">
                                        </div>
                                        <div class="item-details">
                                            LABUBU - Good Luck To You
                                            <div class="quantity">x 1</div>
                                        </div>
                                    </div>
                                    <div class="item-price">200,000 đ</div>
                                </div>
                                <div class="item">
                                    <div class="item-info">
                                        <div class="item-image">
                                            <img src="../assets/images/sanpham/labubu/sanpham-labubu-3.jpg" alt="sanpham-labubu-3">
                                        </div>
                                        <div class="item-details">
                                            Labubu Chinese New Year China
                                            <div class="quantity">x 1</div>
                                        </div>
                                    </div>
                                    <div class="item-price">100,000 đ</div>
                                </div>

                                <div class="item">
                                    <div class="item-info">
                                        <div class="item-image">
                                            <img src="../assets/images/sanpham/babythree/sanpham-babythree-1.jpg" alt="sanpham-babythree-1">
                                        </div>
                                        <div class="item-details">
                                            Baby Three 12 Con Giáp Zodiac Chinese
                                            <div class="quantity">x 1</div>
                                        </div>
                                    </div>
                                    <div class="item-price">400,000 đ</div>
                                </div>
                                <div class="coupon-box">
                                    <input type="text" id="couponInput" placeholder="Nhập mã giảm giá" />
                                    <button type="submit" class="btn-coupon">Áp dụng</button>
                                </div>
                                <div class="total-temp-row">
                                    <div>Tạm tính</div>
                                    <div>1,200,000 đ</div>
                                </div>
                                <div class="shipping-row">
                                    <div>Phí vận chuyển</div>
                                    <div>30,000 đ</div>
                                </div>
                                <div class="coupon-row">
                                    <div>Mã giảm giá</div>
                                    <div>0 đ</div>
                                </div>

                                <div class="total-row">
                                    <div>Tổng</div>
                                    <div>1,230,000 đ</div>
                                </div>
                            </div>
                        </div>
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
                        <a href="confirm.html" class="pay-submit-button">Đặt hàng</a>
                    </div>
                </div>
            </form>
        </div>
    </main>
    <?php include 'app/views/templates/footer.php'; ?>