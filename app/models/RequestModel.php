<?php
class RequestModel
{
    private $conn;
    private $tableSupportRequest = "YeuCauHoTro";
    private $tableUser = "NguoiDung";
    private $tableRequestStatus = "TrangThaiYC";
    private $tableSupportStaff = "NhanVienHoTro";
    private $tableResponseRequest = "PhanHoiYeuCau";

    public function __construct($db)
    {
        $this->conn = $db;
    }

    // Lấy tất cả yêu cầu hỗ trợ (có phân trang và tìm kiếm nếu cần)
    public function getAllSupportRequests($search = "", $statusFilter = "", $page = 1, $limit = 10)
    {
        $offset = ($page - 1) * $limit;
        
        $query = "SELECT 
                    yc.id, 
                    yc.nguoiDung_id, 
                    yc.hoTen, 
                    yc.email, 
                    yc.soDienThoai, 
                    yc.tieuDe, 
                    yc.noiDung, 
                    yc.ngayTao, 
                    tt.tenTrangThai as trangThai
                  FROM " . $this->tableSupportRequest . " yc
                  JOIN " . $this->tableRequestStatus . " tt ON yc.trangThai_id = tt.id
                  WHERE 1=1";
        
        $params = array();
        
        // Thêm điều kiện tìm kiếm nếu có
        if (!empty($search)) {
            $query .= " AND (yc.hoTen LIKE :search 
                          OR yc.email LIKE :search 
                          OR yc.soDienThoai LIKE :search 
                          OR yc.tieuDe LIKE :search)";
            $searchParam = "%$search%";
            $params[':search'] = $searchParam;
        }
        
        // Thêm điều kiện lọc theo trạng thái nếu có
        if (!empty($statusFilter)) {
            $query .= " AND tt.tenTrangThai = :status";
            $params[':status'] = $statusFilter;
        }
        
        // Thêm sắp xếp và phân trang
        $query .= " ORDER BY yc.ngayTao DESC LIMIT :limit OFFSET :offset";
        $params[':limit'] = $limit;
        $params[':offset'] = $offset;
        
        $stmt = $this->conn->prepare($query);
        
        // Bind các tham số
        foreach ($params as $key => $value) {
            $paramType = is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR;
            if ($key == ':limit' || $key == ':offset') {
                $stmt->bindValue($key, $value, PDO::PARAM_INT);
            } else {
                $stmt->bindValue($key, $value, $paramType);
            }
        }
        
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Lấy tổng số yêu cầu hỗ trợ (cho phân trang)
    public function countAllSupportRequests($search = "", $statusFilter = "")
    {
        $query = "SELECT COUNT(*) as total FROM " . $this->tableSupportRequest . " yc
                  JOIN " . $this->tableRequestStatus . " tt ON yc.trangThai_id = tt.id
                  WHERE 1=1";
        
        $params = array();
        
        // Thêm điều kiện tìm kiếm nếu có
        if (!empty($search)) {
            $query .= " AND (yc.hoTen LIKE :search 
                          OR yc.email LIKE :search 
                          OR yc.soDienThoai LIKE :search 
                          OR yc.tieuDe LIKE :search)";
            $searchParam = "%$search%";
            $params[':search'] = $searchParam;
        }
        
        // Thêm điều kiện lọc theo trạng thái nếu có
        if (!empty($statusFilter)) {
            $query .= " AND tt.tenTrangThai = :status";
            $params[':status'] = $statusFilter;
        }
        
        $stmt = $this->conn->prepare($query);
        
