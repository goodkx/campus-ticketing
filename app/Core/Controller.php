<?php
declare(strict_types=1);

namespace App\Core;

class Controller
{
    protected function view(string $view, array $data = [], string $layout = 'layouts/main'): void
    {
        View::render($view, $data, $layout);
    }

    protected function redirect(string $path): void
    {
        redirect($path);
    }

    protected function requireLogin(): void
    {
        Auth::requireLogin();
    }

    protected function requireRole(array $roles): void
    {
        Auth::requireRole($roles);
    }

    protected function input(string $key, $default = null)
    {
        return $_POST[$key] ?? $_GET[$key] ?? $default;
    }

    protected function post(string $key, $default = null)
    {
        return $_POST[$key] ?? $default;
    }

    protected function query(string $key, $default = null)
    {
        return $_GET[$key] ?? $default;
    }

    protected function intInput(string $key, int $default = 0): int
    {
        return (int) ($_POST[$key] ?? $_GET[$key] ?? $default);
    }

    protected function audit(string $action, ?string $targetType = null, ?int $targetId = null, string $detail = ''): void
    {
        Audit::log($action, $targetType, $targetId, $detail);
    }

    protected function json(array $data, int $status = 200): void
    {
        json_response($data, $status);
    }

    protected function notFound(string $message = '页面不存在'): void
    {
        abort(404, $message);
    }
}
