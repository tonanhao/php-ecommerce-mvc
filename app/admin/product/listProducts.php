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
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close"
                                style="display: none;">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <?php unset($_SESSION['success_message']); ?>
                    <?php endif; ?>

                    <?php if (isset($_SESSION['error_message'])): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?= $_SESSION['error_message'] ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close"
                                style="display: none;">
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
                                    <th>Badges</th>
                                    <th>Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($products as $product): ?>
                                    <tr style="text-align: center;vertical-align: middle;">
                                        <td>#<?= $product['id'] ?></td>

                                        <td>
                                            <img src="<?= $product['hinhAnh'] ?? 'app/uploads/products/default.png' ?>"
                                                alt="<?= $product['tenSanPham'] ?>" class="img-thumbnail"
                                                style="max-width: 50px; max-height: 50px;">
                                        </td>
                                        <td style="text-align: left;"><?= $product['tenSanPham'] ?></td>
                                        <td style="text-align: right;"><?= number_format($product['gia'], 0, ',', '.') ?>
                                            VNĐ</td>
                                        <td>
                                            <?php echo htmlspecialchars($product['category_name'], ENT_QUOTES, 'UTF-8'); ?>
                                        </td>
                                        <td><span class="badge bg-success"><?= $product['soLuongTon'] ?> Sản phẩm</span></td>
                                        <td>
                                            <span class="badge bg-info"><?php echo htmlspecialchars($product['badge_name'], ENT_QUOTES, 'UTF-8'); ?></span>
                                        </td>
                                        <td>
                                            <a href="/DA_ADMIN_TEST/Admin/Product/showProduct/<?= $product['id'] ?>"
                                                class="btn btn-info btn-sm">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="/DA_ADMIN_TEST/Admin/Product/editProduct/<?= $product['id'] ?>"
                                                class="btn btn-warning btn-sm">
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
                    <!-- Phân trang -->
                    <nav aria-label="Page navigation">
                        <ul class="pagination justify-content-center">
                            <li class="page-item disabled">
                                <a class="page-link" href="#" tabindex="-1" aria-disabled="true">Trước</a>
                            </li>
                            <li class="page-item active"><a class="page-link" href="#">1</a></li>
                            <li class="page-item"><a class="page-link" href="#">2</a></li>
                            <li class="page-item"><a class="page-link" href="#">3</a></li>
                            <li class="page-item">
                                <a class="page-link" href="#">Sau</a>
                            </li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Get all alert elements
        var alerts = document.querySelectorAll('.alert');

        // Function to close an alert
        function closeAlert(alert) {
            // Remove the show class to start the fade out
            alert.classList.remove('show');

            // After the fade animation completes, hide the element
            setTimeout(function () {
                alert.style.display = 'none';
            }, 150);
        }

        // Set up manual close buttons
        var closeButtons = document.querySelectorAll('.alert .close');
        closeButtons.forEach(function (button) {
            button.addEventListener('click', function () {
                var alert = this.closest('.alert');
                closeAlert(alert);
            });
        });

        // Auto-close alerts after 2 seconds
        alerts.forEach(function (alert) {
            setTimeout(function () {
                closeAlert(alert);
            }, 1500); // 2000 milliseconds = 2 seconds
        });
    });
    function confirmDelete(id) {
        if (confirm('Bạn có chắc chắn muốn xóa sản phẩm này?')) {
            window.location.href = '/DA_ADMIN_TEST/Admin/Product/deleteProduct/' + id;
        }
    }

    $(document).ready(function () {
        $('#dataTable').DataTable({
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.25/i18n/Vietnamese.json"
            }
        });
    });
</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const table = document.getElementById('dataTable');
        if (!table) return;
        const tbody = table.querySelector('tbody');
        const rows = tbody.querySelectorAll('tr');
        const rowsPerPage = 16;
        const paginationContainer = document.querySelector('.pagination');

        // Nếu số hàng ít hơn hoặc bằng số dòng mỗi trang => ẩn phân trang
        if (rows.length <= rowsPerPage) {
            if (paginationContainer) {
                paginationContainer.style.display = 'none';
            }
            return;
        } else {
            // Nếu có nhiều hơn 20 hàng, hiển thị khối phân trang
            if (paginationContainer) {
                paginationContainer.style.display = 'flex';
            }
        }

        const totalPages = Math.ceil(rows.length / rowsPerPage);
        // Xóa nội dung HTML cũ nếu có
        paginationContainer.innerHTML = '';

        // Tạo nút phân trang động theo số trang cần hiển thị
        for (let i = 1; i <= totalPages; i++) {
            const li = document.createElement('li');
            li.classList.add('page-item');
            if (i === 1) li.classList.add('active');
            const a = document.createElement('a');
            a.classList.add('page-link');
            a.href = "#";
            a.textContent = i;
            a.addEventListener('click', function (e) {
                e.preventDefault();
                // Cập nhật trạng thái active cho nút phân trang
                paginationContainer.querySelectorAll('.page-item').forEach(function (el) {
                    el.classList.remove('active');
                });
                li.classList.add('active');
                displayPage(i);
            });
            li.appendChild(a);
            paginationContainer.appendChild(li);
        }

        // Hàm hiển thị trang theo số thứ tự
        function displayPage(page) {
            // Ẩn tất cả các hàng
            rows.forEach(function (row) {
                row.style.display = 'none';
            });
            // Tính chỉ số bắt đầu và kết thúc của hàng cần hiển thị
            const start = (page - 1) * rowsPerPage;
            const end = start + rowsPerPage;
            for (let i = start; i < end && i < rows.length; i++) {
                rows[i].style.display = '';
            }
        }

        // Hiển thị trang đầu tiên mặc định
        displayPage(1);
    });

</script>
<?php include 'app/views/admin/footerAdmin.php'; ?>