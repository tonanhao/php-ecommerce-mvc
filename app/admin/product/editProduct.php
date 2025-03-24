<?php include 'app/views/admin/headerAdmin.php'; ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Chỉnh sửa sản phẩm</h6>
                    <a href="/DA_ADMIN_TEST/Admin/Product" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Quay lại
                    </a>
                </div>
                <div class="card-body">
                    <?php if (isset($_SESSION['error_message'])): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?= $_SESSION['error_message'] ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <?php unset($_SESSION['error_message']); ?>
                    <?php endif; ?>
                    
                    <form action="/DA_ADMIN_TEST/Admin/Product/updateProduct" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="id" value="<?= $product['id'] ?>">
                        
                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="tenSanPham">Tên sản phẩm <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="tenSanPham" name="tenSanPham" required
                                           value="<?= htmlspecialchars($product['tenSanPham']) ?>">
                                </div>
                                
                                <div class="form-group">
                                    <label for="moTaSanPham">Mô tả sản phẩm</label>
                                    <textarea class="form-control" id="moTaSanPham" name="moTaSanPham" rows="5"><?= htmlspecialchars($product['moTaSanPham']) ?></textarea>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="gia">Giá <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <input type="number" class="form-control" id="gia" name="gia" required min="0"
                                                       value="<?= htmlspecialchars($product['gia']) ?>">
                                                <div class="input-group-append">
                                                    <span class="input-group-text">VNĐ</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="soLuongTon">Số lượng tồn <span class="text-danger">*</span></label>
                                            <input type="number" class="form-control" id="soLuongTon" name="soLuongTon" required min="0"
                                                   value="<?= htmlspecialchars($product['soLuongTon']) ?>">
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label for="danhMuc_id" class="form-label">Danh mục <span
                                            class="text-danger">*</span></label>
                                    <select id="danhMuc_id" name="danhMuc_id" class="form-control" required>
                                        <?php foreach ($categories as $category): ?>
                                            <option value="<?php echo $category->id; ?>">
                                                <?php echo htmlspecialchars($category->tenDanhMuc, ENT_QUOTES, 'UTF-8'); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="badges_id" class="form-label">Badges</label>
                                    <select id="badges_id" name="badges_id" class="form-control" required>
                                        <?php foreach ($badges as $badge): ?>
                                            <option value="<?php echo $badge->id; ?>">
                                                <?php echo htmlspecialchars($badge->tenTag, ENT_QUOTES, 'UTF-8'); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="hinhAnh">Hình ảnh chính</label>
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input" id="hinhAnh" name="hinhAnh" accept="image/*">
                                        <label class="custom-file-label" for="hinhAnh">Chọn file mới...</label>
                                    </div>
                                    <div class="mt-3">
                                        <img id="previewImage" src="<?= $product['hinhAnh'] ?? 'app/uploads/products/default.png' ?>" 
                                             alt="Preview" class="img-thumbnail" style="max-width: 100%; max-height: 200px;">
                                    </div>
                                </div>
                                
                                <div class="form-group mt-4">
                                    <label for="hinhAnhChiTiet">Thêm hình ảnh chi tiết</label>
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input" id="hinhAnhChiTiet" name="hinhAnhChiTiet[]" multiple accept="image/*">
                                        <label class="custom-file-label" for="hinhAnhChiTiet">Chọn nhiều file...</label>
                                    </div>
                                    
                                    <div class="mt-3">
                                        <p>Hình ảnh hiện tại:</p>
                                        <div id="currentImages" class="d-flex flex-wrap">
                                            <?php 
                                            $additionalImages = json_decode($product['hinhAnhChiTiet'] ?? '[]', true);
                                            foreach ($additionalImages as $index => $imagePath): 
                                            ?>
                                            <div class="mr-2 mb-2 position-relative">
                                                <img src="<?= $imagePath ?>" class="img-thumbnail" style="max-width: 100px; max-height: 100px;">
                                                <button type="button" class="btn btn-danger btn-sm position-absolute" 
                                                        style="top: 0; right: 0;" 
                                                        onclick="removeImage(this, <?= $index ?>)">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                    
                                    <div class="mt-3" id="previewContainer" class="d-flex flex-wrap">
                                        <!-- Preview images will be shown here -->
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Lưu thay đổi
                            </button>
                            <a href="/DA_ADMIN_TEST/Admin/Product" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Hủy
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Initialize CKEditor
    if (typeof CKEDITOR !== 'undefined') {
        CKEDITOR.replace('moTaSanPham');
    }
    
    // Show file name on file input
    $('.custom-file-input').on('change', function() {
        var fileName = $(this).val().split('\\').pop();
        $(this).siblings('.custom-file-label').addClass('selected').html(fileName);
    });
    
    // Preview main image
    $('#hinhAnh').on('change', function() {
        var file = this.files[0];
        if (file) {
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#previewImage').attr('src', e.target.result);
            }
            reader.readAsDataURL(file);
        }
    });
    
    // Preview multiple images
    $('#hinhAnhChiTiet').on('change', function() {
        var files = this.files;
        $('#previewContainer').empty();
        
        for (var i = 0; i < files.length; i++) {
            var file = files[i];
            var reader = new FileReader();
            
            reader.onload = (function(file) {
                return function(e) {
                    $('#previewContainer').append(
                        '<div class="mr-2 mb-2 d-inline-block">' +
                        '<img src="' + e.target.result + '" class="img-thumbnail" style="max-width: 100px; max-height: 100px;">' +
                        '</div>'
                    );
                };
            })(file);
            
            reader.readAsDataURL(file);
        }
    });
});

// Function to remove an existing image
function removeImage(button, index) {
    if (confirm('Bạn có chắc chắn muốn xóa hình ảnh này?')) {
        $(button).parent().remove();
        
        // You might want to add logic here to track deleted images
        // This could be done by adding a hidden input to the form to track deleted indices
        $('form').append('<input type="hidden" name="deletedImages[]" value="' + index + '">');
    }
}
</script>

<?php include 'app/views/admin/footerAdmin.php'; ?>