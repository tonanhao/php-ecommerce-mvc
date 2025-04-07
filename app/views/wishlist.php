<?php
include 'app/views/templates/header.php';
?>
<div class="breadcrumb">
    <div class="container">
        <ul>
            <li><a href="/DA_ADMIN_TEST/trang-chu">Trang chủ</a></li>
            <li>Yêu thích</li>
        </ul>
    </div>
</div>
<main>
    <div class="container">
        <div class="wish-page-title-he">
            <h1>Danh sách yêu thích</h1>
        </div>
        <div class="wish-contain_three">
            <section class="wish-featured-products">
                <div class="container">
                    <div class="products-grid" id="productsGrid">
                        <?php if (!empty($wishlistItems)): ?>
                            <?php foreach ($wishlistItems as $product): ?>
                                <div class="product-card">
                                    <div class="image-container">
                                        <!-- Badge -->
                                        <?php if (!empty($product['badge_name'])): ?>
                                            <span class="badges"
                                                style="background-color: <?= $product['badgeColor'] ?? '#20B2AA'; ?>;">
                                                <?= htmlspecialchars($product['badge_name']); ?>
                                            </span>
                                        <?php endif; ?>
                                        <!-- Product Image -->
                                        <img src="<?= htmlspecialchars($product['images']['main']); ?>"
                                            alt="<?= htmlspecialchars($product['tenSanPham']); ?>" />
                                        <!-- Overlay Buttons -->
                                        <div class="overlay-buttons">
                                            <!-- Add to Cart Button -->
                                            <button aria-label="Thêm vào giỏ hàng" <?php echo ($product['soLuongTon'] <= 0 || (isset($product['badge_name']) && strtolower($product['badge_name']) === 'sold out')) ? 'disabled' : ''; ?>
                                                onclick="handleAddToCart(<?= $product['sanPham_id']; ?>, <?= $product['gia']; ?>)">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                    stroke-linecap="round" stroke-linejoin="round">
                                                    <circle cx="9" cy="21" r="1"></circle>
                                                    <circle cx="20" cy="21" r="1"></circle>
                                                    <path
                                                        d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61l1.38-7.39H6">
                                                    </path>
                                                </svg>
                                            </button>
                                            <!-- Wishlist Toggle Button -->
                                            <button aria-label="Toggle yêu thích"
                                                onclick="handleToggleWishlist(<?= $product['sanPham_id']; ?>, this)"
                                                class="<?= isset($product['in_wishlist']) && $product['in_wishlist'] ? 'wishlist-active' : '' ?>">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor"
                                                    stroke-width="2" viewBox="0 0 24 24">
                                                    <path
                                                        d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z">
                                                    </path>
                                                </svg>
                                                <span class="tooltip">Bỏ yêu thích</span>
                                            </button>
                                            <!-- View Details Button -->
                                            <a href="/DA_ADMIN_TEST/san-pham/chi-tiet-san-pham/<?= $product['sanPham_id']; ?>"
                                                aria-label="Xem chi tiết">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                    stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M1 12s4.5-7 11-7 11 7 11 7-4.5 7-11 7-11-7-11-7z"></path>
                                                    <circle cx="12" cy="12" r="3"></circle>
                                                </svg>
                                            </a>
                                        </div>
                                    </div>
                                    <!-- Product Info -->
                                    <div class="product-info">
                                        <h3><?= htmlspecialchars($product['tenSanPham']); ?></h3>
                                        <h4><?= htmlspecialchars($product['category_name']); ?></h4>
                                        <div class="price"><?= number_format($product['gia'], 0, ',', '.'); ?> đ</div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="no-products-message">Danh sách yêu thích của bạn đang trống.</div>
                        <?php endif; ?>
                    </div>
                </div>
            </section>
        </div>
        <!-- Hiển thị toast thông báo nếu có -->
        <div id="toast-container" class="toast_container"></div>
    </div>
</main>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Hàm thêm sản phẩm vào giỏ hàng (sử dụng form POST truyền thống)
        window.handleAddToCart = function (productId, price) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '/DA_ADMIN_TEST/cart/add';

            const inputProductId = document.createElement('input');
            inputProductId.type = 'hidden';
            inputProductId.name = 'productId';
            inputProductId.value = productId;
            form.appendChild(inputProductId);

            const inputQuantity = document.createElement('input');
            inputQuantity.type = 'hidden';
            inputQuantity.name = 'quantity';
            inputQuantity.value = 1;
            form.appendChild(inputQuantity);

            const inputPrice = document.createElement('input');
            inputPrice.type = 'hidden';
            inputPrice.name = 'price';
            inputPrice.value = price;
            form.appendChild(inputPrice);

            document.body.appendChild(form);
            form.submit();
        }

        // Hàm toggle sản phẩm trong danh sách yêu thích (dùng form truyền thống)
        window.handleToggleWishlist = function (productId, btnWishlist) {
            // Nếu button có class "wishlist-active" tức là sản phẩm đã có trong wishlist -> submit form xóa
            const action = btnWishlist.classList.contains('wishlist-active') ? '/DA_ADMIN_TEST/wishlist/remove' : '/DA_ADMIN_TEST/wishlist/add';

            const form = document.createElement('form');
            form.method = 'POST';
            form.action = action;

            const inputProductId = document.createElement('input');
            inputProductId.type = 'hidden';
            inputProductId.name = 'sanPham_id';
            inputProductId.value = productId;
            form.appendChild(inputProductId);

            document.body.appendChild(form);
            form.submit();
        }
    });
</script>
<?php
include 'app/views/templates/footer.php';
?>