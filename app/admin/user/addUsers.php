<?php
include 'app/views/admin/headerAdmin.php';
?>

<div class="container-fluid px-0">
    <div class="row">
        <div class="col-12">
            <!-- Card chứa form thêm/chỉnh sửa người dùng -->
            <div class="card shadow mb-4">
                <!-- Header của card -->
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Thêm người dùng mới</h6>
                    <a href="/DA_ADMIN_TEST/Admin/User" class="btn btn-sm btn-outline-secondary">
                        <i class="fas fa-arrow-left"></i> Quay lại
                    </a>
                </div>
                <div class="card-body">
                    <!-- Hiển thị thông báo lỗi nếu có -->
                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <ul class="mb-0">
                                <?php foreach ($errors as $error): ?>
                                    <li><?= $error ?></li>
                                <?php endforeach; ?>
                            </ul>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close" style="display: none;">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    <?php endif; ?>

                    <!-- Form đăng ký người dùng -->
                    <form action="/DA_ADMIN_TEST/Admin/User/register" method="POST" enctype="multipart/form-data">
                        <div class="row mb-4">
                            <!-- Thông tin cá nhân -->
                            <div class="col-md-6">
                                <h4>Thông tin cá nhân</h4>
                                <div class="mb-3">
                                    <label for="hoTen" class="form-label required-field">Họ tên</label>
                                    <input type="text" class="form-control" id="hoTen" name="hoTen" 
                                        value="<?= isset($_POST['hoTen']) ? $_POST['hoTen'] : '' ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label for="ngaySinh" class="form-label">Ngày sinh</label>
                                    <input type="date" class="form-control" id="ngaySinh" name="ngaySinh" 
                                        value="<?= isset($_POST['ngaySinh']) ? $_POST['ngaySinh'] : '' ?>">
                                </div>
                                <div class="mb-3">
                                    <label for="diaChi" class="form-label">Địa chỉ</label>
                                    <textarea class="form-control" id="diaChi" name="diaChi" rows="3"><?= isset($_POST['diaChi']) ? $_POST['diaChi'] : '' ?></textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="anhDaiDien" class="form-label">Ảnh đại diện</label>
                                    <input type="file" class="form-control" id="anhDaiDien" name="anhDaiDien" 
                                        accept="image/*" onchange="previewImage(this)">
                                    <div id="imagePreview" class="mt-2"></div>
                                </div>
                            </div>
                            <!-- Thông tin tài khoản -->
                            <div class="col-md-6">
                                <h4>Thông tin tài khoản</h4>
                                <div class="mb-3">
                                    <label for="tenDangNhap" class="form-label required-field">Tên đăng nhập</label>
                                    <input type="text" class="form-control" id="tenDangNhap" name="tenDangNhap" 
                                        value="<?= isset($_POST['tenDangNhap']) ? $_POST['tenDangNhap'] : '' ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label for="matKhau" class="form-label required-field">Mật khẩu</label>
                                    <input type="password" class="form-control" id="matKhau" name="matKhau" required>
                                </div>
                                <div class="mb-3">
                                    <label for="xacNhanMatKhau" class="form-label required-field">Xác nhận mật khẩu</label>
                                    <input type="password" class="form-control" id="xacNhanMatKhau" name="xacNhanMatKhau" required>
                                </div>
                                <div class="mb-3">
                                    <label for="email" class="form-label required-field">Email</label>
                                    <input type="email" class="form-control" id="email" name="email" 
                                        value="<?= isset($_POST['email']) ? $_POST['email'] : '' ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label for="soDienThoai" class="form-label">Số điện thoại</label>
                                    <input type="text" class="form-control" id="soDienThoai" name="soDienThoai" 
                                        value="<?= isset($_POST['soDienThoai']) ? $_POST['soDienThoai'] : '' ?>">
                                </div>
                                <div class="mb-3">
                                    <label for="vaiTro_id" class="form-label">Vai trò</label>
                                    <select class="form-select" id="vaiTro_id" name="vaiTro_id">
                                        <?php foreach ($roles as $role): ?>
                                            <option value="<?= $role->id ?>" <?= (isset($_POST['vaiTro_id']) && $_POST['vaiTro_id'] == $role->id) ? 'selected' : '' ?>>
                                                <?= $role->tenVaiTro ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <!-- Nút xử lý form -->
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <button type="reset" class="btn btn-secondary me-md-2">Xoá form</button>
                            <button type="submit" class="btn btn-primary">Tạo tài khoản</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function previewImage(input) {
        const preview = document.getElementById('imagePreview');
        preview.innerHTML = '';

        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function (e) {
                const img = document.createElement('img');
                img.src = e.target.result;
                img.classList.add('img-thumbnail');
                img.style.maxWidth = '150px';
                img.style.maxHeight = '150px';
                preview.appendChild(img);
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>

<?php include 'app/views/admin/footerAdmin.php'; ?>
