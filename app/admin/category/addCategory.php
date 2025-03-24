<?php include 'app/views/admin/headerAdmin.php'; ?>

<!-- Category Form Container -->
<div class="container-fluid px-0">
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold">Thêm danh mục mới</h6>
                    <a href="/DA_ADMIN_TEST/Admin/Category" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left me-1"></i> Quay lại
                    </a>
                </div>
                <div class="card-body">
                    <?php if (isset($errors) && !empty($errors)): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php foreach ($errors as $error): ?>
                                    <li><?= $error ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form action="/DA_ADMIN_TEST/Admin/Category/saveCategory" method="POST" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="tenDanhMuc" class="form-label">Tên danh mục sản phẩm <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="tenDanhMuc" name="tenDanhMuc" required
                                        value="<?= isset($_POST['tenDanhMuc']) ? htmlspecialchars($_POST['tenDanhMuc']) : '' ?>">
                                </div>

                                <div class="form-group">
                                    <label for="moTa" class="form-label">Mô tả danh mục sản phẩm</label>
                                    <textarea class="form-control" id="moTa" name="moTa" rows="5"><?= isset($_POST['moTa']) ? htmlspecialchars($_POST['moTa']) : '' ?></textarea>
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
                        <div class="mt-4 d-flex justify-content-end">
                            <a href="/DA_ADMIN_TEST/Admin/Category" class="btn btn-secondary me-2">
                                <i class="fas fa-times"></i> Hủy
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Lưu danh mục sản phẩm
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function () {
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
