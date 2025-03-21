    </div>
</div>
<!-- <script>
document.addEventListener("DOMContentLoaded", function () {
    const sidebar = document.getElementById("sidebar");
    const toggleSidebarBtn = document.getElementById("toggleSidebar");
    const navItems = document.querySelectorAll(".nav-item");
    const tabContents = document.querySelectorAll(".tab-content");
    const addProductFormContainer = document.getElementById("addProductFormContainer");
    const overlay = document.getElementById("overlay");
    const openFormBtn = document.getElementById("openFormBtn");
    const addProductForm = document.getElementById("addProductForm");
    const imageFileInputs = document.querySelectorAll("input[type='file']");
    const previewImages = document.querySelectorAll("#previewImage");
    
    // Toggle sidebar
    toggleSidebarBtn.addEventListener("click", function () {
        sidebar.classList.toggle("collapsed");
    });
    
    // Tab navigation
    navItems.forEach(item => {
        item.addEventListener("click", function () {
            document.querySelector(".nav-item.active").classList.remove("active");
            item.classList.add("active");
            const tab = item.getAttribute("data-tab");
            tabContents.forEach(content => {
                content.classList.toggle("active", content.id === tab);
            });
        });
    });
    
    // Open & close add product form
    openFormBtn.addEventListener("click", function () {
        addProductFormContainer.classList.add("active");
        overlay.classList.add("active");
    });
    
    overlay.addEventListener("click", function () {
        addProductFormContainer.classList.remove("active");
        overlay.classList.remove("active");
    });
    
    // Image preview
    imageFileInputs.forEach((input, index) => {
        input.addEventListener("change", function () {
            const file = input.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    previewImages[index].src = e.target.result;
                    previewImages[index].classList.remove("hidden");
                };
                reader.readAsDataURL(file);
            }
        });
    });
    
    // Handle add product form submission
    addProductForm.addEventListener("submit", function (event) {
        event.preventDefault();
        alert("Sản phẩm đã được thêm thành công!");
        addProductForm.reset();
        previewImages.forEach(img => img.classList.add("hidden"));
        addProductFormContainer.classList.remove("active");
        overlay.classList.remove("active");
    });
    
    // Handle order status update
    document.getElementById("updateOrderForm").addEventListener("submit", function (event) {
        event.preventDefault();
        alert("Trạng thái đơn hàng đã được cập nhật!");
    });
}); -->

<!-- </script> -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
    crossorigin="anonymous"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/ckeditor/4.16.2/ckeditor.js"></script>
<script src="/DA_Admin_test/app/assets/js/admin/admin.js"></script>
</body>

</html>