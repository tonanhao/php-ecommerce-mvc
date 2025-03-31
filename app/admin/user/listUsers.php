<?php
include 'app/views/admin/headerAdmin.php';
?>

<div class="container-fluid px-0" id="users">
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <!-- Header của card -->
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Quản lý người dùng</h6>
                    <a href="/DA_ADMIN_TEST/Admin/User/addUser" class="btn btn-primary">
                        <i class="fas fa-plus-circle"></i> Thêm người dùng
                    </a>
                </div>
                <div class="card-body">
                    <!-- Thông báo sẽ được hiển thị qua SweetAlert2, do đó không cần div alert ở đây -->
                    
                    <!-- Tìm kiếm và Lọc dữ liệu -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="input-group">
                                <input type="text" id="searchInput" class="form-control"
                                    placeholder="Tìm kiếm theo tên, email...">
                                <button class="btn btn-outline-secondary" type="button" id="btnSearch">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex justify-content-end">
                                <select id="filterRole" class="form-select w-auto me-2">
                                    <option value="">Tất cả vai trò</option>
                                    <option value="Quản trị viên">Quản trị viên</option>
                                    <option value="Nhân viên">Nhân viên</option>
                                    <option value="Khách hàng">Khách hàng</option>
                                </select>
                                <select id="filterStatus" class="form-select w-auto">
                                    <option value="">Tất cả trạng thái</option>
                                    <option value="Hoạt động">Hoạt động</option>
                                    <option value="Bị khoá">Bị khoá</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Bảng danh sách người dùng -->
                    <div class="table-responsive">
                        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Ảnh</th>
                                    <th>Họ tên</th>
                                    <th>Tên đăng nhập</th>
                                    <th>Email</th>
                                    <th>Số điện thoại</th>
                                    <th>Vai trò</th>
                                    <th>Trạng thái</th>
                                    <th>Điểm tích luỹ</th>
                                    <th>Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $count = 1; ?>
                                <?php foreach ($users as $user): ?>
                                    <tr style="text-align: center; vertical-align: middle;">
                                        <td><?= $count++ ?></td>
                                        <td>
                                            <?php if (!empty($user->anhDaiDien)): ?>
                                                <img src="<?= $user->anhDaiDien ?>" class="img-thumbnail"
                                                    style="max-width: 50px; max-height: 50px;" alt="<?= $user->hoTen ?>">
                                            <?php else: ?>
                                                <img src="/DA_ADMIN_TEST/app/uploads/users/default.png" class="img-thumbnail"
                                                    style="max-width: 50px; max-height: 50px;" alt="Default Avatar">
                                            <?php endif; ?>
                                        </td>
                                        <td style="text-align: left;"><?= $user->hoTen ?></td>
                                        <td><?= $user->tenDangNhap ?></td>
                                        <td style="text-align: left;"><?= $user->email ?></td>
                                        <td><?= $user->soDienThoai ?></td>
                                        <td>
                                            <span class="badge bg-info"><?= $user->tenVaiTro ?></span>
                                        </td>
                                        <td>
                                            <?php if ($user->trangThaiTK == 1): ?>
                                                <span class="badge bg-success">Hoạt động</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger">Bị khoá</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= $user->diemTichLuy ?></td>
                                        <td>
                                            <a href="/DA_ADMIN_TEST/Admin/User/viewUser/<?= $user->id ?>"
                                                class="btn btn-sm btn-info" title="Xem chi tiết">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="/DA_ADMIN_TEST/Admin/User/editUser/<?= $user->id ?>"
                                                class="btn btn-sm btn-primary" title="Chỉnh sửa">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <!-- Thay đổi hành động xoá sử dụng SweetAlert2 -->
                                            <a href="javascript:void(0);" 
                                               class="btn btn-sm btn-danger" 
                                               title="Xoá tài khoản người dùng" 
                                               onclick="confirmAction('Bạn có chắc muốn xoá tài khoản người dùng này?', '/DA_ADMIN_TEST/Admin/User/deleteUser/<?= $user->id ?>')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                            <?php if ($user->trangThaiTK == 1): ?>
                                                <a href="javascript:void(0);" 
                                                   class="btn btn-sm btn-warning" 
                                                   title="Khoá tài khoản" 
                                                   onclick="confirmAction('Bạn có chắc muốn khoá tài khoản này?', '/DA_ADMIN_TEST/Admin/User/toggleAccountStatus/<?= $user->id ?>/1')">
                                                    <i class="fas fa-lock"></i>
                                                </a>
                                            <?php else: ?>
                                                <a href="javascript:void(0);" 
                                                   class="btn btn-sm btn-success" 
                                                   title="Mở khoá tài khoản" 
                                                   onclick="confirmAction('Bạn có chắc muốn mở khoá tài khoản này?', '/DA_ADMIN_TEST/Admin/User/toggleAccountStatus/<?= $user->id ?>/2')">
                                                    <i class="fas fa-unlock"></i>
                                                </a>
                                            <?php endif; ?>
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

