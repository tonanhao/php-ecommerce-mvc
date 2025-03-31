<?php include 'app/views/admin/headerAdmin.php'; ?>
<div class="container-fluid">
    <h1 class="mt-4">Danh sách Báo Cáo</h1>
    <a href="/DA_ADMIN_TEST/Admin/Dashboard/addReport" class="btn btn-primary mb-3">Thêm Báo Cáo</a>
    <a href="/DA_ADMIN_TEST/Admin/Dashboard/exportReports" class="btn btn-success mb-3">Xuất Báo Cáo (JSON)</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tiêu Đề</th>
                <th>Nội Dung</th>
                <th>Thời Gian</th>
                <th>Quản Trị Viên</th>
                <th>Thao Tác</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($reports as $report): ?>
            <tr>
                <td><?= htmlspecialchars($report['id']); ?></td>
                <td><?= htmlspecialchars($report['tieuDe']); ?></td>
                <td><?= htmlspecialchars($report['noiDung']); ?></td>
                <td><?= htmlspecialchars($report['thoiGianBaoCao']); ?></td>
                <td><?= htmlspecialchars($report['tenQuanTriVien']); ?></td>
                <td>
                    <a href="/DA_ADMIN_TEST/Admin/Dashboard/viewReport/<?= $report['id']; ?>" class="btn btn-info btn-sm">Xem</a>
                    <a href="/DA_ADMIN_TEST/Admin/Dashboard/editReport/<?= $report['id']; ?>" class="btn btn-warning btn-sm">Sửa</a>
                    <a href="/DA_ADMIN_TEST/Admin/Dashboard/deleteReport/<?= $report['id']; ?>" class="btn btn-danger btn-sm"
                       onclick="return confirm('Bạn có chắc chắn muốn xoá báo cáo này không?');">Xoá</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php include 'app/views/admin/footerAdmin.php'; ?>
