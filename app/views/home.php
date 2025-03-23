<?php
include 'app/views/templates/header.php';
?>
    <main>
        <div class="container">
            <!-- Your main content here -->
            <div class="header_container">
                <section class="home-hero-section relative bg-white overflow-hidden">
                    <div class="home-hero-container mx-auto px-4 py-16 md:py-24">
                        <div class="home-hero-grid grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
                            <div class="home-hero-text space-y-4 animate-home-fade-in text-center md:text-left">
                                <!-- Thêm text-center cho mobile, md:text-left cho desktop -->
                                <span class="unique-product-label">Sản phẩm độc đáo</span>
                                <h1 class="home-hero-heading">Khám phá thế giới đồ chơi tại <span
                                        class="text-primary"></span>💕</h1>
                                <p class="home-hero-paragraph">Kết nối niềm vui và sáng tạo với bộ sưu tập đồ chơi, mô hình
                                    và
                                    gấu bông độc đáo, chất lượng cao chỉ có tại PlayHouse.</p>
                                <div class="buttons flex flex-wrap gap-4 justify-center md:justify-start">
                                    <!-- Căn giữa trên mobile, căn trái trên desktop -->
                                    <a href="colections.html" class="primary-button">Khám phá ngay <span
                                            class="ml-2">→</span></a>
                                    <a href="colections.html" class="secondary-button">Danh mục sản phẩm</a>
                                </div>
                            </div>
                            <div class="home-hero-image relative animate-home-slide-in-right h-[400px] sm:h-[450px] md:h-[500px]">
                                <div class="image-wrapper absolute w-full h-full flex items-center justify-center">
                                    <div class="image-container relative w-[85%] h-[85%]">
                                        <div
                                            class="image-background absolute inset-0 bg-gradient-to-br from-primary/20 to-indigo-100 rounded-3xl transform rotate-3">
                                        </div>
                                        <img src="../assets/images/banner.png" alt="Toys Collection"
                                            class="image absolute inset-0 w-full h-full object-cover rounded-3xl shadow-xl transform -rotate-3 transition-transform hover:rotate-0 duration-300">
                                    </div>
                                </div>
                                <div
                                    class="decorative-circle-1 absolute -bottom-6 -left-6 md:-left-10 w-32 h-32 bg-yellow-400 rounded-full opacity-60 animate-float">
                                </div>
                                <div
                                    class="decorative-circle-2 absolute top-10 -right-6 md:-right-10 w-24 h-24 bg-primary/60 rounded-full opacity-50 animate-float delay-300">
                                </div>
                                <div
                                    class="decorative-circle-3 absolute top-1/2 right-1/3 w-16 h-16 bg-purple-400 rounded-full opacity-40 animate-float delay-100">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div
                        class="fade-bottom absolute -bottom-16 left-0 right-0 h-32 bg-gradient-to-t from-white to-transparent">
                    </div>
                </section>
            </div>
            <div class="second_container">
                <section class="featured-categories">
                    <div class="container">
                        <div class="heading">
                            <h2>Danh mục nổi bật</h2>
                            <p>Khám phá các danh mục sản phẩm đa dạng của chúng tôi - từ mô hình tinh tế đến những chú gấu bông đáng yêu</p>
                        </div>

                        <div class="categories-grid">
                            <!-- Category 1 -->
                            <div class="category-card">
                                <a href="/products/mo-hinh" class="category-link">
                                    <div class="image-container">
                                        <div class="overlay"></div>
                                        <img src="../assets/images/danhmuc/danhmuc-mohinh.jpg" alt="Mô hình" class="category-image" />
                                    </div>
                                    <div class="category-title">
                                        <h3>Mô Hình</h3>
                                    </div>
                                </a>
                            </div>

                            <!-- Category 2 -->
                            <div class="category-card">
                                <a href="/products/gau-bong" class="category-link">
                                    <div class="image-container">
                                        <div class="overlay"></div>
                                        <img src="../assets/images/danhmuc/danhmuc-gaubong.jpg" alt="Gấu bông" class="category-image" />
                                    </div>
                                    <div class="category-title">
                                        <h3>BabyThree</h3>
                                    </div>
                                </a>
                            </div>

                            <!-- Category 3 -->
                            <div class="category-card">
                                <a href="/products/lego" class="category-link">
                                    <div class="image-container">
                                        <div class="overlay"></div>
                                        <img src="../assets/images/danhmuc/danhmuc-leggo.jpg" alt="LEGO" class="category-image" />
                                    </div>
                                    <div class="category-title">
                                        <h3>Lego</h3>
                                    </div>
                                </a>
                            </div>

                            <!-- Category 4 -->
                            <div class="category-card">
                                <a href="/products/origami" class="category-link">
                                    <div class="image-container">
                                        <div class="overlay"></div>
                                        <img src="../assets/images/danhmuc/danhmuc-labubu.jpg" alt="Origami" class="category-image" />
                                    </div>
                                    <div class="category-title">
                                        <h3>Labubu</h3>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
            <div class="contain_three">
                <section class="featured-products">
                    <div class="container">
                        <div class="section-header">
                            <h2>Sản phẩm nổi bật</h2>
                            <p>Khám phá bộ sưu tập đồ chơi, mô hình và gấu bông độc đáo, chất lượng cao từ PlayHouse</p>
                        </div>
                        <div class="products-grid" id="productsGrid">
                            <!-- Các thẻ sản phẩm sẽ được tạo bằng JS -->
                        </div>
                        <div class="view-all">
                            <a href="colections.html">Xem tất cả sản phẩm</a>
                        </div>
                    </div>
                </section>
            </div>
            <div class="toast_container"></div>
        </div>
    </main>
<?php include 'app/views/templates/footer.php'; ?>