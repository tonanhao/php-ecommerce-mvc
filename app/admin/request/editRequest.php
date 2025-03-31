<?php include 'app/views/admin/headerAdmin.php'; ?>

<div class="container-fluid px-0">
  <div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 text-gray-800">Chỉnh sửa yêu cầu hỗ trợ</h1>
    <a href="/DA_ADMIN_TEST/Admin/Request/view/<?= $supportRequest['id'] ?>" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
      <i class="fas fa-arrow-left fa-sm text-white-50"></i> Quay lại
    </a>
  </div>

  <?php if (isset($_SESSION['error_message'])): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
      <?= $_SESSION['error_message'] ?>
      <button type="button" class="close" data-dismiss="alert" aria-label="Close" style="display: none;">
        <span aria-hidden="true">&times;</span>
      </button>
    </div>
    <?php unset($_SESSION['error_message']); ?>
  <?php endif; ?>

  <div class="card shadow mb-4">
    <div class="card-header py-3">
      <h6 class="m-0 font-weight-bold text-primary">Thông tin yêu cầu</h6>
    </div>
    <div class="card-body">
      <form action="/DA_ADMIN_TEST/Admin/Request/updateStatus/<?= $supportRequest['id'] ?>" method="POST">
        <!-- Ví dụ: Trường tiêu đề (bỏ comment nếu cần sử dụng)
        <div class="form-group">
          <label for="tieuDe">Tiêu đề</label>
          <input type="text" name="tieuDe" id="tieuDe" class="form-control" value="<?= htmlspecialchars($supportRequest['tieuDe'], ENT_QUOTES, 'UTF-8') ?>" required>
        </div>
        -->
        <!-- Ví dụ: Trường nội dung (bỏ comment nếu cần sử dụng)
        <div class="form-group">
          <label for="noiDung">Nội dung</label>
          <textarea name="noiDung" id="noiDung" class="form-control" rows="6" required><?= htmlspecialchars($supportRequest['noiDung'], ENT_QUOTES, 'UTF-8') ?></textarea>
        </div>
        -->

        <div class="form-group">
          <label for="trangThaiId">Trạng thái yêu cầu</label>
          <select name="trangThaiId" id="trangThaiId" class="form-control" required>
            <?php foreach ($statuses as $status): ?>
              <option value="<?= htmlspecialchars($status['id'], ENT_QUOTES, 'UTF-8') ?>" <?= ($status['tenTrangThai'] == $supportRequest['trangThai']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($status['tenTrangThai'], ENT_QUOTES, 'UTF-8') ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="mt-4 d-flex justify-content-end">
          <button type="submit" class="btn btn-primary mr-2">
            <i class="fas fa-save"></i> Cập nhật yêu cầu
          </button>
          <a href="/DA_ADMIN_TEST/Admin/Request/view/<?= $supportRequest['id'] ?>" class="btn btn-secondary">
            <i class="fas fa-times"></i> Hủy
          </a>
        </div>
      </form>
    </div>
  </div>
</div>

<?php include 'app/views/admin/footerAdmin.php'; ?>
