<?php
class UserModel
{
    private $conn;
    private $table_name = "TaiKhoan";
    private $user_table = "NguoiDung";
    private $role_table = "ChiTietVaiTro";

    public function __construct($db)
    {
        $this->conn = $db;
    }

    // Lấy danh sách tài khoản và thông tin người dùng
    public function getUsers()
    {
        try {
            $query = "SELECT t.id, t.tenDangNhap, t.email, t.soDienThoai, t.ngayTao, t.lanDangNhapCuoi,
                      n.id as nguoiDung_id, n.hoTen, n.ngaySinh, n.diaChi, n.anhDaiDien, n.diemTichLuy, 
                      s.id as trangThaiTK, v.tenVaiTro
                      FROM " . $this->table_name . " t
                      LEFT JOIN " . $this->user_table . " n ON t.nguoiDung_id = n.id
                      LEFT JOIN TrangThaiTK s ON t.trangThaiTK_id = s.id
                      LEFT JOIN ChiTietVaiTro ct ON n.id = ct.nguoiDung_id
                      LEFT JOIN VaiTro v ON ct.vaiTro_id = v.id";

            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_OBJ);

        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            return [];
        }
    }

    // Lấy thông tin tài khoản và người dùng theo ID
    public function getUserById($id)
    {
        try {
            $query = "SELECT t.id, t.tenDangNhap, t.email, t.soDienThoai, t.ngayTao, t.lanDangNhapCuoi,
                      n.id as nguoiDung_id, n.hoTen, n.ngaySinh, n.diaChi, n.anhDaiDien, n.diemTichLuy, 
                      s.id as trangThaiTK_id, s.tenTrangThai as trangThaiTaiKhoan, v.id as vaiTro_id, v.tenVaiTro
                      FROM " . $this->table_name . " t
                      LEFT JOIN " . $this->user_table . " n ON t.nguoiDung_id = n.id
                      LEFT JOIN TrangThaiTK s ON t.trangThaiTK_id = s.id
                      LEFT JOIN ChiTietVaiTro ct ON n.id = ct.nguoiDung_id
                      LEFT JOIN VaiTro v ON ct.vaiTro_id = v.id
                      WHERE t.id = :id";

            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_OBJ);

        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            return null;
        }
    }

    // Lấy thông tin tài khoản theo tên đăng nhập (dùng cho đăng nhập)
    public function getUserByUsername($username)
    {
        try {
            $query = "SELECT t.id, t.tenDangNhap, t.matKhau, t.email, t.soDienThoai, t.nguoiDung_id, t.trangThaiTK_id,
                      s.tenTrangThai as trangThaiTaiKhoan
                      FROM " . $this->table_name . " t
                      LEFT JOIN TrangThaiTK s ON t.trangThaiTK_id = s.id
                      WHERE t.tenDangNhap = :username";

            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':username', $username);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_OBJ);

        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            return null;
        }
    }

    // Tạo người dùng mới
    public function createUser($hoTen, $ngaySinh, $diaChi, $anhDaiDien = null, $diemTichLuy = 0, $manageTransaction = true)
    {
        try {
            if ($manageTransaction) {
                $this->conn->beginTransaction();
            }
            // Lưu ý: Bỏ dòng gọi beginTransaction() thứ hai

            // Tạo người dùng
            $query = "INSERT INTO " . $this->user_table . " (hoTen, ngaySinh, diaChi, anhDaiDien, diemTichLuy) 
                      VALUES (:hoTen, :ngaySinh, :diaChi, :anhDaiDien, :diemTichLuy)";

            $stmt = $this->conn->prepare($query);

            $hoTen = htmlspecialchars(strip_tags($hoTen));
            $diaChi = htmlspecialchars(strip_tags($diaChi));

            $stmt->bindParam(':hoTen', $hoTen);
            $stmt->bindParam(':ngaySinh', $ngaySinh);
            $stmt->bindParam(':diaChi', $diaChi);
            $stmt->bindParam(':anhDaiDien', $anhDaiDien);
            $stmt->bindParam(':diemTichLuy', $diemTichLuy, PDO::PARAM_INT);

            $stmt->execute();
            $nguoiDungId = $this->conn->lastInsertId();

            if ($manageTransaction) {
                $this->conn->commit();
            }
            return $nguoiDungId;

        } catch (PDOException $e) {
            if ($manageTransaction) {
                $this->conn->rollBack();
            }
            error_log("Database error: " . $e->getMessage());
            return false;
        }
    }


    // Tạo tài khoản mới kèm người dùng
    public function register($hoTen, $ngaySinh, $diaChi, $tenDangNhap, $matKhau, $email, $soDienThoai, $vaiTro_id = 3, $anhDaiDien = null)
    {
        try {
            $this->conn->beginTransaction();

            // Kiểm tra username đã tồn tại chưa
            $checkQuery = "SELECT id FROM " . $this->table_name . " WHERE tenDangNhap = :tenDangNhap OR email = :email";
            $checkStmt = $this->conn->prepare($checkQuery);
            $checkStmt->bindParam(':tenDangNhap', $tenDangNhap);
            $checkStmt->bindParam(':email', $email);
            $checkStmt->execute();

            if ($checkStmt->rowCount() > 0) {
                // Username hoặc email đã tồn tại
                return ['success' => false, 'message' => 'Tên đăng nhập hoặc email đã tồn tại'];
            }

            // 1. Tạo người dùng
// Call createUser with manageTransaction = false
            $nguoiDungId = $this->createUser($hoTen, $ngaySinh, $diaChi, $anhDaiDien, 0, false);
            if (!$nguoiDungId) {
                throw new Exception("Không thể tạo người dùng");
            }

            // 2. Tạo tài khoản
            $trangThaiTK_id = 1; // Mặc định: Đang hoạt động
            $ngayTao = date('Y-m-d H:i:s');

            // Hash mật khẩu
            $hashedPassword = password_hash($matKhau, PASSWORD_DEFAULT);

            $query = "INSERT INTO " . $this->table_name . " 
                     (nguoiDung_id, tenDangNhap, matKhau, email, soDienThoai, trangThaiTK_id, ngayTao) 
                     VALUES (:nguoiDung_id, :tenDangNhap, :matKhau, :email, :soDienThoai, :trangThaiTK_id, :ngayTao)";

            $stmt = $this->conn->prepare($query);

            $tenDangNhap = htmlspecialchars(strip_tags($tenDangNhap));
            $email = htmlspecialchars(strip_tags($email));
            $soDienThoai = htmlspecialchars(strip_tags($soDienThoai));

            $stmt->bindParam(':nguoiDung_id', $nguoiDungId, PDO::PARAM_INT);
            $stmt->bindParam(':tenDangNhap', $tenDangNhap);
            $stmt->bindParam(':matKhau', $hashedPassword);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':soDienThoai', $soDienThoai);
            $stmt->bindParam(':trangThaiTK_id', $trangThaiTK_id, PDO::PARAM_INT);
            $stmt->bindParam(':ngayTao', $ngayTao);

            $stmt->execute();

            // 3. Gán vai trò (mặc định là Khách hàng - ID 3)
            $queryRole = "INSERT INTO " . $this->role_table . " (nguoiDung_id, vaiTro_id, ngayGan) 
                         VALUES (:nguoiDung_id, :vaiTro_id, :ngayGan)";

            $stmtRole = $this->conn->prepare($queryRole);
            $stmtRole->bindParam(':nguoiDung_id', $nguoiDungId, PDO::PARAM_INT);
            $stmtRole->bindParam(':vaiTro_id', $vaiTro_id, PDO::PARAM_INT);
            $stmtRole->bindParam(':ngayGan', $ngayTao);
            $stmtRole->execute();

            $this->conn->commit();
            return ['success' => true, 'id' => $nguoiDungId];

        } catch (Exception $e) {
            $this->conn->rollBack();
            error_log("Error: " . $e->getMessage());
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    // Đăng nhập
    public function login($username, $password)
    {
        try {
            // Tìm tài khoản
            $user = $this->getUserByUsername($username);

            if (!$user) {
                return ['success' => false, 'message' => 'Tên đăng nhập không tồn tại'];
            }

            // Kiểm tra trạng thái tài khoản
            if ($user->trangThaiTK_id == 2) { // Bị khoá
                return ['success' => false, 'message' => 'Tài khoản đã bị khoá'];
            }

            // Kiểm tra mật khẩu
            if (!password_verify($password, $user->matKhau)) {
                return ['success' => false, 'message' => 'Mật khẩu không chính xác'];
            }

            // Cập nhật thời gian đăng nhập
            $this->updateLastLogin($user->id);

            // Lấy thông tin vai trò
            $role = $this->getUserRole($user->nguoiDung_id);

            return [
                'success' => true,
                'user_id' => $user->id,
                'nguoiDung_id' => $user->nguoiDung_id,
                'role' => $role
            ];

        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Lỗi hệ thống'];
        }
    }

    // Cập nhật thời gian đăng nhập cuối
    private function updateLastLogin($id)
    {
        try {
            $query = "UPDATE " . $this->table_name . " SET lanDangNhapCuoi = :lanDangNhapCuoi WHERE id = :id";
            $stmt = $this->conn->prepare($query);

            $currentTime = date('Y-m-d H:i:s');

            $stmt->bindParam(':lanDangNhapCuoi', $currentTime);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);

            return $stmt->execute();

        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            return false;
        }
    }

    // Lấy vai trò của người dùng
    public function getUserRole($nguoiDungId)
    {
        try {
            $query = "SELECT v.id, v.tenVaiTro, v.moTa
                      FROM " . $this->role_table . " ct
                      JOIN VaiTro v ON ct.vaiTro_id = v.id
                      WHERE ct.nguoiDung_id = :nguoiDung_id";

            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':nguoiDung_id', $nguoiDungId, PDO::PARAM_INT);
            $stmt->execute();

            return $stmt->fetch(PDO::FETCH_OBJ);

        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            return null;
        }
    }
    public function getAccountByUsername($username)
    {
        try {
            $query = "SELECT t.id, t.tenDangNhap, t.email, t.soDienThoai, t.ngayTao, t.lanDangNhapCuoi,
                             n.id as nguoiDung_id, n.hoTen, n.ngaySinh, n.diaChi, n.anhDaiDien, n.diemTichLuy, 
                             s.tenTrangThai as trangThaiTaiKhoan,
                             v.id as vaiTro_id, v.tenVaiTro
                      FROM " . $this->table_name . " t
                      LEFT JOIN " . $this->user_table . " n ON t.nguoiDung_id = n.id
                      LEFT JOIN TrangThaiTK s ON t.trangThaiTK_id = s.id
                      LEFT JOIN ChiTietVaiTro ct ON n.id = ct.nguoiDung_id
                      LEFT JOIN VaiTro v ON ct.vaiTro_id = v.id
                      WHERE t.tenDangNhap = :username";
    
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':username', $username);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            return null;
        }
    }
    
    // Cập nhật thông tin người dùng
    public function updateUserInfo($nguoiDungId, $hoTen, $ngaySinh, $diaChi, $anhDaiDien = null)
    {
        try {
            $query = "UPDATE " . $this->user_table . " 
                      SET hoTen = :hoTen, ngaySinh = :ngaySinh, diaChi = :diaChi";

            // Chỉ cập nhật ảnh đại diện nếu có giá trị mới
            if ($anhDaiDien !== null) {
                $query .= ", anhDaiDien = :anhDaiDien";
            }

            $query .= " WHERE id = :id";

            $stmt = $this->conn->prepare($query);

            $hoTen = htmlspecialchars(strip_tags($hoTen));
            $diaChi = htmlspecialchars(strip_tags($diaChi));

            $stmt->bindParam(':hoTen', $hoTen);
            $stmt->bindParam(':ngaySinh', $ngaySinh);
            $stmt->bindParam(':diaChi', $diaChi);

            if ($anhDaiDien !== null) {
                $stmt->bindParam(':anhDaiDien', $anhDaiDien);
            }

            $stmt->bindParam(':id', $nguoiDungId, PDO::PARAM_INT);

            return $stmt->execute();

        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            return false;
        }
    }

    // Cập nhật thông tin tài khoản
    public function updateAccountInfo($id, $email, $soDienThoai)
    {
        try {
            $query = "UPDATE " . $this->table_name . " 
                      SET email = :email, soDienThoai = :soDienThoai 
                      WHERE id = :id";

            $stmt = $this->conn->prepare($query);

            $email = htmlspecialchars(strip_tags($email));
            $soDienThoai = htmlspecialchars(strip_tags($soDienThoai));

            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':soDienThoai', $soDienThoai);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);

            return $stmt->execute();

        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            return false;
        }
    }

    // Đổi mật khẩu
    public function changePassword($id, $oldPassword, $newPassword)
    {
        try {
            // Lấy mật khẩu hiện tại
            $query = "SELECT matKhau FROM " . $this->table_name . " WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            $user = $stmt->fetch(PDO::FETCH_OBJ);

            if (!$user) {
                return ['success' => false, 'message' => 'Tài khoản không tồn tại'];
            }

            // Kiểm tra mật khẩu cũ
            if (!password_verify($oldPassword, $user->matKhau)) {
                return ['success' => false, 'message' => 'Mật khẩu cũ không chính xác'];
            }

            // Hash mật khẩu mới
            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

            // Cập nhật mật khẩu
            $updateQuery = "UPDATE " . $this->table_name . " SET matKhau = :matKhau WHERE id = :id";
            $updateStmt = $this->conn->prepare($updateQuery);
            $updateStmt->bindParam(':matKhau', $hashedPassword);
            $updateStmt->bindParam(':id', $id, PDO::PARAM_INT);

            if ($updateStmt->execute()) {
                return ['success' => true, 'message' => 'Đổi mật khẩu thành công'];
            } else {
                return ['success' => false, 'message' => 'Đổi mật khẩu thất bại'];
            }

        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Lỗi hệ thống'];
        }
    }

    // Thay đổi trạng thái tài khoản (khoá/mở khoá)
    public function updateAccountStatus($id, $trangThaiTK_id)
    {
        try {
            $query = "UPDATE " . $this->table_name . " SET trangThaiTK_id = :trangThaiTK_id WHERE id = :id";
            $stmt = $this->conn->prepare($query);

            $stmt->bindParam(':trangThaiTK_id', $trangThaiTK_id, PDO::PARAM_INT);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);

            return $stmt->execute();

        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            return false;
        }
    }

    // Cập nhật vai trò người dùng
    public function updateUserRole($nguoiDungId, $vaiTroId)
    {
        try {
            // Kiểm tra xem đã có vai trò chưa
            $checkQuery = "SELECT * FROM " . $this->role_table . " WHERE nguoiDung_id = :nguoiDung_id";
            $checkStmt = $this->conn->prepare($checkQuery);
            $checkStmt->bindParam(':nguoiDung_id', $nguoiDungId, PDO::PARAM_INT);
            $checkStmt->execute();

            $ngayGan = date('Y-m-d');

            if ($checkStmt->rowCount() > 0) {
                // Cập nhật vai trò
                $query = "UPDATE " . $this->role_table . " 
                          SET vaiTro_id = :vaiTro_id, ngayGan = :ngayGan 
                          WHERE nguoiDung_id = :nguoiDung_id";

                $stmt = $this->conn->prepare($query);
                $stmt->bindParam(':vaiTro_id', $vaiTroId, PDO::PARAM_INT);
                $stmt->bindParam(':ngayGan', $ngayGan);
                $stmt->bindParam(':nguoiDung_id', $nguoiDungId, PDO::PARAM_INT);

                return $stmt->execute();
            } else {
                // Thêm vai trò mới
                $query = "INSERT INTO " . $this->role_table . " (nguoiDung_id, vaiTro_id, ngayGan) 
                          VALUES (:nguoiDung_id, :vaiTro_id, :ngayGan)";

                $stmt = $this->conn->prepare($query);
                $stmt->bindParam(':nguoiDung_id', $nguoiDungId, PDO::PARAM_INT);
                $stmt->bindParam(':vaiTro_id', $vaiTroId, PDO::PARAM_INT);
                $stmt->bindParam(':ngayGan', $ngayGan);

                return $stmt->execute();
            }

        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            return false;
        }
    }

    // Tăng điểm tích luỹ
    public function increasePoints($nguoiDungId, $points)
    {
        try {
            $query = "UPDATE " . $this->user_table . " 
                      SET diemTichLuy = diemTichLuy + :points 
                      WHERE id = :id";

            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':points', $points, PDO::PARAM_INT);
            $stmt->bindParam(':id', $nguoiDungId, PDO::PARAM_INT);

            return $stmt->execute();

        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            return false;
        }
    }

    // Lấy danh sách tất cả vai trò
    public function getAllRoles()
    {
        try {
            $query = "SELECT id, tenVaiTro, moTa FROM VaiTro";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_OBJ);

        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            return [];
        }
    }

    // Lấy danh sách tất cả trạng thái tài khoản
    public function getAllAccountStatuses()
    {
        try {
            $query = "SELECT id, tenTrangThai FROM TrangThaiTK";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_OBJ);

        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            return [];
        }
    }
    // Xoá tài khoản, người dùng và vai trò liên quan theo id của bảng TaiKhoan
    public function deleteUser($accountId)
    {
        try {
            // Lấy thông tin nguoiDung_id từ bảng TaiKhoan theo id tài khoản
            $query = "SELECT nguoiDung_id FROM " . $this->table_name . " WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $accountId, PDO::PARAM_INT);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_OBJ);

            if (!$result) {
                return ['success' => false, 'message' => 'Tài khoản không tồn tại'];
            }

            $nguoiDungId = $result->nguoiDung_id;

            // Bắt đầu transaction để đảm bảo tính toàn vẹn dữ liệu
            $this->conn->beginTransaction();

            // Xoá vai trò liên quan trong bảng ChiTietVaiTro
            $queryRole = "DELETE FROM " . $this->role_table . " WHERE nguoiDung_id = :nguoiDung_id";
            $stmtRole = $this->conn->prepare($queryRole);
            $stmtRole->bindParam(':nguoiDung_id', $nguoiDungId, PDO::PARAM_INT);
            $stmtRole->execute();

            // Xoá tài khoản trong bảng TaiKhoan
            $queryAccount = "DELETE FROM " . $this->table_name . " WHERE id = :id";
            $stmtAccount = $this->conn->prepare($queryAccount);
            $stmtAccount->bindParam(':id', $accountId, PDO::PARAM_INT);
            $stmtAccount->execute();

            // Xoá thông tin người dùng trong bảng NguoiDung
            $queryUser = "DELETE FROM " . $this->user_table . " WHERE id = :id";
            $stmtUser = $this->conn->prepare($queryUser);
            $stmtUser->bindParam(':id', $nguoiDungId, PDO::PARAM_INT);
            $stmtUser->execute();

            // Commit transaction nếu tất cả các thao tác thành công
            $this->conn->commit();

            return ['success' => true, 'message' => 'Xoá tài khoản thành công'];
        } catch (PDOException $e) {
            // Roll back nếu có lỗi xảy ra
            $this->conn->rollBack();
            error_log("Database error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Xoá tài khoản thất bại'];
        }
    }
    // Phương thức requestPasswordReset được sửa lại trong UserModel
    public function requestPasswordReset($email)
    {
        try {
            // Làm sạch và kiểm tra email
            $email = filter_var(trim($email), FILTER_VALIDATE_EMAIL);
            if (!$email) {
                return [
                    'success' => false,
                    'message' => 'Email không hợp lệ'
                ];
            }

            // Kiểm tra email có tồn tại trong hệ thống không
            $query = "SELECT id, tenDangNhap, nguoiDung_id FROM " . $this->table_name . " WHERE email = :email";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
            $stmt->execute();

            $user = $stmt->fetch(PDO::FETCH_OBJ);

            if (!$user) {
                return [
                    'success' => false,
                    'message' => 'Email không tồn tại trong hệ thống'
                ];
            }

            // Tạo token đặt lại mật khẩu
            try {
                $resetToken = bin2hex(random_bytes(32));
            } catch (Exception $ex) {
                error_log("Error generating token: " . $ex->getMessage());
                return [
                    'success' => false,
                    'message' => 'Không thể tạo token đặt lại mật khẩu'
                ];
            }
            // $resetTokenExpiry = date('Y-m-d H:i:s', strtotime('+1 hour')); // Hết hạn sau 1 giờ
            $date = new DateTime('now', new DateTimeZone('Asia/Ho_Chi_Minh'));
            $date->modify('+1 hour');
            $resetTokenExpiry = $date->format('Y-m-d H:i:s');
            
            // Lưu token vào database
            $updateQuery = "UPDATE " . $this->table_name . " 
                        SET reset_token = :reset_token, 
                            reset_token_expiry = :reset_token_expiry 
                        WHERE email = :email";
            $updateStmt = $this->conn->prepare($updateQuery);
            $updateStmt->bindParam(':reset_token', $resetToken, PDO::PARAM_STR);
            $updateStmt->bindParam(':reset_token_expiry', $resetTokenExpiry, PDO::PARAM_STR);
            $updateStmt->bindParam(':email', $email, PDO::PARAM_STR);

            $updateStmt->execute();

            if ($updateStmt->rowCount() === 0) {
                return [
                    'success' => false,
                    'message' => 'Không thể tạo yêu cầu đặt lại mật khẩu'
                ];
            }

            // Lấy thêm thông tin người dùng nếu cần
            $userQuery = "SELECT hoTen FROM " . $this->user_table . " WHERE id = :id";
            $userStmt = $this->conn->prepare($userQuery);
            $userStmt->bindParam(':id', $user->nguoiDung_id, PDO::PARAM_INT);
            $userStmt->execute();
            $userData = $userStmt->fetch(PDO::FETCH_OBJ);

            // Tạo link đặt lại mật khẩu
            $resetLink = "http://" . $_SERVER['HTTP_HOST'] . "/DA_ADMIN_TEST/account/resetPassword?token=" . $resetToken;

            // Sử dụng PHPMailer để gửi email
            $mailResult = $this->sendPasswordResetEmail($email, $userData->hoTen ?? $user->tenDangNhap, $resetLink);

            if (!$mailResult['success']) {
                error_log("Không thể gửi email: " . $mailResult['message']);
                return [
                    'success' => false,
                    'message' => 'Không thể gửi email. Vui lòng thử lại sau.'
                ];
            }

            return [
                'success' => true,
                'message' => 'Yêu cầu đặt lại mật khẩu đã được gửi đến email của bạn. Vui lòng kiểm tra hộp thư đến.',
                'debug_info' => [
                    'reset_link' => $resetLink // Chỉ sử dụng cho mục đích debug, cần xóa khi triển khai thật
                ]
            ];

        } catch (Exception $e) {
            error_log("Password reset error: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Đã xảy ra lỗi. Vui lòng thử lại sau.'
            ];
        }
    }

    // Phương thức mới để gửi email sử dụng PHPMailer
    private function sendPasswordResetEmail($to, $name, $resetLink)
    {
        try {
            // Thêm thư viện PHPMailer
            require_once 'vendor/autoload.php'; // Đảm bảo đường dẫn đúng đến thư viện

            // Tạo đối tượng PHPMailer
            $mail = new PHPMailer\PHPMailer\PHPMailer(true);

            // Cấu hình SMTP
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com'; // Thay đổi host theo SMTP server của bạn
            $mail->SMTPAuth = true;
            $mail->Username = 'demotestmot@gmail.com'; // Thay đổi email của bạn
            $mail->Password = 'iufq hmzd umnf bqli'; // Mật khẩu ứng dụng (không phải mật khẩu đăng nhập)
            $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;
            $mail->CharSet = 'UTF-8';

            // Người gửi và người nhận
            $mail->setFrom('your-email@gmail.com', 'Cửa hàng của chúng tôi');
            $mail->addAddress($to);

            // Nội dung email
            $mail->isHTML(true);
            $mail->Subject = 'Đặt lại mật khẩu - Cửa hàng của chúng tôi';

            // Tạo nội dung email dạng HTML
            $htmlContent = '
        <div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #e9e9e9; border-radius: 5px;">
            <div style="text-align: center; margin-bottom: 20px;">
                <h2 style="color: #4A90E2;">Đặt lại mật khẩu</h2>
            </div>
            <div style="margin-bottom: 30px;">
                <p>Xin chào ' . htmlspecialchars($name) . ',</p>
                <p>Chúng tôi đã nhận được yêu cầu đặt lại mật khẩu cho tài khoản của bạn.</p>
                <p>Vui lòng nhấp vào nút bên dưới để đặt lại mật khẩu:</p>
                <div style="text-align: center; margin: 30px 0;">
                    <a href="' . $resetLink . '" style="background-color: #4A90E2; color: white; padding: 12px 30px; text-decoration: none; border-radius: 4px; font-weight: bold;">Đặt lại mật khẩu</a>
                </div>
                <p>Nếu bạn không thể nhấp vào nút, hãy sao chép và dán đường link sau vào trình duyệt của bạn:</p>
                <p><a href="' . $resetLink . '">' . $resetLink . '</a></p>
                <p><strong>Lưu ý:</strong> Liên kết này chỉ có hiệu lực trong vòng 1 giờ.</p>
                <p>Nếu bạn không yêu cầu đặt lại mật khẩu, vui lòng bỏ qua email này.</p>
            </div>
            <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #e9e9e9; font-size: 12px; color: #777;">
                <p>Email này được gửi tự động, vui lòng không trả lời.</p>
                <p>&copy; ' . date('Y') . ' Cửa hàng của chúng tôi. Tất cả các quyền được bảo lưu.</p>
            </div>
        </div>';

            // Nội dung dạng text (cho các email client không hỗ trợ HTML)
            $textContent = "Xin chào " . $name . ",\n\n";
            $textContent .= "Bạn đã yêu cầu đặt lại mật khẩu cho tài khoản của mình. Vui lòng truy cập vào liên kết sau để đặt lại mật khẩu:\n\n";
            $textContent .= $resetLink . "\n\n";
            $textContent .= "Liên kết này có hiệu lực trong 1 giờ.\n\n";
            $textContent .= "Nếu bạn không yêu cầu đặt lại mật khẩu, vui lòng bỏ qua email này.\n\n";
            $textContent .= "Trân trọng,\nĐội ngũ hỗ trợ";

            $mail->Body = $htmlContent;
            $mail->AltBody = $textContent;

            // Gửi email
            $mail->send();

            return [
                'success' => true,
                'message' => 'Email đã được gửi thành công'
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Không thể gửi email: ' . $e->getMessage()
            ];
        }
    }

    // Xác thực token đặt lại mật khẩu
    public function validateResetToken($token)
    {
        try {
            $query = "SELECT id FROM " . $this->table_name . " 
                 WHERE reset_token = :token 
                 AND reset_token_expiry > NOW()";

            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':token', $token, PDO::PARAM_STR);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                $user = $stmt->fetch(PDO::FETCH_OBJ);
                return [
                    'success' => true,
                    'user_id' => $user->id
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Token không hợp lệ hoặc đã hết hạn'
                ];
            }
        } catch (PDOException $e) {
            error_log("Database error in validateResetToken: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Đã xảy ra lỗi. Vui lòng thử lại sau.'
            ];
        }
    }

    // Đặt lại mật khẩu sau khi xác thực token
    public function resetPassword($userId, $newPassword)
    {
        try {
            // Kiểm tra mật khẩu mới có hợp lệ hay không (ví dụ: độ dài tối thiểu)
            if (strlen($newPassword) < 6) {
                return [
                    'success' => false,
                    'message' => 'Mật khẩu mới phải có ít nhất 6 ký tự'
                ];
            }

            // Hash mật khẩu mới
            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

            // Cập nhật mật khẩu và xóa token
            $query = "UPDATE " . $this->table_name . " 
                 SET matKhau = :matKhau, 
                     reset_token = NULL, 
                     reset_token_expiry = NULL 
                 WHERE id = :id";

            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':matKhau', $hashedPassword, PDO::PARAM_STR);
            $stmt->bindParam(':id', $userId, PDO::PARAM_INT);

            if ($stmt->execute()) {
                return [
                    'success' => true,
                    'message' => 'Mật khẩu đã được đặt lại thành công'
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Không thể đặt lại mật khẩu'
                ];
            }
        } catch (PDOException $e) {
            error_log("Database error in resetPassword: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Đã xảy ra lỗi. Vui lòng thử lại sau.'
            ];
        }
    }


}