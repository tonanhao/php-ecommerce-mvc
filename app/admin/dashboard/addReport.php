<?php include 'app/views/admin/headerAdmin.php'; ?>
<div class="container-fluid">
    <h1 class="mt-4">Thêm Báo Cáo Mới</h1>
    <form method="post" action="/DA_ADMIN_TEST/Admin/Dashboard/addReport">
        <div class="mb-3">
            <label for="quanTriVienId" class="form-label">ID Quản Trị Viên</label>
            <input type="number" name="quanTriVienId" id="quanTriVienId" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="tieuDe" class="form-label">Tiêu Đề</label>
            <input type="text" name="tieuDe" id="tieuDe" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="noiDung" class="form-label">Nội Dung</label>
            <textarea name="noiDung" id="noiDung" class="form-control" rows="5" required></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Thêm Báo Cáo</button>
    </form>
</div>
<?php include 'app/views/admin/footerAdmin.php'; ?>
