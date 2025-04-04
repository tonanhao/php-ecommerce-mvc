
drop database playhousetest;
create database PlayHouseTest;
use PlayHouseTest;
CREATE TABLE NguoiDung (
    id INT AUTO_INCREMENT PRIMARY KEY,
    hoTen NVARCHAR(100),
    ngaySinh DATE,
    diaChi NVARCHAR(255),
    anhDaiDien VARCHAR(255),
    diemTichLuy INT
);



CREATE TABLE DanhMucSanPham (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tenDanhMuc NVARCHAR(100),
    moTa NVARCHAR(255),
    anhDanhMuc VARCHAR(255)
);



CREATE TABLE KhuyenMai (
    id INT AUTO_INCREMENT PRIMARY KEY,
    maKhuyenMai VARCHAR(10),
    tenKhuyenMai NVARCHAR(50),
    giaTriGiamGia FLOAT,
    ngayBatDau DATE,
    ngayKetThuc DATE,
    trangThai NVARCHAR(50)
);

CREATE TABLE Badges (
	id INT AUTO_INCREMENT PRIMARY KEY,
    tenTag VARCHAR(100),
    mauHienThi VARCHAR(30),
    moTa NVARCHAR(255)
);

CREATE TABLE SanPham (
    id INT AUTO_INCREMENT PRIMARY KEY,
    danhMuc_id INT NOT NULL,
    khuyenMai_id INT,
    badges_id INT,
    tenSanPham NVARCHAR(100),
    moTaSanPham TEXT,
    gia FLOAT,
    soLuongTon INT,
    hinhAnh VARCHAR(255),
    hinhAnhChiTiet LONGTEXT,
    luotXem int,
    CONSTRAINT FK_SanPham_DanhMuc FOREIGN KEY (danhMuc_id) REFERENCES DanhMucSanPham(id),
    CONSTRAINT FK_SanPham_Badges FOREIGN KEY (badges_id) REFERENCES Badges(id),
    CONSTRAINT FK_SanPham_KhuyenMai FOREIGN KEY (khuyenMai_id) REFERENCES KhuyenMai(id)
);



CREATE TABLE GioHang (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nguoiDung_id INT NOT NULL,
    CONSTRAINT FK_GioHang_NguoiDung FOREIGN KEY (nguoiDung_id) REFERENCES NguoiDung(id)
);



CREATE TABLE ChiTietGioHang (
    gioHang_id INT NOT NULL,
    sanPham_id INT NOT NULL,
    soLuong INT,
    gia FLOAT,
    tongTien FLOAT,
    PRIMARY KEY (gioHang_id, sanPham_id),
    CONSTRAINT FK_ChiTietGioHang_GioHang FOREIGN KEY (gioHang_id) REFERENCES GioHang(id),
    CONSTRAINT FK_ChiTietGioHang_SanPham FOREIGN KEY (sanPham_id) REFERENCES SanPham(id)
);



CREATE TABLE YeuThich (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nguoiDung_id INT NOT NULL,
    CONSTRAINT FK_YeuThich_NguoiDung FOREIGN KEY (nguoiDung_id) REFERENCES NguoiDung(id)
);

CREATE TABLE ChiTietYeuThich(
	yeuThich_id INT NOT NULL,
    sanPham_id INT NOT NULL,
    PRIMARY KEY (yeuThich_id, sanPham_id),
	CONSTRAINT FK_ChiTietYeuThich_YeuThich FOREIGN KEY (yeuThich_id) REFERENCES YeuThich(id),
    CONSTRAINT FK_ChiTietYeuThich_SanPham FOREIGN KEY (sanPham_id) REFERENCES SanPham(id)
);

CREATE TABLE DonHang (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nguoiDung_id INT NOT NULL,
    maVanDon VARCHAR(10),
    CONSTRAINT FK_DonHang_NguoiDung FOREIGN KEY (nguoiDung_id) REFERENCES NguoiDung(id)
);



CREATE TABLE ChiTietDonHang (
    donHang_id INT NOT NULL,
    sanPham_id INT NOT NULL,
    soLuong INT,
    gia FLOAT,
    tongTien FLOAT,
    ghiChu TEXT,
    ngayTao DATE,
    PRIMARY KEY (donHang_id, sanPham_id),
    CONSTRAINT FK_ChiTietDonHang_DonHang FOREIGN KEY (donHang_id) REFERENCES DonHang(id),
    CONSTRAINT FK_ChiTietDonHang_SanPham FOREIGN KEY (sanPham_id) REFERENCES SanPham(id)
);

