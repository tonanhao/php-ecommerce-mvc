<?php include 'app/views/templates/header.php'; ?>

<div class="breadcrumb">
    <div class="container">
        <ul>
            <li><a href="/DA_ADMIN_TEST/trang-chu">Trang chủ</a></li>
            <li><a href="/DA_ADMIN_TEST/san-pham?category=all">Danh mục</a></li>
            <li>
                <?= isset($category) && $category ? htmlspecialchars($category->tenDanhMuc) : 'Tất cả sản phẩm' ?>
            </li>
        </ul>
    </div>
</div>

<main>
    <div class="container">
        <div class="page-header">
            <h1 class="page-title-collection">
                <?= isset($category) ? htmlspecialchars($category->tenDanhMuc) : 'Tất cả sản phẩm'; ?>
            </h1>
            <div class="sorting">
                <label for="sort-select">Sắp xếp:</label>
                <select id="sort-select">
                    <option>Tên A → Z</option>
                    <option>Tên Z → A</option>
                    <option>Giá thấp đến cao</option>
                    <option>Giá cao đến thấp</option>
                    <option>Mới nhất</option>
                </select>
            </div>
        </div>
        <!-- Toast container (nếu cần hiển thị thông báo) -->
        <div id="toast-container"></div>

        <div class="contain-colections">
            <!-- Sidebar lọc theo giá sản phẩm -->
            <aside>
                <p>Mức giá</p>
                <div class="category-row">
                    <div class="col">
                        <input type="checkbox" id="price-0-200000" name="price-range" value="0-200000">
                        <label for="price-0-200000">0 - 200,000₫</label>
                    </div>
                    <div class="col">
                        <input type="checkbox" id="price-200000-500000" name="price-range" value="200000-500000">
                        <label for="price-200000-500000">200,000₫ - 500,000₫</label>
                    </div>
                    <div class="col">
                        <input type="checkbox" id="price-500000-1000000" name="price-range" value="500000-1000000">
                        <label for="price-500000-1000000">500,000₫ - 1,000,000₫</label>
                    </div>
                    <div class="col">
                        <input type="checkbox" id="price-1000000-5000000" name="price-range" value="1000000-5000000">
                        <label for="price-1000000-5000000">1,000,000₫ - 5,000,000₫</label>
                    </div>
                    <div class="col">
                        <input type="checkbox" id="price-above-5000000" name="price-range" value="above-5000000">
                        <label for="price-above-5000000">Giá trên 5,000,000₫</label>
                    </div>
                </div>
            </aside>

            <!-- Khu vực hiển thị sản phẩm -->
            <section class="featured-products">
                <div class="container">
                    <div class="products-grid" id="productsGrid">
                        <!-- Các thẻ sản phẩm sẽ được tạo bằng JS -->
                    </div>
                </div>
                <div class="pagination">
                    <!-- Các nút trang được tạo động -->
                </div>
            </section>
        </div>
    </div>
</main>

