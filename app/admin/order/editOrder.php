<?php include 'app/views/admin/headerAdmin.php'; ?>

<div class="container-fluid px-0">
   <div class="row">
      <div class="col-12">
         <div class="card shadow mb-4">
            <div class="card-header py-3">
               <h6 class="m-0 font-weight-bold text-primary">Chỉnh sửa đơn hàng #<?= $order['id'] ?></h6>
            </div>
            <div class="card-body">
               <!-- Form cập nhật trạng thái đơn hàng -->
               <form action="/DA_ADMIN_TEST/Admin/Order/updateOrderStatus" method="POST" class="mb-4">
                  <h5>Cập nhật trạng thái đơn hàng</h5>
                  <input type="hidden" name="donHang_id" value="<?= $order['id'] ?>">
                  <div class="form-group">
                     <label for="trangThaiDonHang_id">Trạng thái đơn hàng</label>
                     <select name="trangThaiDonHang_id" id="trangThaiDonHang_id" class="form-control">
                        <?php foreach ($orderStatuses as $status): ?>
                           <option value="<?= $status['id'] ?>" <?= ($status['tenTrangThai'] == $order['trangThaiDonHang']) ? 'selected' : '' ?>>
                              <?= htmlspecialchars($status['tenTrangThai'], ENT_QUOTES, 'UTF-8') ?>
                           </option>
                        <?php endforeach; ?>
                     </select>
                  </div>
                  <button type="submit" class="btn btn-primary">Cập nhật trạng thái đơn hàng</button>
               </form>
               
               <!-- Form cập nhật trạng thái thanh toán -->
               <form action="/DA_ADMIN_TEST/Admin/Order/updatePaymentStatus" method="POST" class="mb-4">
                  <h5>Cập nhật trạng thái thanh toán</h5>
                  <input type="hidden" name="donHang_id" value="<?= $order['id'] ?>">
                  <div class="form-group">
                     <label for="trangThaiThanhToan_id">Trạng thái thanh toán</label>
                     <select name="trangThaiThanhToan_id" id="trangThaiThanhToan_id" class="form-control">
                        <?php foreach ($paymentStatuses as $status): ?>
                           <option value="<?= $status['id'] ?>" <?= ($status['tenTrangThai'] == $order['trangThaiThanhToan']) ? 'selected' : '' ?>>
                              <?= htmlspecialchars($status['tenTrangThai'], ENT_QUOTES, 'UTF-8') ?>
                           </option>
                        <?php endforeach; ?>
                     </select>
                  </div>
                  <div class="form-group">
                     <label for="maGiaoDich">Mã giao dịch (nếu có)</label>
                     <input type="text" name="maGiaoDich" id="maGiaoDich" class="form-control" value="<?= isset($order['maGiaoDich']) ? htmlspecialchars($order['maGiaoDich'], ENT_QUOTES, 'UTF-8') : '' ?>">
                  </div>
                  <button type="submit" class="btn btn-primary">Cập nhật trạng thái thanh toán</button>
               </form>
               <a href="/DA_ADMIN_TEST/Admin/Order" class="btn btn-secondary">Quay lại</a>
               <a href="/DA_ADMIN_TEST/Admin/Order/viewOrder/<?= $order['id'] ?>" class="btn btn-secondary">Quay lại chi tiết đơn hàng</a>
            </div>
         </div>
      </div>
   </div>
</div>

<?php include 'app/views/admin/footerAdmin.php'; ?>
