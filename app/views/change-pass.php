<?php include 'app/views/templates/header.php'; ?>
<main>
    <div class="profile-container">
        <div class="page-header">
            <h1>Đổi Mật Khẩu</h1>
            <a href="/DA_ADMIN_TEST/account/profile" class="btn-back">
                <i class="fas fa-arrow-left"></i> Quay lại
            </a>
        </div>

        <div class="change-password-section">
            <?php if (isset($error)): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i>
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <?php if (isset($success)): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <?php echo $success; ?>
                </div>
            <?php endif; ?>

            <form class="password-form" id="passwordForm">
                <div class="form-group">
                    <label for="oldPassword" class="form-label">Mật khẩu hiện tại</label>
                    <div class="password-field">
                        <input type="password" id="oldPassword" name="oldPassword" class="form-input" required>
                        <button type="button" class="toggle-password" data-target="oldPassword">
                            <i class="material-icons">visibility_off</i>
                        </button>
                    </div>
                </div>

                <div class="form-group">
                    <label for="newPassword" class="form-label">Mật khẩu mới</label>
                    <div class="password-field">
                        <input type="password" id="newPassword" name="newPassword" class="form-input" required>
                        <button type="button" class="toggle-password" data-target="newPassword">
                            <i class="material-icons">visibility_off</i>
                        </button>
                    </div>
                    <div class="password-strength">
                        <div class="strength-bar">
                            <div class="strength-indicator" id="strengthIndicator"></div>
                        </div>
                        <div class="strength-text" id="strengthText"></div>
                    </div>
                    <ul class="password-requirements">
                        <li id="req-length"><i class="fas fa-times"></i> Ít nhất 8 ký tự</li>
                        <li id="req-uppercase"><i class="fas fa-times"></i> Ít nhất 1 chữ hoa</li>
                        <li id="req-lowercase"><i class="fas fa-times"></i> Ít nhất 1 chữ thường</li>
                        <li id="req-number"><i class="fas fa-times"></i> Ít nhất 1 số</li>
                        <li id="req-special"><i class="fas fa-times"></i> Ít nhất 1 ký tự đặc biệt</li>
                    </ul>
                </div>

                <div class="form-group">
                    <label for="confirmPassword" class="form-label">Xác nhận mật khẩu mới</label>
                    <div class="password-field">
                        <input type="password" id="confirmPassword" name="confirmPassword" class="form-input" required>
                        <button type="button" class="toggle-password" data-target="confirmPassword">
                            <i class="material-icons">visibility_off</i>
                        </button>
                    </div>
                    <div class="password-match" id="passwordMatch">
                        <i class="fas fa-times"></i> Mật khẩu không khớp
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-save" id="submitBtn" disabled>
                        <i class="fas fa-key"></i> Đổi mật khẩu
                    </button>
                    <a href="/DA_ADMIN_TEST/account/profile" class="btn-cancel">
                        <i class="fas fa-times"></i> Hủy
                    </a>
                </div>

                <!-- CSRF protection -->
                <input type="hidden" name="csrf_token"
                    value="<?php echo isset($_SESSION['csrf_token']) ? $_SESSION['csrf_token'] : ''; ?>">
            </form>
        </div>
    </div>
</main>

