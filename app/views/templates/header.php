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
        .product-info>h4{
            display: none;
        }
    </style>
</head>

<body>
    <div class="announcement">
        WEBSITE CHÍNH THỨC CỦA PLAYHOUSE
        <button class="close-btn" onclick="this.parentElement.style.display='none'">&times;</button>
    </div>
    <!-- Header -->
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
                    <a href="index.html"><img src="/DA_ADMIN_TEST/app/assets/images/Logo_PlayHouse.gif" alt="PlayHouse Logo"></a>
                </div>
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
                                    <a href="#" class="dropdown-item">bb3</a>
                                    <a href="#" class="dropdown-item">labubu</a>
                                    <a href="#" class="dropdown-item">lego</a>
                                    <a href="#" class="dropdown-item">origami</a>
                                    <a href="#" class="dropdown-item">mô hình</a>
                                    <a href="#" class="dropdown-item">lol tuân</a>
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
                    <a href="#" class="dropdown-item">Đồ chơi mô hình</a>
                    <a href="#" class="dropdown-item">Gấu bông</a>
                    <a href="#" class="dropdown-item">Phụ kiện</a>
                    <a href="#" class="dropdown-item">Đồ trang trí</a>
                    <a href="#" class="dropdown-item">Quà tặng</a>
                    <a href="#" class="dropdown-item">Sản phẩm mới</a>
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
                <a href="index.html"><img src="/DA_ADMIN_TEST/app/assets/images/Logo_PlayHouse.gif" alt="PlayHouse Logo"></a>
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