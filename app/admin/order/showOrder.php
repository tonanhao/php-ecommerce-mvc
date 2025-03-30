<?php include 'app/views/admin/headerAdmin.php'; ?>

<div class="container-fluid px-0">
   <div class="row">
      <div class="col-12">
         <div class="card shadow mb-4">
            <div class="card-header py-3">
               <h6 class="m-0 font-weight-bold text-primary">Chi tiết đơn hàng #<?= $order['id'] ?></h6>
            </div>
            <div class="card-body">
               <div class="row">
                  <!-- Thông tin khách hàng -->
                  <div class="col-md-6">
                     <h5>Thông tin khách hàng</h5>
                     <p>Họ tên:<strong> <?= htmlspecialchars($order['hoTen'], ENT_QUOTES, 'UTF-8') ?></strong></p>
                     <p>Địa chỉ:<strong> <?= htmlspecialchars($order['diaChi'], ENT_QUOTES, 'UTF-8') ?></strong></p>
                     <p>Số điện thoại:<strong> <?= htmlspecialchars($order['soDienThoai'], ENT_QUOTES, 'UTF-8') ?></strong></p>
                  </div>
                  <!-- Thông tin vận chuyển -->
                  <div class="col-md-6">
                     <h5>Thông tin vận chuyển</h5>
                     <p>Người nhận:<strong> <?= htmlspecialchars($order['hoTenNguoiNhan'], ENT_QUOTES, 'UTF-8') ?></strong></p>
                     <p>SĐT nhận hàng:<strong> <?= htmlspecialchars($order['soDienThoaiNhanHang'], ENT_QUOTES, 'UTF-8') ?></strong></p>
                     <p>Địa chỉ giao:<strong> <?= htmlspecialchars($order['diaChiGiaoNhan'], ENT_QUOTES, 'UTF-8') ?></strong></p>
                     <p>Phí vận chuyển:<strong> <?= number_format($order['phiVanChuyen'], 0, ',', '.') ?> VNĐ</strong></p>
                     <p>Ngày giao dự kiến:<strong> <?= $order['ngayGiaoDuKien'] ?></strong></p>
                  </div>
               </div>
               <hr>
               <div class="row">
                  <div class="col-md-4">
                     <p><strong>Trạng thái đơn hàng:</strong> <span class="badge bg-info"><?= htmlspecialchars($order['trangThaiDonHang'], ENT_QUOTES, 'UTF-8') ?></span></p>
                  </div>
                  <div class="col-md-4">
                     <p><strong>Trạng thái thanh toán:</strong> <span class="badge bg-info"><?= htmlspecialchars($order['trangThaiThanhToan'], ENT_QUOTES, 'UTF-8') ?></span></p>
                  </div>
                  <div class="col-md-4">
                     <p><strong>Mã vận đơn:</strong> <span class="badge bg-success"><?= htmlspecialchars($order['maVanDon'], ENT_QUOTES, 'UTF-8') ?></span></p>
                  </div>
               </div>
               <hr>
               <h5>Danh sách sản phẩm</h5>
               <div class="table-responsive">
                  <table class="table table-bordered" id="orderItemsTable" width="100%" cellspacing="0">
                     <thead>
                        <tr>
                           <th>ID Sản phẩm</th>
                           <th>Tên sản phẩm</th>
                           <th>Hình ảnh</th>
                           <th>Số lượng</th>
                           <th>Giá</th>
                           <th>Tổng tiền</th>
                        </tr>
                     </thead>
                     <tbody>
                        <?php foreach ($orderItems as $item): ?>
                           <tr>
                              <td><?= $item['sanPham_id'] ?></td>
                              <td><?= htmlspecialchars($item['tenSanPham'], ENT_QUOTES, 'UTF-8') ?></td>
                              <td>
                                 <img src="<?= $item['hinhAnh'] ?>" alt="<?= htmlspecialchars($item['tenSanPham'], ENT_QUOTES, 'UTF-8') ?>" style="width:50px;height:auto;">
                              </td>
                              <td><?= $item['soLuong'] ?></td>
                              <td><?= number_format($item['gia'], 0, ',', '.') ?> VNĐ</td>
                              <td><?= number_format($item['soTien'], 0, ',', '.') ?> VNĐ</td>
                           </tr>
                        <?php endforeach; ?>
                     </tbody>
                  </table>
               </div>
               <a href="/DA_ADMIN_TEST/Admin/Order" class="btn btn-secondary mt-3">Quay lại</a>
               <a href="/DA_ADMIN_TEST/Admin/Order/editOrder/<?= $order['id'] ?>" class="btn btn-primary mt-3">Chỉnh sửa</a>
            </div>
         </div>
      </div>
   </div>
</div>

<?php include 'app/views/admin/footerAdmin.php'; ?>
