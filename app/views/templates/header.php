<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PlayHouse - Website</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Ví dụ: Bao gồm SweetAlert2 CSS & JS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/tailwindcss/2.2.19/tailwind.min.js"></script> -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
    <link rel="stylesheet" href="/DA_Admin_test/app/assets/css/style.css">
    <link rel="stylesheet" href="/DA_Admin_test/app/assets/css/footer.css">
    <link rel="stylesheet" href="/DA_Admin_test/app/assets/css/search.css">
    <link rel="stylesheet" href="/DA_Admin_test/app/assets/css/login.css">
    <link rel="stylesheet" href="/DA_Admin_test/app/assets/css/home-main-1.css">
    <link rel="stylesheet" href="/DA_Admin_test/app/assets/css/home-main-2.css">
    <link rel="stylesheet" href="/DA_Admin_test/app/assets/css/home-main-3.css">
    <link rel="stylesheet" href="/DA_Admin_test/app/assets/css/colections.css">
    <link rel="stylesheet" href="/DA_Admin_test/app/assets/css/contact.css">
    <link rel="stylesheet" href="/DA_Admin_test/app/assets/css/pay.css">
    <link rel="stylesheet" href="/DA_Admin_test/app/assets/css/introduce.css">
    <link rel="stylesheet" href="/DA_Admin_test/app/assets/css/cart.css">
    <link rel="stylesheet" href="/DA_Admin_test/app/assets/css/product-details.css">
    <link rel="stylesheet" href="/DA_Admin_test/app/assets/css/check-order.css">
    <link rel="stylesheet" href="/DA_Admin_test/app/assets/css/wishlist.css">
    <style>
        .product-info>h4 {
            display: none;
        }

        .contain-colections {
            display: grid;
            grid-template-columns: 20% 80%;
            margin-bottom: 40px;
            gap: 20px;
        }

        .col {
            display: flex;
            align-items: center;
            transition: all 0.3s ease;
            text-wrap: nowrap;
        }

        /* CSS3 cho sidebar */
        aside {
            border-radius: 8px;
            padding: 10px;
            width: 200px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        aside p {
            font-size: 18px;
            font-weight: bold;
            color: #333;
            margin-bottom: 15px;
            padding-bottom: 8px;
            border-bottom: 2px solid #e0e0e0;
        }

        .category-row {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }


        .col:hover {
            transform: translateX(5px);
        }

        /* Custom radio buttons */
        .col input[type="checkbox"] {
            display: none !important;
        }

        .col label {
            position: relative;
            padding-left: 30px;
            cursor: pointer;
            font-size: 16px;
            color: #555;
            transition: color 0.3s ease;
        }

        .col label::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 18px;
            height: 18px;
            border: 2px solid #ddd;
            border-radius: 20%;
            transition: all 0.3s ease;
        }

        .col input[type="checkbox"]:checked+label {
            color: #20B2AA;
            font-weight: 600;
        }

        .col input[type="checkbox"]:checked+label::before {
            border-color: #20B2AA;
            background-color: #fff;
        }

        .col input[type="checkbox"]:checked+label::after {
            content: '';
            position: absolute;
            left: 5px;
            top: 50%;
            transform: translateY(-50%);
            width: 10px;
            height: 10px;
            border-radius: 20%;
            background-color: #20B2AA;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            aside {
                width: 100%;
            }

            .category-row {
                flex-direction: row;
                flex-wrap: wrap;
                gap: 10px;
            }

            .col {
                width: calc(50% - 5px);
            }

            .pagination button {
                width: 35px;
                height: 35px;
                font-size: 12px;
            }
        }

        .tet {
            display: none;
        }

        :root {
            --primary-color: #4CAF50;
            --secondary-color: #45a049;
            --accent-color: #f8f8f8;
            --text-color: #333;
            --border-color: #ddd;
        }

        .order-confirmation {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 30px;
            margin: 40px auto;
            text-align: center;
        }

        .confirmation-header {
            margin-bottom: 30px;
        }

        .confirmation-icon {
            width: 80px;
            height: 80px;
            background-color: var(--primary-color);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }

        .confirmation-icon svg {
            width: 40px;
            height: 40px;
            fill: white;
        }

        .confirmation-header>h1 {
            color: var(--primary-color);
            font-size: 28px;
            margin-bottom: 10px;
        }

        /* .order-details {
            margin: 30px 0;
            padding: 20px;
            background-color: var(--accent-color);
            border-radius: 8px;
            text-align: left;
        }
        
        .order-id {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 15px;
            color: var(--text-color);
            border-bottom: 1px solid var(--border-color);
            padding-bottom: 15px;
        } */

        .thank-you-message {
            margin: 20px 0;
            font-size: 16px;
            line-height: 1.6;
        }

        .next-steps {
            margin: 30px 0;
        }

        .buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 30px;
        }

        .btn {
            display: inline-block;
            padding: 12px 24px;
            border-radius: 4px;
            text-decoration: none;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background-color: var(--primary-color);
            color: white;
            border: none;
        }

        .btn-primary:hover {
            background-color: var(--secondary-color);
            transform: translateY(-2px);
        }

        .btn-secondary {
            background-color: white;
            color: var(--primary-color);
            border: 2px solid var(--primary-color);
        }

        .btn-secondary:hover {
            background-color: #f0f0f0;
            transform: translateY(-2px);
        }

        .animation-container {
            /* height: 100px; */
            margin: 20px 0;
            overflow: hidden;
        }

        @media (max-width: 768px) {

            .order-confirmation {
                padding: 20px;
                margin: 20px auto;
            }

            .buttons {
                flex-direction: column;
                gap: 10px;
            }

            .confirmation-header>h1 {
                font-size: 24px;
            }
        }

        /* Màu cơ bản của nút wishlist */
        .overlay-buttons button[aria-label="Yêu thích"] svg {
            stroke: #333;
            fill: none;
            transition: stroke 0.3s;
        }

        /* Khi đã được thêm vào wishlist (màu đỏ) */
        .overlay-buttons button[aria-label="Yêu thích"].wishlist-active svg {
            stroke: red;
        }

        .btn-remove-coupon {
            padding: 8px 12px;
            background-color: #ff5252;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin-left: 5px;
        }

        .btn-remove-coupon:hover {
            background-color: #ff1a1a;
        }

        /* Kết quả tìm thấy */
        .check-order-search-results.found {
            display: flex;
        }

        .tt {
            padding: 5px 7px;
            background-color: rgba(36, 150, 221, 0.66);
            border-radius: 10px;
            color: white;
            font-size: 14px;
        }

        .inventory-status {
            margin-top: 20px;
            display: inline-flex;
            align-items: center;
            font-size: 16px;
        }

        .inventory-status>i {
            margin-right: 5px;
            font-size: 20px;
        }

        .wishlist-btn {
            width: 48px;
            height: 40px;
            margin: auto;
        }

        .wishlist-btn>i {
            margin: auto;
        }

        /* Định vị cho dropdown */
        .dropdownAccount {
            position: relative;
            display: inline-block;
        }

        /* Ẩn menu dropdown theo mặc định */
        .dropdownAccount-content {
            display: none;
            position: absolute;
            background-color: #f9f9f9;
            min-width: 200px;
            left: 50%;
            transform: translateX(-50%);
            box-shadow: 0px 8px 16px rgba(0, 0, 0, 0.2);
            z-index: 1;
        }

        /* Các liên kết bên trong dropdown */
        .dropdownAccount-content a {
            color: #333;
            padding: 12px 16px;
            text-decoration: none;
            display: flex;
            /* Chuyển sang flexbox */
            align-items: center;
            /* Căn giữa icon và chữ */
            gap: 8px;
            /* Khoảng cách giữa icon và chữ */
        }

        .dropdownAccount-content>i {
            font-size: 16px;
            /* Kích thước icon */
            color: #333;
            /* Màu icon */
        }

        /* Hiệu ứng khi hover vào liên kết */
        .dropdownAccount-content a:hover {
            background-color: #f1f1f1;
        }

        /* Khi hover vào dropdown, hiển thị menu */
        .dropdownAccount:hover .dropdownAccount-content {
            display: block;
        }

        /* Tùy chỉnh thêm cho nút (nếu cần) */
        .icon-btn {
            background: none;
            border: none;
            cursor: pointer;
        }
        .user-avatar {
  width: 40px;
  height: 40px;
  object-fit: cover;
  border-radius: 50%;
}

    </style>
