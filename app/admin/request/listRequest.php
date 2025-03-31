<?php
include 'app/views/admin/headerAdmin.php';
?>

<div class="container-fluid px-0">
  <div class="row">
    <div class="col-12">
      <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
          <h6 class="m-0 font-weight-bold text-primary">Danh sách yêu cầu hỗ trợ</h6>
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

          <!-- Tìm kiếm và Lọc dữ liệu -->
          <div class="row mb-3">
            <div class="col-md-6">
              <div class="input-group">
                <input type="text" id="searchInput" class="form-control" placeholder="Tìm kiếm theo tên, email, số điện thoại...">
                <button class="btn btn-outline-secondary" type="button" id="btnSearch">
                  <i class="fas fa-search"></i>
                </button>
              </div>
            </div>
            <div class="col-md-6">
              <div class="d-flex justify-content-end">
                <select id="filterStatus" class="form-select w-auto me-2">
                  <option value="">Trạng thái yêu cầu</option>
                  <?php foreach ($statuses as $status): ?>
                    <option value="<?= htmlspecialchars($status['tenTrangThai'], ENT_QUOTES, 'UTF-8') ?>">
                      <?= htmlspecialchars($status['tenTrangThai'], ENT_QUOTES, 'UTF-8') ?>
                    </option>
                  <?php endforeach; ?>
                </select>
                <!-- Có thể bổ sung thêm bộ lọc theo ngày nếu cần -->
                <select id="filterDate" class="form-select w-auto">
                  <option value="">Ngày tạo</option>
                  <option value="today">Hôm nay</option>
                  <option value="last_week">Tuần qua</option>
                  <option value="last_month">Tháng qua</option>
                </select>
              </div>
            </div>
          </div>

          <!-- Bảng danh sách yêu cầu hỗ trợ -->
          <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
              <thead>
                <tr class="text-center">
                  <th>ID</th>
                  <th>Họ tên</th>
                  <th>Email</th>
                  <th>Số điện thoại</th>
                  <th>Tiêu đề</th>
                  <th>Ngày tạo</th>
                  <th>Trạng thái</th>
                  <th>Thao tác</th>
                </tr>
              </thead>
              <tbody>
                <?php if (!empty($supportRequests)): ?>
                  <?php foreach ($supportRequests as $request): ?>
                    <tr style="vertical-align: middle;">
                      <td class="text-center">#<?= $request['id'] ?></td>
                      <td><?= htmlspecialchars($request['hoTen'], ENT_QUOTES, 'UTF-8') ?></td>
                      <td><?= htmlspecialchars($request['email'], ENT_QUOTES, 'UTF-8') ?></td>
                      <td><?= htmlspecialchars($request['soDienThoai'], ENT_QUOTES, 'UTF-8') ?></td>
                      <td><?= htmlspecialchars($request['tieuDe'], ENT_QUOTES, 'UTF-8') ?></td>
                      <td class="text-center"><?= htmlspecialchars($request['ngayTao'], ENT_QUOTES, 'UTF-8') ?></td>
                      <td class="text-center">
                        <span class="badge bg-info"><?= htmlspecialchars($request['trangThai'], ENT_QUOTES, 'UTF-8') ?></span>
                      </td>
                      <td class="text-center">
                        <a href="/DA_ADMIN_TEST/Admin/Request/view/<?= $request['id'] ?>" class="btn btn-info btn-sm">
                          <i class="fas fa-eye"></i>
                        </a>
                        <a href="/DA_ADMIN_TEST/Admin/Request/edit/<?= $request['id'] ?>" class="btn btn-warning btn-sm">
                          <i class="fas fa-edit"></i>
                        </a>
                        <a href="javascript:void(0);" class="btn btn-danger btn-sm" onclick="confirmDelete(<?= $request['id'] ?>)">
                          <i class="fas fa-trash"></i>
                        </a>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php else: ?>
                  <tr>
                    <td colspan="8" class="text-center">Không có yêu cầu hỗ trợ nào.</td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>

          <!-- Phân trang (nếu tự render hoặc dùng DataTable) -->
          <nav aria-label="Page navigation">
            <ul class="pagination justify-content-center">
              <?php if($totalPages > 1): ?>
                <?php for($i = 1; $i <= $totalPages; $i++): ?>
                  <li class="page-item <?= ($i == (isset($_GET['page']) ? (int)$_GET['page'] : 1)) ? 'active' : '' ?>">
                    <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                  </li>
                <?php endfor; ?>
              <?php endif; ?>
            </ul>
          </nav>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  // Tự động đóng các thông báo sau 1.5 giây
  document.addEventListener('DOMContentLoaded', function () {
    var alerts = document.querySelectorAll('.alert');
    function closeAlert(alert) {
      alert.classList.remove('show');
      setTimeout(function () {
        alert.style.display = 'none';
      }, 150);
    }
    alerts.forEach(function (alert) {
      setTimeout(function () {
        closeAlert(alert);
      }, 1500);
    });
  });

  // Xác nhận xóa yêu cầu hỗ trợ
  function confirmDelete(id) {
    if (confirm('Bạn có chắc chắn muốn xóa yêu cầu hỗ trợ này?')) {
      window.location.href = '/DA_ADMIN_TEST/Admin/Request/delete/' + id;
    }
  }

  // Nếu bạn sử dụng DataTable thì khởi tạo ở đây, hoặc sử dụng phân trang tự render phía server
  $(document).ready(function () {
    $('#dataTable').DataTable({
      "language": {
        "url": "//cdn.datatables.net/plug-ins/1.10.25/i18n/Vietnamese.json"
      }
    });
  });
