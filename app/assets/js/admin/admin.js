$(document).ready(function () {
    // Initialize CKEditor
    if (typeof CKEDITOR !== 'undefined') {
      CKEDITOR.replace('moTaSanPham', {
        toolbar: [
          { name: 'basicstyles', items: ['Bold', 'Italic', 'Underline', 'Strike'] },
          { name: 'paragraph', items: ['NumberedList', 'BulletedList', '-', 'Blockquote'] },
          { name: 'links', items: ['Link', 'Unlink'] },
          { name: 'tools', items: ['Maximize'] },
        ],
        height: 200
      });
    }


    // Main image preview and filename display
    $('#hinhAnh').on('change', function () {
      var file = this.files[0];
      if (file) {
        $('#mainFileLabel').text(file.name);
        var reader = new FileReader();
        reader.onload = function (e) {
          $('#previewImage').attr('src', e.target.result);
        }
        reader.readAsDataURL(file);
      }
    });

    // Multiple images preview and filename display
    $('#hinhAnhChiTiet').on('change', function () {
      var files = this.files;
      if (files.length > 0) {
        $('#multiFileLabel').text(files.length + ' files đã chọn');
        $('#previewContainer').empty();

        for (var i = 0; i < files.length; i++) {
          var file = files[i];
          var reader = new FileReader();

          reader.onload = (function (file) {
            return function (e) {
              $('#previewContainer').append(
                '<div class="preview-item">' +
                '<img src="' + e.target.result + '" class="preview-image" title="' + file.name + '">' +
                '</div>'
              );
            };
          })(file);

          reader.readAsDataURL(file);
        }
      }
    });

    // Active nav item
    $('.nav-item').on('click', function () {
      $('.nav-item').removeClass('active');
      $(this).addClass('active');
    });
  });