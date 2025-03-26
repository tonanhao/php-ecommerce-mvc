
        // Khi trang sản phẩm load, đọc query parameter 'category'
        const urlParams = new URLSearchParams(window.location.search);
        const selectedCategory = urlParams.get('category');

        // Nếu có giá trị category trên URL, thực hiện lọc
        if (selectedCategory) {
            if (selectedCategory === 'all') {
                document.querySelector('.page-title-collection').textContent = 'Tất cả sản phẩm';
                const breadcrumbItems = document.querySelectorAll('.breadcrumb ul li');
                breadcrumbItems[breadcrumbItems.length - 1].textContent = 'Tất cả sản phẩm';
                filteredProducts = [...allProducts];  // Load toàn bộ sản phẩm
                currentPage = 1;
                applyCurrentSort();
                updateDisplay();
            } else {
                const categoryName = categoryMapping[selectedCategory] || 'Tất cả sản phẩm';
                document.querySelector('.page-title-collection').textContent = categoryName;
                const breadcrumbItems = document.querySelectorAll('.breadcrumb ul li');
                breadcrumbItems[breadcrumbItems.length - 1].textContent = categoryName;
                filterProductsByCategory(selectedCategory);
            }
        }