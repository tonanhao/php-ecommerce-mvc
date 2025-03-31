<?php include 'app/views/admin/headerAdmin.php'; ?>

<div class="container-fluid px-0">
  <!-- Header và nút quay lại -->
  <div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 text-gray-800">Chi tiết yêu cầu hỗ trợ</h1>
    <div>
      <a href="/DA_ADMIN_TEST/Admin/Request/edit/<?= $supportRequest['id'] ?>" class="btn btn-warning btn-sm shadow-sm mr-2">
        <i class="fas fa-edit fa-sm text-white-50"></i> Chỉnh sửa yêu cầu
      </a>
      <a href="/DA_ADMIN_TEST/Admin/Request" class="btn btn-secondary btn-sm shadow-sm">
        <i class="fas fa-arrow-left fa-sm text-white-50"></i> Quay lại danh sách
      </a>
    </div>
  </div>

  <!-- Thông báo (success / error) -->
  <?php if (isset($_SESSION['success_message'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      <?= $_SESSION['success_message'] ?>
      <button type="button" class="close" data-dismiss="alert" aria-label="Close" style="display: none;">
        <span aria-hidden="true">&times;</span>
      </button>
    </div>
    <?php unset($_SESSION['success_message']); ?>
  <?php endif; ?>

  <?php if (isset($_SESSION['error_message'])): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
      <?= $_SESSION['error_message'] ?>
      <button type="button" class="close" data-dismiss="alert" aria-label="Close" style="display: none;">
        <span aria-hidden="true">&times;</span>
      </button>
    </div>
    <?php unset($_SESSION['error_message']); ?>
  <?php endif; ?>

  <!-- Thông tin yêu cầu hỗ trợ -->
  <div class="card shadow mb-4">
    <div class="card-header py-3">
      <h6 class="m-0 font-weight-bold text-primary">Thông tin yêu cầu</h6>
    </div>
    <div class="card-body">
      <div class="row mb-2">
        <div class="col-md-3 font-weight-bold"><strong>ID:</strong></div>
        <div class="col-md-9">#<?= htmlspecialchars($supportRequest['id'], ENT_QUOTES, 'UTF-8') ?></div>
      </div>
      <div class="row mb-2">
        <div class="col-md-3 font-weight-bold"><strong>Họ tên:</strong></div>
        <div class="col-md-9"><?= htmlspecialchars($supportRequest['hoTen'], ENT_QUOTES, 'UTF-8') ?></div>
      </div>
      <div class="row mb-2">
        <div class="col-md-3 font-weight-bold"><strong>Email:</strong></div>
        <div class="col-md-9"><?= htmlspecialchars($supportRequest['email'], ENT_QUOTES, 'UTF-8') ?></div>
      </div>
      <div class="row mb-2">
        <div class="col-md-3 font-weight-bold"><strong>Số điện thoại:</strong></div>
        <div class="col-md-9"><?= htmlspecialchars($supportRequest['soDienThoai'], ENT_QUOTES, 'UTF-8') ?></div>
      </div>
      <div class="row mb-2">
        <div class="col-md-3 font-weight-bold"><strong>Tiêu đề:</strong></div>
        <div class="col-md-9"><?= htmlspecialchars($supportRequest['tieuDe'], ENT_QUOTES, 'UTF-8') ?></div>
      </div>
      <div class="row mb-2">
        <div class="col-md-3 font-weight-bold"><strong>Nội dung:</strong></div>
        <div class="col-md-9"><?= nl2br(htmlspecialchars($supportRequest['noiDung'], ENT_QUOTES, 'UTF-8')) ?></div>
      </div>
      <div class="row mb-2">
        <div class="col-md-3 font-weight-bold"><strong>Ngày tạo:</strong></div>
        <div class="col-md-9"><?= htmlspecialchars($supportRequest['ngayTao'], ENT_QUOTES, 'UTF-8') ?></div>
      </div>
      <div class="row">
        <div class="col-md-3 font-weight-bold"><strong>Trạng thái:</strong></div>
        <div class="col-md-9">
        <span class="badge bg-success p-2"><?= htmlspecialchars($supportRequest['trangThai'], ENT_QUOTES, 'UTF-8') ?></span>
        </div>
      </div>
    </div>
  </div>

  <!-- Cập nhật trạng thái yêu cầu -->
  <div class="card shadow mb-4">
    <div class="card-header py-3">
      <h6 class="m-0 font-weight-bold text-primary">Cập nhật trạng thái yêu cầu</h6>
    </div>
    <div class="card-body">
      <form action="/DA_ADMIN_TEST/Admin/Request/updateStatus/<?= $supportRequest['id'] ?>" method="POST">
        <div class="form-group">
          <label for="trangThaiId">Trạng thái</label>
          <select name="trangThaiId" id="trangThaiId" class="form-control">
            <?php foreach ($statuses as $status): ?>
              <option value="<?= htmlspecialchars($status['id'], ENT_QUOTES, 'UTF-8') ?>" <?= ($status['tenTrangThai'] == $supportRequest['trangThai']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($status['tenTrangThai'], ENT_QUOTES, 'UTF-8') ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="mt-3 text-right">
          <button type="submit" class="btn btn-primary">
            <i class="fas fa-sync-alt"></i> Cập nhật trạng thái
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- Danh sách phản hồi -->
  <div class="card shadow mb-4">
    <div class="card-header py-3">
      <h6 class="m-0 font-weight-bold text-primary">Phản hồi</h6>
    </div>
    <div class="card-body">
      <?php if (!empty($responses)): ?>
        <?php foreach ($responses as $response): ?>
          <div class="border rounded p-3 mb-3">
            <div class="d-flex justify-content-between align-items-center mb-1">
              <span class="font-weight-bold">Người phản hồi: <?= htmlspecialchars($response['nhanVienTen'], ENT_QUOTES, 'UTF-8') ?></span>
              <small class="text-muted"><?= htmlspecialchars($response['ngayPhanHoi'], ENT_QUOTES, 'UTF-8') ?></small>
            </div>
            <p class="mb-0"><?= nl2br(htmlspecialchars($response['noiDung'], ENT_QUOTES, 'UTF-8')) ?></p>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="alert alert-info" role="alert">
          Chức năng phản hồi đang được phát triển.
        </div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Form thêm phản hồi -->
  <div class="card shadow mb-4">
    <div class="card-header py-3">
      <h6 class="m-0 font-weight-bold text-primary">Thêm phản hồi</h6>
    </div>
    <div class="card-body">
      <!-- <form action="/DA_ADMIN_TEST/Admin/Request/addResponse/<?= $supportRequest['id'] ?>" method="POST">
        <div class="form-group">
          <label for="nhanVienId">Nhân viên phản hồi</label>
          <select name="nhanVienId" id="nhanVienId" class="form-control" required>
            <option value="">-- Chọn nhân viên --</option>
            <?php foreach ($supportStaff as $staff): ?>
              <option value="<?= htmlspecialchars($staff['id'], ENT_QUOTES, 'UTF-8') ?>">
                <?= htmlspecialchars($staff['hoTen'], ENT_QUOTES, 'UTF-8') ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label for="noiDung">Nội dung phản hồi</label>
          <textarea name="noiDung" id="noiDung" class="form-control" rows="4" required></textarea>
        </div>
        <div class="mt-3 text-right">
          <button type="submit" class="btn btn-success">
            <i class="fas fa-paper-plane"></i> Gửi phản hồi
          </button>
        </div>
      </form> -->
      <div class="alert alert-info" role="alert">
          Chức năng phản hồi đang được phát triển.
        </div>
    </div>
  </div>
</div>

<?php include 'app/views/admin/footerAdmin.php'; ?>
