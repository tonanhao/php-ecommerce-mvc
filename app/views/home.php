<?php
include 'app/views/templates/header.php';
?>
<main>
    <div class="container">
        <!-- Your main content here -->
        <div class="header_container">
            <section class="home-hero-section relative bg-white overflow-hidden">
                <div class="home-hero-container mx-auto px-4 py-16 md:py-24">
                    <div class="home-hero-grid grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
                        <div class="home-hero-text space-y-4 animate-home-fade-in text-center md:text-left">
                            <!-- Thêm text-center cho mobile, md:text-left cho desktop -->
                            <span class="unique-product-label">Sản phẩm độc đáo</span>
                            <h1 class="home-hero-heading">Khám phá thế giới đồ chơi tại <span
                                    class="text-primary"></span>💕</h1>
                            <p class="home-hero-paragraph">Kết nối niềm vui và sáng tạo với bộ sưu tập đồ chơi, mô hình
                                và
                                gấu bông độc đáo, chất lượng cao chỉ có tại PlayHouse.</p>
                            <div class="buttons flex flex-wrap gap-4 justify-center md:justify-start">
                                <!-- Căn giữa trên mobile, căn trái trên desktop -->
                                <a href="/DA_ADMIN_TEST/san-pham" class="primary-button">Khám phá ngay <span
                                        class="ml-2">→</span></a>
                                <a href="/DA_ADMIN_TEST/san-pham" class="secondary-button">Danh mục sản phẩm</a>
                            </div>
                        </div>
                        <div
                            class="home-hero-image relative animate-home-slide-in-right h-[400px] sm:h-[450px] md:h-[500px]">
                            <div class="image-wrapper absolute w-full h-full flex items-center justify-center">
                                <div class="image-container relative w-[85%] h-[85%]">
                                    <div
                                        class="image-background absolute inset-0 bg-gradient-to-br from-primary/20 to-indigo-100 rounded-3xl transform rotate-3">
                                    </div>
                                    <img src="/DA_ADMIN_TEST/app/assets/images/banner.png" alt="Toys Collection"
                                        class="image absolute inset-0 w-full h-full object-cover rounded-3xl shadow-xl transform -rotate-3 transition-transform hover:rotate-0 duration-300">
                                </div>
                            </div>
                            <div
                                class="decorative-circle-1 absolute -bottom-6 -left-6 md:-left-10 w-32 h-32 bg-yellow-400 rounded-full opacity-60 animate-float">
                            </div>
                            <div
                                class="decorative-circle-2 absolute top-10 -right-6 md:-right-10 w-24 h-24 bg-primary/60 rounded-full opacity-50 animate-float delay-300">
                            </div>
                            <div
                                class="decorative-circle-3 absolute top-1/2 right-1/3 w-16 h-16 bg-purple-400 rounded-full opacity-40 animate-float delay-100">
                            </div>
                        </div>
                    </div>
                </div>
                <div
                    class="fade-bottom absolute -bottom-16 left-0 right-0 h-32 bg-gradient-to-t from-white to-transparent">
                </div>
            </section>
        </div>
        <div class="second_container">
            <section class="featured-categories">
                <div class="container">
                    <div class="heading">
                        <h2>Danh mục nổi bật</h2>
                        <p>Khám phá các danh mục sản phẩm đa dạng của chúng tôi - từ mô hình tinh tế đến những chú gấu
                            bông đáng yêu</p>
                    </div>
                    <div class="categories-grid">
                        <?php foreach ($categories as $category): ?>
                            <div class="category-card">
                                <a href="/DA_ADMIN_TEST/san-pham?category=<?php echo slugify($category->tenDanhMuc); ?>"
                                    class="category-link">
                                    <div class="image-container">
                                        <div class="overlay"></div>
                                        <?php if (!empty($category->anhDanhMuc)): ?>
                                            <img src="<?= $category->anhDanhMuc ?>" alt="<?= $category->tenDanhMuc ?>"
                                                class="category-image" />
                                        <?php else: ?>
                                            <img src="/DA_ADMIN_TEST/app/uploads/categories/default.png" alt="Default Avatar"
                                                class="category-image" />
                                        <?php endif; ?>
                                    </div>
                                    <div class="category-title">
                                        <h3><?= $category->tenDanhMuc ?></h3>
                                    </div>
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>
        </div>
        <div class="contain_three">
            <section class="featured-products">
                <div class="container">
                    <div class="section-header">
                        <h2>Sản phẩm nổi bật</h2>
                        <p>Khám phá bộ sưu tập đồ chơi, mô hình và gấu bông độc đáo, chất lượng cao từ PlayHouse</p>
                    </div>
                    <div class="products-grid" id="productsGrid">
                        <!-- Các thẻ sản phẩm sẽ được tạo bằng JS -->
                    </div>
                    <div class="view-all">
                        <a href="/DA_ADMIN_TEST/san-pham">Xem tất cả sản phẩm</a>
                    </div>
                </div>
            </section>
        </div>
        <div class="toast_container"></div>
    </div>
