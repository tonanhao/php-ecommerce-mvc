<?php
include 'app/views/templates/header.php';
?>
    <div class="breadcrumb">
        <div class="container">
            <ul>
                <li><a href="/DA_ADMIN_TEST/trang-chu">Trang chủ</a></li>
                <li><a href="/danh-muc">Labubu</a></li>
                <li>Labubu Mokoko Fairy Tail - Mokoko V5 - Size 18cm</li>
            </ul>
        </div>
    </div>
    <main>
        <div class="container">
            <div class="product-details-container">
                <!-- Product Gallery -->
                <div class="product-details-gallery">
                    <div class="product-details-gallery-container">
                        <div class="main-image-container">
                            <img src="../assets/images/sanpham/labubu/sanpham-labubu-4.jpg" class="main-image" id="mainImage">
                        </div>
                        <div class="thumbnails">
                            <img src="../assets/images/sanpham/labubu/sanpham-labubu-1.jpg" class="thumbnail active" onclick="changeImage(this)">
                            <img src="../assets/images/sanpham/labubu/sanpham-labubu-2.jpg" class="thumbnail" onclick="changeImage(this)">
                            <img src="../assets/images/sanpham/labubu/sanpham-labubu-3.jpg" class="thumbnail" onclick="changeImage(this)">
                            <img src="../assets/images/sanpham/labubu/sanpham-labubu-4.jpg" class="thumbnail" onclick="changeImage(this)">
                            <img src="../assets/images/sanpham/babythree/sanpham-babythree-1.jpg" class="thumbnail" onclick="changeImage(this)">
                        </div>
                    </div>
                </div>
                <!-- Product Info -->
                <div class="product-details-info">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <h1 class="product-details-title">Labubu Mokoko Fairy Tail - Mokoko V5 - Size 18cm</h1>
                    </div>
                    <div class="product-details-brand">
                        <span>Mã sản phẩm:</span>
                        <span class="product-details-status">M1825</span>
                    </div>
    
                    <div class="product-details-price">999,000₫</div>
    
                    <div class="quantity">
                        <div class="quantity-control">
                            <button class="quantity-btn" onclick="decreaseQuantity()">−</button>
                            <input type="text" class="quantity-input" id="quantity" value="1">
                            <button class="quantity-btn" onclick="increaseQuantity()">+</button>
                        </div>
                    </div>
    
                    <div class="product-details-buttons">
                        <button class="product-details-btn btn-outline">THÊM VÀO GIỎ</button>
                        <button class="product-details-btn btn-primary">MUA NGAY</button>
                        <button class="wishlist-btn"><i class="material-icons">favorite</i></button>
                    </div>
    
                    <div class="hotline">
                        Hotline: <span>1900 xxxx</span> (7:30 - 22:00)
                    </div>
    
                    <div class="benefits">
                        <div class="benefit">
                            <i class="material-icons">electric_rickshaw</i>
                            Giao hàng toàn quốc
                        </div>
                        <div class="benefit">
                            <i class="material-icons">redeem</i>
                            Ưu đãi hấp dẫn
                        </div>
                        <div class="benefit">
                            <i class="material-icons">inventory</i>
                            Sản phẩm chính hãng
                        </div>
                    </div>
                    <div class="accordions">
                        <div class="accordion">
                            <button class="accordion-button" onclick="toggleAccordion(this)">
                                <span>Mô tả sản phẩm</span>
                                <i class="fas fa-chevron-down"></i>
                            </button>
                            <div class="accordion-content">
                                <p><strong>Brand:</strong> POP MART<br>
                                    <strong>Size:</strong> 11×8×17.5cm(excluding hanging loop)<br>
                                    <strong>Material:</strong>11×8×22cm(including hanging loop)<br>
                                    <strong>Shell:</strong> 66%Polyester, 25%PVC, 9%ABS<br>
                                    <strong>Stuffing:</strong> 95%Polyester, 5%Iron Wire</p>
                            </div>
                        </div>
                        <div class="accordion">
                            <button class="accordion-button" onclick="toggleAccordion(this)">
                                <span>Chính sách giao hàng</span>
                                <i class="fas fa-chevron-down"></i>
                            </button>
                            <div class="accordion-content">
                                <p>Nội dung đang được cập nhật</p>
                            </div>
                        </div>
                        <div class="accordion">
                            <button class="accordion-button" onclick="toggleAccordion(this)">
                                <span>Chính sách đổi trả</span>
                                <i class="fas fa-chevron-down accordion-icon"></i>
                            </button>
                            <div class="accordion-content">
                                <p><strong>Điều kiện đổi trả</strong></p>
                                <p>Quý Khách hàng cần kiểm tra tình trạng hàng hóa và có thể đổi hàng/ trả lại hàng ngay
                                    tại thời điểm giao/nhận hàng trong những trường hợp sau:</p>
                                <p> Khách hàng có trách nhiệm trình giấy tờ liên quan chứng minh sự thiếu sót trên để
                                    hoàn thành việc hoàn trả/đổi trả hàng hóa. </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <?php include 'app/views/templates/footer.php'; ?>