</head>

<body>
    <div class="announcement">
        WEBSITE CHÍNH THỨC CỦA PLAYHOUSE
        <button class="close-btn" onclick="this.parentElement.style.display='none'">&times;</button>
    </div>
    <!-- Header -->
    <?php
    // Include và lấy danh sách danh mục
    require_once('app/config/PlayHouseDBTest.php');
    require_once('app/models/CategoryModel.php');

    $db = (new Database())->getConnection();
    $categoryModel = new CategoryModel($db);
    $categories = $categoryModel->getCategories();
    ?>
    <header class="pc-header">
        <div class="container">
            <div class="header-top">
                <!-- Mobile Menu Button -->
                <div class="mobile-menu-btn" id="mobileMenuBtn">
                    <div class="bar"></div>
                    <div class="bar"></div>
                    <div class="bar"></div>
                </div>
                <div class="logo">
                    <a href="/DA_ADMIN_TEST/trang-chu"><img src="/DA_ADMIN_TEST/app/assets/images/Logo_PlayHouse.gif"
                            alt="PlayHouse Logo"></a>
                </div>
                <?php
                // Giả sử file slugify.php đã được include trước đó
                require_once 'app/helper/slugify.php';
                ?>
                <nav class="navbar">
                    <div class="navbar-content">
                        <div class="nav-links">
                            <div class="navbar-link"><a href="/DA_ADMIN_TEST/trang-chu">Trang chủ</a></div>
                            <div class="navbar-link"><a href="/DA_ADMIN_TEST/gioi-thieu">Giới thiệu</a></div>
                            <div class="nav-item">
                                <a href="/DA_ADMIN_TEST/san-pham?category=all" class="product-link">
                                    <svg class="lightning-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon>
                                    </svg>
                                    Sản phẩm
                                    <img src="/DA_ADMIN_TEST/app/assets/images/down-icon.png" alt="icon-down">
                                </a>
                                <div class="dropdown-menu">
                                    <?php foreach ($categories as $category): ?>
                                        <a href="/DA_ADMIN_TEST/san-pham?category=<?php echo slugify($category->tenDanhMuc); ?>"
                                            data-category="<?php echo slugify($category->tenDanhMuc); ?>"
                                            class="dropdown-item">
                                            <?php echo htmlspecialchars($category->tenDanhMuc); ?>
                                        </a>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            <div class="navbar-link"><a href="/DA_ADMIN_TEST/Contact">Liên hệ</a></div>
                            <div class="navbar-link"><a href="/DA_ADMIN_TEST/kiem-tra-don-hang">Kiểm tra đơn hàng</a>
                            </div>
                        </div>
                    </div>
                </nav>
                <nav class="icons">
                    <button class="icon-btn btn-search" id="toggleSearch" title="Tìm kiếm">
                        <img src="/DA_ADMIN_TEST/app/assets/images/search.png" alt="Search">
                    </button>
                    <div class="dropdownAccount">
                        <button class="icon-btn" id="userBtnHeader" title="Tài khoản">
                            <img src="<?php echo isset($user->anhDaiDien) && !empty($user->anhDaiDien) ? $user->anhDaiDien : '/DA_ADMIN_TEST/app/assets/images/user.png'; ?>"
                                alt="Avatar" onerror="this.src='/DA_ADMIN_TEST/app/assets/images/user.png'">
                        </button>
                        <div class="dropdownAccount-content">
                            <a href="/DA_ADMIN_TEST/account/profile">Thông tin cá nhân</a>
                            <a href="/DA_ADMIN_TEST/account/logout" id="logoutLink"><i class="material-icons">logout</i>
                                Đăng xuất</a>
                        </div>
                    </div>

                    <?php
                    require_once 'app/models/WishListModel.php';

                    $wishListModel = new WishListModel($db);

                    // Lấy userId, thay đổi nếu có cơ chế đăng nhập
                    $userId = isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : 1;

                    // Lấy số lượng sản phẩm trong wishlist
                    $wishlistCount = $wishListModel->getWishlistCount($userId);
                    ?>
                    <button class="icon-btn" title="Yêu thích">
                        <a href="/DA_ADMIN_TEST/yeu-thich"><img src="/DA_ADMIN_TEST/app/assets/images/heart.png"
                                alt="Heart"></a>
                        <span class="badge"><?= $wishlistCount ?></span>
                    </button>
                    <?php
                    // Giả sử bạn đã khởi tạo kết nối cơ sở dữ liệu $db và bắt đầu session
                    require_once 'app/models/CartModel.php';

                    $userId = isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : 1;
                    $cartModel = new CartModel($db);
                    $cartCount = $cartModel->countCartItems($userId);
                    ?>
                    <button class="icon-btn" title="Giỏ hàng">
                        <a href="/DA_ADMIN_TEST/gio-hang"><img src="/DA_ADMIN_TEST/app/assets/images/shopcart.png"
                                alt="Cart"></a>
                        <span class="badge">
                            <?= $cartCount ?>
                        </span>
                    </button>
                </nav>
            </div>
        </div>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                // Xử lý click cho product-link (nếu cần xử lý bổ sung)
                const productLink = document.querySelector('.product-link');
                if (productLink) {
                    productLink.addEventListener('click', function (e) {
                        // Không cần preventDefault nếu muốn dựa vào href tự chuyển hướng
                        window.location.href = productLink.getAttribute('href');
                    });
                }
                // Xử lý cho dropdown-item (nếu muốn chuyển hướng qua JS)
                const dropdownItems = document.querySelectorAll('.dropdown-menu a.dropdown-item');
                dropdownItems.forEach(item => {
                    item.addEventListener('click', function (e) {
                        window.location.href = this.getAttribute('href');
                    });
                });
            });

        </script>

    </header>
    <!-- Overlay for mobile menu -->
    <div class="mobileOverlay" id="mobileOverlay"></div>
    <!-- Mobile Navigation Menu - Side Drawer Style -->
    <div class="mobile-nav" id="mobileNav">
        <div class="mobile-nav-header">
            <img src="/DA_ADMIN_TEST/app/assets/images/white-user-toggle.png" alt="User">
            <div class="account-info" id="mobileAccountInfo">
                <h3>Tài khoản</h3>
                <p>Đăng nhập</p>
            </div>
        </div>
        <div class="nav-links">
            <a href="/DA_ADMIN_TEST/trang-chu"><i class="material-icons">home</i> Trang chủ</a>
            <a href="/DA_ADMIN_TEST/gioi-thieu"><i class="material-icons">info</i>Giới thiệu</a>
            <div class="nav-item">
                <a href="/DA_ADMIN_TEST/san-pham" class="product-link" id="mobileProductLink">
                    <i class="material-icons">shopping_bag</i>Sản phẩm
                    <span class="arrow">›</span>
                </a>
                <div class="dropdown-menu">
                    <?php foreach ($categories as $category): ?>
                        <a href="/DA_ADMIN_TEST/san-pham?category=<?php echo $category->id; ?>" class="dropdown-item">
                            <?php echo htmlspecialchars($category->tenDanhMuc); ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
            <a href="/DA_ADMIN_TEST/Contact"><i class="material-icons">headset_mic</i>Liên hệ</a>
            <a href="/DA_ADMIN_TEST/kiem-tra-don-hang"><i class="material-icons">local_shipping</i>Kiểm tra đơn hàng</a>
        </div>
    </div>
    <!-- Khối Tìm Kiếm Ẩn (Slide-down) -->
    <div class="overlay" id="overlay"></div>
    <div class="search-overlay" id="searchOverlay">
        <div class="search-overlay-content container">
            <!-- Logo bên trái (nếu bạn muốn lặp lại logo) -->
            <div class="logo">
                <a href="/DA_ADMIN_TEST/trang-chu"><img src="/DA_ADMIN_TEST/app/assets/images/Logo_PlayHouse.gif"
                        alt="PlayHouse Logo"></a>
            </div>

            <!-- Ô nhập search ở giữa -->
            <form class="search-box" action="/DA_ADMIN_TEST/product/search" method="GET">
                <div class="search-box">
                    <input type="text" id="searchInput" name="q" placeholder="" />
                    <button><img src="/DA_ADMIN_TEST/app/assets/images/search-white.png" alt="Search"></button>
                </div>
            </form>
            <!-- Icon bên phải (nếu cần) -->
            <div class="icons">
                <button class="icon-btn btn-search" id="toggleSearch" title="Tìm kiếm">
                    <img src="/DA_ADMIN_TEST/app/assets/images/search.png" alt="Search">
                </button>
                <div class="dropdownAccount">
                    <button class="icon-btn" id="userBtnOverlay" title="Tài khoản">
                        <img src="/DA_ADMIN_TEST/app/assets/images/user.png" alt="User">
                    </button>
                    <div class="dropdownAccount-content user2">
                        <a href="/DA_ADMIN_TEST/account/profile">Thông tin cá nhân</a>
                        <a href="/DA_ADMIN_TEST/account/logout" id="logoutLinkOver"><i class="material-icons">logout</i>
                            Đăng xuất</a>
                    </div>
                </div>
                <button class="icon-btn" title="Yêu thích">
                    <a href="/DA_ADMIN_TEST/yeu-thich"><img src="/DA_ADMIN_TEST/app/assets/images/heart.png"
                            alt="Heart"></a>
                    <span class="badge"><?= $wishlistCount ?></span>
                </button>
                <button class="icon-btn" title="Giỏ hàng">
                    <a href="cart.html"><img src="/DA_ADMIN_TEST/app/assets/images/shopcart.png" alt="Cart"></a>
                    <span class="badge"><?= $cartCount ?></span>
                </button>
            </div>
        </div>
    </div>
    <?php
    include 'app/views/auth.php';
    ?>