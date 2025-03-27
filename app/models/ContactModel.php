<?php
class ContactModel {
    private $conn;
    private $table_name = "YeuCauHoTro";
    private $userTable = "NguoiDung";

    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * Thêm yêu cầu liên hệ (tin nhắn) mới vào bảng YeuCauHoTro.
     *
     * @param int    $nguoiDung_id ID của người dùng gửi yêu cầu.
     * @param string $hoTen        Họ và tên người gửi.
     * @param string $email        Email người gửi.
     * @param string $soDienThoai  Số điện thoại người gửi.
     * @param string $tieuDe       Tiêu đề tin nhắn.
     * @param string $noiDung      Nội dung tin nhắn.
     *
     * @return bool True nếu thực hiện thành công, ngược lại false.
     */
    public function addContact($nguoiDung_id, $hoTen, $email, $soDienThoai, $tieuDe, $noiDung) {
        $query = "INSERT INTO " . $this->table_name . " 
                    (nguoiDung_id, hoTen, email, soDienThoai, tieuDe, noiDung, ngayTao, trangThai_id) 
                  VALUES 
                    (:nguoiDung_id, :hoTen, :email, :soDienThoai, :tieuDe, :noiDung, NOW(), :trangThai_id)";
        $stmt = $this->conn->prepare($query);

        // Xử lý dữ liệu đầu vào
        $nguoiDung_id = htmlspecialchars(strip_tags($nguoiDung_id));
        $hoTen       = htmlspecialchars(strip_tags($hoTen));
        $email       = htmlspecialchars(strip_tags($email));
        $soDienThoai = htmlspecialchars(strip_tags($soDienThoai));
        $tieuDe      = htmlspecialchars(strip_tags($tieuDe));
        $noiDung     = htmlspecialchars(strip_tags($noiDung));
        $trangThai_id = 1; // Giả sử 1 đại diện cho trạng thái "Chưa xử lý"

        $stmt->bindParam(':nguoiDung_id', $nguoiDung_id);
        $stmt->bindParam(':hoTen', $hoTen);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':soDienThoai', $soDienThoai);
        $stmt->bindParam(':tieuDe', $tieuDe);
        $stmt->bindParam(':noiDung', $noiDung);
        $stmt->bindParam(':trangThai_id', $trangThai_id);

        return $stmt->execute();
    }

    /**
     * Lấy thông tin người dùng từ bảng NguoiDung kết hợp với bảng TaiKhoan.
     *
     * @param int $userId ID người dùng.
     * @return object|false Đối tượng chứa thông tin người dùng, hoặc false nếu không tìm thấy.
     */
    public function getUserInfo($userId) {
        $query = "SELECT nd.*, tk.email AS tk_email, tk.soDienThoai AS tk_phone 
                  FROM " . $this->userTable . " nd
                  JOIN TaiKhoan tk ON nd.id = tk.nguoiDung_id
                  WHERE nd.id = :userId";
                  
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':userId', $userId, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_OBJ);
    }
}
?>
