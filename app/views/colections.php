<?php include 'app/views/templates/header.php'; ?>

<div class="breadcrumb">
    <div class="container">
        <ul>
            <li><a href="index.html">Trang chủ</a></li>
            <li><a href="/danh-muc">Danh mục</a></li>
            <li>
                <?php 
                // Hiển thị tên danh mục nếu có, ngược lại hiển thị "Tất cả sản phẩm"
                echo isset($category) ? htmlspecialchars($category->tenDanhMuc) : 'Tất cả sản phẩm'; 
                ?>
            </li>
        </ul>
    </div>
</div>
<main>
    <div class="container">
        <div class="page-header">
            <h1 class="page-title-collection">
                <?php 
                echo isset($category) ? htmlspecialchars($category->tenDanhMuc) : 'Tất cả sản phẩm'; 
                ?>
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
            <!-- Sidebar danh mục sản phẩm -->
            <aside>
                <p>Danh mục sản phẩm</p>
                <div class="category-row">
                    <!-- Radio mặc định: Tất cả -->
                    <div class="col">
                        <input type="radio" id="all" name="danh-muc-sanpham" value="all" checked>
                        <label for="all">Tất cả</label>
                    </div>
                    <!-- Danh sách danh mục động -->
                    <?php foreach ($categories as $cat): ?>
                        <div class="col">
                            <input type="radio" id="category-<?php echo $cat->id; ?>" name="danh-muc-sanpham"
                                   value="<?php echo strtolower(str_replace(' ', '', $cat->tenDanhMuc)); ?>"
                                   <?php if(isset($category) && $category->id == $cat->id) echo 'checked'; ?>>
                            <label for="category-<?php echo $cat->id; ?>">
                                <?php echo htmlspecialchars($cat->tenDanhMuc); ?>
                            </label>
                        </div>
                    <?php endforeach; ?>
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
document.addEventListener('DOMContentLoaded', function () {
    const productsGrid = document.getElementById('productsGrid');
    const sortSelect = document.getElementById('sort-select');
    const categoryRadios = document.querySelectorAll('input[name="danh-muc-sanpham"]');
    const paginationContainer = document.querySelector('.pagination');

    const itemsPerPage = 16;
    let currentPage = 1;
    let allProducts = [];
    let filteredProducts = [];

    // Mapping giữa giá trị radio (slug) và tên danh mục trong CSDL
    const categoryMapping = {
        'labubu': 'Labubu',
        'babythree': 'BabyThree',
        'lego': 'Lego',
        'môhìnhanime': 'Mô Hình Anime'
    };

    // Nếu có dropdown-menu (nếu hiển thị ở nơi khác) thì xử lý click cho dropdown
    // const dropdownItems = document.querySelectorAll('.dropdown-menu a.dropdown-item');
    // dropdownItems.forEach(item => {
    //     item.addEventListener('click', function (e) {
    //         e.preventDefault();
    //         const categorySlug = this.dataset.category;
    //         filterByCategory(categorySlug);
    //     });
    // });

    const dropdownItems = document.querySelectorAll('.dropdown-menu a.dropdown-item');
        dropdownItems.forEach(item => {
        item.addEventListener('click', function (e) {
            // Lưu lại giá trị lọc vào localStorage
            const categorySlug = this.dataset.category;
            localStorage.setItem('selectedCategory', categorySlug);
            // Cho phép chuyển hướng
    });
});
    document.addEventListener('DOMContentLoaded', function () {
    const selectedCategory = localStorage.getItem('selectedCategory');
        if (selectedCategory) {
            filterByCategory(selectedCategory);
            // Nếu cần, xóa bỏ giá trị sau khi áp dụng
            localStorage.removeItem('selectedCategory');
    }
});


    // Khởi tạo sản phẩm từ dữ liệu ban đầu (truyền từ controller qua biến PHP)
    function initializeProducts(products) {
        allProducts = products;
        filteredProducts = [...products];
        applyCurrentSort();
        updateDisplay();
    }

    function createProductCard(product) {
        const card = document.createElement('div');
        card.className = 'product-card';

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
        btnCart.addEventListener('click', function (e) {
            e.stopPropagation();
            handleAddToCart(product.id);
        });
        overlay.appendChild(btnCart);

        const btnWishlist = document.createElement('button');
        btnWishlist.setAttribute('aria-label', 'Yêu thích');
        btnWishlist.innerHTML = `
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                 stroke-linecap="round" stroke-linejoin="round">
                <path d="M20.84 4.61c-1.54-1.42-3.95-1.61-5.66-.39L12 6.09l-3.18-1.87C7.11 3.92 4.7 4.09 3.16 5.52c-2.18 2.02-2.26 5.39-.18 7.56l7.27 7.28c.39.39 1.02.39 1.41 0l7.27-7.28c2.08-2.17 2-5.54-.18-7.56z"></path>
            </svg>
        `;
        btnWishlist.addEventListener('click', function (e) {
            e.stopPropagation();
            handleAddToWishlist(product.id, btnWishlist);
        });
        overlay.appendChild(btnWishlist);

        const linkView = document.createElement('a');
        linkView.href = `/san-pham/chi-tiet/${product.id}`;
        linkView.setAttribute('aria-label', 'Xem chi tiết');
        linkView.innerHTML = `
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                 stroke-linecap="round" stroke-linejoin="round">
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

        // Hiển thị tên danh mục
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

    function handleAddToCart(productId) {
        fetch('/api/cart/add', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ productId, quantity: 1 })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const product = allProducts.find(p => p.id == productId);
                showToast("Thêm vào giỏ hàng thành công", `${product.tenSanPham} đã được thêm vào giỏ hàng.`);
                const cartBadge = document.querySelector('.cart-badge');
                if (cartBadge) {
                    cartBadge.textContent = data.cartCount;
                    cartBadge.style.display = 'block';
                }
            } else {
                showToast("Lỗi", data.message || "Không thể thêm sản phẩm vào giỏ hàng.");
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast("Lỗi", "Đã xảy ra lỗi khi thêm vào giỏ hàng.");
        });
    }

    function handleAddToWishlist(productId, btnWishlist) {
        fetch('/api/wishlist/toggle', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ productId })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const product = allProducts.find(p => p.id == productId);
                if (data.added) {
                    btnWishlist.classList.add('wishlist-active');
                    showToast("Đã thêm vào danh sách yêu thích", `${product.tenSanPham} đã được thêm vào danh sách yêu thích.`);
                } else {
                    btnWishlist.classList.remove('wishlist-active');
                    showToast("Đã xóa khỏi danh sách yêu thích", `${product.tenSanPham} đã được xóa khỏi danh sách yêu thích.`);
                }
            } else {
                showToast("Lỗi", data.message || "Không thể cập nhật danh sách yêu thích.");
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast("Lỗi", "Đã xảy ra lỗi khi cập nhật danh sách yêu thích.");
        });
    }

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

    // Hàm lọc sản phẩm theo danh mục dựa trên slug (dùng cho cả radio và dropdown)
    function filterByCategory(categorySlug) {
        if (categorySlug === 'all') {
            filteredProducts = [...allProducts];
        } else {
            // So sánh dựa trên mapping để tìm tên danh mục chính xác
            const expectedCategory = categoryMapping[categorySlug];
            filteredProducts = allProducts.filter(product => product.category_name === expectedCategory);
        }
        currentPage = 1;
        applyCurrentSort();
        updateDisplay();
    }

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

    // Đăng ký sự kiện cho sắp xếp và lọc danh mục (radio)
    if (sortSelect) {
        sortSelect.addEventListener('change', () => {
            applyCurrentSort();
            currentPage = 1;
            updateDisplay();
        });
    }

    categoryRadios.forEach(radio => {
        radio.addEventListener('change', (e) => {
            const categorySlug = e.target.value;
            filterByCategory(categorySlug);
        });
    });

    // Lấy dữ liệu sản phẩm từ PHP (controller) nếu có
    <?php if (isset($products) && !empty($products)): ?>
        const initialProducts = <?php echo json_encode($products); ?>;
        initializeProducts(initialProducts);
    <?php endif; ?>

    // Cho phép gọi ngoài nếu cần
    window.ProductManager = {
        initializeProducts,
        filterByCategory,
        handleAddToCart,
        handleAddToWishlist
    };
});
</script>

<?php include 'app/views/templates/footer.php'; ?>