<!-- Script hiển thị thông báo session bằng SweetAlert2 -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    <?php if (isset($_SESSION['success_message'])): ?>
        Swal.fire({
            icon: 'success',
            title: 'Thành công',
            text: '<?= addslashes($_SESSION['success_message']) ?>',
            timer: 1500,
            showConfirmButton: false
        });
        <?php unset($_SESSION['success_message']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['error_message'])): ?>
        Swal.fire({
            icon: 'error',
            title: 'Lỗi',
            text: '<?= addslashes($_SESSION['error_message']) ?>',
            timer: 1500,
            showConfirmButton: false
        });
        <?php unset($_SESSION['error_message']); ?>
    <?php endif; ?>
});
</script>

<!-- Script xác nhận hành động (xóa, khoá/mở khoá) sử dụng SweetAlert2 -->
<script>
function confirmAction(message, url) {
    Swal.fire({
        title: 'Xác nhận',
        text: message,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Đồng ý',
        cancelButtonText: 'Hủy'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = url;
        }
    });
}
</script>

<!-- Script khởi tạo DataTable -->
<script>
$(document).ready(function () {
    $('#dataTable').DataTable({
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.10.25/i18n/Vietnamese.json"
        }
    });
});
</script>

<!-- Các script khác (phân trang, lọc, tìm kiếm) giữ nguyên -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const table = document.getElementById('dataTable');
    if (!table) return;
    const tbody = table.querySelector('tbody');
    const rows = tbody.querySelectorAll('tr');
    const rowsPerPage = 20;
    const paginationContainer = document.querySelector('.pagination');

    if (rows.length <= rowsPerPage) {
        if (paginationContainer) {
            paginationContainer.style.display = 'none';
        }
        return;
    } else {
        if (paginationContainer) {
            paginationContainer.style.display = 'flex';
        }
    }

    const totalPages = Math.ceil(rows.length / rowsPerPage);
    paginationContainer.innerHTML = '';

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
            paginationContainer.querySelectorAll('.page-item').forEach(function (el) {
                el.classList.remove('active');
            });
            li.classList.add('active');
            displayPage(i);
        });
        li.appendChild(a);
        paginationContainer.appendChild(li);
    }

    function displayPage(page) {
        rows.forEach(function (row) {
            row.style.display = 'none';
        });
        const start = (page - 1) * rowsPerPage;
        const end = start + rowsPerPage;
        for (let i = start; i < end && i < rows.length; i++) {
            rows[i].style.display = '';
        }
    }
    displayPage(1);
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('searchInput');
    const filterRole = document.getElementById('filterRole');
    const filterStatus = document.getElementById('filterStatus');
    const table = document.getElementById('dataTable');
    const tbody = table.querySelector('tbody');
    const rows = tbody.querySelectorAll('tr');

    function filterTable() {
        const searchValue = searchInput.value.trim().toLowerCase();
        const roleValue = filterRole.value.trim().toLowerCase();
        const statusValue = filterStatus.value.trim().toLowerCase();

        rows.forEach(function (row) {
            const hoTen = row.cells[2] ? row.cells[2].textContent.toLowerCase() : "";
            const email = row.cells[4] ? row.cells[4].textContent.toLowerCase() : "";
            const role = row.cells[6] ? row.cells[6].textContent.toLowerCase() : "";
            const status = row.cells[7] ? row.cells[7].textContent.toLowerCase() : "";

            const matchesSearch = (hoTen.indexOf(searchValue) > -1 || email.indexOf(searchValue) > -1);
            const matchesRole = roleValue === "" || role.indexOf(roleValue) > -1;
            const matchesStatus = statusValue === "" || status.indexOf(statusValue) > -1;

            if (matchesSearch && matchesRole && matchesStatus) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }

    searchInput.addEventListener('keyup', filterTable);
    filterRole.addEventListener('change', filterTable);
    filterStatus.addEventListener('change', filterTable);
    document.getElementById('btnSearch').addEventListener('click', filterTable);
});
</script>


<?php include 'app/views/admin/footerAdmin.php'; ?>