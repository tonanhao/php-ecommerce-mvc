<?php
class SessionHelper {

    public static function start() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    // Kiểm tra xem người dùng đã đăng nhập chưa
    public static function isLoggedIn() {
        self::start();
        return isset($_SESSION['username']);
    }

    // Lấy vai trò hiện tại, nếu không tồn tại trả về 0 (guest)
    public static function getRole() {
        self::start();
        if (isset($_SESSION['role'])) {
            $role = $_SESSION['role'];
            // Nếu role là đối tượng, trả về thuộc tính id
            if (is_object($role) && isset($role->id)) {
                return (int)$role->id;
            }
            return (int)$role;
        }
        return 0;
    }

    // Kiểm tra người dùng có vai trò cụ thể không (so sánh dựa trên ID)
    public static function hasRole($roleId) {
        self::start();
        if (isset($_SESSION['role'])) {
            $sessionRole = $_SESSION['role'];
            if (is_object($sessionRole) && isset($sessionRole->id)) {
                return (int)$sessionRole->id === (int)$roleId;
            }
            return (int)$sessionRole === (int)$roleId;
        }
        return false;
    }

    // Kiểm tra nếu người dùng là Admin (role id = 1)
    public static function isAdmin() {
        return self::hasRole(1);
    }

    // Kiểm tra nếu người dùng là Nhân Viên (role id = 2)
    public static function isNhanVien() {
        return self::hasRole(2);
    }
}

?>
