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
                    <!-- Bỏ phần alert Bootstrap truyền thống -->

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
document.addEventListener('DOMContentLoaded', function () {
    // Hiển thị thông báo từ session bằng SweetAlert2
    <?php if (isset($_SESSION['success_message'])): ?>
      Swal.fire({
        icon: 'success',
        title: 'Thành công',
        text: "<?= $_SESSION['success_message'] ?>",
        timer: 1500,
        showConfirmButton: false
      });
      <?php unset($_SESSION['success_message']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['error_message'])): ?>
      Swal.fire({
        icon: 'error',
        title: 'Lỗi',
        text: "<?= $_SESSION['error_message'] ?>",
        timer: 1500,
        showConfirmButton: false
      });
      <?php unset($_SESSION['error_message']); ?>
    <?php endif; ?>
});

// Hàm xác nhận xóa danh mục sản phẩm bằng SweetAlert2
function confirmDelete(id) {
    Swal.fire({
        title: 'Bạn có chắc chắn muốn xóa danh mục sản phẩm này?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Đồng ý',
        cancelButtonText: 'Hủy'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = '/DA_ADMIN_TEST/Admin/Category/deleteCategory/' + id;
        }
    });
}

// Khởi tạo DataTable với tiếng Việt
$(document).ready(function () {
    $('#dataTable').DataTable({
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.10.25/i18n/Vietnamese.json"
        }
    });
});
</script>

<?php include 'app/views/admin/footerAdmin.php'; ?>
