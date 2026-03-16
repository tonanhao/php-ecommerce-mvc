# 🛍️ PlayHouse – PHP E-Commerce MVC

> Ứng dụng thương mại điện tử full-stack được xây dựng bằng **PHP thuần** theo kiến trúc **MVC**, bao gồm giao diện cửa hàng cho khách hàng và bảng quản trị (Admin Panel) đầy đủ tính năng.

![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?style=flat&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.x-4479A1?style=flat&logo=mysql&logoColor=white)
![License](https://img.shields.io/badge/license-MIT-green?style=flat)

---

## 📋 Mục lục

- [Giới thiệu](#-giới-thiệu)
- [Tính năng](#-tính-năng)
- [Công nghệ sử dụng](#-công-nghệ-sử-dụng)
- [Cấu trúc dự án](#-cấu-trúc-dự-án)
- [Cài đặt & Chạy thử](#-cài-đặt--chạy-thử)
- [Cấu hình Database](#-cấu-hình-database)
- [Routes chính](#-routes-chính)
- [Screenshots](#-screenshots)
- [Tính năng đang phát triển](#-tính-năng-đang-phát-triển)

---

## 🎯 Giới thiệu

**PlayHouse** là một website bán hàng trực tuyến được xây dựng bằng PHP thuần với mô hình MVC (Model – View – Controller), không phụ thuộc vào framework bên ngoài. Dự án bao gồm:

- **Giao diện khách hàng**: Duyệt sản phẩm, thêm vào giỏ hàng, đặt hàng, theo dõi đơn.
- **Admin Panel**: Quản lý toàn bộ hệ thống (sản phẩm, đơn hàng, người dùng, danh mục, yêu cầu).

---

## ✨ Tính năng

### 🛒 Phía Khách Hàng

| Tính năng | Mô tả |
|---|---|
| Trang chủ | Hiển thị sản phẩm nổi bật, banner, danh mục |
| Danh sách sản phẩm | Lọc theo danh mục, tìm kiếm, phân trang |
| Chi tiết sản phẩm | Ảnh sản phẩm, mô tả, đánh giá, sản phẩm liên quan |
| Giỏ hàng | Thêm/xóa/cập nhật số lượng sản phẩm |
| Mua ngay | Mua trực tiếp không qua giỏ hàng |
| Thanh toán | Đặt hàng, nhập địa chỉ giao hàng |
| Xác nhận đơn hàng | Trang xác nhận sau khi đặt hàng thành công |
| Theo dõi đơn hàng | Kiểm tra trạng thái đơn hàng |
| Danh sách yêu thích | Lưu sản phẩm yêu thích (Wishlist) |
| Tài khoản | Đăng ký, đăng nhập, đổi mật khẩu, đặt lại mật khẩu |
| Hồ sơ cá nhân | Xem & chỉnh sửa thông tin cá nhân |
| Liên hệ | Form liên hệ gửi thông tin hỗ trợ |
| Giới thiệu | Trang giới thiệu về cửa hàng |

### 🔧 Phía Admin

| Module | Tính năng |
|---|---|
| Dashboard | Thống kê doanh thu, đơn hàng, người dùng |
| Quản lý sản phẩm | Thêm/sửa/xóa sản phẩm, ảnh, badge, giá |
| Quản lý danh mục | Thêm/sửa/xóa danh mục sản phẩm |
| Quản lý đơn hàng | Xem, cập nhật trạng thái đơn hàng, xuất PDF |
| Quản lý người dùng | Xem danh sách, phân quyền, khóa tài khoản |
| Quản lý yêu cầu | Xử lý yêu cầu/liên hệ từ khách hàng |

---

## 🛠️ Công nghệ sử dụng

- **Backend**: PHP 8.x (thuần, không dùng framework)
- **Database**: MySQL 8.x, PDO
- **Frontend**: HTML5, CSS3, JavaScript (Vanilla)
- **Kiến trúc**: MVC (Model – View – Controller)
- **Routing**: Custom router qua `.htaccess` + `index.php`
- **Xuất PDF**: [mPDF](https://github.com/mpdf/mpdf) (`mpdf/mpdf`)
- **Web Server**: Apache (XAMPP / Laragon)

---

## 📁 Cấu trúc dự án

```
php-ecommerce-mvc/
├── app/
│   ├── admin/                  # Views phía Admin
│   │   ├── dashboard/
│   │   ├── product/
│   │   ├── category/
│   │   ├── order/
│   │   ├── user/
│   │   └── request/
│   ├── api/                    # API endpoints
│   ├── assets/                 # CSS, JS, Images
│   ├── config/
│   │   └── PlayHouseDBTest.php # Kết nối database (PDO)
│   ├── controllers/
│   │   ├── admin/              # Controllers cho Admin Panel
│   │   │   ├── DashBoardController.php
│   │   │   ├── ProductController.php
│   │   │   ├── CategoryController.php
│   │   │   ├── OrderController.php
│   │   │   ├── UserController.php
│   │   │   └── RequestController.php
│   │   ├── CartController.php
│   │   ├── CheckoutController.php
│   │   ├── CheckOrderController.php
│   │   ├── ContactController.php
│   │   ├── HomeController.php
│   │   ├── ProductController.php
│   │   ├── ProductDetailController.php
│   │   ├── UserAPIController.php
│   │   └── WishListController.php
│   ├── database/
│   │   └── PlayhouseTest.sql   # File SQL khởi tạo database
│   ├── helper/                 # Các hàm tiện ích
│   ├── models/                 # Tầng xử lý dữ liệu (PDO)
│   ├── routes/
│   │   └── router.php
│   ├── uploads/                # Thư mục lưu ảnh upload
│   └── views/                  # Views phía khách hàng
├── vendor/                     # Composer dependencies (mPDF)
├── .htaccess                   # URL Rewriting
├── composer.json
├── index.php                   # Entry point & Router chính
└── README.md
```

---

## 🚀 Cài đặt & Chạy thử

### Yêu cầu hệ thống

- PHP >= 8.0
- MySQL >= 8.0
- Apache với `mod_rewrite` bật (XAMPP / Laragon)
- Composer

### Các bước cài đặt

**1. Clone repository**
```bash
git clone https://github.com/your-username/php-ecommerce-mvc.git
cd php-ecommerce-mvc
```

**2. Cài đặt dependencies**
```bash
composer install
```

> Nếu chưa có Composer: [https://getcomposer.org/download/](https://getcomposer.org/download/)

**3. Cấu hình database** *(xem phần bên dưới)*

**4. Copy dự án vào thư mục web server**

- **XAMPP**: Copy vào `C:/xampp/htdocs/php-ecommerce-mvc`
- **Laragon**: Copy vào `C:/laragon/www/php-ecommerce-mvc`

**5. Cập nhật `RewriteBase` trong `.htaccess`**

```apache
RewriteBase /php-ecommerce-mvc/
```

**6. Truy cập ứng dụng**

```
http://localhost/php-ecommerce-mvc/
```

---

## 🗄️ Cấu hình Database

**1. Tạo database**

Tạo database tên `playhousetest` trong MySQL (phpMyAdmin hoặc MySQL Workbench).

**2. Import dữ liệu mẫu**

```bash
mysql -u root -p playhousetest < app/database/PlayhouseTest.sql
```

Hoặc import file `app/database/PlayhouseTest.sql` qua phpMyAdmin.

**3. Cập nhật thông tin kết nối**

Mở file `app/config/PlayHouseDBTest.php` và cập nhật thông tin:

```php
private $host     = "localhost";
private $db_name  = "playhousetest";
private $username = "root";
private $password = "your_password";  // ← Đổi thành mật khẩu của bạn
```

> ⚠️ **Lưu ý bảo mật**: Không commit thông tin mật khẩu thật lên GitHub. Hãy dùng file `.env` hoặc thêm `app/config/PlayHouseDBTest.php` vào `.gitignore`.

---

## 🗺️ Routes chính

| URL | Chức năng |
|---|---|
| `/` | Trang chủ |
| `/trang-chu` | Trang chủ |
| `/san-pham` | Danh sách sản phẩm |
| `/san-pham/chi-tiet/{id}` | Chi tiết sản phẩm |
| `/gio-hang` | Giỏ hàng |
| `/gio-hang/thanh-toan` | Thanh toán |
| `/san-pham/mua-ngay` | Mua ngay |
| `/yeu-thich` | Danh sách yêu thích |
| `/kiem-tra-don-hang` | Theo dõi đơn hàng |
| `/account` | Đăng nhập / Đăng ký |
| `/account/profile` | Hồ sơ cá nhân |
| `/lien-he` | Liên hệ |
| `/gioi-thieu` | Giới thiệu |
| `/admin` | Admin Dashboard |
| `/admin/product` | Quản lý sản phẩm |
| `/admin/category` | Quản lý danh mục |
| `/admin/order` | Quản lý đơn hàng |
| `/admin/user` | Quản lý người dùng |
| `/admin/request` | Quản lý yêu cầu |

---

## 📸 Screenshots

> *(Cập nhật sau)*

---

## 🔨 Tính năng đang phát triển

- [ ] Hệ thống đánh giá sản phẩm (Product Reviews)
- [ ] Tích hợp cổng thanh toán online (VNPay / Momo)
- [ ] Thông báo email tự động
- [ ] Tìm kiếm nâng cao (lọc theo giá, thương hiệu)
- [ ] Responsive Mobile hoàn chỉnh
- [ ] REST API cho mobile app

---

## 📄 License

Dự án được phân phối theo giấy phép **MIT**. Xem file [LICENSE](LICENSE) để biết thêm chi tiết.

---

<div align="center">
  Made with ❤️ by <strong>PlayHouse Team</strong>
</div>
