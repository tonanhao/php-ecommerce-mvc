<?php
// File: app/views/product-details.php
include 'app/views/templates/header.php';
?>

<div class="breadcrumb">
    <div class="container">
        <ul>
            <li><a href="/DA_ADMIN_TEST/trang-chu">Trang chủ</a></li>
            <li>
                <a href="/DA_ADMIN_TEST/san-pham?category=<?php echo slugify($product['tenDanhMuc']); ?>">
                    <?php echo $product['tenDanhMuc']; ?>
                </a>
            </li>
            <li><?php echo $product['tenSanPham']; ?></li>
        </ul>
    </div>
</div>

<main>
    <div class="container">
        <div class="product-details-container">
            <!-- Product Gallery -->
            <div class="product-details-gallery">
                <div class="product-details-gallery-container">
                    <div class="main-image-container">
                        <img src="<?php echo $product['hinhAnh']; ?>" class="main-image" id="mainImage"
                            alt="<?php echo $product['tenSanPham']; ?>">
                    </div>
                    <div class="thumbnails">
                        <img src="<?php echo $product['hinhAnh']; ?>" class="thumbnail active"
                            onclick="changeImage(this)" alt="Thumbnail">
                        <?php if (!empty($product['galleryImages'])): ?>
                            <?php foreach ($product['galleryImages'] as $image): ?>
                                <img src="<?php echo $image; ?>" class="thumbnail" onclick="changeImage(this)" alt="Thumbnail">
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Product Info -->
            <div class="product-details-info">
                <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                    <h1 class="product-details-title"><?php echo $product['tenSanPham']; ?></h1>
                    <?php if (isset($product['tenTag'])): ?>
                        <span class="product-badge"
                            style="padding: 5px 7px; color: white; font-weight: bold; border-radius: 10px 0 10px 0; white-space: nowrap; background-color: <?php echo $product['mauHienThi']; ?>">
                            <?php echo $product['tenTag']; ?>
                        </span>
                    <?php endif; ?>
                </div>

                <div class="product-details-brand">
                    <span>Mã sản phẩm:</span>
                    <span class="product-details-status"><?php echo $productCode; ?></span>
                </div>

                <div class="product-details-price">
                    <?php if (isset($product['giaTriGiamGia']) && $product['giaTriGiamGia'] > 0): ?>
                        <span class="original-price"><?php echo number_format($product['gia'], 0, ',', '.'); ?>₫</span>
                        <span class="sale-price"><?php echo number_format($product['giaSauGiam'], 0, ',', '.'); ?>₫</span>
                        <span class="discount-badge">-<?php echo $product['giaTriGiamGia']; ?>%</span>
                    <?php else: ?>
                        <?php echo number_format($product['gia'], 0, ',', '.'); ?>₫
                    <?php endif; ?>
                </div>

                <!-- Khu vực chọn số lượng -->
                <div class="quantity">
                    <div class="quantity-control">
                        <button type="button" class="quantity-btn" onclick="decreaseQuantity()">−</button>
                        <input type="text" class="quantity-input" id="quantity" value="1"
                            data-max="<?php echo $product['soLuongTon']; ?>">
                        <button type="button" class="quantity-btn" onclick="increaseQuantity()">+</button>
                    </div>
                    <span class="inventory-status">
                        <?php if ($product['soLuongTon'] > 0): ?>
                            <i class="material-icons available">check_circle</i> Còn hàng
                        <?php else: ?>
                            <i class="material-icons unavailable">cancel</i> Hết hàng
                        <?php endif; ?>
                    </span>
                </div>

                <!-- Các nút hành động -->
                <div class="product-details-buttons">
                    <!-- Nút Thêm vào giỏ hàng sử dụng JS tạo form POST -->
                    <div class="add-to-cart-ajax">
                        <button type="button" class="product-details-btn btn-outline" <?php echo ($product['soLuongTon'] <= 0 || (isset($product['tenTag']) && strtolower($product['tenTag']) === 'sold out')) ? 'disabled' : ''; ?>
                            onclick="handleAddToCart(<?php echo $product['id']; ?>, <?php echo $product['gia']; ?>)">
                            THÊM VÀO GIỎ
                        </button>
                    </div>

                    <!-- Form Mua Ngay -->
                    <form action="/DA_ADMIN_TEST/san-pham/mua-ngay" method="post" class="buy-now-form"
                        onsubmit="syncBuyQuantity()">
                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                        <input type="hidden" name="quantity" id="buy-quantity" value="1">
                        <button type="submit" class="product-details-btn btn-primary" <?php echo ($product['soLuongTon'] <= 0) ? 'disabled' : ''; ?>>
                            MUA NGAY
                        </button>
                    </form>

                    <!-- Form Thêm vào wishlist truyền thống -->
                    <form action="/DA_ADMIN_TEST/wishlist/add" method="post" class="add-to-favorites-form">
                        <input type="hidden" name="sanPham_id" value="<?php echo $product['id']; ?>">
                        <button type="submit" class="wishlist-btn <?php echo ($isFavorited) ? 'favorited' : ''; ?>">
                            <i class="material-icons">
                                <?php echo ($isFavorited) ? 'favorite' : 'favorite_border'; ?>
                            </i>
                        </button>
                    </form>
                </div>

                <div class="hotline">
                    Hotline: <span>1900 xxxx</span> (7:30 - 22:00)
                </div>

                <div class="benefits">
                    <div class="benefit">
                        <i class="material-icons">electric_rickshaw</i>
                        Giao hàng toàn quốc
                    </div>
                    <div class="benefit">
                        <i class="material-icons">redeem</i>
                        Ưu đãi hấp dẫn
                    </div>
                    <div class="benefit">
                        <i class="material-icons">inventory</i>
                        Sản phẩm chính hãng
                    </div>
                </div>

                <div class="accordions">
                    <div class="accordion">
                        <button class="accordion-button" onclick="toggleAccordion(this)">
                            <span>Mô tả sản phẩm</span>
                            <i class="fas fa-chevron-down"></i>
                        </button>
                        <div class="accordion-content">
                            <?php echo $product['moTaSanPham']; ?>
                        </div>
                    </div>
                    <div class="accordion">
                        <button class="accordion-button" onclick="toggleAccordion(this)">
                            <span>Chính sách giao hàng</span>
                            <i class="fas fa-chevron-down"></i>
                        </button>
                        <div class="accordion-content">
                            <p>Nội dung đang được cập nhật</p>
                        </div>
                    </div>
                    <div class="accordion">
                        <button class="accordion-button" onclick="toggleAccordion(this)">
                            <span>Chính sách đổi trả</span>
                            <i class="fas fa-chevron-down"></i>
                        </button>
                        <div class="accordion-content">
                            <p><strong>Điều kiện đổi trả</strong></p>
                            <p>Quý khách hàng cần kiểm tra tình trạng hàng hóa và có thể đổi/trả hàng ngay khi giao/nhận
                                hàng theo quy định.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
    // Đồng bộ giá trị số lượng giữa input hiển thị và input ẩn của form mua ngay
    function syncBuyQuantity() {
        document.getElementById('buy-quantity').value = document.getElementById('quantity').value;
    }
    document.addEventListener('DOMContentLoaded', function () {
        const quantityInput = document.getElementById('quantity');
        const cartQuantityInput = document.getElementById('cart-quantity');
        const buyQuantityInput = document.getElementById('buy-quantity');

        quantityInput.addEventListener('change', function () {
            let value = parseInt(this.value);
            const max = parseInt(this.getAttribute('data-max'));
            if (value < 1) {
                value = 1;
            } else if (max > 0 && value > max) {
                value = max;
            }
            this.value = value;
            // Nếu có input ẩn trong form mua ngay, cập nhật luôn
            if (buyQuantityInput) {
                buyQuantityInput.value = value;
            }
        });
    });

    function changeImage(thumbnail) {
        const mainImage = document.getElementById('mainImage');
        mainImage.src = thumbnail.src;
        document.querySelectorAll('.thumbnail').forEach(item => {
            item.classList.remove('active');
        });
        thumbnail.classList.add('active');
    }

    function increaseQuantity() {
        const quantityInput = document.getElementById('quantity');
        let currentValue = parseInt(quantityInput.value);
        const maxValue = parseInt(quantityInput.getAttribute('data-max'));
        if (maxValue > 0 && currentValue < maxValue) {
            currentValue++;
            quantityInput.value = currentValue;
            if (document.getElementById('buy-quantity')) {
                document.getElementById('buy-quantity').value = currentValue;
            }
        }
    }

    function decreaseQuantity() {
        const quantityInput = document.getElementById('quantity');
        let currentValue = parseInt(quantityInput.value);
        if (currentValue > 1) {
            currentValue--;
            quantityInput.value = currentValue;
            if (document.getElementById('buy-quantity')) {
                document.getElementById('buy-quantity').value = currentValue;
            }
        }
    }

    function toggleAccordion(button) {
        button.classList.toggle('active');
        const content = button.nextElementSibling;
        if (content.style.maxHeight) {
            content.style.maxHeight = null;
        } else {
            content.style.maxHeight = content.scrollHeight + 'px';
        }
    }
