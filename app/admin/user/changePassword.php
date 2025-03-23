<?php include 'app/views/admin/headerAdmin.php'; ?>

<div class="container-fluid px-0" id="change-password">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow mb-4">
                <!-- Header của card -->
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Đổi mật khẩu</h6>
                </div>
                <div class="card-body">
                    <!-- Hiển thị thông báo lỗi nếu có -->
                    <?php if (isset($errors) && count($errors) > 0): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php foreach ($errors as $error): ?>
                                    <li><?= $error ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form action="/DA_ADMIN_TEST/Admin/User/changePassword" method="post">
                        <!-- Ẩn id của tài khoản để xử lý đổi mật khẩu -->
                        <input type="hidden" name="id" value="<?= $user->id ?>">

                        <div class="mb-3">
                            <label for="matKhauCu" class="form-label">Mật khẩu cũ</label>
                            <input type="password" name="matKhauCu" id="matKhauCu" class="form-control" placeholder="Nhập mật khẩu cũ" required>
                        </div>

                        <div class="mb-3">
                            <label for="matKhauMoi" class="form-label">Mật khẩu mới</label>
                            <input type="password" name="matKhauMoi" id="matKhauMoi" class="form-control" placeholder="Nhập mật khẩu mới" required>
                        </div>

                        <div class="mb-3">
                            <label for="xacNhanMatKhau" class="form-label">Xác nhận mật khẩu mới</label>
                            <input type="password" name="xacNhanMatKhau" id="xacNhanMatKhau" class="form-control" placeholder="Xác nhận mật khẩu mới" required>
                        </div>

                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-primary">Đổi mật khẩu</button>
                            <a href="/DA_ADMIN_TEST/Admin/User" class="btn btn-secondary">Quay lại</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'app/views/admin/footerAdmin.php'; ?>