CREATE TABLE TrangThaiYC (
	id INT AUTO_INCREMENT PRIMARY KEY,
    tenTrangThai NVARCHAR(50)
);

CREATE TABLE YeuCauHoTro (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nguoiDung_id INT NOT NULL,
    hoTen NVARCHAR(100),
    email VARCHAR(200),
    soDienThoai VARCHAR(11),
    tieuDe NVARCHAR(255),
    noiDung TEXT,
    ngayTao DATETIME,
    trangThai_id INT NOT NULL,
    CONSTRAINT FK_YeuCauHoTro_NguoiDung FOREIGN KEY (nguoiDung_id) REFERENCES NguoiDung(id),
    CONSTRAINT FK_YeuCauHoTro_TrangThai FOREIGN KEY (trangThai_id) REFERENCES TrangThaiYC(id)
);


CREATE TABLE NhanVienHoTro (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nguoiDung_id INT NOT NULL,
    trangThaiLamViec NVARCHAR(50),
    CONSTRAINT FK_NhanVienHoTro_NguoiDung FOREIGN KEY (nguoiDung_id) REFERENCES NguoiDung(id)
);


CREATE TABLE PhanHoiYeuCau (
    id INT AUTO_INCREMENT PRIMARY KEY,
    yeuCauHoTro_id INT NOT NULL,
    nguoiDung_id INT NOT NULL,
    nhanVienHoTro_id INT NOT NULL,
    noiDung TEXT,
    ngayPhanHoi DATETIME,
    CONSTRAINT FK_PhanHoiYeuCau_YeuCauHoTro FOREIGN KEY (yeuCauHoTro_id) REFERENCES YeuCauHoTro(id),
    CONSTRAINT FK_PhanHoiYeuCau_NguoiDung FOREIGN KEY (nguoiDung_id) REFERENCES NguoiDung(id),
    CONSTRAINT FK_PhanHoiYeuCau_NhanVienHoTro FOREIGN KEY (nhanVienHoTro_id) REFERENCES NhanVienHoTro(id)
);


CREATE TABLE DanhGiaSanPham (
    nguoiDung_id INT NOT NULL,
    sanPham_id INT NOT NULL,
    soSao FLOAT,
    nhanXet TEXT,
    ngayTao DATE,
    PRIMARY KEY (nguoiDung_id, sanPham_id),
    CONSTRAINT FK_DanhGiaSanPham_NguoiDung FOREIGN KEY (nguoiDung_id) REFERENCES NguoiDung(id),
    CONSTRAINT FK_DanhGiaSanPham_SanPham FOREIGN KEY (sanPham_id) REFERENCES SanPham(id)
);


CREATE TABLE TrangThaiDonHang (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tenTrangThai NVARCHAR(50)
);


CREATE TABLE ThongTinVanChuyen (
    id INT AUTO_INCREMENT PRIMARY KEY,
    donHang_id INT NOT NULL,
    trangThaiDonHang_id INT NOT NULL,
    hoTenNguoiNhan NVARCHAR(100),
    soDienThoaiNhanHang VARCHAR(11),
    maVanDon VARCHAR(10),
    diaChiGiaoNhan NVARCHAR(200),
    phiVanChuyen FLOAT,
    ngayGiaoDuKien DATE,
    CONSTRAINT FK_ThongTinVanChuyen_DonHang FOREIGN KEY (donHang_id) REFERENCES DonHang(id),
    CONSTRAINT FK_ThongTinVanChuyen_TrangThaiDonHang FOREIGN KEY (trangThaiDonHang_id) REFERENCES TrangThaiDonHang(id)
);


CREATE TABLE TrangThaiThanhToan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tenTrangThai NVARCHAR(50)
);


CREATE TABLE ThongTinThanhToan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    donHang_id INT NOT NULL,
    trangThaiThanhToan_id INT NOT NULL,
    phuongThucThanhToan NVARCHAR(50),
    soTien FLOAT,
    ngayThanhToan DATETIME,
    maGiaoDich VARCHAR(10),
    CONSTRAINT FK_ThongTinThanhToan_DonHang FOREIGN KEY (donHang_id) REFERENCES DonHang(id),
    CONSTRAINT FK_ThongTinThanhToan_TrangThaiThanhToan FOREIGN KEY (trangThaiThanhToan_id) REFERENCES TrangThaiThanhToan(id)
);


