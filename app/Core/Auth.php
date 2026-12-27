<?php
declare(strict_types=1);

namespace App\Core;

class Auth
{
    public static function start(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }
        ini_set('session.use_strict_mode', '1');
        ini_set('session.cookie_httponly', '1');
        ini_set('session.cookie_samesite', 'Lax');
        $sessionDir = STORAGE_PATH . '/sessions';
        if (!is_dir($sessionDir)) {
            @mkdir($sessionDir, 0775, true);
        }
        session_save_path($sessionDir);
        session_name((string) config('session.name', 'CAMPUS_SESSION'));
        session_set_cookie_params(0, '/', '', false, true);
        session_start();
    }

    public static function attempt(string $login, string $password): bool
    {
        $user = Database::instance()->fetchOne(
            'SELECT id, username, password_hash, real_name, role, status FROM users WHERE username = ? OR student_no = ? LIMIT 1',
            [$login, $login]
        );
        if (!$user || (int) $user['status'] !== 1) {
            return false;
        }
        if (!password_verify($password, $user['password_hash'])) {
            return false;
        }
        self::login($user);
        Database::instance()->execute('UPDATE users SET last_login_at = NOW() WHERE id = ?', [(int) $user['id']]);
        return true;
    }

    public static function login(array $user): void
    {
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id' => (int) $user['id'],
            'username' => $user['username'],
            'real_name' => $user['real_name'],
            'role' => $user['role'],
        ];
    }

    public static function check(): bool
    {
        return isset($_SESSION['user']['id']);
    }

    public static function user(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    public static function id(): int
    {
        return (int) ($_SESSION['user']['id'] ?? 0);
    }

    public static function role(): string
    {
        return (string) ($_SESSION['user']['role'] ?? '');
    }

    public static function is(string $role): bool
    {
        return self::role() === $role;
    }

    public static function requireLogin(): void
    {
        if (!self::check()) {
            flash('warning', '请先登录后再继续操作。');
            $next = urlencode($_SERVER['REQUEST_URI'] ?? '/');
            redirect('/login?next=' . $next);
        }
    }

    public static function requireRole(array $roles): void
    {
        self::requireLogin();
        if (!in_array(self::role(), $roles, true)) {
            abort(403, '当前账号没有权限访问该页面。');
        }
    }

    public static function logout(): void
    {
        unset($_SESSION['user']);
        session_regenerate_id(true);
    }
}