<script>
    // Hàm chuyển đổi chuỗi thành slug (viết thường, loại bỏ khoảng trắng)
    function slugify(text) {
        return text.toString().toLowerCase().trim().replace(/\s+/g, '-');
    }

    document.addEventListener('DOMContentLoaded', function () {
        // Khai báo biến dùng chung
        const productsGrid = document.getElementById('productsGrid');
        const sortSelect = document.getElementById('sort-select');
        const priceCheckboxes = document.querySelectorAll('input[name="price-range"]');
        const paginationContainer = document.querySelector('.pagination');
        const dropdownItems = document.querySelectorAll('.dropdown-menu a.dropdown-item');
        const productLink = document.querySelector('.product-link'); // Phần tử Sản phẩm

        const itemsPerPage = 16;
        let currentPage = 1;
        let allProducts = [];
        let filteredProducts = [];

        // Mapping giữa slug và tên danh mục hiển thị
        const categoryMapping = {
            'labubu': 'Labubu',
            'babythree': 'BabyThree',
            'lego': 'Lego',
            'mo-hinh-anime': 'Mô Hình Anime'
        };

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
            img.src = product.images ? product.images.main : 'app/uploads/products/default.png';
            img.alt = product.tenSanPham;
            imageContainer.appendChild(img);

            const overlay = document.createElement('div');
            overlay.className = 'overlay-buttons';

            const btnCart = document.createElement('button');
            btnCart.setAttribute('aria-label', 'Thêm vào giỏ hàng');
            btnCart.innerHTML = `
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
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
            if (product.originalPrice) {
                priceEl.innerHTML = `
                    <span class="price">${formatPrice(product.gia)}</span>
                    <span class="original-price">${formatPrice(product.originalPrice)}</span>
                `;
            } else {
                priceEl.innerHTML = `<span class="price">${formatPrice(product.gia)}</span>`;
            }
            info.appendChild(priceEl);
            card.appendChild(info);
            return card;
        }

        function formatPrice(price) {
            return new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' })
                .format(price)
                .replace('₫', 'đ');
        }

        // Hàm khởi tạo sản phẩm từ dữ liệu PHP
        function initializeProducts(products) {
            allProducts = products;
            filteredProducts = [...allProducts];
            applyCurrentSort();
            updateDisplay();
        }

        // Hàm render danh sách sản phẩm
        function renderProducts(productsToShow) {
            productsGrid.innerHTML = '';
            if (productsToShow.length === 0) {
                const message = document.createElement('div');
                message.className = 'no-products-message';
                message.textContent = 'Không tìm thấy sản phẩm nào.';
                productsGrid.appendChild(message);
            } else {
                productsToShow.forEach(product => {
                    const card = createProductCard(product);
                    productsGrid.appendChild(card);
                });
            }
        }

        function updateDisplay() {
            const start = (currentPage - 1) * itemsPerPage;
            const end = start + itemsPerPage;
            renderProducts(filteredProducts.slice(start, end));
            updatePagination();
        }

        function updatePagination() {
            if (!paginationContainer) return;
            paginationContainer.innerHTML = '';
            const totalPages = Math.ceil(filteredProducts.length / itemsPerPage);
            if (totalPages <= 1) return;

            const prevButton = document.createElement('button');
            prevButton.innerHTML = '&laquo;';
            prevButton.disabled = currentPage === 1;
            prevButton.addEventListener('click', () => {
                if (currentPage > 1) { currentPage--; updateDisplay(); }
            });
            paginationContainer.appendChild(prevButton);

            for (let i = 1; i <= totalPages; i++) {
                const pageButton = document.createElement('button');
                pageButton.textContent = i;
                pageButton.className = i === currentPage ? 'active' : '';
                pageButton.addEventListener('click', () => { currentPage = i; updateDisplay(); });
                paginationContainer.appendChild(pageButton);
            }

            const nextButton = document.createElement('button');
            nextButton.innerHTML = '&raquo;';
            nextButton.disabled = currentPage === totalPages;
            nextButton.addEventListener('click', () => {
                if (currentPage < totalPages) { currentPage++; updateDisplay(); }
            });
            paginationContainer.appendChild(nextButton);
        }

        // Hàm sắp xếp sản phẩm dựa trên lựa chọn trong dropdown
        function applyCurrentSort() {
            const sortValue = sortSelect.value;
            switch (sortValue) {
                case 'Tên A → Z':
                    filteredProducts.sort((a, b) => a.tenSanPham.localeCompare(b.tenSanPham));
                    break;
                case 'Tên Z → A':
                    filteredProducts.sort((a, b) => b.tenSanPham.localeCompare(a.tenSanPham));
                    break;
                case 'Giá thấp đến cao':
                    filteredProducts.sort((a, b) => a.gia - b.gia);
                    break;
                case 'Giá cao đến thấp':
                    filteredProducts.sort((a, b) => b.gia - a.gia);
                    break;
                case 'Mới nhất':
                    filteredProducts.sort((a, b) => b.id - a.id);
                    break;
            }
        }

        // Hàm lọc sản phẩm theo danh mục dựa trên slug
        function filterProductsByCategory(categorySlug) {
            filteredProducts = allProducts.filter(product => slugify(product.category_name) === categorySlug);
            currentPage = 1;
            applyCurrentSort();
            updateDisplay();
        }

        // Hàm lọc theo giá (checkbox)
        function filterProductsByPrice(selectedRanges) {
            if (selectedRanges.length === 0) {
                filteredProducts = [...allProducts];
            } else {
                filteredProducts = allProducts.filter(product => {
                    return selectedRanges.some(range => {
                        if (range === 'above-5000000') {
                            return product.gia > 5000000;
                        }
                        const [min, max] = range.split('-').map(Number);
                        return product.gia >= min && product.gia <= max;
                    });
                });
            }
            currentPage = 1;
            applyCurrentSort();
            updateDisplay();
        }

        // Đăng ký sự kiện cho dropdown sắp xếp
        if (sortSelect) {
            sortSelect.addEventListener('change', () => {
                applyCurrentSort();
                currentPage = 1;
                updateDisplay();
            });
        }

        // Đăng ký sự kiện cho checkbox lọc theo giá
        priceCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', function () {
                const selectedRanges = Array.from(document.querySelectorAll('input[name="price-range"]:checked'))
                    .map(cb => cb.value);
                filterProductsByPrice(selectedRanges);
            });
        });

        // Xử lý sự kiện cho dropdown-item (lọc theo danh mục cụ thể)
        dropdownItems.forEach(item => {
            item.addEventListener('click', function (e) {
                e.preventDefault();
                const categorySlug = this.getAttribute('data-category');
                // Điều hướng đến trang sản phẩm với query parameter category
                window.location.href = `/DA_ADMIN_TEST/san-pham?category=${categorySlug}`;
            });
        });

        // Sự kiện cho product-link: luôn load TẤT CẢ sản phẩm
        if (productLink) {
            productLink.addEventListener('click', function (e) {
                e.preventDefault();
                window.location.href = '/DA_ADMIN_TEST/san-pham?category=all';
            });
        }

        // Khi trang sản phẩm load, đọc query parameter 'category'
        const urlParams = new URLSearchParams(window.location.search);
        const selectedCategory = urlParams.get('category') || 'all';

        if (selectedCategory === 'all') {
            document.querySelector('.page-title-collection').textContent = 'Tất cả sản phẩm';
            const breadcrumbItems = document.querySelectorAll('.breadcrumb ul li');
            breadcrumbItems[breadcrumbItems.length - 1].textContent = 'Tất cả sản phẩm';
            filteredProducts = [...allProducts];
            currentPage = 1;
            applyCurrentSort();
            updateDisplay();
        } else {
            const categoryName = categoryMapping[selectedCategory] || 'Tất cả sản phẩm';
            document.querySelector('.page-title-collection').textContent = categoryName;
            const breadcrumbItems = document.querySelectorAll('.breadcrumb ul li');
            breadcrumbItems[breadcrumbItems.length - 1].textContent = categoryName;
            filterProductsByCategory(selectedCategory);
        }

        // Lấy dữ liệu sản phẩm từ PHP (nếu có)
        <?php if (isset($products) && !empty($products)): ?>
            const initialProducts = <?php echo json_encode($products); ?>;
            initializeProducts(initialProducts);
        <?php endif; ?>

        // Cho phép gọi các hàm ngoài (nếu cần)
        window.ProductManager = {
            initializeProducts,
            handleAddToCart,
            handleAddToWishlist,
            filterProductsByPrice,
            filterProductsByCategory
        };
    });
</script>

<?php include 'app/views/templates/footer.php'; ?>
