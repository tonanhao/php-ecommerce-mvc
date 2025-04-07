document.addEventListener('DOMContentLoaded', function() {
    // Elements
    const userBtn = document.getElementById('userBtnHeader');
    const userBtnOverlay = document.getElementById('userBtnOverlay');
    const userMobile = document.getElementById('mobileAccountBtn');
    const mobileAccountInfo = document.getElementById('mobileAccountInfo');
    const authModal = document.getElementById('authModal');
    const closeAuthModal = document.getElementById('closeAuthModal');
    const authTabs = document.querySelectorAll('.auth-tab');
    const authForms = document.querySelectorAll('.auth-form');
    const forgotPasswordBtn = document.getElementById('forgotPasswordBtn');
    const backToLoginBtn = document.querySelector('.back-to-login');
    const togglePasswordBtns = document.querySelectorAll('.toggle-password');
    
    function openAuthModal() {
        authModal.classList.add('active');
        document.body.style.overflow = 'hidden'; // Prevent scrolling when modal is open
    }
    // Open auth modal when user button is clicked
    userBtn.addEventListener('click', function() {
        authModal.classList.add('active');
        document.body.style.overflow = 'hidden'; // Prevent scrolling when modal is open
    });
    userBtnOverlay.addEventListener('click', function() {
        authModal.classList.add('active');
        document.body.style.overflow = 'hidden';
    });
    userMobile.addEventListener('click', function() {
        authModal.classList.add('active');
        document.body.style.overflow = 'hidden';
    });
    mobileAccountInfo.addEventListener('click', function() {
        authModal.classList.add('active');
        document.body.style.overflow = 'hidden';
    });
    
    
    // Close auth modal
    closeAuthModal.addEventListener('click', function() {
        authModal.classList.remove('active');
        document.body.style.overflow = '';
    });
    
    // Close modal when clicking outside
    authModal.addEventListener('click', function(e) {
        if (e.target === authModal) {
            authModal.classList.remove('active');
            document.body.style.overflow = '';
        }
    });
    
    // Tab switching
    authTabs.forEach(tab => {
        tab.addEventListener('click', function() {
            const targetTab = this.getAttribute('data-tab');
            // Remove active class from all tabs and forms
            authTabs.forEach(t => t.classList.remove('active'));
            authForms.forEach(f => f.classList.remove('active'));
            // Add active class to clicked tab and corresponding form
            this.classList.add('active');
            const targetForm = document.getElementById(targetTab + 'Form');
            targetForm.classList.add('active');
            // Reset forgot password form if switching back
            if (targetTab === 'login' || targetTab === 'register') {
                document.getElementById('forgotPasswordForm').classList.remove('active');
            }
        });
    });
    
    // Forgot password link
    forgotPasswordBtn.addEventListener('click', function() {
        authForms.forEach(f => f.classList.remove('active'));
        document.getElementById('forgotPasswordForm').classList.add('active');
    });
    
    // Back to login from forgot password
    backToLoginBtn.addEventListener('click', function() {
        authForms.forEach(f => f.classList.remove('active'));
        document.getElementById('loginForm').classList.add('active');
        // Update the tabs UI
        authTabs.forEach(t => t.classList.remove('active'));
        document.querySelector('[data-tab="login"]').classList.add('active');
    });
    
    // Toggle password visibility
    togglePasswordBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const passwordInput = this.parentElement.querySelector('input');
            const icon = this.querySelector('i');
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.textContent = 'visibility';
            } else {
                passwordInput.type = 'password';
                icon.textContent = 'visibility_off';
            }
        });
    });

    // --- VALIDATION HELPER FUNCTIONS ---
    function showError(input, message) {
        let errorSpan = input.parentElement.querySelector('.error-message');
        if (!errorSpan) {
            errorSpan = document.createElement('span');
            errorSpan.className = 'error-message';
            errorSpan.style.color = '#ff3333';
            errorSpan.style.fontSize = '12px';
            input.parentElement.appendChild(errorSpan);
        }
        errorSpan.textContent = message;
    }

    function clearError(input) {
        const errorSpan = input.parentElement.querySelector('.error-message');
        if (errorSpan) {
            errorSpan.textContent = '';
        }
    }

    // Validate Login Form
    function validateLoginForm() {
        const usernameInput = document.getElementById('loginUserName');
        const passwordInput = document.getElementById('loginPassword');
        let valid = true;
        
        if (!usernameInput.value.trim()) {
            showError(usernameInput, 'Vui lòng nhập tên đăng nhập.');
            valid = false;
        } else {
            clearError(usernameInput);
        }
        if (!passwordInput.value.trim()) {
            showError(passwordInput, 'Vui lòng nhập mật khẩu.');
            valid = false;
        } else {
            clearError(passwordInput);
        }
        return valid;
    }

    // Validate Register Form
    function validateRegisterForm() {
        const usernameInput = document.getElementById('regTenDangNhap');
        const fullNameInput = document.getElementById('regHoTen');
        const dobInput = document.getElementById('regNgaySinh');
        const addressInput = document.getElementById('regDiaChi');
        const phoneInput = document.getElementById('regSoDienThoai');
        const emailInput = document.getElementById('regEmail');
        const passwordInput = document.getElementById('regMatKhau');
        const agreeTerms = document.getElementById('agreeTerms');
        let valid = true;

        if (!usernameInput.value.trim()) {
            showError(usernameInput, 'Tên đăng nhập là bắt buộc.');
            valid = false;
        } else { clearError(usernameInput); }

        if (!fullNameInput.value.trim()) {
            showError(fullNameInput, 'Họ và tên là bắt buộc.');
            valid = false;
        } else { clearError(fullNameInput); }

        // Ngày sinh, địa chỉ có thể để trống tùy yêu cầu
        // Kiểm tra số điện thoại (ví dụ: 10-11 chữ số)
        const phoneRegex = /^\d{10,11}$/;
        if (!phoneInput.value.trim() || !phoneRegex.test(phoneInput.value.trim())) {
            showError(phoneInput, 'Số điện thoại không hợp lệ.');
            valid = false;
        } else { clearError(phoneInput); }

        // Email
        if (!emailInput.value.trim() || !emailInput.checkValidity()) {
            showError(emailInput, 'Email không hợp lệ.');
            valid = false;
        } else { clearError(emailInput); }

        // Kiểm tra mật khẩu:
        // - Tối thiểu 6 ký tự
        // - Ít nhất 1 chữ in hoa, 1 chữ số và 1 ký tự đặc biệt
        const password = passwordInput.value.trim();
        const passwordRegex = /^(?=.*[A-Z])(?=.*\d)(?=.*[!@#$%^&*()_+\-=[\]{};':"\\|,.<>/?]).{6,}$/;
        if (!password || !passwordRegex.test(password)) {
            showError(passwordInput, 'Mật khẩu phải có ít nhất 6 ký tự, chứa 1 chữ in hoa, 1 số và 1 ký tự đặc biệt.');
            valid = false;
        } else { 
            clearError(passwordInput); 
        }
        if (!agreeTerms.checked) {
            showError(agreeTerms, 'Bạn phải đồng ý với điều khoản dịch vụ.');
            valid = false;
        } else { clearError(agreeTerms); }

        return valid;
    }

    // Validate Forgot Password Form
    function validateForgotPasswordForm() {
        const emailInput = document.getElementById('forgotEmail');
        let valid = true;
        if (!emailInput.value.trim() || !emailInput.checkValidity()) {
            showError(emailInput, 'Vui lòng nhập email hợp lệ.');
            valid = false;
        } else { clearError(emailInput); }
        return valid;
    }   
    // Hàm hiển thị thông báo (sử dụng trong login và các form khác)
    function showMessage(formId, message, isSuccess) {
        const existing = document.querySelector(`#${formId} .form-message`);
        if (existing) existing.remove();
        const div = document.createElement('div');
        div.className = 'form-message';
        div.style.color = isSuccess ? '#4CAF50' : '#ff3333';
        div.style.marginTop = '15px';
        div.style.fontSize = '14px';
        div.style.textAlign = 'center';
        div.textContent = message;
        document.querySelector(`#${formId} form`).appendChild(div);
        setTimeout(() => { div.remove(); }, 3000);
    }    
    // Hàm chuyển file thành Base64 (cho ảnh đại diện)
    function toBase64(file) {
        return new Promise((resolve, reject) => {
            const reader = new FileReader();
            reader.readAsDataURL(file);
            reader.onload = () => resolve(reader.result);
            reader.onerror = error => reject(error);
        });
    }
    
    // --- Xử lý đăng nhập ---
    document.querySelector('#loginForm form').addEventListener('submit', async function(e) {
        e.preventDefault();
        if (!validateLoginForm()) {
            return;
        }
        const tenDangNhap = document.getElementById('loginUserName').value;
        const matKhau = document.getElementById('loginPassword').value;

        // if (!tenDangNhap || !matKhau) {
        //     showFormError('loginForm', 'Vui lòng điền đầy đủ thông tin');
        //     return;
        // }

        const payload = { tenDangNhap, matKhau };

        try {
            const res = await fetch('/DA_ADMIN_TEST/account/login', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });
            const data = await res.json();
            showMessage('loginForm', data.message, res.ok);
            if (res.ok) {
                localStorage.clear();
                // Lưu thông tin xác thực và user (dùng cho giao diện)
                localStorage.setItem('token', data.token);
                localStorage.setItem('userName', data.data.hoTen || 'Tài khoản');
                // Lưu role để cập nhật giao diện (dù session bên server sẽ xử lý phân quyền thực sự)
                if (data.data.role) {
                    if (data.data.role.id === 1) {
                        localStorage.setItem('role', 'admin');
                        showMessage('loginForm', 'Đang chuyển hướng đến trang quản trị...', true);
                        setTimeout(() => {
                            window.location.href = '/DA_ADMIN_TEST/Admin/Dashboard';
                        }, 2000);
                    } else if (data.data.role.id === 2) {
                        localStorage.setItem('role', 'staff');
                        showMessage('loginForm', 'Đang chuyển hướng đến trang quản trị...', true);
                        setTimeout(() => {
                            window.location.href = '/DA_ADMIN_TEST/Admin/Request';
                        }, 2000);
                    } else {
                        // Nếu là khách (role id = 3)
                        localStorage.setItem('role', 'guest');
                        showMessage('loginForm', 'Đăng nhập thành công!', true);
                        setTimeout(() => {
                            closeAuthModalFunc();
                            updateHeaderAfterLogin();
                            window.location.href = '/DA_ADMIN_TEST/';
                        }, 1000);
                    }
                }
            }
        } catch (error) {
            console.error(error);
            showFormError('loginForm', 'Có lỗi xảy ra');
        }
    });

    const accountContent = document.querySelector('.dropdownAccount-content');
    const accountContentOverLay = document.querySelector('.user2');
    // Hàm cập nhật giao diện header sau khi đăng nhập thành công
    function updateHeaderAfterLogin() {
        const userName = localStorage.getItem('userName') || 'Tài khoản';
        const role = localStorage.getItem('role') || 'guest';
        // Lấy ảnh đại diện từ localStorage hoặc sử dụng ảnh mặc định nếu không có
        const avatar = localStorage.getItem('anhDaiDien') || '/DA_ADMIN_TEST/app/assets/images/UserDefault.png';
        // Cập nhật nội dung của nút tài khoản để hiển thị ảnh và tên người dùng
        userBtn.innerHTML = `<img src="${avatar}" alt="User">`;
        // const avatarOver = localStorage.getItem('anhDaiDien') || '/DA_ADMIN_TEST/app/assets/images/UserDefault.png';
        userBtnOverlay.innerHTML = `<img src="${avatar}" alt="User">`;
        // Thêm event cho nút tài khoản: chuyển hướng tới trang thông tin cá nhân
        // userBtn.addEventListener('click', function() {
        //     window.location.href = '/DA_ADMIN_TEST/';
        // });
        // Nếu người dùng là admin hoặc staff thì hiển thị thêm link quản trị
        if (role === 'admin') {
            accountContent.innerHTML = `<a href="/DA_ADMIN_TEST/Admin/Dashboard">Quản trị</a>
                                        <a id="logoutLink" href="javascript:void(0)">Đăng xuất</a>`;
            accountContentOverLay.innerHTML = `<a href="/DA_ADMIN_TEST/Admin/Dashboard">Quản trị</a>
                                        <a id="logoutLink" href="javascript:void(0)">Đăng xuất</a>`;            
        } 
        else if (role === 'staff') {
            accountContent.innerHTML = `<a href="/DA_ADMIN_TEST/Admin/Request">Quản trị</a>
                                        <a id="logoutLink" href="javascript:void(0)">Đăng xuất</a>`;
            accountContentOverLay.innerHTML = `<a href="/DA_ADMIN_TEST/Admin/Request">Quản trị</a>
                                        <a id="logoutLink" href="javascript:void(0)">Đăng xuất</a>`;            
        }
        else {
            // Với khách, hiển thị thông tin tài khoản cá nhân (nếu có)
            accountContent.innerHTML = `<a href="/DA_ADMIN_TEST/account/profile">Tài khoản của tôi</a>
                                        <a id="logoutLink" href="javascript:void(0)">Đăng xuất</a>`;
            accountContentOverLay.innerHTML = `<a href="/DA_ADMIN_TEST/account/profile">Tài khoản của tôi</a>
                                        <a id="logoutLink" href="javascript:void(0)">Đăng xuất</a>`;                                        
        }
    }  
    // Kiểm tra trạng thái đăng nhập qua token trong localStorage
    const token = localStorage.getItem('token');

    // Nếu đã đăng nhập thì gọi hàm cập nhật giao diện, để dropdown hoạt động theo CSS hover
    if (token) {
        updateHeaderAfterLogin();
    } 
    // Nếu chưa đăng nhập thì ẩn dropdown và gắn sự kiện mở modal đăng nhập khi click vào nút tài khoản
    else {
        accountContent.style.display = 'none';
        accountContentOverLay.style.display = 'none';
        userBtn.addEventListener('click', openAuthModal);
        userBtnOverlay.addEventListener('click', openAuthModal);
    }
    
    // Xử lý đăng ký
    document.querySelector('#registerForm form').addEventListener('submit', async function(e) {
        e.preventDefault();
        if (!validateRegisterForm()) {
            return;
        }
        const form = e.target;
        const payload = {
            tenDangNhap: document.getElementById('regTenDangNhap').value,
            hoTen: document.getElementById('regHoTen').value,
            ngaySinh: document.getElementById('regNgaySinh').value,
            diaChi: document.getElementById('regDiaChi').value,
            soDienThoai: document.getElementById('regSoDienThoai').value,
            email: document.getElementById('regEmail').value,
            matKhau: document.getElementById('regMatKhau').value
        };
        
        // // Kiểm tra đồng ý với điều khoản
        // if (!document.getElementById('agreeTerms').checked) {
        //     showFormError('registerForm', 'Vui lòng đồng ý với điều khoản dịch vụ');
        //     return;
        // }
        
        // // Nếu có file upload ảnh đại diện, chuyển sang base64
        // const fileInput = document.getElementById('regAnhDaiDien');
        // if (fileInput.files && fileInput.files[0]) {
        //     try {
        //         payload.anhDaiDien = await toBase64(fileInput.files[0]);
        //     } catch (error) {
        //         console.error('Lỗi chuyển file:', error);
        //     }
        // }
        
        try {
            const res = await fetch('/DA_ADMIN_TEST/account/register', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });
            const data = await res.json();
            showMessage('registerForm', data.message, res.ok);
            if (res.ok) {
                // Sau khi đăng ký thành công, chuyển về tab đăng nhập
                setTimeout(() => {
                    authTabs.forEach(t => t.classList.remove('active'));
                    authForms.forEach(f => f.classList.remove('active'));
                    document.querySelector('[data-tab="login"]').classList.add('active');
                    document.getElementById('loginForm').classList.add('active');
                }, 2000);
            }
        } catch (error) {
            console.error(error);
            showFormError('registerForm', 'Có lỗi xảy ra');
        }
    });
    
    // Xử lý quên mật khẩu
    document.querySelector('#forgotPasswordForm form').addEventListener('submit', async function(e) {
        e.preventDefault();
        if (!validateForgotPasswordForm()) {
            return;
        }
        const email = document.getElementById('forgotEmail').value;
        // if (!email) {
        //     showFormError('forgotPasswordForm', 'Vui lòng nhập email');
        //     return;
        // }
        const payload = { email };
        try {
            const res = await fetch('/DA_ADMIN_TEST/account/forgotPassword', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });
            const data = await res.json();
            showMessage('forgotPasswordForm', data.message, res.ok);
            if (res.ok) {
                // Sau khi gửi yêu cầu đặt lại mật khẩu, chuyển về đăng nhập
                setTimeout(() => {
                    authTabs.forEach(t => t.classList.remove('active'));
                    authForms.forEach(f => f.classList.remove('active'));
                    document.querySelector('[data-tab="login"]').classList.add('active');
                    document.getElementById('loginForm').classList.add('active');
                }, 2000);
            }
        } catch (error) {
            console.error(error);
            showFormError('forgotPasswordForm', 'Có lỗi xảy ra');
        }
    });
    // Xử lý sự kiện đăng xuất
    const logoutBtn = document.getElementById('logoutLink');

    logoutBtn.addEventListener('click', function() {
        // Xóa thông tin đăng nhập khỏi localStorage
        localStorage.clear();

        // Nếu cần gửi yêu cầu đến server để hủy phiên làm việc, bạn có thể bỏ comment đoạn code bên dưới:
        fetch('/DA_ADMIN_TEST/account/logout', { method: 'POST' })
            .then(res => res.json())
            .then(data => {
                console.log(data.message);
                // Chuyển hướng sau khi đăng xuất thành công
                window.location.href = '/DA_ADMIN_TEST/';
            })
            .catch(error => {
                console.error('Lỗi:', error);
                // Trong trường hợp có lỗi, chuyển hướng về trang chủ
                window.location.href = '/DA_ADMIN_TEST/';
            });

        // Nếu không gửi yêu cầu đến server, chuyển hướng người dùng về trang chủ ngay lập tức
        // window.location.href = '/DA_ADMIN_TEST/';
    });  
    const logoutBtnOver = document.getElementById('logoutLinkOver');
    logoutBtnOver.addEventListener('click', function() {
        // Xóa thông tin đăng nhập khỏi localStorage
        localStorage.clear();

        // Nếu cần gửi yêu cầu đến server để hủy phiên làm việc, bạn có thể bỏ comment đoạn code bên dưới:
        fetch('/DA_ADMIN_TEST/account/logout', { method: 'POST' })
            .then(res => res.json())
            .then(data => {
                console.log(data.message);
                // Chuyển hướng sau khi đăng xuất thành công
                window.location.href = '/DA_ADMIN_TEST/';
            })
            .catch(error => {
                console.error('Lỗi:', error);
                // Trong trường hợp có lỗi, chuyển hướng về trang chủ
                window.location.href = '/DA_ADMIN_TEST/';
            });

        // Nếu không gửi yêu cầu đến server, chuyển hướng người dùng về trang chủ ngay lập tức
        // window.location.href = '/DA_ADMIN_TEST/';
    }); 
    // Helper function để hiển thị thông báo (thành công hoặc lỗi) trong form
    // function showMessage(formId, message, isSuccess) {
    //     // Xóa thông báo hiện có
    //     const existing = document.querySelector(`#${formId} .form-message`);
    //     if (existing) existing.remove();
        
    //     const div = document.createElement('div');
    //     div.className = 'form-message';
    //     div.style.color = isSuccess ? '#4CAF50' : '#ff3333';
    //     div.style.marginTop = '15px';
    //     div.style.fontSize = '14px';
    //     div.style.textAlign = 'center';
    //     div.textContent = message;
    //     document.querySelector(`#${formId} form`).appendChild(div);
        
    //     setTimeout(() => {
    //         div.remove();
    //     }, 3000);
    // }
    // Hàm lấy thông tin profile và cập nhật UI
