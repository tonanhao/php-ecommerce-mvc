<?php include 'app/views/admin/headerAdmin.php'; ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Chỉnh sửa danh mục sản phẩm</h6>
                    <a href="/DA_ADMIN_TEST/Admin/Category" class="btn btn-secondary">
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
                    
                    <form action="/DA_ADMIN_TEST/Admin/Category/updateCategory" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="id" value="<?php echo $category->id; ?>">
                        
                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="tenDanhMuc">Tên danh mục sản phẩm <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="tenDanhMuc" name="tenDanhMuc" required
                                           value="<?php echo isset($_POST['tenDanhMuc']) ? htmlspecialchars($_POST['tenDanhMuc']) : htmlspecialchars($category->tenDanhMuc); ?>">
                                </div>
                                
                                <div class="form-group">
                                    <label for="moTa">Mô tả danh mục sản phẩm</label>
                                    <textarea class="form-control" id="moTa" name="moTa" rows="5"><?php echo isset($_POST['moTa']) ? htmlspecialchars($_POST['moTa']) : htmlspecialchars($category->moTa); ?></textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="anhDanhMuc" class="form-label">Ảnh danh mục</label>
                                    <input type="file" class="form-control" id="anhDanhMuc" name="anhDanhMuc" accept="image/*" onchange="previewImage(this)">
                                    <div id="imagePreview" class="mt-2">
                                        <?php if (!empty($category->anhDanhMuc)): ?>
                                            <img src="<?= $category->anhDanhMuc ?>" alt="Ảnh anh mục" class="img-thumbnail" style="max-height: 150px;">
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Lưu thay đổi
                            </button>
                            <a href="/DA_ADMIN_TEST/Admin/Category" class="btn btn-secondary">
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
    // Khởi tạo CKEditor cho textarea "moTa"
    if (typeof CKEDITOR !== 'undefined') {
        CKEDITOR.replace('moTa');
    }
});
</script>
<script>
    function previewImage(input) {
        var preview = document.getElementById('imagePreview');
        preview.innerHTML = '';
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                var img = document.createElement('img');
                img.src = e.target.result;
                img.classList.add('img-thumbnail');
                img.style.maxHeight = '150px';
                preview.appendChild(img);
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
    
</script>
<?php include 'app/views/admin/footerAdmin.php'; ?>