<style>
    /* Kế thừa biến CSS từ trang profile */
    :root {
        --primary-color: #4a6cf7;
        --secondary-color: #6c757d;
        --success-color: #28a745;
        --warning-color: #ffc107;
        --danger-color: #dc3545;
        --info-color: #17a2b8;
        --light-color: #f8f9fa;
        --dark-color: #343a40;
        --background-color: #f8f9fc;
        --card-background: #ffffff;
        --text-color: #495057;
        --border-color: #e9ecef;
        --border-radius: 10px;
        --box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        --transition: all 0.3s ease;
    }

    /* Page Layout */
    .profile-container {
        max-width: 800px;
        margin: 0 auto;
        padding: 20px;
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
    }

    .page-header h1 {
        font-size: 24px;
        font-weight: 600;
        color: var(--dark-color);
    }

    .btn-back {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 8px 15px;
        background-color: var(--secondary-color);
        color: white;
        border-radius: 5px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 500;
        transition: var(--transition);
    }

    .btn-back:hover {
        background-color: #5a6268;
    }

    /* Password Section */
    .change-password-section {
        background-color: var(--card-background);
        border-radius: var(--border-radius);
        box-shadow: var(--box-shadow);
        padding: 30px;
    }

    /* Alert Styles */
    .alert {
        padding: 12px 15px;
        border-radius: 5px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .alert-danger {
        background-color: rgba(220, 53, 69, 0.1);
        color: var(--danger-color);
        border: 1px solid rgba(220, 53, 69, 0.2);
    }

    .alert-success {
        background-color: rgba(40, 167, 69, 0.1);
        color: var(--success-color);
        border: 1px solid rgba(40, 167, 69, 0.2);
    }

    /* Form Styles */
    .password-form {
        display: flex;
        flex-direction: column;
        gap: 25px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .form-label {
        font-size: 14px;
        font-weight: 500;
        color: var(--text-color);
    }

    .password-field {
        position: relative;
    }

    .form-input {
        width: 100%;
        padding: 10px 15px;
        padding-right: 40px;
        border: 1px solid var(--border-color);
        border-radius: 5px;
        font-size: 14px;
        color: var(--text-color);
        transition: var(--transition);
    }

    .form-input:focus {
        outline: none;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(74, 108, 247, 0.2);
    }

    .toggle-password {
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: var(--secondary-color);
        cursor: pointer;
        font-size: 16px;
    }

    /* Password Strength */
    .password-strength {
        margin-top: 10px;
    }

    .strength-bar {
        height: 5px;
        background-color: #e9ecef;
        border-radius: 3px;
        margin-bottom: 5px;
    }

    .strength-indicator {
        height: 100%;
        width: 0%;
        border-radius: 3px;
        transition: var(--transition);
    }

    .strength-text {
        font-size: 12px;
        color: var(--secondary-color);
        margin-bottom: 8px;
    }

    /* Password Requirements */
    .password-requirements {
        list-style-type: none;
        padding: 0;
        margin: 10px 0 0;
    }

    .password-requirements li {
        font-size: 12px;
        margin-bottom: 5px;
        color: var(--secondary-color);
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .password-requirements li i {
        color: var(--danger-color);
    }

    .password-requirements li.valid i {
        color: var(--success-color);
    }

    /* Password Match */
    .password-match {
        font-size: 12px;
        color: var(--danger-color);
        display: flex;
        align-items: center;
        gap: 5px;
        margin-top: 5px;
    }

    .password-match.valid {
        color: var(--success-color);
    }

    /* Form Actions */
    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 15px;
        margin-top: 10px;
    }

    .btn-save,
    .btn-cancel {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 10px 20px;
        border-radius: 5px;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: var(--transition);
        text-decoration: none;
    }

    .btn-save {
        background-color: var(--primary-color);
        color: white;
        border: none;
    }

    .btn-save:hover:not(:disabled) {
        background-color: #3a5bd9;
    }

    .btn-save:disabled {
        background-color: #9eadf9;
        cursor: not-allowed;
    }

    .btn-cancel {
        background-color: var(--secondary-color);
        color: white;
    }

    .btn-cancel:hover {
        background-color: #5a6268;
    }

    /* Responsive Adjustments */
    @media (max-width: 767px) {
        .form-actions {
            flex-direction: column;
        }

        .btn-save,
        .btn-cancel {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        // Password strength checker
        const newPassword = document.getElementById('newPassword');
        const confirmPassword = document.getElementById('confirmPassword');
        const strengthIndicator = document.getElementById('strengthIndicator');
        const strengthText = document.getElementById('strengthText');
        const passwordMatch = document.getElementById('passwordMatch');
        const submitBtn = document.getElementById('submitBtn');
        const passwordRequirements = document.querySelector('.password-requirements');

        // Password requirements elements
        const reqLength = document.getElementById('req-length');
        const reqUppercase = document.getElementById('req-uppercase');
        const reqLowercase = document.getElementById('req-lowercase');
        const reqNumber = document.getElementById('req-number');
        const reqSpecial = document.getElementById('req-special');

        // Show password requirements when input is focused
        newPassword.addEventListener('focus', function () {
            passwordRequirements.style.display = 'block';
        });

        function checkPasswordStrength() {
            const password = newPassword.value;
            let strength = 0;
            let checks = 0;

            // Check length
            if (password.length >= 8) {
                reqLength.classList.add('valid');
                reqLength.innerHTML = '<i class="fas fa-check"></i> Ít nhất 8 ký tự';
                strength += 20;
                checks++;
            } else {
                reqLength.classList.remove('valid');
                reqLength.innerHTML = '<i class="fas fa-times"></i> Ít nhất 8 ký tự';
            }

            // Check uppercase
            if (/[A-Z]/.test(password)) {
                reqUppercase.classList.add('valid');
                reqUppercase.innerHTML = '<i class="fas fa-check"></i> Ít nhất 1 chữ hoa';
                strength += 20;
                checks++;
            } else {
                reqUppercase.classList.remove('valid');
                reqUppercase.innerHTML = '<i class="fas fa-times"></i> Ít nhất 1 chữ hoa';
            }

            // Check lowercase
            if (/[a-z]/.test(password)) {
                reqLowercase.classList.add('valid');
                reqLowercase.innerHTML = '<i class="fas fa-check"></i> Ít nhất 1 chữ thường';
                strength += 20;
                checks++;
            } else {
                reqLowercase.classList.remove('valid');
                reqLowercase.innerHTML = '<i class="fas fa-times"></i> Ít nhất 1 chữ thường';
            }

            // Check numbers
            if (/[0-9]/.test(password)) {
                reqNumber.classList.add('valid');
                reqNumber.innerHTML = '<i class="fas fa-check"></i> Ít nhất 1 số';
                strength += 20;
                checks++;
            } else {
                reqNumber.classList.remove('valid');
                reqNumber.innerHTML = '<i class="fas fa-times"></i> Ít nhất 1 số';
            }

            // Check special characters
            if (/[^A-Za-z0-9]/.test(password)) {
                reqSpecial.classList.add('valid');
                reqSpecial.innerHTML = '<i class="fas fa-check"></i> Ít nhất 1 ký tự đặc biệt';
                strength += 20;
                checks++;
            } else {
                reqSpecial.classList.remove('valid');
                reqSpecial.innerHTML = '<i class="fas fa-times"></i> Ít nhất 1 ký tự đặc biệt';
            }

            // Update strength indicator
            strengthIndicator.style.width = strength + '%';

            // Update text and color based on strength
            if (strength <= 20) {
                strengthIndicator.style.backgroundColor = '#dc3545';
                strengthText.textContent = 'Mật khẩu rất yếu';
                strengthText.style.color = '#dc3545';
                strengthText.style.display = 'block';
            } else if (strength <= 40) {
                strengthIndicator.style.backgroundColor = '#ffc107';
                strengthText.textContent = 'Mật khẩu yếu';
                strengthText.style.color = '#ffc107';
                strengthText.style.display = 'block';
            } else if (strength <= 60) {
                strengthIndicator.style.backgroundColor = '#17a2b8';
                strengthText.textContent = 'Mật khẩu trung bình';
                strengthText.style.color = '#17a2b8';
                strengthText.style.display = 'block';
            } else if (strength <= 80) {
                strengthIndicator.style.backgroundColor = '#28a745';
                strengthText.textContent = 'Mật khẩu mạnh';
                strengthText.style.color = '#28a745';
                strengthText.style.display = 'block';
            } else {
                strengthIndicator.style.backgroundColor = '#28a745';
                strengthText.textContent = 'Mật khẩu rất mạnh';
                strengthText.style.color = '#28a745';
                strengthText.style.display = 'block';
            }

            return checks >= 3; // At least 3 checks passed for minimum strength
        }

        function checkPasswordMatch() {
            if (confirmPassword.value === '') {
                passwordMatch.classList.remove('valid');
                passwordMatch.innerHTML = '<i class="fas fa-times"></i> Mật khẩu không khớp';
                return false;
            } else if (newPassword.value === confirmPassword.value) {
                passwordMatch.classList.add('valid');
                passwordMatch.innerHTML = '<i class="fas fa-check"></i> Mật khẩu khớp';
                return true;
            } else {
                passwordMatch.classList.remove('valid');
                passwordMatch.innerHTML = '<i class="fas fa-times"></i> Mật khẩu không khớp';
                return false;
            }
        }

        function validateForm() {
        const oldPasswordValid = document.getElementById('oldPassword').value.length > 0;
        const passwordStrengthValid = checkPasswordStrength();
        const passwordMatchValid = checkPasswordMatch();

        const isValid = oldPasswordValid && passwordStrengthValid && passwordMatchValid;
        submitBtn.disabled = !isValid;
        return isValid;
    }


        // Event listeners
        newPassword.addEventListener('input', function () {
            checkPasswordStrength();
            checkPasswordMatch();
            validateForm();
        });

        confirmPassword.addEventListener('input', function () {
            checkPasswordMatch();
            validateForm();
        });

        document.getElementById('oldPassword').addEventListener('input', validateForm);

        // Form submission
        document.getElementById('passwordForm').addEventListener('submit', function (e) {
            if (!validateForm()) {
                e.preventDefault();
                alert('Vui lòng điền đầy đủ thông tin và đảm bảo mật khẩu đủ mạnh.');
            }
        });
                // Xử lý submit form đổi mật khẩu
                const changePasswordForm = document.getElementById('passwordForm');
        if (changePasswordForm) {
            changePasswordForm.addEventListener('submit', async function(e) {
                e.preventDefault(); // Ngăn form submit theo cách mặc định
    
                const oldPassword = document.getElementById('oldPassword').value.trim();
                const newPassword = document.getElementById('newPassword').value.trim();
                const confirmPassword = document.getElementById('confirmPassword').value.trim();
    
                // Kiểm tra dữ liệu đầu vào
                if (!oldPassword || !newPassword || !confirmPassword) {
                    showMessage(changePasswordForm, 'Vui lòng nhập đầy đủ thông tin', false);
                    return;
                }
                if (newPassword !== confirmPassword) {
                    showMessage(changePasswordForm, 'Mật khẩu mới không khớp', false);
                    return;
                }
    
                // Tạo payload với các khóa đúng theo backend mong đợi
                const payload = { oldPassword: oldPassword, newPassword: newPassword };
                console.log("Payload gửi đi:", JSON.stringify(payload));  // Kiểm tra payload
    
                try {
                    const res = await fetch('/DA_ADMIN_TEST/account/changePassword', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify(payload)
                    });
                    const data = await res.json();
                    showMessage(changePasswordForm, data.message, res.ok);
                    if (res.ok) {
                        setTimeout(() => {
                            changePasswordForm.reset();
                        }, 1500);
                    }
                } catch (error) {
                    console.error('Lỗi đổi mật khẩu:', error);
                    showMessage(changePasswordForm, 'Có lỗi xảy ra', false);
                }
            });
        }
    
        function showMessage(formElement, message, isSuccess) {
            let msgElem = formElement.querySelector('.form-message');
            if (!msgElem) {
                msgElem = document.createElement('div');
                msgElem.className = 'form-message';
                msgElem.style.marginTop = '15px';
                msgElem.style.textAlign = 'center';
                formElement.appendChild(msgElem);
            }
            msgElem.style.color = isSuccess ? '#4CAF50' : '#ff3333';
            msgElem.textContent = message;
            setTimeout(() => { msgElem.textContent = ''; }, 3000);
        }
    });
</script>

<?php include 'app/views/templates/footer.php'; ?>