<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PlayHouse - Website</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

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
            height: 100px;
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
                    <a href="index.html"><img src="/DA_ADMIN_TEST/app/assets/images/Logo_PlayHouse.gif"
                            alt="PlayHouse Logo"></a>
                </div>
                <?php
                // Giả sử file slugify.php đã được include trước đó
                require_once 'app/helper/slugify.php';
                ?>
                <nav class="navbar">
                    <div class="navbar-content">
                        <div class="nav-links">
                            <div class="navbar-link"><a href="index.html">Trang chủ</a></div>
                            <div class="navbar-link"><a href="/DA_ADMIN_TEST/gioi-thieu">Giới thiệu</a></div>
                            <div class="nav-item">
                                <a href="/DA_ADMIN_TEST/san-pham" class="product-link">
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
                                        <a href="/DA_ADMIN_TEST/san-pham/<?php echo slugify($category->tenDanhMuc); ?>"
                                            data-category="<?php echo slugify($category->tenDanhMuc); ?>"
                                            class="dropdown-item">
                                            <?php echo htmlspecialchars($category->tenDanhMuc); ?>
                                        </a>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            <div class="navbar-link"><a href="contact.html">Liên hệ</a></div>
                            <div class="navbar-link"><a href="check-order.html">Kiểm tra đơn hàng</a></div>
                        </div>
                    </div>
                </nav>
                <nav class="icons">
                    <button class="icon-btn btn-search" id="toggleSearch" title="Tìm kiếm">
                        <img src="/DA_ADMIN_TEST/app/assets/images/search.png" alt="Search">
                    </button>
                    <button class="icon-btn" id="userBtnHeader" title="Tài khoản">
                        <img src="/DA_ADMIN_TEST/app/assets/images/user.png" alt="User">
                    </button>
                    <button class="icon-btn" title="Yêu thích">
                        <a href="wishlist.html"><img src="/DA_ADMIN_TEST/app/assets/images/heart.png" alt="Heart"></a>
                        <span class="badge">1</span>
                    </button>
                    <button class="icon-btn" title="Giỏ hàng">
                        <a href="cart.html"><img src="/DA_ADMIN_TEST/app/assets/images/shopcart.png" alt="Cart"></a>
                        <span class="badge">0</span>
                    </button>
                </nav>
            </div>
        </div>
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
            <a href="index.html"><i class="material-icons">home</i> Trang chủ</a>
            <a href="introduce.html"><i class="material-icons">info</i>Giới thiệu</a>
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
            <a href="contact.html"><i class="material-icons">headset_mic</i>Liên hệ</a>
            <a href="check-order.html"><i class="material-icons">local_shipping</i>Kiểm tra đơn hàng</a>
        </div>
    </div>
    <!-- Khối Tìm Kiếm Ẩn (Slide-down) -->
    <div class="overlay" id="overlay"></div>
    <div class="search-overlay" id="searchOverlay">
        <div class="search-overlay-content container">
            <!-- Logo bên trái (nếu bạn muốn lặp lại logo) -->
            <div class="logo">
                <a href="index.html"><img src="/DA_ADMIN_TEST/app/assets/images/Logo_PlayHouse.gif"
                        alt="PlayHouse Logo"></a>
            </div>

            <!-- Ô nhập search ở giữa -->
            <div class="search-box">
                <input type="text" id="searchInput" placeholder="" />
                <button><img src="/DA_ADMIN_TEST/app/assets/images/search-white.png" alt="Search"></button>
            </div>

            <!-- Icon bên phải (nếu cần) -->
            <div class="icons">
                <button class="icon-btn btn-search" id="toggleSearch" title="Tìm kiếm">
                    <img src="/DA_ADMIN_TEST/app/assets/images/search.png" alt="Search">
                </button>
                <button class="icon-btn" id="userBtnOverlay" title="Tài khoản">
                    <img src="/DA_ADMIN_TEST/app/assets/images/user.png" alt="User">
                </button>
                <button class="icon-btn" title="Yêu thích">
                    <a href="wishlist.html"><img src="/DA_ADMIN_TEST/app/assets/images/heart.png" alt="Heart"></a>
                    <span class="badge">1</span>
                </button>
                <button class="icon-btn" title="Giỏ hàng">
                    <a href="cart.html"><img src="/DA_ADMIN_TEST/app/assets/images/shopcart.png" alt="Cart"></a>
                    <span class="badge">0</span>
                </button>
            </div>
        </div>
    </div>
    <!-- Modal Login/Register -->
    <div class="auth-modal" id="authModal">
        <div class="auth-container">
            <button class="close-modal" id="closeAuthModal">&times;</button>

            <!-- Navigation Tabs -->
            <div class="auth-tabs">
                <button class="auth-tab active" data-tab="login">Đăng nhập</button>
                <button class="auth-tab" data-tab="register">Đăng ký</button>
            </div>

            <!-- Login Form -->
            <div class="auth-form active" id="loginForm">
                <h2>Đăng nhập</h2>
                <form>
                    <div class="form-group">
                        <label for="loginEmail">Email</label>
                        <input type="email" id="loginEmail" placeholder="Nhập email của bạn" required>
                    </div>
                    <div class="form-group">
                        <label for="loginPassword">Mật khẩu</label>
                        <div class="password-input">
                            <input type="password" id="loginPassword" placeholder="Nhập mật khẩu" required>
                            <button type="button" class="toggle-password">
                                <i class="material-icons">visibility_off</i>
                            </button>
                        </div>
                    </div>
                    <div class="form-options">
                        <div class="remember-me">
                            <input type="checkbox" id="rememberMe">
                            <label for="rememberMe">Ghi nhớ đăng nhập</label>
                        </div>
                        <button type="button" id="forgotPasswordBtn">Quên mật khẩu?</button>
                    </div>
                    <button type="submit" class="auth-btn">Đăng nhập</button>
                </form>
                <div class="social-login">
                    <p>Hoặc đăng nhập với</p>
                    <div class="social-buttons">
                        <button class="social-btn facebook">
                            <i class="material-icons">facebook</i>
                            Facebook
                        </button>
                        <button class="social-btn google">
                            <img src="/DA_ADMIN_TEST/app/assets/images/logo-gg.png" alt="Google">
                            Google
                        </button>
                    </div>
                </div>
            </div>

            <!-- Register Form -->
            <div class="auth-form" id="registerForm">
                <h2>Đăng ký</h2>
                <form>
                    <div class="form-group">
                        <label for="registerName">Họ <span class="required">*</span></label>
                        <input type="text" id="registerName" placeholder="Họ" required>
                    </div>
                    <div class="form-group">
                        <label for="registerName">Tên <span class="required">*</span></label>
                        <input type="text" id="registerName" placeholder="Tên" required>
                    </div>
                    <div class="form-group">
                        <label for="registerPhone">Số điện thoại <span class="required">*</span></label>
                        <input type="tel" id="registerPhone" placeholder="Số điện thoại" required>
                    </div>
                    <div class="form-group">
                        <label for="registerEmail">Email <span class="required">*</span></label>
                        <input type="email" id="registerEmail" placeholder="Email" required>
                    </div>
                    <div class="form-group">
                        <label for="registerPassword">Mật khẩu <span class="required">*</span></label>
                        <div class="password-input">
                            <input type="password" id="registerPassword" placeholder="Mật khẩu" required>
                            <button type="button" class="toggle-password">
                                <i class="material-icons">visibility_off</i>
                            </button>
                        </div>
                    </div>
                    <div class="form-options">
                        <div class="remember-me">
                            <input type="checkbox" id="agreeTerms" required>
                            <label for="agreeTerms">Tôi đồng ý với <a href="#">Điều khoản dịch vụ</a> và <a
                                    href="#">Chính sách bảo mật</a></label>
                        </div>
                    </div>
                    <button type="submit" class="auth-btn">Đăng ký</button>
                </form>
                <div class="social-login">
                    <p>Hoặc đăng ký với</p>
                    <div class="social-buttons">
                        <button class="social-btn facebook">
                            <i class="material-icons">facebook</i>
                            Facebook
                        </button>
                        <button class="social-btn google">
                            <img src="/DA_ADMIN_TEST/app/assets/images/logo-gg.png" alt="Google">
                            Google
                        </button>
                    </div>
                </div>
            </div>

            <!-- Forgot Password Form -->
            <div class="auth-form" id="forgotPasswordForm">
                <h2>Quên mật khẩu</h2>
                <!-- <p></p> -->
                <form>
                    <div class="form-group">
                        <label for="forgotEmail">Vui lòng nhập email đã đăng ký để đặt lại mật khẩu. <span
                                class="required">*</span></label>
                        <input type="email" id="forgotEmail" placeholder="Nhập email của bạn" required>
                    </div>
                    <button type="submit" class="auth-btn">Gửi yêu cầu</button>
                    <button type="button" class="back-to-login">Quay lại đăng nhập</button>
                </form>
            </div>
        </div>
    </div>