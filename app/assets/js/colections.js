    // Sửa lại hàm filterByCategory để gọi AJAX lấy dữ liệu từ controller
    function filterByCategory(categoryId) {
      const url = `/index.php?controller=ProductController&action=filterByCategory&categoryId=${categoryId}`;
      console.log("Fetching URL: " + url);
      fetch(url)
          .then(response => {
              console.log("Response status: ", response.status);
              return response.json();
          })
          .then(data => {
              console.log("Filtered data:", data);
              allProducts = data;
              filteredProducts = [...data];
              currentPage = 1;
              applyCurrentSort();
              updateDisplay();
          })
          .catch(error => console.error('Error fetching filtered products:', error));
  }
  