<?php
/* Sửa lỗi trong file listProducts.php */
include 'app/views/admin/headerAdmin.php'; // Sửa đường dẫn include
?>

<div class="container-fluid px-0">
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Danh sách sản phẩm</h6>
                    <a href="/DA_ADMIN_TEST/Admin/Product/addProduct" class="btn btn-primary">
                        <i class="fas fa-plus-circle"></i> Thêm sản phẩm
                    </a>
                </div>
                <div class="card-body">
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
                    
                    <div class="table-responsive">
                        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Hình ảnh</th>
                                    <th>Tên sản phẩm</th>
                                    <th>Giá</th>
                                    <th>Danh mục</th>
                                    <th>Số lượng tồn</th>
                                    <th>Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($products as $product): ?>
                                <tr style="text-align: center;vertical-align: middle;">
                                    <td>#<?= $product['id'] ?></td>
                                    
                                    <td>
                                        <img src="<?= $product['hinhAnh'] ?? 'app/uploads/products/default.png' ?>" 
                                             alt="<?= $product['tenSanPham'] ?>" 
                                             class="img-thumbnail" 
                                             style="max-width: 50px; max-height: 50px;">
                                    </td>
                                    <td style="text-align: left;"><?= $product['tenSanPham'] ?></td>
                                    <td style="text-align: right;"><?= number_format($product['gia'], 0, ',', '.') ?> VNĐ</td>
                                    <td>
                                    <?php echo htmlspecialchars($product['category_name'], ENT_QUOTES, 'UTF-8'); ?>
                                    </td>
                                    <td><?= $product['soLuongTon'] ?></td>
                                    <td>
                                        <a href="/DA_ADMIN_TEST/Admin/Product/showProduct/<?= $product['id'] ?>" class="btn btn-info btn-sm">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="/DA_ADMIN_TEST/Admin/Product/editProduct/<?= $product['id'] ?>" class="btn btn-warning btn-sm">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="javascript:void(0);" class="btn btn-danger btn-sm" 
                                           onclick="confirmDelete(<?= $product['id'] ?>)">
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
    // Get all alert elements
    var alerts = document.querySelectorAll('.alert');
    
    // Function to close an alert
    function closeAlert(alert) {
        // Remove the show class to start the fade out
        alert.classList.remove('show');
        
        // After the fade animation completes, hide the element
        setTimeout(function() {
            alert.style.display = 'none';
        }, 150);
    }
    
    // Set up manual close buttons
    var closeButtons = document.querySelectorAll('.alert .close');
    closeButtons.forEach(function(button) {
        button.addEventListener('click', function() {
            var alert = this.closest('.alert');
            closeAlert(alert);
        });
    });
    
    // Auto-close alerts after 2 seconds
    alerts.forEach(function(alert) {
        setTimeout(function() {
            closeAlert(alert);
        }, 1500); // 2000 milliseconds = 2 seconds
    });
});
function confirmDelete(id) {
    if (confirm('Bạn có chắc chắn muốn xóa sản phẩm này?')) {
        window.location.href = '/DA_ADMIN_TEST/Admin/Product/deleteProduct/' + id;
    }
}

$(document).ready(function() {
    $('#dataTable').DataTable({
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.10.25/i18n/Vietnamese.json"
        }
    });
});
</script>

<?php include 'app/views/admin/footerAdmin.php'; ?>