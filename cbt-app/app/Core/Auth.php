<?php
namespace Core;

class Auth
{
    public static function login(int $userId, string $roleCode): void
    {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $userId;
        $_SESSION['role_code'] = $roleCode;
        $_SESSION['last_activity'] = time();
    }

    public static function checkTimeout(): void
    {
        $lifetime = (int) (getenv('SESSION_LIFETIME') ?: 120);
        $last = (int) ($_SESSION['last_activity'] ?? 0);

        if ($last > 0 && (time() - $last) > ($lifetime * 60)) {
            self::logout();
            header('Location: /login?expired=1');
            exit;
        }

        $_SESSION['last_activity'] = time();
    }

    public static function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
    }
}