</script>

<!-- Các hàm JS dùng để tạo form POST truyền thống -->
<!-- Các hàm JS dùng để tạo form POST truyền thống -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        window.handleAddToCart = function (productId, price) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '/DA_ADMIN_TEST/cart/add';

            // Sửa tên trường từ 'id' thành 'productId'
            const inputProductId = document.createElement('input');
            inputProductId.type = 'hidden';
            inputProductId.name = 'productId';
            inputProductId.value = productId;
            form.appendChild(inputProductId);

            const inputQuantity = document.createElement('input');
            inputQuantity.type = 'hidden';
            inputQuantity.name = 'quantity';
            inputQuantity.value = document.getElementById('quantity') ? document.getElementById('quantity').value : 1;
            form.appendChild(inputQuantity);

            const inputPrice = document.createElement('input');
            inputPrice.type = 'hidden';
            inputPrice.name = 'price';
            inputPrice.value = price;
            form.appendChild(inputPrice);

            document.body.appendChild(form);
            form.submit();
        };

        window.handleToggleWishlist = function (productId, btnWishlist) {
            const action = btnWishlist.classList.contains('wishlist-active') ? '/DA_ADMIN_TEST/wishlist/remove' : '/DA_ADMIN_TEST/wishlist/add';
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = action;

            // Nếu controller wishlist của bạn cũng sử dụng 'productId', có thể cân nhắc đổi tên ở đây (nếu cần)
            const inputProductId = document.createElement('input');
            inputProductId.type = 'hidden';
            inputProductId.name = 'sanPham_id';
            inputProductId.value = productId;
            form.appendChild(inputProductId);

            document.body.appendChild(form);
            form.submit();
        };
    });
</script>


<?php include 'app/views/templates/footer.php'; ?>