<?php
require_once 'app/models/UserModel.php';
require_once 'app/config/PlayHouseDBTest.php';

class Authorization
{
    private $userModel;
    private $secret_key = "PlayHouseSecretKey2025"; // Nên đặt trong file cấu hình
    
    public function __construct()
    {
        // Database connection
        $database = new Database();
        $db = $database->getConnection();
        
        // Initialize model
        $this->userModel = new UserModel($db);
    }
    
    // Tạo JWT token
    public function generateToken($userId, $expireHours = 24)
    {
        $issuedAt = time();
        $expirationTime = $issuedAt + $expireHours * 60 * 60; // Token có hiệu lực trong 24 giờ
        
        $payload = [
            'iat' => $issuedAt,
            'exp' => $expirationTime,
            'user_id' => $userId
        ];
        
        // Tạo header
        $header = json_encode(['typ' => 'JWT', 'alg' => 'HS256']);
        $base64UrlHeader = $this->base64UrlEncode($header);
        
        // Tạo payload
        $base64UrlPayload = $this->base64UrlEncode(json_encode($payload));
        
        // Tạo signature
        $signature = hash_hmac('sha256', "$base64UrlHeader.$base64UrlPayload", $this->secret_key, true);
        $base64UrlSignature = $this->base64UrlEncode($signature);
        
        // Tạo JWT
        $jwt = "$base64UrlHeader.$base64UrlPayload.$base64UrlSignature";
        
        return $jwt;
    }
    
    // Xác thực token và trả về user_id
    public function validateToken()
    {
        $headers = getallheaders();
        $authHeader = isset($headers['Authorization']) ? $headers['Authorization'] : '';
        
        // Kiểm tra header Authorization
        if (empty($authHeader) || !preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
            return false;
        }
        
        $jwt = $matches[1];
        
        // Phân tách token thành 3 phần
        $tokenParts = explode('.', $jwt);
        
        if (count($tokenParts) != 3) {
            return false;
        }
        
        $header = $this->base64UrlDecode($tokenParts[0]);
        $payload = $this->base64UrlDecode($tokenParts[1]);
        $signatureProvided = $tokenParts[2];
        
        // Kiểm tra thời hạn token
        $payloadObj = json_decode($payload);
        if (!isset($payloadObj->exp)) {
            return false;
        }
        $expiration = $payloadObj->exp;
        $now = time();
        
        if ($now > $expiration) {
            // Token đã hết hạn
            return false;
        }
        
        // Xác thực signature
        $base64UrlHeader = $tokenParts[0];
        $base64UrlPayload = $tokenParts[1];
        $signature = hash_hmac('sha256', "$base64UrlHeader.$base64UrlPayload", $this->secret_key, true);
        $base64UrlSignature = $this->base64UrlEncode($signature);
        
        if ($base64UrlSignature !== $signatureProvided) {
            return false;
        }
        
        // Token hợp lệ, trả về user_id
        return $payloadObj->user_id;
    }
    
    // Kiểm tra người dùng có phải là Admin
    public function isAdmin($userId)
    {
        // Lấy thông tin người dùng
        $user = $this->userModel->getUserById($userId);
        
        if (!$user) {
            return false;
        }
        
        // Lấy vai trò của người dùng
        $role = $this->userModel->getUserRole($user->nguoiDung_id);
        
        // Kiểm tra vai trò Admin (ID 1)
        return $role && $role->id == 1;
    }
    // Kiểm tra người dùng có phải là Nhân Viên
    public function isNhanVien($userId)
    {
        // Lấy thông tin người dùng
        $user = $this->userModel->getUserById($userId);
        
        if (!$user) {
            return false;
        }
        
        // Lấy vai trò của người dùng
        $role = $this->userModel->getUserRole($user->nguoiDung_id);
        
        // Kiểm tra vai trò Admin (ID 1)
        return $role && $role->id == 2;
    }
    // Mã hóa base64url
    private function base64UrlEncode($data)
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }
    
    // Giải mã base64url
    private function base64UrlDecode($data)
    {
        return base64_decode(strtr($data, '-_', '+/'));
    }
}