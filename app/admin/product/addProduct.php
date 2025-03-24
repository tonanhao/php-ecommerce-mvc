<?php include 'app/views/admin/headerAdmin.php'; ?>

<!-- Product Form Container -->
<div class="container-fluid px-0">
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold">Thêm sản phẩm mới</h6>
                    <a href="/DA_ADMIN_TEST/Admin/Product" class="btn btn-secondary btn-sm">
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

                    <form action="/DA_ADMIN_TEST/Admin/Product/saveProduct" method="POST" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="tenSanPham" class="form-label">Tên sản phẩm <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="tenSanPham" name="tenSanPham" required
                                        value="<?= isset($_POST['tenSanPham']) ? htmlspecialchars($_POST['tenSanPham']) : '' ?>">
                                </div>

                                <div class="form-group">
                                    <label for="moTaSanPham" class="form-label">Mô tả sản phẩm</label>
                                    <textarea class="form-control" id="moTaSanPham" name="moTaSanPham"
                                        rows="5"><?= isset($_POST['moTaSanPham']) ? htmlspecialchars($_POST['moTaSanPham']) : '' ?></textarea>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="gia" class="form-label">Giá sản phẩm <span
                                                    class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <input type="number" class="form-control" id="gia" name="gia" required
                                                    min="0"
                                                    value="<?= isset($_POST['gia']) ? htmlspecialchars($_POST['gia']) : '' ?>">
                                                <span class="input-group-text">VNĐ</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="soLuongTon" class="form-label">Số lượng tồn <span
                                                    class="text-danger">*</span></label>
                                            <input type="number" class="form-control" id="soLuongTon" name="soLuongTon"
                                                required min="0"
                                                value="<?= isset($_POST['soLuongTon']) ? htmlspecialchars($_POST['soLuongTon']) : '0' ?>">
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
                                    <label class="form-label">Hình ảnh chính <span class="text-danger">*</span></label>
                                    <div class="input-file-container mb-2">
                                        <div class="input-file-trigger">
                                            <i class="fas fa-cloud-upload-alt me-2"></i>
                                            <span id="mainFileLabel">Chọn hình ảnh</span>
                                        </div>
                                        <input type="file" class="input-file" id="hinhAnh" name="hinhAnh"
                                            accept="image/*">
                                    </div>
                                    <div class="mt-3 text-center">
                                        <img id="previewImage" src="/DA_ADMIN_TEST/app/uploads/products/default.png"
                                            alt="Preview" class="img-thumbnail"
                                            style="max-width: 100%; max-height: 200px;">
                                    </div>
                                </div>

                                <div class="form-group mt-4">
                                    <label class="form-label">Hình ảnh chi tiết</label>
                                    <div class="input-file-container mb-2">
                                        <div class="input-file-trigger">
                                            <i class="fas fa-images me-2"></i>
                                            <span id="multiFileLabel">Chọn nhiều hình ảnh</span>
                                        </div>
                                        <input type="file" class="input-file" id="hinhAnhChiTiet"
                                            name="hinhAnhChiTiet[]" multiple accept="image/*">
                                    </div>
                                    <div class="preview-container" id="previewContainer">
                                        <!-- Preview images will be shown here -->
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 d-flex justify-content-end">
                            <a href="/DA_ADMIN_TEST/Admin/Product" class="btn btn-secondary me-2">
                                <i class="fas fa-times"></i> Hủy
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Lưu sản phẩm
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
        // Initialize CKEditor
        if (typeof CKEDITOR !== 'undefined') {
            CKEDITOR.replace('moTaSanPham');
        }

        // Show file name on file input
        $('.custom-file-input').on('change', function () {
            var fileName = $(this).val().split('\\').pop();
            $(this).siblings('.custom-file-label').addClass('selected').html(fileName);
        });

        // Preview main image
        $('#hinhAnh').on('change', function () {
            var file = this.files[0];
            if (file) {
                var reader = new FileReader();
                reader.onload = function (e) {
                    $('#previewImage').attr('src', e.target.result);
                }
                reader.readAsDataURL(file);
            }
        });

        // Preview multiple images
        $('#hinhAnhChiTiet').on('change', function () {
            var files = this.files;
            $('#previewContainer').empty();

            for (var i = 0; i < files.length; i++) {
                var file = files[i];
                var reader = new FileReader();

                reader.onload = (function (file) {
                    return function (e) {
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
</script>

<?php include 'app/views/admin/footerAdmin.php'; ?>