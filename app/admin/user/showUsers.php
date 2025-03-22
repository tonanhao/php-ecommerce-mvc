<?php
include 'app/views/admin/headerAdmin.php';
?>
<div class="container-fluid px-0">
    <div class="row">
        <div class="col-12">
            <!-- Header của trang -->
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Chi tiết người dùng</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <div class="btn-group me-2">
                        <a href="/DA_ADMIN_TEST/User/editUser/<?= $user->id ?>" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-edit"></i> Chỉnh sửa
                        </a>
                    </div>
                    <a href="/DA_ADMIN_TEST/User" class="btn btn-sm btn-outline-secondary">
                        <i class="fas fa-arrow-left"></i> Quay lại
                    </a>
                </div>
            </div>

            <div class="row">
                <!-- Thông tin người dùng -->
                <div class="col-md-8">
                    <!-- Card Thông tin người dùng -->
                    <div class="card shadow mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">Thông tin người dùng</h5>
                        </div>
                        <div class="card-body">
                            <div class="row mb-3">
                                <!-- Thông tin cá nhân -->
                                <div class="col-md-6">
                                    <h6 class="text-muted">Thông tin cá nhân</h6>
                                    <div class="mb-2">
                                        <strong>Họ tên:</strong> <?= $user->hoTen ?>
                                    </div>
                                    <div class="mb-2">
                                        <strong>Ngày sinh:</strong> <?= $user->ngaySinh ? date('d/m/Y', strtotime($user->ngaySinh)) : 'Chưa cập nhật' ?>
                                    </div>
                                    <div class="mb-2">
                                        <strong>Địa chỉ:</strong> <?= $user->diaChi ? $user->diaChi : 'Chưa cập nhật' ?>
                                    </div>
                                    <div class="mb-2">
                                        <strong>Điểm tích luỹ:</strong> 
                                        <span class="badge bg-success fs-6"><?= $user->diemTichLuy ?></span>
                                    </div>
                                </div>
                                <!-- Thông tin tài khoản -->
                                <div class="col-md-6">
                                    <h6 class="text-muted">Thông tin tài khoản</h6>
                                    <div class="mb-2">
                                        <strong>Tên đăng nhập:</strong> <?= $user->tenDangNhap ?>
                                    </div>
                                    <div class="mb-2">
                                        <strong>Email:</strong> <?= $user->email ?>
                                    </div>
                                    <div class="mb-2">
                                        <strong>Số điện thoại:</strong> <?= $user->soDienThoai ? $user->soDienThoai : 'Chưa cập nhật' ?>
                                    </div>
                                    <div class="mb-2">
                                        <strong>Vai trò:</strong> 
                                        <span class="badge bg-info"><?= $user->tenVaiTro ?></span>
                                    </div>
                                    <div class="mb-2">
                                        <strong>Trạng thái:</strong> 
                                        <?php if ($user->trangThaiTK_id == 1): ?>
                                            <span class="badge bg-success">Hoạt động</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">Bị khoá</span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="mb-2">
                                        <strong>Ngày tạo:</strong> <?= date('d/m/Y H:i', strtotime($user->ngayTao)) ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Card Lịch sử hoạt động -->
                    <div class="card shadow mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">Lịch sử hoạt động</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Thời gian</th>
                                            <th>Hoạt động</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- Ví dụ hiển thị lịch sử hoạt động -->
                                        <tr>
                                            <td><?= date('d/m/Y H:i', strtotime($user->ngayTao)) ?></td>
                                            <td>Tài khoản được tạo</td>
                                        </tr>
                                        <!-- Nếu có thêm dữ liệu lịch sử, bạn có thể lặp thêm các dòng -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar: Avatar và Thao tác nhanh -->
                <div class="col-md-4">
                    <!-- Card Avatar -->
                    <div class="card shadow mb-4 text-center">
                        <div class="card-body">
                            <?php if (!empty($user->anhDaiDien)): ?>
                                <img src="<?= $user->anhDaiDien ?>" class="rounded-circle img-thumbnail mb-3" style="width: 150px; height: 150px; object-fit: cover;" alt="<?= $user->hoTen ?>">
                            <?php else: ?>
                                <img src="/DA_ADMIN_TEST/public/assets/img/avatar-default.png" class="rounded-circle img-thumbnail mb-3" style="width: 150px; height: 150px; object-fit: cover;" alt="Default Avatar">
                            <?php endif; ?>
                            <h5><?= $user->hoTen ?></h5>
                            <p class="text-muted"><?= $user->tenVaiTro ?></p>
                        </div>
                    </div>

                    <!-- Card Thao tác nhanh -->
                    <div class="card shadow mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">Thao tác nhanh</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <a href="/DA_ADMIN_TEST/User/editUser/<?= $user->id ?>" class="btn btn-primary">
                                    <i class="fas fa-edit"></i> Chỉnh sửa thông tin
                                </a>
                                <a href="/DA_ADMIN_TEST/User/changePassword/<?= $user->id ?>" class="btn btn-warning">
                                    <i class="fas fa-key"></i> Đổi mật khẩu
                                </a>
                                <?php if ($user->trangThaiTaiKhoan == 'Hoạt động'): ?>
                                    <a href="/DA_ADMIN_TEST/User/toggleAccountStatus/<?= $user->id ?>/1" class="btn btn-danger"
                                       onclick="return confirm('Bạn có chắc muốn khoá tài khoản này?')">
                                        <i class="fas fa-lock"></i> Khoá tài khoản
                                    </a>
                                <?php else: ?>
                                    <a href="/DA_ADMIN_TEST/User/toggleAccountStatus/<?= $user->id ?>/2" class="btn btn-success"
                                       onclick="return confirm('Bạn có chắc muốn mở khoá tài khoản này?')">
                                        <i class="fas fa-unlock"></i> Mở khoá tài khoản
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Card Thêm điểm tích luỹ -->
                    <div class="card shadow mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">Điểm tích luỹ</h5>
                        </div>
                        <div class="card-body">
                            <form action="/DA_ADMIN_TEST/User/addPoints" method="POST">
                                <input type="hidden" name="nguoiDung_id" value="<?= $user->nguoiDung_id ?>">
                                <div class="mb-3">
                                    <label for="points" class="form-label">Số điểm muốn thêm</label>
                                    <input type="number" class="form-control" id="points" name="points" min="1" required>
                                </div>
                                <div class="d-grid">
                                    <button type="submit" class="btn btn-success">
                                        <i class="fas fa-plus-circle"></i> Thêm điểm
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
  // Chọn ảnh đại diện trong sidebar (bạn có thể thay đổi selector nếu cần)
  var avatarImage = document.querySelector('.card.shadow.mb-4.text-center img');
  if (avatarImage) {
    avatarImage.style.cursor = 'pointer';
    avatarImage.addEventListener('click', function () {
      // Gán src của ảnh vừa click cho ảnh trong modal
      var modalImage = document.getElementById('modalImage');
      modalImage.src = this.src;
      
      // Khởi tạo và hiển thị modal (Bootstrap 5)
      var imageModal = new bootstrap.Modal(document.getElementById('imageModal'));
      imageModal.show();
    });
  }
});

</script>
<?php include 'app/views/admin/footerAdmin.php'; ?>
