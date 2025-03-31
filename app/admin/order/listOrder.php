<?php
include 'app/views/admin/headerAdmin.php';
?>

<div class="container-fluid px-0">
  <div class="row">
    <div class="col-12">
      <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
          <h6 class="m-0 font-weight-bold text-primary">Danh sách đơn hàng</h6>
        </div>
        <div class="card-body">
          <!-- Bỏ phần alert Bootstrap truyền thống -->

          <!-- Tìm kiếm và Lọc dữ liệu -->
          <div class="row mb-3">
            <div class="col-md-6">
              <div class="input-group">
                <input type="text" id="searchInput" class="form-control" placeholder="Tìm kiếm theo tên, mã đơn hoá đơn...">
                <button class="btn btn-outline-secondary" type="button" id="btnSearch">
                  <i class="fas fa-search"></i>
                </button>
              </div>
            </div>
            <div class="col-md-6">
              <div class="d-flex justify-content-end">
                <select id="filterRole" class="form-select w-auto me-2">
                  <option value="">Trạng thái đơn hàng</option>
                  <option value="Chờ xác nhận">Chờ xác nhận</option>
                  <option value="Đang xử lý">Đang xử lý</option>
                  <option value="Đang giao hàng">Đang giao hàng</option>
                  <option value="Đã giao">Đã giao</option>
                  <option value="Đã hủy">Đã hủy</option>
                </select>
                <select id="filterStatus" class="form-select w-auto me-2">
                  <option value="">Trạng thái thanh toán</option>
                  <option value="Chưa thanh toán">Chưa thanh toán</option>
                  <option value="Đã thanh toán">Đã thanh toán</option>
                  <option value="Đang xử lý">Đang xử lý</option>
                  <option value="Hoàn tiền">Hoàn tiền</option>
                </select>
                <select id="filterDate" class="form-select w-auto">
                  <option value="">Ngày đặt</option>
                  <option value="today">Hôm nay</option>
                  <option value="last_week">Tuần qua</option>
                  <option value="last_month">Tháng qua</option>
                </select>
              </div>
            </div>
          </div>
          <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Người nhận</th>
                  <th>Ngày đặt</th>
                  <th>Hình thức</th>
                  <th>TT đơn hàng</th>
                  <th>TT thanh toán</th>
                  <th>Tổng tiền</th>
                  <th>Mã vận đơn</th>
                  <th>Thao tác</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($orders as $order): ?>
                  <tr style="text-align: center; vertical-align: middle;">
                    <td>#<?= $order['id'] ?></td>
                    <td style="text-align: left;"><?= htmlspecialchars($order['hoTenNguoiNhan'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td style="text-align: left;"><?= $order['ngayDat'] ?></td>
                    <td style="text-align: left;">
                      <span class="badge bg-teal-400"><?= htmlspecialchars($order['phuongThucThanhToan'], ENT_QUOTES, 'UTF-8') ?></span>
                    </td>
                    <td>
                      <span class="badge bg-info"><?= htmlspecialchars($order['trangThaiDonHang'], ENT_QUOTES, 'UTF-8') ?></span>
                    </td>
                    <td>
                      <span class="badge bg-info"><?= htmlspecialchars($order['trangThaiThanhToan'], ENT_QUOTES, 'UTF-8') ?></span>
                    </td>
                    <td style="text-align: right;"><?= number_format($order['tongTien'], 0, ',', '.') ?> VNĐ</td>
                    <td>
                      <span class="badge bg-success"><?= htmlspecialchars($order['maVanDon'], ENT_QUOTES, 'UTF-8') ?></span>
                    </td>
                    <td>
                      <a href="/DA_ADMIN_TEST/Admin/Order/viewOrder/<?= $order['id'] ?>" class="btn btn-info btn-sm">
                        <i class="fas fa-eye"></i>
                      </a>
                      <a href="/DA_ADMIN_TEST/Admin/Order/editOrder/<?= $order['id'] ?>" class="btn btn-warning btn-sm">
                        <i class="fas fa-edit"></i>
                      </a>
                      <a href="javascript:void(0);" class="btn btn-danger btn-sm"
                        onclick="confirmDelete(<?= $order['id'] ?>)">
                        <i class="fas fa-trash"></i>
                      </a>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
          <!-- Nếu sử dụng DataTable thì phần phân trang tự động -->
          <nav aria-label="Page navigation">
            <ul class="pagination justify-content-center">
              <!-- Nội dung phân trang do DataTable tạo -->
            </ul>
          </nav>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  // Hiển thị thông báo từ session bằng SweetAlert2
  document.addEventListener('DOMContentLoaded', function () {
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

  // Xác nhận xóa đơn hàng bằng SweetAlert2
  function confirmDelete(id) {
    Swal.fire({
      title: 'Bạn có chắc chắn muốn xóa đơn hàng này?',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#d33',
      cancelButtonColor: '#3085d6',
      confirmButtonText: 'Đồng ý',
      cancelButtonText: 'Hủy'
    }).then((result) => {
      if (result.isConfirmed) {
        window.location.href = '/DA_ADMIN_TEST/Admin/Order/deleteOrder/' + id;
      }
    });
  }
</script>

<script>
  // Khởi tạo DataTable với tiếng Việt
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
    const searchInput = document.getElementById('searchInput');
    const filterRole = document.getElementById('filterRole');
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

    function normalizeVietnamese(str) {
        return str.normalize('NFD')
                 .replace(/[\u0300-\u036f]/g, '')
                 .toLowerCase();
    }

    function filterTable() {
        const searchValue = normalizeVietnamese(searchInput.value.trim());
        const roleValue = filterRole.value.trim();
        const statusValue = filterStatus.value.trim();
        const dateValue = filterDate.value.trim();

        rows.forEach(function (row) {
            const idText = normalizeVietnamese(row.cells[0] ? row.cells[0].textContent : "");
            const recipient = normalizeVietnamese(row.cells[1] ? row.cells[1].textContent : "");
            const trackingCode = normalizeVietnamese(row.cells[7] ? row.cells[7].textContent : "");
            const matchesSearch = searchValue === "" ||
                                  idText.includes(searchValue) ||
                                  recipient.includes(searchValue) ||
                                  trackingCode.includes(searchValue);
            const orderStatus = normalizeVietnamese(row.cells[4] ? row.cells[4].textContent : "");
            const matchesRole = roleValue === "" ||
                                orderStatus.includes(normalizeVietnamese(roleValue));
            const paymentStatus = normalizeVietnamese(row.cells[5] ? row.cells[5].textContent : "");
            const matchesStatus = statusValue === "" ||
                                  paymentStatus.includes(normalizeVietnamese(statusValue));
            const createdDate = row.cells[2] ? row.cells[2].textContent : "";
            const matchesDate = dateValue === "" || isDateInRange(createdDate, dateValue);
            row.style.display = (matchesSearch && matchesRole && matchesStatus && matchesDate) ? '' : 'none';
        });
    }

    searchInput.addEventListener('input', filterTable);
    filterRole.addEventListener('change', filterTable);
    filterStatus.addEventListener('change', filterTable);
    filterDate.addEventListener('change', filterTable);
    document.getElementById('btnSearch').addEventListener('click', filterTable);

    // Khởi tạo bộ lọc khi trang vừa tải
    filterTable();
});
</script>

<?php include 'app/views/admin/footerAdmin.php'; ?>