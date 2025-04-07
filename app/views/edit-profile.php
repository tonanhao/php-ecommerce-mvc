<?php include 'app/views/templates/header.php'; ?>
<main>
    <div class="profile-container">
        <div class="page-header">
            <h1>Chỉnh Sửa Thông Tin Cá Nhân</h1>
            <a href="/DA_ADMIN_TEST/account/profile" class="btn-back">
                <i class="fas fa-arrow-left"></i> Quay lại
            </a>
        </div>

        <div class="edit-profile-section">
            <form action="/DA_ADMIN_TEST/account/edit" method="POST" enctype="multipart/form-data" class="edit-form">
                <div class="form-group avatar-group">
                    <label class="form-label">Ảnh đại diện</label>
                    <div class="avatar-upload">
                        <div class="avatar-preview">
                            <img id="avatar-preview" src="<?php echo isset($user->anhDaiDien) && !empty($user->anhDaiDien) ? $user->anhDaiDien : '/DA_ADMIN_TEST/app/uploads/users/default.png'; ?>" alt="Ảnh đại diện">
                        </div>
                        <div class="avatar-edit">
                            <label for="avatar-input" class="btn-upload">
                                <i class="fas fa-camera"></i> Thay đổi ảnh
                            </label>
                            <input type="file" id="avatar-input" name="anhDaiDien" accept="image/*" class="file-input">
                        </div>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="hoTen" class="form-label">Họ và tên</label>
                        <input type="text" id="hoTen" name="hoTen" class="form-input" value="<?php echo htmlspecialchars($user->hoTen); ?>" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="ngaySinh" class="form-label">Ngày sinh</label>
                        <input type="date" id="ngaySinh" name="ngaySinh" class="form-input" value="<?php echo htmlspecialchars($user->ngaySinh); ?>">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="diaChi" class="form-label">Địa chỉ</label>
                        <input type="text" id="diaChi" name="diaChi" class="form-input" value="<?php echo htmlspecialchars($user->diaChi); ?>">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" id="email" name="email" class="form-input" value="<?php echo htmlspecialchars($user->email); ?>" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="soDienThoai" class="form-label">Số điện thoại</label>
                        <input type="tel" id="soDienThoai" name="soDienThoai" class="form-input" value="<?php echo htmlspecialchars($user->soDienThoai); ?>">
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-save">
                        <i class="fas fa-save"></i> Lưu thay đổi
                    </button>
                    <a href="/DA_ADMIN_TEST/account/profile" class="btn-cancel">
                        <i class="fas fa-times"></i> Hủy
                    </a>
                </div>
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

    /* Edit Profile Section */
    .edit-profile-section {
        background-color: var(--card-background);
        border-radius: var(--border-radius);
        box-shadow: var(--box-shadow);
        padding: 30px;
    }

    /* Form Styles */
    .edit-form {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .form-row {
        display: flex;
        gap: 20px;
    }

    .form-group {
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .form-label {
        font-size: 14px;
        font-weight: 500;
        color: var(--text-color);
    }

    .form-input {
        padding: 10px 15px;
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

    /* Avatar Upload Styles */
    .avatar-group {
        margin-bottom: 10px;
    }

    .avatar-upload {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .avatar-preview {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        overflow: hidden;
        border: 3px solid var(--border-color);
    }

    .avatar-preview img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .avatar-edit {
        display: flex;
        flex-direction: column;
    }

    .btn-upload {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 8px 15px;
        background-color: var(--primary-color);
        color: white;
        border-radius: 5px;
        cursor: pointer;
        font-size: 14px;
        font-weight: 500;
        transition: var(--transition);
    }

    .btn-upload:hover {
        background-color: #3a5bd9;
    }

    .file-input {
        display: none;
    }

    /* Form Actions */
    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 15px;
        margin-top: 10px;
    }

    .btn-save, .btn-cancel {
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
        background-color: var(--success-color);
        color: white;
        border: none;
    }

    .btn-save:hover {
        background-color: #218838;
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
        .form-row {
            flex-direction: column;
            gap: 15px;
        }

        .avatar-upload {
            flex-direction: column;
            align-items: center;
            text-align: center;
        }

        .form-actions {
            flex-direction: column;
        }

        .btn-save, .btn-cancel {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<script>
    // Preview avatar image before upload
    document.getElementById('avatar-input').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('avatar-preview').src = e.target.result;
            }
            reader.readAsDataURL(file);
        }
    });
</script>
<script>
    // Xử lý Preview ảnh đại diện
    const avatarInput = document.getElementById('avatar-input');
    if (avatarInput) {
        avatarInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('avatar-preview').src = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        });
    }

    // Xử lý submit form Edit Profile
    const editProfileForm = document.querySelector('.edit-form');
    if (editProfileForm) {
        editProfileForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            // Lấy giá trị từ form
            const hoTen = document.getElementById('hoTen').value.trim();
            const ngaySinh = document.getElementById('ngaySinh').value.trim();
            const diaChi = document.getElementById('diaChi').value.trim();
            const email = document.getElementById('email').value.trim();
            const soDienThoai = document.getElementById('soDienThoai').value.trim();
            
            // Xử lý ảnh đại diện: nếu có file thì chuyển Base64
            let anhDaiDien = null;
            if (avatarInput && avatarInput.files && avatarInput.files[0]) {
                try {
                    anhDaiDien = await toBase64(avatarInput.files[0]);
                } catch (error) {
                    console.error('Lỗi chuyển ảnh đại diện:', error);
                }
            }
            
            const payload = { hoTen, ngaySinh, diaChi, email, soDienThoai, anhDaiDien };
            
            try {
                const res = await fetch('/DA_ADMIN_TEST/account/edit', {
                    method: 'POST',  // Giữ phương thức PUT nếu server xử lý theo JSON
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload)
                });
                const data = await res.json();
                showMessage(editProfileForm, data.message, res.ok);
                if (res.ok) {
                    // Reload trang sau vài giây nếu cập nhật thành công
                    setTimeout(() => {
                        window.location.href = '/DA_ADMIN_TEST/account/profile';
                    }, 1500);
                }
            } catch (error) {
                console.error('Lỗi cập nhật thông tin:', error);
                showMessage(editProfileForm, 'Có lỗi xảy ra', false);
            }
        });
    }
    
    // Hàm chuyển file thành Base64
    function toBase64(file) {
        return new Promise((resolve, reject) => {
            const reader = new FileReader();
            reader.readAsDataURL(file);
            reader.onload = () => resolve(reader.result);
            reader.onerror = error => reject(error);
        });
    }
    
    // Hàm hiển thị thông báo (dựa vào form element được truyền vào)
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
</script>
<?php include 'app/views/templates/footer.php'; ?>