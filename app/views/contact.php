<?php include 'app/views/templates/header.php'; ?>

<?php
// Nếu có status từ URL, cấu hình thông báo tương ứng cho SweetAlert2
if (isset($_GET['status'])) {
    $status = $_GET['status'];
    $toastScript = "";
    if ($status == 'success') {
        $toastScript = "Swal.fire({
            icon: 'success',
            title: 'Thành công',
            text: 'Gửi tin nhắn thành công, chúng tôi sẽ liên hệ với bạn sớm!',
            timer: 3000,
            timerProgressBar: true,
            showConfirmButton: false
        });";
    } elseif ($status == 'error') {
        $toastScript = "Swal.fire({
            icon: 'error',
            title: 'Lỗi',
            text: 'Có lỗi xảy ra, vui lòng thử lại!',
            timer: 3000,
            timerProgressBar: true,
            showConfirmButton: false
        });";
    }
    if (!empty($toastScript)) {
        echo "<script>{$toastScript}</script>";
    }
}
?>

<div class="breadcrumb">
    <div class="container">
        <ul>
            <li><a href="/DA_ADMIN_TEST/trang-chu">Trang chủ</a></li>
            <li>Liên hệ</li>
        </ul>
    </div>
</div>
<main>
    <div class="container">
        <!-- Hero Section for Contact -->
        <div class="contact-hero-section">
            <div class="contact-container_first">
                <h1>Liên Hệ Với Chúng Tôi</h1>
                <p>Hãy để lại thông tin của bạn, chúng tôi sẽ liên hệ với bạn sớm nhất có thể</p>
            </div>
        </div>

        <!-- Contact Information and Form -->
        <div class="contact-section">
            <div class="contact-info">
                <h2 class="contact-title">Thông Tin Liên Hệ</h2>
                <div class="contact-item">
                    <div class="contact-icon"><i class="fa-solid material-icons">map</i></div>
                    <div class="contact-details">
                        <h3 class="contact-subtitle">Địa Chỉ</h3>
                        <p class="contact-text">Tòa nhà PlayHouse, 123 Đường ABC, Quận XYZ, TP. HCM</p>
                    </div>
                </div>
                <div class="contact-item">
                    <div class="contact-icon"><i class="fa-solid material-icons">mail</i></div>
                    <div class="contact-details">
                        <h3 class="contact-subtitle">Email</h3>
                        <p class="contact-text">support@playhouse.com</p>
                        <p class="contact-text">info@playhouse.com</p>
                    </div>
                </div>
                <div class="contact-item">
                    <div class="contact-icon"><i class="fa-solid material-icons">phone</i></div>
                    <div class="contact-details">
                        <h3 class="contact-subtitle">Số Điện Thoại</h3>
                        <p class="contact-text">Hotline: 1900 xxxx</p>
                        <p class="contact-text">CSKH: 1800 xxxx</p>
                    </div>
                </div>
                <div class="contact-hours">
                    <h3 class="contact-subtitle">Giờ Làm Việc</h3>
                    <p class="contact-text">Thứ Hai - Thứ Sáu: 8:00 - 20:00</p>
                    <p class="contact-text">Thứ Bảy - Chủ Nhật: 8:00 - 18:00</p>
                </div>
                <div class="contact-social">
                    <h3 class="contact-subtitle">Kết Nối</h3>
                    <div class="social-links">
                        <a href="#" class="social-link"><i class="material-icons">facebook</i></a>
                        <a href="#" class="social-link"><i class="material-icons">tiktok</i></a>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="contact-form">
                <h2 class="contact-title">Gửi Tin Nhắn</h2>
                <form id="contactForm" class="contact-form-container" action="/DA_ADMIN_TEST/contact/send" method="POST">
                    <div class="contact-form-group">
                        <label for="name" class="contact-form-label">Họ và tên <span class="required">*</span></label>
                        <input type="text" id="name" name="name" placeholder="Nhập họ và tên của bạn" required class="contact-form-input">
                    </div>
                    <div class="contact-form-group contact-form-row">
                        <div class="contact-form-col">
                            <label for="email" class="contact-form-label">Email <span class="required">*</span></label>
                            <input type="email" id="email" name="email" placeholder="Nhập email của bạn" required class="contact-form-input">
                        </div>
                        <div class="contact-form-col">
                            <label for="phone" class="contact-form-label">Số điện thoại <span class="required">*</span></label>
                            <input type="tel" id="phone" name="phone" placeholder="Nhập số điện thoại của bạn" required class="contact-form-input">
                        </div>
                    </div>
                    <div class="contact-form-group">
                        <label for="subject" class="contact-form-label">Tiêu đề <span class="required">*</span></label>
                        <input type="text" id="subject" name="subject" placeholder="Nhập tiêu đề tin nhắn" required class="contact-form-input">
                    </div>
                    <div class="contact-form-group">
                        <label for="message" class="contact-form-label">Nội dung <span class="required">*</span></label>
                        <textarea id="message" name="message" rows="5" placeholder="Nhập nội dung tin nhắn" required class="contact-form-textarea"></textarea>
                    </div>
                    <button type="submit" class="contact-submit-button">
                        <span class="contact-send-icon">→</span> Gửi tin nhắn
                    </button>
                </form>
            </div>
        </div>

        <!-- Map Section -->
        <div class="map-section">
            <h2 class="map-title">Bản Đồ</h2>
            <div class="map-container">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3919.4946681156785!2d106.70189491526071!3d10.772031162177618!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31752f3f3129e64d%3A0x8d6b2d79522c7f30!2sNguy%E1%BB%85n%20Hu%E1%BB%87%20Walking%20Street!5e0!3m2!1sen!2s!4v1656662769296!5m2!1sen!2s" width="100%" height="400" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
    </div>
</main>

<?php include 'app/views/templates/footer.php'; ?>
