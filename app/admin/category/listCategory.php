<?php
/* Sửa lỗi trong file listProducts.php */
include 'app/views/admin/headerAdmin.php'; // Sửa đường dẫn include
?>

<div class="container-fluid px-0">
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Danh sách danh mục sản phẩm</h6>
                    <a href="/DA_ADMIN_TEST/Admin/Category/addCategory" class="btn btn-primary">
                        <i class="fas fa-plus-circle"></i> Thêm danh mục sản phẩm
                    </a>
                </div>
                <div class="card-body">
                    <?php if (isset($_SESSION['success_message'])): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?= $_SESSION['success_message'] ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <?php unset($_SESSION['success_message']); ?>
                    <?php endif; ?>
                    
                    <?php if (isset($_SESSION['error_message'])): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?= $_SESSION['error_message'] ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <?php unset($_SESSION['error_message']); ?>
                    <?php endif; ?>
                    
                    <div class="table-responsive">
                        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Hình ảnh</th>
                                    <th>Tên danh mục</th>
                                    <th>Mô tả</th>
                                    <th>Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($categories as $category): ?>
                                <tr style="text-align: center; vertical-align: middle;">
                                    <td>#<?= htmlspecialchars($category->id); ?></td>
                                    <td>
                                            <?php if (!empty($category->anhDanhMuc)): ?>
                                                <img src="<?= $category->anhDanhMuc ?>" class="img-thumbnail"
                                                    style="max-width: 50px; max-height: 50px;" alt="<?= $category->tenDanhMuc ?>">
                                            <?php else: ?>
                                                <img src="/DA_ADMIN_TEST/app/uploads/categories/default.png" class="img-thumbnail"
                                                    style="max-width: 50px; max-height: 50px;" alt="Default Avatar">
                                            <?php endif; ?>
                                        </td>
                                    <td><?= htmlspecialchars($category->tenDanhMuc); ?></td>
                                    <td><?= htmlspecialchars($category->moTa); ?></td>
                                    <td>
                                        <a href="/DA_ADMIN_TEST/Admin/Category/editCategory/<?= $category->id ?>" class="btn btn-warning btn-sm">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="javascript:void(0);" class="btn btn-danger btn-sm" 
                                           onclick="confirmDelete(<?= $category->id ?>)">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Lấy tất cả các phần tử alert
    var alerts = document.querySelectorAll('.alert');
    
    // Hàm đóng alert
    function closeAlert(alert) {
        alert.classList.remove('show');
        setTimeout(function() {
            alert.style.display = 'none';
        }, 150);
    }
    
    // Thiết lập sự kiện cho nút đóng
    var closeButtons = document.querySelectorAll('.alert .close');
    closeButtons.forEach(function(button) {
        button.addEventListener('click', function() {
            var alert = this.closest('.alert');
            closeAlert(alert);
        });
    });
    
    // Tự động đóng alert sau 1.5 giây
    alerts.forEach(function(alert) {
        setTimeout(function() {
            closeAlert(alert);
        }, 1500);
    });
});

// Hàm xác nhận xóa danh mục sản phẩm
function confirmDelete(id) {
    if (confirm('Bạn có chắc chắn muốn xóa danh mục sản phẩm này?')) {
        window.location.href = '/DA_ADMIN_TEST/Admin/Category/deleteCategory/' + id;
    }
}

// Khởi tạo DataTable khi tài liệu đã sẵn sàng
$(document).ready(function() {
    $('#dataTable').DataTable({
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.10.25/i18n/Vietnamese.json"
        }
    });
});
</script>

<?php include 'app/views/admin/footerAdmin.php'; ?>
