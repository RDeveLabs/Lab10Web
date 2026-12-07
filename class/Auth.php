<?php
class Auth
{
    public static function check()
    {
        return isset($_SESSION["users"]);
    }

    public static function user()
    {
        return $_SESSION["users"] ?? null;
    }

    public static function requireLogin()
    {
        if (!self::check()) {
            header("Location: /Lab10Web/auth/login");
            exit;
        }
    }

    public static function requireRole($role)
    {
        self::requireLogin();
        if (($_SESSION["user"]["role"] ?? "") !== $role) {
            http_response_code(403);
            exit("403 - Anda tidak memiliki hak akses.");
        }
    }
}
?>