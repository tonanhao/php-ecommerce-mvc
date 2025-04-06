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
            <form id="loginFormElement">
                <div class="form-group">
                    <label for="loginUserName">Tên đăng nhập:</label>
                    <input type="text" name="tenDangNhap" id="loginUserName" placeholder="Nhập tên đăng nhập" required>
                </div>
                <div class="form-group">
                    <label for="loginPassword">Mật khẩu:</label>
                    <div class="password-input">
                        <input type="password" name="matKhau" id="loginPassword" placeholder="Nhập mật khẩu" required>
                        <button type="button" class="toggle-password">
                            <i class="material-icons">visibility_off</i>
                        </button>
                    </div>
                </div>
                <div class="form-options">
                    <div class="remember-me">
                        <input type="checkbox" name="rememberMe" id="rememberMe">
                        <label for="rememberMe">Ghi nhớ đăng nhập</label>
                    </div>
                    <button type="button" id="forgotPasswordBtn">Quên mật khẩu?</button>
                </div>
                <button type="submit" class="auth-btn">Đăng nhập</button>
            </form>
            <div id="loginResponse"></div>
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
            <form id="registerFormElement">
                <div class="form-group">
                    <label for="regTenDangNhap">Tên đăng nhập: <span class="required">*</span></label>
                    <input type="text" name="tenDangNhap" id="regTenDangNhap" placeholder="Tên đăng nhập" required>
                </div>
                <div class="form-group">
                    <label for="regHoTen">Họ và tên: <span class="required">*</span></label>
                    <input type="text" name="hoTen" id="regHoTen" placeholder="Họ và tên" required>
                </div>
                <div class="form-group">
                    <label for="regNgaySinh">Ngày sinh: <span class="required">*</span></label>
                    <input type="date" name="ngaySinh" id="regNgaySinh">
                </div>
                <div class="form-group">
                    <label for="regDiaChi">Địa chỉ: <span class="required">*</span></label>
                    <input type="text" name="diaChi" id="regDiaChi" placeholder="Địa chỉ">
                </div>
                <div class="form-group">
                    <label for="regSoDienThoai">Số điện thoại: <span class="required">*</span></label>
                    <input type="tel" name="soDienThoai" id="regSoDienThoai" placeholder="Số điện thoại" required>
                </div>
                <div class="form-group">
                    <label for="regEmail">Email: <span class="required">*</span></label>
                    <input type="email" name="email" id="regEmail" placeholder="Email" required>
                </div>
                <div class="form-group">
                    <label for="regMatKhau">Mật khẩu: <span class="required">*</span></label>
                    <div class="password-input">
                        <input type="password" name="matKhau" id="regMatKhau" placeholder="Mật khẩu" required>
                        <button type="button" class="toggle-password">
                            <i class="material-icons">visibility_off</i>
                        </button>
                    </div>
                </div>
                <!-- <div class="form-group">
                    <label for="regAnhDaiDien">Ảnh đại diện:</label>
                    <input type="file" name="anhDaiDien" id="regAnhDaiDien" accept="image/*">
                </div> -->
                <div class="form-options">
                    <div class="remember-me">
                        <input type="checkbox" id="agreeTerms" required>
                        <label for="agreeTerms">
                            Tôi đồng ý với <a href="#">Điều khoản dịch vụ</a> và <a href="#">Chính sách bảo mật</a>
                        </label>
                    </div>
                </div>
                <button type="submit" class="auth-btn">Đăng ký</button>
            </form>
            <div id="registerResponse"></div>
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
            <form id="forgotPasswordFormElement">
                <div class="form-group">
                    <label for="forgotEmail">
                        Vui lòng nhập email đã đăng ký để đặt lại mật khẩu. <span class="required">*</span>
                    </label>
                    <input type="email" name="email" id="forgotEmail" placeholder="Nhập email của bạn" required>
                </div>
                <button type="submit" class="auth-btn">Gửi yêu cầu</button>
                <button type="button" class="back-to-login">Quay lại đăng nhập</button>
            </form>
            <div id="forgotPasswordResponse"></div>
        </div>
    </div>
</div>