CREATE TABLE LichSuHoatDong (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nguoiDung_id INT NOT NULL,
    hanhDong NVARCHAR(255),
    moTa TEXT,
    thoiGian DATETIME,
    diaChiIP VARCHAR(20),
    CONSTRAINT FK_LichSuHoatDong_NguoiDung FOREIGN KEY (nguoiDung_id) REFERENCES NguoiDung(id)
);


CREATE TABLE QuanTriVien (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nguoiDung_id INT NOT NULL,
    CONSTRAINT FK_QuanTriVien_NguoiDung FOREIGN KEY (nguoiDung_id) REFERENCES NguoiDung(id)
);



CREATE TABLE Quyen (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tenQuyen NVARCHAR(50),
    moTa NVARCHAR(200)
);


CREATE TABLE VaiTro (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tenVaiTro NVARCHAR(50),
    moTa NVARCHAR(200)
);


CREATE TABLE PhanQuyen (
    vaiTro_id INT NOT NULL,
    quyen_id INT NOT NULL,
    trangThai NVARCHAR(50),
    PRIMARY KEY (vaiTro_id, quyen_id),
    CONSTRAINT FK_PhanQuyen_VaiTro FOREIGN KEY (vaiTro_id) REFERENCES VaiTro(id),
    CONSTRAINT FK_PhanQuyen_Quyen FOREIGN KEY (quyen_id) REFERENCES Quyen(id)
);


CREATE TABLE ChiTietVaiTro (
    nguoiDung_id INT NOT NULL,
    vaiTro_id INT NOT NULL,
    ngayGan DATE,
    PRIMARY KEY (nguoiDung_id, vaiTro_id),
    CONSTRAINT FK_ChiTietVaiTro_NguoiDung FOREIGN KEY (nguoiDung_id) REFERENCES NguoiDung(id),
    CONSTRAINT FK_ChiTietVaiTro_VaiTro FOREIGN KEY (vaiTro_id) REFERENCES VaiTro(id)
);

CREATE TABLE TrangThaiTK(
	id INT auto_increment primary key,
    tenTrangThai nvarchar(50)
);
CREATE TABLE TaiKhoan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nguoiDung_id INT NOT NULL,
    tenDangNhap VARCHAR(200),
    matKhau VARCHAR(255),
    email VARCHAR(200),
    soDienThoai VARCHAR(11),
    trangThaiTK_id INT NOT NULL,
    ngayTao DATETIME,
    lanDangNhapCuoi DATETIME,
    reset_token VARCHAR(255),
    reset_token_expiry datetime,
    CONSTRAINT FK_TaiKhoan_NguoiDung FOREIGN KEY (nguoiDung_id) REFERENCES NguoiDung(id),
    CONSTRAINT FK_TaiKhoan_TrangThaiTK FOREIGN KEY (trangThaiTK_id) REFERENCES TrangThaiTK(id)
);


CREATE TABLE ThongBao (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nguoiDung_id INT NOT NULL,
    tieuDe NVARCHAR(200),
    noiDung TEXT,
    ngayTao DATETIME,
    CONSTRAINT FK_ThongBao_NguoiDung FOREIGN KEY (nguoiDung_id) REFERENCES NguoiDung(id)
);

CREATE TABLE BaoCaoThongKe (
    id INT AUTO_INCREMENT PRIMARY KEY,
    quanTriVien_id INT NOT NULL,
    tieuDe TEXT,
    noiDung TEXT,
    thoiGianBaoCao DATETIME,
    CONSTRAINT FK_BaoCaoThongKe_QuanTriVien FOREIGN KEY (quanTriVien_id) REFERENCES QuanTriVien(id)
);

INSERT INTO Badges (tenTag, mauHienThi, moTa) VALUES 
('NONE','#ffffff00',N'Sản phẩm không có sự kiện'),
('NEW','#3490dc',N'Sản phẩm mới'),	
('HOT','#e3342f',N'Sản phẩm được mua nhiều'),
('SOLD OUT','#99979c',N'Sản phẩm hết hàng'),
('LIMITED','#641c9e',N'Sản phẩm giới hạn');

-- Thêm dữ liệu vào bảng VaiTro
INSERT INTO VaiTro (tenVaiTro, moTa) VALUES 
(N'Quản trị viên', N'Quản lý hệ thống'),
(N'Nhân viên', N'Nhân viên hỗ trợ khách hàng'),
(N'Khách hàng', N'Người mua hàng trên hệ thống');

