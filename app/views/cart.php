<?php
include 'app/views/templates/header.php';
?>
    <div class="breadcrumb">
        <div class="container">
            <ul>
                <li><a href="/DA_ADMIN_TEST/trang-chu">Trang chủ</a></li>
                <li>Giỏ hàng</li>
                <li></li>
            </ul>
        </div>
    </div>
    <main>
        <div class="container">
            <form action="">
                <div class="cart-page-main">
                    <div class="cart-header-tilte">
                        <div class="cart-page-back-to-section">
                            <a href="colections.html" class="cart-page-cancel-button"><i class="material-icons">arrow_back_ios_new</i>
                                <strong>Tiếp tục mua sắm</strong></a>
                        </div>
                        <div class="cart-page-tilte">
                            <h1>Giỏ hàng của tôi</h1>
                        </div>
                    </div>
                    <!-- Phần Giỏ hàng -->
                    <div class="cart-page-container">
                        <div class="cart-page-table-wrapper">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Hình ảnh</th>
                                        <th>Sản phẩm</th>
                                        <th>Giá</th>
                                        <th>Số lượng</th>
                                        <th>Hành động</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="cart-page-product-info">
                                            <div class="cart-page-product-image">
                                                <img src="../assets/images/sanpham/labubu/sanpham-labubu-1.jpg" alt="Mô hình Labubu">
                                            </div>
                                        </td>
                                        <td class="cart-page-product-details">
                                            <div class="cart-page-product-details">
                                                <h3>Labubu Mokoko Fairy Tail - Mokoko V5 - Size 18cm</h3>
                                            </div>
                                        </td>
                                        <td class="cart-page-product-price">999.000đ</td>
                                        <td class="cart-page-product-quantity">
                                            <div class="cart-quantity-control">
                                                <button class="cart-decrease">−</button>
                                                <input type="text" value="1" class="cart-quantity">
                                                <button class="cart-increase">+</button>
                                            </div>
                                        </td>
                                        <td class="cart-page-product-btn">
                                            <div class="btn-cart-page">
                                                <a class="cart-page-update-btn" href="#"><i class="material-icons">autorenew</i></a>
                                                <a class="cart-page-delete-btn" href="#"><i class="material-icons">delete</i></a>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="cart-page-order-summary">
                            <h2>Tổng đơn hàng</h2>
                            <div class="summary-row">
                                <span>Tạm tính</span>
                                <span>999.000đ</span>
                            </div>
                            <div class="summary-row">
                                <span>Phí vận chuyển</span>
                                <span>30.000đ</span>
                            </div>
                            <div class="summary-row total">
                                <span>Tổng cộng</span>
                                <span class="cart-page-price-total">1029.000đ</span>
                            </div>
                            <a href="pay.html" class="cart-page-checkout-btn">Thanh toán</a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </main>
    <?php include 'app/views/templates/footer.php'; ?>