<?php include 'app/views/templates/header.php'; ?>
<main>
    <div class="container">
        <div class="reset-password-container">
            <div class="reset-password-card">
                <div class="card-header">
                    <h1>Đặt lại mật khẩu</h1>
                    <p>Nhập mật khẩu mới cho tài khoản của bạn</p>
                </div>

                <div class="card-body">
                    <form id="resetPasswordForm">
                        <!-- Lấy token từ query string -->
                        <input type="hidden" id="resetToken" value="<?php echo isset($_GET['token']) ? htmlspecialchars($_GET['token']) : ''; ?>">
                        
                        <div class="form-group">
                            <label for="newPassword">Mật khẩu mới</label>
                            <div class="input-with-icon">
                                <input type="password" id="newPassword" name="newPassword" placeholder="Nhập mật khẩu mới" required>
                                <button type="button" class="toggle-password">
                                    <i class="material-icons">visibility_off</i>
                                </button>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="confirmPassword">Xác nhận mật khẩu</label>
                            <div class="input-with-icon">
                                <input type="password" id="confirmPassword" name="confirmPassword" placeholder="Xác nhận mật khẩu mới" required>
                                <button type="button" class="toggle-password">
                                    <i class="material-icons">visibility_off</i>
                                </button>
                            </div>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">Đặt lại mật khẩu</button>
                        </div>
                        
                        <div id="message-container" class="message-container"></div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const resetPasswordForm = document.getElementById('resetPasswordForm');
    const messageContainer = document.getElementById('message-container');
    const togglePasswordBtns = document.querySelectorAll('.toggle-password');
    
    // Xử lý nút hiển thị/ẩn mật khẩu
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
    
    // Xử lý gửi form reset password
    resetPasswordForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const resetToken = document.getElementById('resetToken').value;
        const newPassword = document.getElementById('newPassword').value;
        const confirmPassword = document.getElementById('confirmPassword').value;
        
        // Kiểm tra dữ liệu đầu vào
        if (!resetToken) {
            showMessage('Token đặt lại mật khẩu không hợp lệ', false);
            return;
        }
        if (!newPassword || !confirmPassword) {
            showMessage('Vui lòng nhập đầy đủ thông tin', false);
            return;
        }
        if (newPassword !== confirmPassword) {
            showMessage('Mật khẩu xác nhận không khớp', false);
            return;
        }
        if (newPassword.length < 6) {
            showMessage('Mật khẩu phải có ít nhất 6 ký tự', false);
            return;
        }
        
        // Tạo payload bao gồm token, newPassword và confirmPassword
        const payload = {
            token: resetToken,
            newPassword: newPassword,
            confirmPassword: confirmPassword
        };
        
        try {
            const res = await fetch('/DA_ADMIN_TEST/account/resetPassword', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });
            
            const data = await res.json();
            showMessage(data.message, res.ok);
            
            if (res.ok) {
                // Sau khi đặt lại mật khẩu thành công, chuyển hướng về trang đăng nhập sau 3 giây
                setTimeout(() => {
                    window.location.href = '/DA_ADMIN_TEST/';
                }, 3000);
            }
        } catch (error) {
            console.error(error);
            showMessage('Có lỗi xảy ra khi đặt lại mật khẩu', false);
        }
    });
    togglePasswordBtns.forEach(btn => {
    btn.addEventListener('click', function(e) {
        e.preventDefault();
        // Tìm container cha chứa lớp .input-with-icon
        const container = this.closest('.input-with-icon');
        const passwordInput = container.querySelector('input');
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

    // Hàm hiển thị thông báo
    function showMessage(message, isSuccess) {
        messageContainer.innerHTML = '';
        
        const messageElement = document.createElement('div');
        messageElement.className = isSuccess ? 'success-message' : 'error-message';
        messageElement.textContent = message;
        
        messageContainer.appendChild(messageElement);
        
        // Nếu thành công, tự động ẩn thông báo sau 5 giây
        if (isSuccess) {
            setTimeout(() => {
                messageElement.classList.add('fade-out');
                setTimeout(() => { messageContainer.innerHTML = ''; }, 500);
            }, 5000);
        }
    }
});
</script>

<style>
.reset-password-container {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 80vh;
    padding: 20px;
}

.reset-password-card {
    background-color: #fff;
    border-radius: 8px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    width: 100%;
    max-width: 500px;
    overflow: hidden;
}

.card-header {
    background-color: #f8f9fa;
    padding: 30px;
    text-align: center;
    border-bottom: 1px solid #eee;
}

.card-header h1 {
    margin: 0;
    font-size: 24px;
    color: #333;
    margin-bottom: 10px;
}

.card-header p {
    color: #666;
    margin: 0;
}

.card-body {
    padding: 30px;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 500;
    color: #333;
}

.input-with-icon {
    position: relative;
}

.input-with-icon input {
    width: 100%;
    padding: 12px 15px;
    padding-right: 40px;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 16px;
    transition: border-color 0.3s;
}

.input-with-icon input:focus {
    border-color: #4CAF50;
    outline: none;
}

.input-with-icon button {
    position: absolute;
    right: 10px;
    top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    color: #999;
    cursor: pointer;
    padding: 0;
}

.input-with-icon i {
    font-size: 20px;
}

.form-actions {
    margin-top: 30px;
}

.btn {
    display: inline-block;
    width: 100%;
    padding: 12px 20px;
    font-size: 16px;
    font-weight: 500;
    text-align: center;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    transition: background-color 0.3s, transform 0.2s;
}

.btn-primary {
    background-color: #4CAF50;
    color: white;
}

.btn-primary:hover {
    background-color: #45a049;
    transform: translateY(-2px);
}

.message-container {
    margin-top: 20px;
}

.success-message,
.error-message {
    padding: 12px 15px;
    border-radius: 4px;
    margin-top: 15px;
    animation: slideIn 0.3s ease-out;
}

.success-message {
    background-color: #e8f5e9;
    border-left: 4px solid #4CAF50;
    color: #2e7d32;
}

.error-message {
    background-color: #ffebee;
    border-left: 4px solid #f44336;
    color: #c62828;
}

.fade-out {
    animation: fadeOut 0.5s forwards;
}

@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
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

/* Responsive adjustments */
@media (max-width: 576px) {
    .card-header h1 {
        font-size: 20px;
    }
    
    .reset-password-card {
        margin: 0 15px;
    }
    
    .card-body,
    .card-header {
        padding: 20px;
    }
}
</style>

<?php include 'app/views/templates/footer.php'; ?>
