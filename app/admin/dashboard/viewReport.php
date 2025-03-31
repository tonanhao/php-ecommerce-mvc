<?php include 'app/views/admin/headerAdmin.php'; ?>
<div class="container-fluid">
    <h1 class="mt-4">Chi Tiết Báo Cáo</h1>
    <div class="card">
        <div class="card-header">
            <strong><?= htmlspecialchars($report['tieuDe']); ?></strong>
        </div>
        <div class="card-body">
            <p><?= nl2br(htmlspecialchars($report['noiDung'])); ?></p>
            <p><small>Được tạo bởi: <?= htmlspecialchars($report['tenQuanTriVien']); ?> vào <?= htmlspecialchars($report['thoiGianBaoCao']); ?></small></p>
        </div>
    </div>
    <a href="/DA_ADMIN_TEST/Admin/Dashboard/listReports" class="btn btn-secondary mt-3">Quay Lại Danh Sách</a>
</div>
<?php include 'app/views/admin/footerAdmin.php'; ?>
