<?php include 'app/views/templates/header.php'; ?>
<main>
    <div class="container">
        <div class="order-confirmation">
            <div class="confirmation-header">
                <div class="confirmation-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                        <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41L9 16.17z" />
                    </svg>
                </div>
                <h1>Đặt hàng thành công!</h1>
                <!-- <p>Cảm ơn bạn đã mua sắm tại cửa hàng của chúng tôi</p> -->
            </div>

            <div class="animation-container" id="confetti-container"></div>

            <!-- <div class="order-details">
                <div class="order-id">
                    Mã đơn hàng: <span id="order-id"><?php echo $_SESSION['order_id'] ?? 'N/A'; ?></span>
                </div>
                <p>Chúng tôi đã gửi email xác nhận đơn hàng đến địa chỉ email của bạn.</p>
                <p>Đơn hàng của bạn sẽ được xử lý trong thời gian sớm nhất.</p>
            </div> -->

            <div class="thank-you-message">
                <p>Cảm ơn bạn đã tin tưởng và mua sắm tại cửa hàng của chúng tôi. Chúng tôi sẽ gửi thông báo khi đơn
                    hàng của bạn được giao.</p>
            </div>
            <h3>Bước tiếp theo</h3>
            <div class="next-steps">
                
                <p>Bạn có thể theo dõi trạng thái đơn hàng trong tài khoản của mình hoặc tiếp tục mua sắm tại cửa hàng.
                </p>
            </div>

            <div class="buttons">
                <a href="/DA_ADMIN_TEST/kiem-tra-don-hang" class="btn btn-secondary">Kiểm tra đơn hàng</a>
                <a href="/DA_ADMIN_TEST/san-pham" class="btn btn-primary">Tiếp tục mua sắm</a>
            </div>
        </div>
    </div>
</main>
<script>
    // Simple confetti effect
    document.addEventListener('DOMContentLoaded', function () {
        const container = document.getElementById('confetti-container');

        // Create confetti pieces
        for (let i = 0; i < 50; i++) {
            const confetti = document.createElement('div');
            confetti.style.position = 'absolute';
            confetti.style.width = Math.random() * 10 + 5 + 'px';
            confetti.style.height = Math.random() * 10 + 5 + 'px';
            confetti.style.backgroundColor = getRandomColor();
            confetti.style.left = Math.random() * 100 + '%';
            confetti.style.top = -20 + 'px';
            confetti.style.opacity = Math.random() * 0.7 + 0.3;
            confetti.style.transform = 'rotate(' + Math.random() * 360 + 'deg)';

            container.appendChild(confetti);

            // Animate falling
            setTimeout(() => {
                const duration = Math.random() * 3 + 2;
                confetti.style.transition = `top ${duration}s ease-out, left ${duration}s ease-out, transform ${duration}s linear`;
                confetti.style.top = '100px';
                confetti.style.left = (parseFloat(confetti.style.left) + (Math.random() * 20 - 10)) + '%';
                confetti.style.transform = 'rotate(' + Math.random() * 360 + 'deg)';

                // Remove after animation
                setTimeout(() => {
                    confetti.remove();
                }, duration * 1000);
            }, Math.random() * 1000);
        }

        // Flash order ID for attention
        const orderIdElement = document.getElementById('order-id');
        if (orderIdElement && orderIdElement.textContent !== 'N/A') {
            setTimeout(() => {
                orderIdElement.style.transition = 'color 0.3s ease-in-out';
                orderIdElement.style.color = '#4CAF50';

                setTimeout(() => {
                    orderIdElement.style.color = '#333';
                }, 500);
            }, 500);
        }
    });

    function getRandomColor() {
        const colors = [
            '#4CAF50', // primary green
            '#FFC107', // yellow
            '#2196F3', // blue
            '#FF5722', // orange
            '#E91E63'  // pink
        ];
        return colors[Math.floor(Math.random() * colors.length)];
    }
</script>
<?php include 'app/views/templates/footer.php'; ?>