-- Thêm dữ liệu vào bảng Quyen
INSERT INTO Quyen (tenQuyen, moTa) VALUES 
(N'Quản lý sản phẩm', N'Có quyền thêm, sửa, xóa sản phẩm'),
(N'Quản lý đơn hàng', N'Có quyền xử lý đơn hàng'),
(N'Quản lý tài khoản', N'Có quyền quản lý tài khoản người dùng'),
(N'Báo cáo thống kê', N'Có quyền xem báo cáo thống kê');

-- Thêm dữ liệu vào bảng DanhMucSanPham
INSERT INTO DanhMucSanPham (tenDanhMuc, moTa, anhDanhMuc) VALUES 
(N'Labubu', N'Các sản phẩm đồ chơi labubu','/DA_ADMIN_TEST/app/uploads/categories/danhmuc-labubu.jpg'),
(N'Lego', N'Các sản phẩm đồ chơi lego','/DA_ADMIN_TEST/app/uploads/categories/danhmuc-leggo.jpg'),
(N'BabyThree', N'Các sản phẩm đồ chơi babythree','/DA_ADMIN_TEST/app/uploads/categories/danhmuc-gaubong.jpg'),
(N'Mô Hình Anime', N'Các sản phẩm mô hình anime','/DA_ADMIN_TEST/app/uploads/categories/danhmuc-mohinh.jpg');

-- Thêm dữ liệu vào bảng TrangThaiDonHang
INSERT INTO TrangThaiDonHang (tenTrangThai) VALUES 
(N'Chờ xác nhận'),
(N'Đang xử lý'),
(N'Đang giao hàng'),
(N'Đã giao'),
(N'Đã hủy');

-- Thêm dữ liệu vào bảng TrangThaiThanhToan
INSERT INTO TrangThaiThanhToan (tenTrangThai) VALUES 
(N'Chưa thanh toán'),
(N'Đã thanh toán'),
(N'Đang xử lý'),
(N'Hoàn tiền');

INSERT INTO TrangThaiTK (tenTrangThai) VALUES 
(N'Đang hoạt động'),
(N'Bị Khoá');

INSERT INTO TrangThaiYC (tenTrangThai) VALUES 
(N'Chưa xử lý'),
(N'Đã xử lý');

INSERT INTO KhuyenMai (maKhuyenMai, tenKhuyenMai, giaTriGiamGia, ngayBatDau, ngayKetThuc,trangThai) VALUES 
('PLHKM20K',N'SuperSunday',20,'2025-03-01','2025-09-30',N'Hoạt động'),
('PLHKM10K',N'SuperSunday2',10,'2025-03-01','2025-09-30',N'Hoạt động');

INSERT INTO NguoiDung(hoTen,ngaySinh,diaChi,anhDaiDien,diemTichLuy) VALUES
(null,null,null,null,null);

CREATE TABLE NguoiDung (
    id INT AUTO_INCREMENT PRIMARY KEY,
    hoTen NVARCHAR(100),
    ngaySinh DATE,
    diaChi NVARCHAR(255),
    anhDaiDien VARCHAR(255),
    diemTichLuy INT
);

select * from vaitro;
select * from quyen;
select * from TrangThaiDonHang;
select * from TrangThaiThanhToan;
select * from DanhMucSanPham;
select * from TrangThaiTK;
select * from Badges;
SELECT id, tenDanhMuc, moTa FROM DanhMucSanPham;
select * from SanPham;

delete from SanPham where id=2;

	
select * from taikhoan;
select * from chitietvaitro;
select * from giohang;
select * from KhuyenMai;

insert into GioHang (nguoiDung_id) values 
(1);
insert into ChiTietGioHang (gioHang_id,sanPham_id,soLuong,gia,tongTien) values 
(1,1,2,350000,700000);
insert into ChiTietGioHang (gioHang_id,sanPham_id,soLuong,gia,tongTien) values 
(1,1,2,350000,700000),
(1,4,1,1200000,1200000),
(1,5,1,790000,790000),
(1,7,1,450000,450000);


select * from chitietdonhang;
select * from nguoidung;
select * from ChiTietGioHang;
select * from ChiTietyeuThich;
select * from YeuThich;
select * from ThongTinVanChuyen;
select * from ThongTinThanhToan;
select * from DonHang;
select * from YeuCauHoTro;


SELECT nd.id FROM NguoiDung nd JOIN TaiKhoan tk ON nd.id = tk.nguoiDung_id WHERE tk.soDienThoai = '0843067367' LIMIT 1;
