<?php
include 'app/views/admin/headerAdmin.php';

// Ensure $user is initialized
if (!isset($user) || !is_object($user)) {
    $user = (object) [
        'id' => '',
        'nguoiDung_id' => '',
        'hoTen' => '',
        'ngaySinh' => '',
        'diaChi' => '',
        'anhDaiDien' => '',
        'tenDangNhap' => '',
        'email' => '',
        'soDienThoai' => '',
        'vaiTro_id' => '',
        'trangThaiTK_id' => ''
    ];
}
?>
<div class="container-fluid px-0">
    <div class="row">
        <div class="col-12">
            <!-- Card chứa form chỉnh sửa thông tin người dùng -->
            <div class="card shadow mb-4">
                <!-- Header của card -->
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Chỉnh sửa thông tin người dùng</h6>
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

                    <!-- Form chỉnh sửa thông tin người dùng -->
                    <form action="/DA_ADMIN_TEST/Admin/User/updateUser" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?= $user->id ?>">
                    <input type="hidden" name="nguoiDung_id" value="<?= $user->nguoiDung_id ?>">
                        <div class="row mb-4">
                            <!-- Thông tin cá nhân -->
                            <div class="col-md-6">
                                <h4>Thông tin cá nhân</h4>
                                <div class="mb-3">
                                    <label for="hoTen" class="form-label required-field">Họ tên</label>
                                    <input type="text" class="form-control" id="hoTen" name="hoTen" value="<?= $user->hoTen ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label for="ngaySinh" class="form-label">Ngày sinh</label>
                                    <input type="date" class="form-control" id="ngaySinh" name="ngaySinh" value="<?= $user->ngaySinh ?>">
                                </div>
                                <div class="mb-3">
                                    <label for="diaChi" class="form-label">Địa chỉ</label>
                                    <textarea class="form-control" id="diaChi" name="diaChi" rows="3"><?= $user->diaChi ?></textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="anhDaiDien" class="form-label">Ảnh đại diện</label>
                                    <input type="file" class="form-control" id="anhDaiDien" name="anhDaiDien" accept="image/*" onchange="previewImage(this)">
                                    <div id="imagePreview" class="mt-2">
                                        <?php if (!empty($user->anhDaiDien)): ?>
                                            <img src="<?= $user->anhDaiDien ?>" alt="Ảnh đại diện" class="img-thumbnail" style="max-height: 150px;">
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <!-- Thông tin tài khoản -->
                            <div class="col-md-6">
                                <h4>Thông tin tài khoản</h4>
                                <div class="mb-3">
                                    <label for="tenDangNhap" class="form-label">Tên đăng nhập</label>
                                    <input type="text" class="form-control" id="tenDangNhap" value="<?= $user->tenDangNhap ?>" disabled>
                                    <small class="text-muted">Tên đăng nhập không thể thay đổi</small>
                                </div>
                                <div class="mb-3">
                                    <label for="email" class="form-label required-field">Email</label>
                                    <input type="email" class="form-control" id="email" name="email" value="<?= $user->email ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label for="soDienThoai" class="form-label">Số điện thoại</label>
                                    <input type="text" class="form-control" id="soDienThoai" name="soDienThoai" value="<?= $user->soDienThoai ?>">
                                </div>
                                <div class="mb-3">
                                    <label for="vaiTro_id" class="form-label">Vai trò</label>
                                    <select class="form-select" id="vaiTro_id" name="vaiTro_id">
                                        <?php foreach ($roles as $role): ?>
                                            <option value="<?= $role->id ?>" <?= ($user->vaiTro_id == $role->id) ? 'selected' : '' ?>>
                                                <?= $role->tenVaiTro ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="trangThaiTK_id" class="form-label">Trạng thái tài khoản</label>
                                    <select class="form-select" id="trangThaiTK_id" name="trangThaiTK_id">
                                        <?php foreach ($accountStatuses as $status): ?>
                                            <option value="<?= $status->id ?>" <?= ($user->trangThaiTK_id == $status->id) ? 'selected' : '' ?>>
                                                <?= $status->tenTrangThai ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="/DA_ADMIN_TEST/Admin/User/changePassword/<?= $user->id ?>" class="btn btn-warning me-md-2">
                                <i class="fas fa-key"></i> Đổi mật khẩu
                            </a>
                            <button type="submit" class="btn btn-primary">Lưu thay đổi</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function previewImage(input) {
        var preview = document.getElementById('imagePreview');
        preview.innerHTML = '';
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                var img = document.createElement('img');
                img.src = e.target.result;
                img.classList.add('img-thumbnail');
                img.style.maxHeight = '150px';
                preview.appendChild(img);
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
    
</script>
<?php include 'app/views/admin/footerAdmin.php'; ?>
