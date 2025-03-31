<?php include 'app/views/admin/headerAdmin.php'; ?>

<div class="container-fluid">
  <h3 class="mt-4 mb-4" style="color: #3498db;">Dashboard Quản Trị</h3>
  <div style="display: flex; justify-content: flex-end;">
    <a href="/DA_ADMIN_TEST/Admin/Dashboard/exportPdf" class="btn btn-secondary mb-3"><i class="fa-solid fa-print"></i> Xuất báo cáo PDF</a>
  </div>

  <!-- Các card thống kê tổng quan -->
  <div class="row">
    <!-- Tổng số người dùng -->
    <div class="col-xl-3 col-md-6 mb-4">
      <div class="card bg-primary text-white shadow">
        <div class="card-body">
          Tổng Người Dùng
          <div class="h2 mb-0 font-weight-bold"><?= $overviewStats['tongNguoiDung']; ?></div>
        </div>
      </div>
    </div>
    <!-- Tổng số sản phẩm -->
    <div class="col-xl-3 col-md-6 mb-4">
      <div class="card bg-success text-white shadow">
        <div class="card-body">
          Tổng Sản Phẩm
          <div class="h2 mb-0 font-weight-bold"><?= $overviewStats['tongSanPham']; ?></div>
        </div>
      </div>
    </div>
    <!-- Tổng số đơn hàng -->
    <div class="col-xl-3 col-md-6 mb-4">
      <div class="card bg-warning text-white shadow">
        <div class="card-body">
          Tổng Đơn Hàng
          <div class="h2 mb-0 font-weight-bold"><?= $overviewStats['tongDonHang']; ?></div>
        </div>
      </div>
    </div>
    <!-- Tổng doanh thu -->
    <div class="col-xl-3 col-md-6 mb-4">
      <div class="card bg-danger text-white shadow">
        <div class="card-body">
          Tổng Doanh Thu
          <div class="h2 mb-0 font-weight-bold"><?= number_format($overviewStats['tongDoanhThu'] ?? 0, 0, ',', '.'); ?> VND</div>
        </div>
      </div>
    </div>
  </div>

  <!-- Biểu đồ thống kê -->
  <div class="row">
    <!-- Biểu đồ doanh thu -->
    <div class="col-lg-8 mb-4">
      <div class="card shadow">
        <div class="card-header">
          <i class="fas fa-chart-line me-1"></i> Doanh Thu Hàng Ngày (<?= date('m/Y'); ?>)
        </div>
        <div class="card-body">
          <canvas id="revenueChart" width="100%" height="40"></canvas>
        </div>
      </div>
    </div>
    <!-- Biểu đồ trạng thái đơn hàng -->
    <div class="col-lg-4 mb-4">
      <div class="card shadow">
        <div class="card-header">
          <i class="fas fa-chart-pie me-1"></i> Tình Trạng Đơn Hàng (<?= date('m/Y'); ?>)
        </div>
        <div class="card-body">
          <canvas id="orderStatusChart" width="100%" height="40"></canvas>
        </div>
      </div>
    </div>
  </div>

  <!-- Bảng top sản phẩm bán chạy -->
  <div class="card shadow mb-4">
    <div class="card-header">
      <i class="fas fa-table me-1"></i> Sản Phẩm Bán Chạy (<?= date('m/Y'); ?>)
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-bordered" width="100%" cellspacing="0">
          <thead>
            <tr>
              <th>ID</th>
              <th>Sản Phẩm</th>
              <th>Số Lượng Bán</th>
              <th>Doanh Thu</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($topProducts as $product): ?>
              <tr>
                <td><?= htmlspecialchars($product['id']); ?></td>
                <td><?= htmlspecialchars($product['tenSanPham']); ?></td>
                <td><?= $product['soLuongBan']; ?></td>
                <td><?= number_format($product['doanhThu'], 0, ',', '.'); ?> VND</td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<?php include 'app/views/admin/footerAdmin.php'; ?>

<!-- Import Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  // Dữ liệu cho biểu đồ doanh thu
  var revenueLabels = [<?php 
    $labels = array_map(function($item) { return "'".$item['ngay']."'"; }, $revenueStats);
    echo implode(',', $labels);
  ?>];
  var revenueData = [<?php 
    $data = array_map(function($item) { return $item['doanhThuNgay']; }, $revenueStats);
    echo implode(',', $data);
  ?>];

  var ctxRevenue = document.getElementById('revenueChart').getContext('2d');
  var revenueChart = new Chart(ctxRevenue, {
    type: 'line',
    data: {
      labels: revenueLabels,
      datasets: [{
        label: 'Doanh Thu',
        data: revenueData,
        backgroundColor: 'rgba(54, 162, 235, 0.2)',
        borderColor: 'rgba(54, 162, 235, 1)',
        borderWidth: 1,
        fill: true,
        tension: 0.3
      }]
    },
    options: {
      scales: {
        y: {
          beginAtZero: true,
          ticks: {
            callback: function(value) {
              return value.toLocaleString() + ' VND';
            }
          }
        }
      }
    }
  });

  // Dữ liệu cho biểu đồ trạng thái đơn hàng
  var orderLabels = [<?php 
    $labelsOrder = array_map(function($item) { return "'".$item['tenTrangThai']."'"; }, $orderStats);
    echo implode(',', $labelsOrder);
  ?>];
  var orderData = [<?php 
    $dataOrder = array_map(function($item) { return $item['soLuongDonHang']; }, $orderStats);
    echo implode(',', $dataOrder);
  ?>];

  var ctxOrder = document.getElementById('orderStatusChart').getContext('2d');
  var orderStatusChart = new Chart(ctxOrder, {
    type: 'doughnut',
    data: {
      labels: orderLabels,
      datasets: [{
        data: orderData,
        backgroundColor: ['#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF']
      }]
    },
    options: {
      responsive: true,
      plugins: {
        legend: {
          position: 'top'
        },
        tooltip: {
          callbacks: {
            label: function(context) {
              return context.label + ': ' + context.parsed + ' đơn hàng';
            }
          }
        }
      }
    }
  });
</script>
