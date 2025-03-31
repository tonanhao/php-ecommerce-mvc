<?php include 'app/views/admin/headerAdmin.php'; ?>
<div class="container-fluid">
    <h1 class="mt-4">Sửa Báo Cáo</h1>
    <form method="post" action="/DA_ADMIN_TEST/Admin/Dashboard/editReport/<?= htmlspecialchars($report['id']); ?>">
        <div class="mb-3">
            <label for="tieuDe" class="form-label">Tiêu Đề</label>
            <input type="text" name="tieuDe" id="tieuDe" class="form-control" 
                   value="<?= htmlspecialchars($report['tieuDe']); ?>" required>
        </div>
        <div class="mb-3">
            <label for="noiDung" class="form-label">Nội Dung</label>
            <textarea name="noiDung" id="noiDung" class="form-control" rows="5" required><?= htmlspecialchars($report['noiDung']); ?></textarea>
        </div>
        <button type="submit" class="btn btn-warning">Cập Nhật Báo Cáo</button>
    </form>
</div>
<?php include 'app/views/admin/footerAdmin.php'; ?>
