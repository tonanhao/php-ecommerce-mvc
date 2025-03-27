<?php
include 'app/views/templates/header.php';
?>
    <div class="breadcrumb">
        <div class="container">
            <ul>
                <li><a href="/DA_ADMIN_TEST/trang-chu">Trang chủ</a></li>
                <li>Yêu thích</li>
                <li></li>
            </ul>
        </div>
    </div>
    <main>
        <div class="container">
            <div class="wish-page-title-he">
                <h1>Wishlist</h1>
            </div>
            <div class="wish-contain_three">
                <section class="wish-featured-products">
                    <div class="container">
                        <div class="products-grid" id="productsGrid">
                            <!-- Các thẻ sản phẩm sẽ được tạo bằng JS -->
                        </div>
                    </div>
                </section>                
            </div>
            <div class="toast_container"></div>
        </div>
    </main>
    <?php include 'app/views/templates/footer.php'; ?>