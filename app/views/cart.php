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
                        <a href="/DA_ADMIN_TEST/san-pham" class="cart-page-cancel-button"><i
                                class="material-icons">arrow_back_ios_new</i>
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
                                <?php if (!empty($cartItems)): ?>
                                    <?php foreach ($cartItems as $item): ?>
                                        <tr>
                                            <td class="cart-page-product-info">
                                                <div class="cart-page-product-image">
                                                    <img src="<?= htmlspecialchars($item['hinhAnh'] ? $item['hinhAnh'] : 'app/uploads/products/default.png'); ?>"
                                                        alt="<?= htmlspecialchars($item['tenSanPham']); ?>">
                                                </div>
                                            </td>
                                            <td class="cart-page-product-details">
                                                <div class="cart-page-product-details">
                                                    <h3><?= htmlspecialchars($item['tenSanPham']); ?></h3>
                                                </div>
                                            </td>
                                            <td class="cart-page-product-price">
                                                <?= number_format($item['gia'], 0, ',', '.') . 'đ'; ?>
                                            </td>
                                            <td class="cart-page-product-quantity">
                                                <div class="cart-quantity-control">
                                                    <button class="cart-decrease">−</button>
                                                    <input type="text" value="<?= $item['soLuong']; ?>" class="cart-quantity">
                                                    <button class="cart-increase">+</button>
                                                </div>
                                            </td>
                                            <td class="cart-page-product-btn">
                                                <div class="btn-cart-page">
                                                    <a class="cart-page-update-btn"
                                                        data-product-id="<?= htmlspecialchars($item['sanPham_id']); ?>"
                                                        data-price="<?= htmlspecialchars($item['gia']); ?>" href="#"><i
                                                            class="material-icons">autorenew</i></a>
                                                    <a class="cart-page-delete-btn"
                                                        href="/DA_ADMIN_TEST/gio-hang/removeFromCart/<?= $item['sanPham_id']; ?>">
                                                        <i class="material-icons">delete</i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" style="text-align:center;">Giỏ hàng trống.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="cart-page-order-summary">
                        <h2>Tổng đơn hàng</h2>
                        <?php
                        $subtotal = 0;
                        foreach ($cartItems as $item) {
                            $subtotal += $item['tongTien'];
                        }
                        $shipping = 30000; // Phí vận chuyển giả định
                        $total = $subtotal + $shipping;
                        ?>
                        <div class="summary-row">
                            <span>Tạm tính</span>
                            <span><?= number_format($subtotal, 0, ',', '.') . 'đ'; ?></span>
                        </div>
                        <div class="summary-row">
                            <span>Phí vận chuyển</span>
                            <span><?= number_format($shipping, 0, ',', '.') . 'đ'; ?></span>
                        </div>
                        <div class="summary-row total">
                            <span>Tổng cộng</span>
                            <span class="cart-page-price-total"><?= number_format($total, 0, ',', '.') . 'đ'; ?></span>
                        </div>
                        <a href="/DA_ADMIN_TEST/gio-hang/thanh-toan" class="cart-page-checkout-btn">Thanh toán</a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</main>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Xử lý nút cập nhật
        document.querySelectorAll('.cart-page-update-btn').forEach(function (updateBtn) {
            updateBtn.addEventListener('click', function (e) {
                e.preventDefault();
                // Lấy thông tin cần thiết từ thuộc tính data và DOM của dòng hiện hành
                let productId = updateBtn.getAttribute('data-product-id');
                let price = updateBtn.getAttribute('data-price');
                // Giả sử số lượng được hiển thị trong input nằm trong cùng dòng
                let row = updateBtn.closest('tr');
                let quantityInput = row.querySelector('.cart-quantity');
                let quantity = quantityInput ? quantityInput.value : 0;

                if (!productId || !price) {
                    alert('Không xác định được sản phẩm cần cập nhật.');
                    return;
                }

                // Tạo FormData để gửi POST theo dạng AJAX
                let formData = new FormData();
                formData.append('productId', productId);
                formData.append('price', price);
                formData.append('quantity', quantity);

                fetch('/DA_ADMIN_TEST/cart/update', {
                    method: 'POST',
                    body: formData
                })
                    .then(response => response.text())
                    .then(data => {
                        // Sau khi cập nhật, bạn có thể reload trang để hiển thị số liệu mới
                        window.location.reload();
                    })
                    .catch(error => console.error('Error:', error));
            });
        });

    });
</script>
<script>
    document.querySelectorAll('.cart-page-delete-btn').forEach(function (deleteBtn) {
    deleteBtn.addEventListener('click', function (e) {
        e.preventDefault();

        let productId = deleteBtn.getAttribute('href').split('/').pop();

        if (!productId) {
            alert('Không xác định được sản phẩm cần xóa.');
            return;
        }

        // Send AJAX request to remove the product
        let formData = new FormData();
        formData.append('productId', productId);

        fetch('/DA_ADMIN_TEST/cart/removeFromCart', {
            method: 'POST',
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(data.message);
                    window.location.reload();
                } else {
                    alert(data.message);
                }
            })
            .catch(error => console.error('Error:', error));
    });
});
</script>
<?php include 'app/views/templates/footer.php'; ?>