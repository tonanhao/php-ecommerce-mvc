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
                    <!-- Hiển thị thông báo -->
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

                    <!-- Tìm kiếm và Lọc dữ liệu -->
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
                                            <a href="/DA_ADMIN_TEST/Admin/User/deleteUser/<?= $user->id ?>"
                                                class="btn btn-sm btn-danger" title="Xoá tài khoản người dùng"
                                                onclick="return confirm('Bạn có chắc muốn xoá tài khoản người dùng này?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                            <?php if ($user->trangThaiTK == 1): ?>
                                                <a href="/DA_ADMIN_TEST/Admin/User/toggleAccountStatus/<?= $user->id ?>/1"
                                                    class="btn btn-sm btn-warning" title="Khoá tài khoản"
                                                    onclick="return confirm('Bạn có chắc muốn khoá tài khoản này?')">
                                                    <i class="fas fa-lock"></i>
                                                </a>
                                            <?php else: ?>
                                                <a href="/DA_ADMIN_TEST/Admin/User/toggleAccountStatus/<?= $user->id ?>/2"
                                                    class="btn btn-sm btn-success" title="Mở khoá tài khoản"
                                                    onclick="return confirm('Bạn có chắc muốn mở khoá tài khoản này?')">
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

<!-- Script tự động đóng thông báo và khởi tạo DataTable -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Tự động đóng các alert sau 1.5 giây
        var alerts = document.querySelectorAll('.alert');
        alerts.forEach(function (alert) {
            setTimeout(function () {
                alert.classList.remove('show');
                setTimeout(function () {
                    alert.style.display = 'none';
                }, 150);
            }, 1500);
        });
    });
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
        const rowsPerPage = 20;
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
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Lấy các phần tử cần thiết
        const searchInput = document.getElementById('searchInput');
        const filterRole = document.getElementById('filterRole');
        const filterStatus = document.getElementById('filterStatus');
        const table = document.getElementById('dataTable');
        const tbody = table.querySelector('tbody');
        const rows = tbody.querySelectorAll('tr');

        // Hàm lọc các hàng theo tìm kiếm và bộ lọc
        function filterTable() {
            const searchValue = searchInput.value.trim().toLowerCase();
            const roleValue = filterRole.value.trim().toLowerCase();
            const statusValue = filterStatus.value.trim().toLowerCase();

            rows.forEach(function (row) {
                // Lấy các cột cần so sánh (giả sử cột Họ tên, Email, Vai trò và Trạng thái)
                const hoTen = row.cells[2] ? row.cells[2].textContent.toLowerCase() : "";
                const email = row.cells[4] ? row.cells[4].textContent.toLowerCase() : "";
                // Lấy vai trò từ badge (cột 6)
                const role = row.cells[6] ? row.cells[6].textContent.toLowerCase() : "";
                // Lấy trạng thái từ badge (cột 7)
                const status = row.cells[7] ? row.cells[7].textContent.toLowerCase() : "";

                // Kiểm tra điều kiện tìm kiếm và lọc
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

        // Gọi filterTable mỗi khi có sự thay đổi trên các trường tìm kiếm, lọc
        searchInput.addEventListener('keyup', filterTable);
        filterRole.addEventListener('change', filterTable);
        filterStatus.addEventListener('change', filterTable);

        // Nếu muốn kích hoạt tìm kiếm khi nhấn nút search
        document.getElementById('btnSearch').addEventListener('click', filterTable);
    });
</script>


<?php include 'app/views/admin/footerAdmin.php'; ?>