<?php
namespace App\Controllers\Auth;

use Core\Auth;
use Core\Controller;
use Core\Csrf;
use PDO;

class LoginController extends Controller
{
    public function __construct(private PDO $db)
    {
    }

    public function show(): void
    {
        $this->view('auth/login', [
            'csrfToken' => Csrf::generate(),
            'csrfName' => Csrf::tokenName(),
        ]);
    }

    public function login(): void
    {
        if (!Csrf::verify($_POST[Csrf::tokenName()] ?? null)) {
            http_response_code(419);
            echo 'CSRF token tidak valid';
            return;
        }

        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        $stmt = $this->db->prepare('SELECT u.id, u.password_hash, r.code AS role_code, u.full_name FROM users u JOIN roles r ON r.id = u.role_id WHERE u.username = :username AND u.is_active = 1 LIMIT 1');
        $stmt->execute(['username' => $username]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password_hash'])) {
            http_response_code(401);
            echo 'Login gagal';
            return;
        }

        Auth::login((int) $user['id'], (string) $user['role_code']);
        $_SESSION['full_name'] = (string) $user['full_name'];

        header('Location: /');
    }

    public function logout(): void
    {
        if (!Csrf::verify($_POST[Csrf::tokenName()] ?? null)) {
            http_response_code(419);
            echo 'CSRF token tidak valid';
            return;
        }

        Auth::logout();
        header('Location: /login');
    }
}