</main>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const productsGrid = document.getElementById('productsGrid');
        let allProducts = [];

        // Hàm hiển thị toast thông báo
        function showToast(title, description) {
            const toastContainer = document.getElementById('toast-container');
            const toast = document.createElement('div');
            toast.className = 'toast';
            toast.innerHTML = `<strong>${title}</strong><br>${description}`;
            toastContainer.appendChild(toast);
            setTimeout(() => {
                toast.classList.add('fade-out');
                setTimeout(() => { toast.remove(); }, 300);
            }, 3000);
        }

        // Hàm thêm sản phẩm vào giỏ hàng (sử dụng form POST truyền thống)
        function handleAddToCart(productId) {
            // Lấy giá sản phẩm từ mảng allProducts (hàm getProductPrice định nghĩa ở dưới)
            const price = getProductPrice(productId);
            // Tạo form ẩn
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '/DA_ADMIN_TEST/cart/add';

            // Tạo input ẩn cho productId
            const inputProductId = document.createElement('input');
            inputProductId.type = 'hidden';
            inputProductId.name = 'productId';
            inputProductId.value = productId;
            form.appendChild(inputProductId);

            // Tạo input ẩn cho số lượng (mặc định 1)
            const inputQuantity = document.createElement('input');
            inputQuantity.type = 'hidden';
            inputQuantity.name = 'quantity';
            inputQuantity.value = 1;
            form.appendChild(inputQuantity);

            // Tạo input ẩn cho giá
            const inputPrice = document.createElement('input');
            inputPrice.type = 'hidden';
            inputPrice.name = 'price';
            inputPrice.value = price;
            form.appendChild(inputPrice);

            // Thêm form vào body và submit
            document.body.appendChild(form);
            form.submit();
        }

        // Hàm lấy giá sản phẩm theo productId từ mảng allProducts
        function getProductPrice(productId) {
            const product = allProducts.find(p => p.id == productId);
            return product ? product.gia : 0;
        }

        // Hàm thêm/xóa sản phẩm vào danh sách yêu thích sử dụng form truyền thống
        function handleAddToWishlist(productId, btnWishlist) {
            // Nếu button có class "wishlist-active" tức là sản phẩm đã có trong wishlist -> submit form xóa,
            // ngược lại submit form thêm.
            const action = btnWishlist.classList.contains('wishlist-active')
                ? '/DA_ADMIN_TEST/wishlist/remove'
                : '/DA_ADMIN_TEST/wishlist/add';

            const form = document.createElement('form');
            form.method = 'POST';
            form.action = action;

            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'sanPham_id';
            input.value = productId;
            form.appendChild(input);

            document.body.appendChild(form);
            form.submit();
        }

        // Hàm tạo thẻ sản phẩm
        function createProductCard(product) {
            const card = document.createElement('div');
            card.className = 'product-card';
            // Khi người dùng nhấp vào card (ngoại trừ các nút bên trong) chuyển đến trang chi tiết sản phẩm
            card.addEventListener('click', function (e) {
                // Nếu nhấp vào nút hay link con thì không xử lý
                if (e.target.closest('button') || e.target.closest('a')) return;
                window.location.href = `/DA_ADMIN_TEST/san-pham/chi-tiet-san-pham/${product.id}`;
            });
            const imageContainer = document.createElement('div');
            imageContainer.className = 'image-container';

            if (product.badge_name !== 'NONE') {
                const badgeSpan = document.createElement('span');
                badgeSpan.className = 'badges';
                badgeSpan.style.backgroundColor = product.badgeColor || '#38c172';
                badgeSpan.textContent = product.badge_name;
                imageContainer.appendChild(badgeSpan);
            }

            const img = document.createElement('img');
            img.src = product.images ? product.images.main : '/DA_ADMIN_TEST/app/uploads/products/default.png';
            img.alt = product.tenSanPham;
            imageContainer.appendChild(img);

            const overlay = document.createElement('div');
            overlay.className = 'overlay-buttons';

            const btnCart = document.createElement('button');
            btnCart.setAttribute('aria-label', 'Thêm vào giỏ hàng');
            btnCart.innerHTML = `
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="9" cy="21" r="1"></circle>
                    <circle cx="20" cy="21" r="1"></circle>
                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61l1.38-7.39H6"></path>
                </svg>
            `;
            // Thêm điều kiện disabled nếu sản phẩm hết hàng hoặc tag 'sold out'
            if (product.soLuongTon <= 0 || (product.badge_name && product.badge_name.toLowerCase() === 'sold out')) {
                btnCart.disabled = true;
                btnCart.classList.add('disabled'); // Nếu bạn muốn style riêng cho nút disabled
            }
            btnCart.addEventListener('click', function (e) {
                e.stopPropagation();
                handleAddToCart(product.id);
            });
            overlay.appendChild(btnCart);

            const btnWishlist = document.createElement('button');
            btnWishlist.setAttribute('aria-label', 'Yêu thích');
            btnWishlist.className = product.wishlist ? 'wishlist-active' : '';
            btnWishlist.innerHTML = `
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2"
                viewBox="0 0 24 24">
                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                </svg>
                <span class="tooltip">${product.wishlist ? 'Bỏ yêu thích' : 'Yêu thích'}</span>`;
            btnWishlist.addEventListener('click', function (e) {
                e.stopPropagation();
                handleAddToWishlist(product.id, btnWishlist);
            });
            overlay.appendChild(btnWishlist);

            const linkView = document.createElement('a');
            linkView.href = `/DA_ADMIN_TEST/san-pham/chi-tiet-san-pham/${product.id}`;
            linkView.setAttribute('aria-label', 'Xem chi tiết');
            linkView.innerHTML = `
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M1 12s4.5-7 11-7 11 7 11 7-4.5 7-11 7-11-7-11-7z"></path>
                    <circle cx="12" cy="12" r="3"></circle>
                </svg>
            `;
            overlay.appendChild(linkView);

            imageContainer.appendChild(overlay);
            card.appendChild(imageContainer);

            const info = document.createElement('div');
            info.className = 'product-info';

            const nameEl = document.createElement('h3');
            nameEl.textContent = product.tenSanPham;
            info.appendChild(nameEl);

            const cate = document.createElement('h4');
            cate.textContent = product.category_name;
            info.appendChild(cate);

            const priceEl = document.createElement('div');
            priceEl.innerHTML = `<span class="price">${formatPrice(product.gia)}</span>`;
            info.appendChild(priceEl);
            card.appendChild(info);
            return card;
        }

        function formatPrice(price) {
            return new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' })
                .format(price)
                .replace('₫', 'đ');
        }

        // Render danh sách sản phẩm
        function renderProducts(products) {
            productsGrid.innerHTML = '';
            if (products.length === 0) {
                const message = document.createElement('div');
                message.className = 'no-products-message';
                message.textContent = 'Không tìm thấy sản phẩm nào.';
                productsGrid.appendChild(message);
            } else {
                products.forEach(product => {
                    const card = createProductCard(product);
                    productsGrid.appendChild(card);
                });
            }
        }

        // Hàm khởi tạo sản phẩm
        function initializeProducts(products) {
            allProducts = products;
            renderProducts(allProducts);
        }

        // Lấy dữ liệu sản phẩm từ PHP (nếu có)
        <?php if (isset($products) && !empty($products)): ?>
            const initialProducts = <?php echo json_encode($products); ?>;
            // Giới hạn số sản phẩm hiển thị là 8
            const limitedProducts = initialProducts.slice(0, 8);
            initializeProducts(limitedProducts);
        <?php endif; ?>
    });
</script>

<?php include 'app/views/templates/footer.php'; ?>