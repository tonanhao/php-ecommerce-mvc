<?php include 'app/views/admin/headerAdmin.php'; ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Chi tiết sản phẩm</h6>
                    <div>
                        <a href="/DA_ADMIN_TEST/Admin/Product/editProduct/<?= $product['id'] ?>" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Chỉnh sửa
                        </a>
                        <a href="/DA_ADMIN_TEST/Admin/Product" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Quay lại
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Thông tin sản phẩm -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-4">
                                <h5 class="font-weight-bold text-primary">Thông tin sản phẩm</h5>
                                <hr>
                                <table class="table table-borderless">
                                    <tr>
                                        <th style="width: 150px; font-weight: 400;">ID:</th>
                                        <td style="font-weight: bold;">#<?= $product['id'] ?></td>
                                    </tr>
                                    <tr>
                                        <th style="font-weight: 400;">Tên sản phẩm:</th>
                                        <td style="font-weight: bold;"><?= $product['tenSanPham'] ?></td>
                                    </tr>
                                    <tr>
                                        <th style="font-weight: 400;">Giá:</th>
                                        <td style="font-weight: bold;"><?= number_format($product['gia'], 0, ',', '.') ?> VNĐ</td>
                                    </tr>
                                    <tr>
                                        <th style="font-weight: 400;">Danh mục:</th>
                                        <td style="font-weight: bold;"><?= $product['category_name'] ?? 'Không có danh mục' ?></td>
                                    </tr>
                                    <tr>
                                        <th style="font-weight: 400;">Số lượng tồn:</th>
                                        <td style="font-weight: bold;"><?= $product['soLuongTon'] ?></td>
                                    </tr>
                                    <tr>
                                        <th style="font-weight: 400;">Badges:</th>
                                        <td style="font-weight: bold;"><span class="badge bg-info"><?= $product['badge_name'] ?? 'Không có danh mục' ?></span></td>
                                    </tr>
                                </table>
                            </div>
                            
                            <div>
                                <h5 class="font-weight-bold text-primary">Mô tả sản phẩm</h5>
                                <hr>
                                <div class="product-description border p-3 rounded bg-light">
                                    <?= $product['moTaSanPham'] ?>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Hiển thị hình ảnh -->
                        <div class="col-md-6">
                            <!-- Ảnh chính -->
                            <div class="mb-4">
                                <h5 class="font-weight-bold text-primary">Hình ảnh chính</h5>
                                <hr>
                                <div class="text-center">
                                    <img src="<?= $product['images']['main'] ?>"
                                    alt="<?= $product['tenSanPham'] ?>"
                                    class="img-fluid rounded"
                                    style="max-height: 300px;">
                                </div>
                            </div>
                            
                            <!-- Ảnh chi tiết -->
                            <div>
                                <h5 class="font-weight-bold text-primary">Hình ảnh chi tiết</h5>
                                <hr>
                                <div class="row">
                                    <?php 
                                    // Lấy ảnh phụ
                                    $additionalImages = $product['images']['additional'] ?? [];

                                    if (empty($additionalImages)): 
                                    ?>
                                        <div class="col-12">
                                            <p class="text-muted">Không có hình ảnh chi tiết.</p>
                                        </div>
                                    <?php else: ?>
                                        <?php foreach ($additionalImages as $imagePath): ?>
                                            <div class="col-md-4 mb-3">
                                                <a href="<?= $imagePath ?>" 
                                                   data-lightbox="product-gallery" 
                                                   data-title="<?= $product['tenSanPham'] ?>">
                                                   <img src="<?= $imagePath ?>" 
                                                         alt="<?= $product['tenSanPham'] ?>" 
                                                         class="img-thumbnail" 
                                                         style="width: 100%; height: 120px; object-fit: cover;">
                                                </a>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <!-- Kết thúc hiển thị hình ảnh -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'app/views/admin/footerAdmin.php'; ?>