</script>

<!-- Script lọc bảng (tùy chọn, nếu muốn lọc theo search và ngày) -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('searchInput');
    const filterStatus = document.getElementById('filterStatus');
    const filterDate = document.getElementById('filterDate');
    const table = document.getElementById('dataTable');
    const tbody = table.querySelector('tbody');
    const rows = tbody.querySelectorAll('tr');

    function isDateInRange(dateStr, filterValue) {
        if (!filterValue) return true;
        const date = new Date(dateStr);
        const today = new Date();
        if (isNaN(date.getTime())) return false;
        switch(filterValue) {
            case 'today':
                return date.toDateString() === today.toDateString();
            case 'last_week':
                const oneWeekAgo = new Date(today.getTime() - 7 * 24 * 60 * 60 * 1000);
                return date >= oneWeekAgo && date <= today;
            case 'last_month':
                const oneMonthAgo = new Date(today.getTime() - 30 * 24 * 60 * 60 * 1000);
                return date >= oneMonthAgo && date <= today;
            default:
                return true;
        }
    }

    function normalizeText(str) {
        return str.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase();
    }

    function filterTable() {
        const searchValue = normalizeText(searchInput.value.trim());
        const statusValue = normalizeText(filterStatus.value.trim());
        const dateValue = filterDate.value.trim();

        rows.forEach(function (row) {
            // Lấy các thông tin cần so sánh: ID, họ tên, email, số điện thoại, tiêu đề
            const idText = normalizeText(row.cells[0] ? row.cells[0].textContent : "");
            const nameText = normalizeText(row.cells[1] ? row.cells[1].textContent : "");
            const emailText = normalizeText(row.cells[2] ? row.cells[2].textContent : "");
            const phoneText = normalizeText(row.cells[3] ? row.cells[3].textContent : "");
            const titleText = normalizeText(row.cells[4] ? row.cells[4].textContent : "");

            const matchesSearch = searchValue === "" || 
                                  idText.includes(searchValue) || 
                                  nameText.includes(searchValue) ||
                                  emailText.includes(searchValue) ||
                                  phoneText.includes(searchValue) ||
                                  titleText.includes(searchValue);

            // Lọc theo trạng thái (cột 7)
            const statusText = normalizeText(row.cells[6] ? row.cells[6].textContent : "");
            const matchesStatus = statusValue === "" || statusText.includes(statusValue);

            // Lọc theo ngày tạo (cột 6)
            const createdDate = row.cells[5] ? row.cells[5].textContent : "";
            const matchesDate = dateValue === "" || isDateInRange(createdDate, dateValue);

            row.style.display = (matchesSearch && matchesStatus && matchesDate) ? '' : 'none';
        });
    }

    searchInput.addEventListener('input', filterTable);
    filterStatus.addEventListener('change', filterTable);
    filterDate.addEventListener('change', filterTable);
    document.getElementById('btnSearch').addEventListener('click', filterTable);

    // Khởi tạo bộ lọc nếu có giá trị mặc định
    filterTable();
});
</script>

<?php include 'app/views/admin/footerAdmin.php'; ?>
