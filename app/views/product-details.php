<?php
include 'app/views/templates/header.php';
?>
    <div class="breadcrumb">
        <div class="container">
            <ul>
                <li><a href="/DA_ADMIN_TEST/trang-chu">Trang chủ</a></li>
                <li><a href="/DA_ADMIN_TEST/danh-muc/<?php echo $product['danhMuc_id']; ?>"><?php echo $product['tenDanhMuc']; ?></a></li>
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
                            <img src="<?php echo $product['hinhAnh']; ?>" class="main-image" id="mainImage">
                        </div>
                        <div class="thumbnails">
                            <img src="<?php echo $product['hinhAnh']; ?>" class="thumbnail active" onclick="changeImage(this)">
                            <?php if (!empty($product['galleryImages'])): ?>
                                <?php foreach ($product['galleryImages'] as $image): ?>
                                    <img src="<?php echo $image; ?>" class="thumbnail" onclick="changeImage(this)">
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
                            <span class="product-badge" style=" padding: 5px 7px;color: white; font-weight: bold; border-radius: 10px 0 10px 0; white-space: nowrap; background-color: <?php echo $product['mauHienThi']; ?>">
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
    
                    <div class="quantity">
                        <div class="quantity-control">
                            <button class="quantity-btn" onclick="decreaseQuantity()">−</button>
                            <input type="text" class="quantity-input" id="quantity" value="1" data-max="<?php echo $product['soLuongTon']; ?>">
                            <button class="quantity-btn" onclick="increaseQuantity()">+</button>
                        </div>
                        <span class="inventory-status">
                            <?php if ($product['soLuongTon'] > 0): ?>
                                <i class="material-icons available">check_circle</i> Còn hàng
                            <?php else: ?>
                                <i class="material-icons unavailable">cancel</i> Hết hàng
                            <?php endif; ?>
                        </span>
                    </div>
    
                    <div class="product-details-buttons">
                        <form action="/DA_ADMIN_TEST/san-pham/gio-hang/them" method="post" class="add-to-cart-form">
                            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                            <input type="hidden" name="quantity" id="cart-quantity" value="1">
                            <button type="submit" class="product-details-btn btn-outline" <?php echo ($product['soLuongTon'] <= 0) ? 'disabled' : ''; ?>>THÊM VÀO GIỎ</button>
                        </form>
                        <form action="/DA_ADMIN_TEST/san-pham/mua-ngay" method="post" class="buy-now-form">
                            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                            <input type="hidden" name="quantity" id="buy-quantity" value="1">
                            <button type="submit" class="product-details-btn btn-primary" <?php echo ($product['soLuongTon'] <= 0) ? 'disabled' : ''; ?>>MUA NGAY</button>
                        </form>
                        <form action="/DA_ADMIN_TEST/wishlist/add" method="post" class="add-to-favorites-form">
                            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                            <button type="submit" class="wishlist-btn <?php echo ($isFavorited) ? 'favorited' : ''; ?>">
                                <i class="material-icons"><?php echo ($isFavorited) ? 'favorite' : 'favorite_border'; ?></i>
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
                                <i class="fas fa-chevron-down accordion-icon"></i>
                            </button>
                            <div class="accordion-content">
                                <p><strong>Điều kiện đổi trả</strong></p>
                                <p>Quý Khách hàng cần kiểm tra tình trạng hàng hóa và có thể đổi hàng/ trả lại hàng ngay
                                    tại thời điểm giao/nhận hàng trong những trường hợp sau:</p>
                                <p> Khách hàng có trách nhiệm trình giấy tờ liên quan chứng minh sự thiếu sót trên để
                                    hoàn thành việc hoàn trả/đổi trả hàng hóa. </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Phần đánh giá sản phẩm -->
            <?php if (!empty($reviews)): ?>
            <div class="product-reviews">
                <h2>Đánh giá từ khách hàng</h2>
                <div class="reviews-container">
                    <?php foreach ($reviews as $review): ?>
                    <div class="review-item">
                        <div class="review-header">
                            <div class="reviewer-info">
                                <img src="<?php echo $review['anhDaiDien'] ?: 'app/assets/images/default.png'; ?>" alt="Avatar" class="reviewer-avatar">
                                <span class="reviewer-name"><?php echo $review['hoTen']; ?></span>
                            </div>
                            <div class="review-rating">
                                <?php for($i = 1; $i <= 5; $i++): ?>
                                    <i class="material-icons <?php echo ($i <= $review['soSao']) ? 'star-filled' : 'star-empty'; ?>">
                                        <?php echo ($i <= $review['soSao']) ? 'star' : 'star_border'; ?>
                                    </i>
                                <?php endfor; ?>
                            </div>
                        </div>
                        <div class="review-content">
                            <p><?php echo $review['nhanXet']; ?></p>
                        </div>
                        <div class="review-date">
                            <?php echo date('d/m/Y', strtotime($review['ngayTao'])); ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Sản phẩm liên quan -->
            <?php if (!empty($relatedProducts)): ?>
            <div class="related-products">
                <h2>Sản phẩm liên quan</h2>
                <div class="products-grid">
                    <?php foreach ($relatedProducts as $relatedProduct): ?>
                    <div class="product-card">
                        <a href="/DA_ADMIN_TEST/san-pham/chi-tiet-san-pham/<?php echo $relatedProduct['id']; ?>">
                            <div class="product-image">
                                <img src="<?php echo $relatedProduct['hinhAnh']; ?>" alt="<?php echo $relatedProduct['tenSanPham']; ?>">
                                <?php if (isset($relatedProduct['badge'])): ?>
                                <span class="product-badge" style="background-color: <?php echo $relatedProduct['badge']['mauHienThi']; ?>">
                                    <?php echo $relatedProduct['badge']['tenTag']; ?>
                                </span>
                                <?php endif; ?>
                            </div>
                            <div class="product-info">
                                <h3 class="product-title"><?php echo $relatedProduct['tenSanPham']; ?></h3>
                                <div class="product-price">
                                    <?php if ($relatedProduct['gia'] != $relatedProduct['giaSauGiam']): ?>
                                        <span class="original-price"><?php echo number_format($relatedProduct['gia'], 0, ',', '.'); ?>₫</span>
                                        <span class="sale-price"><?php echo number_format($relatedProduct['giaSauGiam'], 0, ',', '.'); ?>₫</span>
                                    <?php else: ?>
                                        <?php echo number_format($relatedProduct['gia'], 0, ',', '.'); ?>₫
                                    <?php endif; ?>
                                </div>
                            </div>
                        </a>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </main>

    <script>
        // Cập nhật giá trị số lượng khi submit form
        document.addEventListener('DOMContentLoaded', function() {
            const quantityInput = document.getElementById('quantity');
            const cartQuantityInput = document.getElementById('cart-quantity');
            const buyQuantityInput = document.getElementById('buy-quantity');
            
            // Cập nhật giá trị khi thay đổi số lượng
            quantityInput.addEventListener('change', function() {
                const value = parseInt(this.value);
                const max = parseInt(this.getAttribute('data-max'));
                
                if (value < 1) {
                    this.value = 1;
                } else if (max > 0 && value > max) {
                    this.value = max;
                }
                
                cartQuantityInput.value = this.value;
                buyQuantityInput.value = this.value;
            });
        });

        // Hàm thay đổi ảnh chính khi click vào thumbnail
        function changeImage(thumbnail) {
            const mainImage = document.getElementById('mainImage');
            mainImage.src = thumbnail.src;
            
            // Cập nhật trạng thái active cho thumbnail
            const thumbnails = document.querySelectorAll('.thumbnail');
            thumbnails.forEach(item => {
                item.classList.remove('active');
            });
            thumbnail.classList.add('active');
        }
        
        // Hàm tăng giảm số lượng
        function increaseQuantity() {
            const quantityInput = document.getElementById('quantity');
            const currentValue = parseInt(quantityInput.value);
            const maxValue = parseInt(quantityInput.getAttribute('data-max'));
            
            if (maxValue > 0 && currentValue < maxValue) {
                quantityInput.value = currentValue + 1;
                document.getElementById('cart-quantity').value = quantityInput.value;
                document.getElementById('buy-quantity').value = quantityInput.value;
            }
        }
        
        function decreaseQuantity() {
            const quantityInput = document.getElementById('quantity');
            const currentValue = parseInt(quantityInput.value);
            
            if (currentValue > 1) {
                quantityInput.value = currentValue - 1;
                document.getElementById('cart-quantity').value = quantityInput.value;
                document.getElementById('buy-quantity').value = quantityInput.value;
            }
        }
        
        // Hàm mở/đóng accordion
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

<?php include 'app/views/templates/footer.php'; ?>