// Hàm lấy thông tin profile và cập nhật UI
function loadUserProfile() {
    const token = localStorage.getItem('token');
    if (!token) {
        // Nếu chưa đăng nhập, chuyển hướng về trang đăng nhập
        window.location.href = '/DA_ADMIN_TEST/account/login';
        return;
    }
    fetch('/DA_ADMIN_TEST/account/profile', {
        method: 'GET',
        headers: { 
            'Content-Type': 'application/json',
            'Authorization': `Bearer ${token}`  // Gửi token trong header
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Nếu thành công, hiển thị thông tin người dùng
            const profileContainer = document.getElementById('profileContainer');
            if (profileContainer) {
                // Lấy ảnh đại diện từ localStorage nếu có, dùng ảnh mặc định nếu không
                const avatar = localStorage.getItem('anhDaiDien') || '/DA_ADMIN_TEST/app/assets/images/UserDefault.png';
                profileContainer.innerHTML = `
                    <h2>Thông tin cá nhân</h2>
                    <div class="profile-info">
                        <img src="${avatar}" alt="Avatar" class="profile-avatar" />
                        <div class="profile-details">
                            <p><strong>Họ và tên:</strong> ${data.data.hoTen || 'Chưa cập nhật'}</p>
                            <p><strong>Email:</strong> ${data.data.email || 'Chưa cập nhật'}</p>
                            <p><strong>Số điện thoại:</strong> ${data.data.soDienThoai || 'Chưa cập nhật'}</p>
                            <p><strong>Địa chỉ:</strong> ${data.data.diaChi || 'Chưa cập nhật'}</p>
                            <p><strong>Ngày sinh:</strong> ${data.data.ngaySinh || 'Chưa cập nhật'}</p>
                        </div>
                    </div>
                `;
            }
        } else {
            console.error('Lỗi khi lấy thông tin profile:', data.message);
            if (data.message === 'Không có quyền truy cập') {
                localStorage.clear();
                window.location.href = '/DA_ADMIN_TEST/account/login';
            }
        }
    })
    .catch(error => {
        console.error('Có lỗi khi fetch profile:', error);
    });
}


    // Kiểm tra nếu trang có phần tử hiển thị profile, thì load thông tin cá nhân
    if (document.getElementById('profileContainer')) {
        loadUserProfile();
    }


        // Helper function hiển thị lỗi
        function showFormError(formId, message) {
            showMessage(formId, message, false);
        }
    });

// Thêm keyframes cho animation (có thể thêm vào file CSS)
document.head.insertAdjacentHTML('beforeend', `
    <style>
        @keyframes slideIn {
            from { 
                opacity: 0;
                transform: translate(-50%, -20px);
            }
            to { 
                opacity: 1;
                transform: translate(-50%, 0);
            }
        }
        
        @keyframes fadeOut {
            from { 
                opacity: 1;
            }
            to { 
                opacity: 0;
            }
        }
    </style>
`);
