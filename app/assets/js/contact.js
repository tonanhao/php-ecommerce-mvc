document.addEventListener('DOMContentLoaded', function() {
    const contactForm = document.getElementById('contactForm');
    const toastContainer = document.createElement('div');
    toastContainer.id = 'toast-container';
    document.body.appendChild(toastContainer);

    // Hiển thị thông báo
    function showToast(title, description) {
        const toast = document.createElement('div');
        toast.className = 'toast';
        toast.innerHTML = `<strong>${title}</strong><br>${description}`;
        toastContainer.appendChild(toast);
        setTimeout(() => {
            toast.classList.add('fade-out');
            setTimeout(() => { toast.remove(); }, 300);
        }, 3000);
    }

    // Xử lý gửi form
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();

            const formData = {
                name: document.getElementById('name').value.trim(),
                email: document.getElementById('email').value.trim(),
                phone: document.getElementById('phone').value.trim(),
                subject: document.getElementById('subject').value.trim(),
                message: document.getElementById('message').value.trim()
            };

            // Kiểm tra dữ liệu trước khi gửi
            if (!formData.name || !formData.phone || !formData.subject || !formData.message) {
                showToast('Lỗi', 'Vui lòng điền đầy đủ thông tin bắt buộc');
                return;
            }

            fetch('/DA_ADMIN_TEST/api/contact/send', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(formData)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showToast('Thành công', data.message);
                    contactForm.reset();
                } else {
                    showToast('Lỗi', data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('Lỗi', 'Đã xảy ra lỗi khi gửi tin nhắn.');
            });
        });
    }
});