        // Bind các tham số
        foreach ($params as $key => $value) {
            $paramType = is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR;
            $stmt->bindValue($key, $value, $paramType);
        }
        
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'];
    }

    // Lấy chi tiết một yêu cầu hỗ trợ theo ID
    public function getSupportRequestById($requestId)
    {
        $query = "SELECT 
                    yc.id, 
                    yc.nguoiDung_id, 
                    yc.hoTen, 
                    yc.email, 
                    yc.soDienThoai, 
                    yc.tieuDe, 
                    yc.noiDung, 
                    yc.ngayTao, 
                    yc.trangThai_id,
                    tt.tenTrangThai as trangThai
                  FROM " . $this->tableSupportRequest . " yc
                  JOIN " . $this->tableRequestStatus . " tt ON yc.trangThai_id = tt.id
                  WHERE yc.id = :requestId";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':requestId', $requestId, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Lấy các phản hồi của một yêu cầu hỗ trợ
    public function getResponsesForRequest($requestId)
    {
        $query = "SELECT 
                    ph.id,
                    ph.yeuCauHoTro_id,
                    ph.nguoiDung_id,
                    ph.nhanVienHoTro_id,
                    ph.noiDung,
                    ph.ngayPhanHoi,
                    nd.hoTen as tenNguoiDung,
                    nvht.id as idNhanVien,
                    (SELECT nd2.hoTen FROM " . $this->tableUser . " nd2 
                     JOIN " . $this->tableSupportStaff . " nvht2 ON nd2.id = nvht2.nguoiDung_id
                     WHERE nvht2.id = ph.nhanVienHoTro_id) as tenNhanVien
                  FROM " . $this->tableResponseRequest . " ph
                  JOIN " . $this->tableUser . " nd ON ph.nguoiDung_id = nd.id
                  JOIN " . $this->tableSupportStaff . " nvht ON ph.nhanVienHoTro_id = nvht.id
                  WHERE ph.yeuCauHoTro_id = :requestId
                  ORDER BY ph.ngayPhanHoi ASC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':requestId', $requestId, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Thêm mới yêu cầu hỗ trợ
    public function createSupportRequest($nguoiDungId, $hoTen, $email, $soDienThoai, $tieuDe, $noiDung, $trangThaiId = 1)
    {
        $query = "INSERT INTO " . $this->tableSupportRequest . "
                  (nguoiDung_id, hoTen, email, soDienThoai, tieuDe, noiDung, ngayTao, trangThai_id)
                  VALUES
                  (:nguoiDungId, :hoTen, :email, :soDienThoai, :tieuDe, :noiDung, NOW(), :trangThaiId)";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':nguoiDungId', $nguoiDungId, PDO::PARAM_INT);
        $stmt->bindParam(':hoTen', $hoTen);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':soDienThoai', $soDienThoai);
        $stmt->bindParam(':tieuDe', $tieuDe);
        $stmt->bindParam(':noiDung', $noiDung);
        $stmt->bindParam(':trangThaiId', $trangThaiId, PDO::PARAM_INT);
        
        if ($stmt->execute()) {
            return $this->conn->lastInsertId();
        }
        
        return false;
    }

    // Cập nhật thông tin yêu cầu hỗ trợ
    public function updateSupportRequest($requestId, $tieuDe, $noiDung, $trangThaiId)
    {
        $query = "UPDATE " . $this->tableSupportRequest . "
                  SET tieuDe = :tieuDe,
                      noiDung = :noiDung,
                      trangThai_id = :trangThaiId
                  WHERE id = :requestId";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':tieuDe', $tieuDe);
        $stmt->bindParam(':noiDung', $noiDung);
        $stmt->bindParam(':trangThaiId', $trangThaiId, PDO::PARAM_INT);
        $stmt->bindParam(':requestId', $requestId, PDO::PARAM_INT);
        
        return $stmt->execute();
    }

    // Cập nhật trạng thái yêu cầu hỗ trợ
    public function updateRequestStatus($requestId, $trangThaiId)
    {
        $query = "UPDATE " . $this->tableSupportRequest . "
                  SET trangThai_id = :trangThaiId
                  WHERE id = :requestId";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':trangThaiId', $trangThaiId, PDO::PARAM_INT);
        $stmt->bindParam(':requestId', $requestId, PDO::PARAM_INT);
        
        return $stmt->execute();
    }

    // Thêm phản hồi cho yêu cầu hỗ trợ
    public function addResponse($yeuCauId, $nguoiDungId, $nhanVienId, $noiDung)
    {
        $query = "INSERT INTO " . $this->tableResponseRequest . "
                  (yeuCauHoTro_id, nguoiDung_id, nhanVienHoTro_id, noiDung, ngayPhanHoi)
                  VALUES
                  (:yeuCauId, :nguoiDungId, :nhanVienId, :noiDung, NOW())";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':yeuCauId', $yeuCauId, PDO::PARAM_INT);
        $stmt->bindParam(':nguoiDungId', $nguoiDungId, PDO::PARAM_INT);
        $stmt->bindParam(':nhanVienId', $nhanVienId, PDO::PARAM_INT);
        $stmt->bindParam(':noiDung', $noiDung);
        
        if ($stmt->execute()) {
            // Sau khi thêm phản hồi, cập nhật trạng thái yêu cầu (ví dụ: trạng thái "Đã phản hồi" có ID là 2)
            $this->updateRequestStatus($yeuCauId, 2);
            return $this->conn->lastInsertId();
        }
        
        return false;
    }

    // Xóa yêu cầu hỗ trợ (và các phản hồi liên quan)
    public function deleteSupportRequest($requestId)
    {
        // Bắt đầu transaction để đảm bảo tính toàn vẹn dữ liệu
        $this->conn->beginTransaction();
        
        try {
            // Xóa các phản hồi liên quan trước
            $query = "DELETE FROM " . $this->tableResponseRequest . " 
                      WHERE yeuCauHoTro_id = :requestId";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':requestId', $requestId, PDO::PARAM_INT);
            $stmt->execute();
            
            // Sau đó xóa yêu cầu hỗ trợ
            $query = "DELETE FROM " . $this->tableSupportRequest . " 
                      WHERE id = :requestId";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':requestId', $requestId, PDO::PARAM_INT);
            $stmt->execute();
            
            // Commit transaction nếu tất cả thành công
            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            // Rollback transaction nếu có lỗi
            $this->conn->rollBack();
            return false;
        }
    }

    // Lấy danh sách trạng thái yêu cầu hỗ trợ
    public function getAllRequestStatuses()
    {
        $query = "SELECT id, tenTrangThai FROM " . $this->tableRequestStatus;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Lấy danh sách nhân viên hỗ trợ
    public function getSupportStaff()
    {
        $query = "SELECT 
                    nvht.id,
                    nd.hoTen,
                    nvht.trangThaiLamViec
                  FROM " . $this->tableSupportStaff . " nvht
                  JOIN " . $this->tableUser . " nd ON nvht.nguoiDung_id = nd.id
                  WHERE nvht.trangThaiLamViec = 'Hoạt động'";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Thống kê yêu cầu hỗ trợ theo trạng thái
    public function countRequestsByStatus()
    {
        $query = "SELECT 
                    tt.id,
                    tt.tenTrangThai,
                    COUNT(yc.id) as soLuong
                  FROM " . $this->tableRequestStatus . " tt
                  LEFT JOIN " . $this->tableSupportRequest . " yc ON tt.id = yc.trangThai_id
                  GROUP BY tt.id, tt.tenTrangThai
                  ORDER BY tt.id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Lấy yêu cầu hỗ trợ của một người dùng cụ thể
    public function getUserSupportRequests($userId)
    {
        $query = "SELECT 
                    yc.id, 
                    yc.tieuDe, 
                    yc.ngayTao, 
                    tt.tenTrangThai as trangThai
                  FROM " . $this->tableSupportRequest . " yc
                  JOIN " . $this->tableRequestStatus . " tt ON yc.trangThai_id = tt.id
                  WHERE yc.nguoiDung_id = :userId
                  ORDER BY yc.ngayTao DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':userId', $userId, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>