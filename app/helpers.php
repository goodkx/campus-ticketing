<?php
declare(strict_types=1);

function config(string $key, $default = null)
{
    $value = CONFIG;
    foreach (explode('.', $key) as $segment) {
        if (!is_array($value) || !array_key_exists($segment, $value)) {
            return $default;
        }
        $value = $value[$segment];
    }
    return $value;
}

function url(string $path = ''): string
{
    if (preg_match('#^https?://#i', $path)) {
        return $path;
    }
    $base = rtrim((string) config('app.base_path', ''), '/');
    $path = '/' . ltrim($path, '/');
    return $base . ($path === '/' ? '/' : $path);
}

function asset(string $path): string
{
    $resource = '/assets/' . ltrim($path, '/');
    return url($resource) . '?v=' . filemtime(PUBLIC_PATH . $resource);
}

function upload_url(string $path): string
{
    if ($path === '') {
        return asset('img/placeholder.svg');
    }
    return url('/' . ltrim($path, '/'));
}

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function csrf_field(): string
{
    return App\Core\Csrf::field();
}

function flash(string $type, string $message): void
{
    App\Core\Flash::add($type, $message);
}

function old(string $key, $default = '')
{
    return App\Core\Flash::old($key, $default);
}

function redirect(string $path): void
{
    header('Location: ' . url($path));
    exit;
}

function back(string $fallback = '/'): void
{
    $referer = $_SERVER['HTTP_REFERER'] ?? '';
    if ($referer !== '') {
        header('Location: ' . $referer);
    } else {
        header('Location: ' . url($fallback));
    }
    exit;
}

function format_datetime($value, string $format = 'Y-m-d H:i'): string
{
    if (!$value) {
        return '—';
    }
    $ts = strtotime((string) $value);
    return $ts ? date($format, $ts) : (string) $value;
}

function format_date($value, string $format = 'Y-m-d'): string
{
    return format_datetime($value, $format);
}

function status_map(string $context): array
{
    $maps = [
        'event' => [
            'draft' => '草稿',
            'pending' => '待审核',
            'published' => '已发布',
            'rejected' => '已驳回',
            'closed' => '已结束',
        ],
        'registration' => [
            'registered' => '已报名',
            'cancelled' => '已取消',
            'checked_in' => '已签到',
        ],
        'item' => [
            'pending' => '待审核',
            'published' => '已发布',
            'matched' => '匹配中',
            'resolved' => '已解决',
            'rejected' => '已驳回',
            'closed' => '已关闭',
        ],
        'claim' => [
            'pending' => '待审核',
            'approved' => '已通过',
            'rejected' => '已驳回',
            'handover' => '已交接',
            'completed' => '已完成',
        ],
    ];
    return $maps[$context] ?? [];
}

function status_text(string $status, string $context): string
{
    $map = status_map($context);
    return $map[$status] ?? $status;
}

function status_class(string $status): string
{
    $map = [
        'draft' => 'muted',
        'pending' => 'warning',
        'published' => 'success',
        'rejected' => 'danger',
        'closed' => 'muted',
        'registered' => 'info',
        'cancelled' => 'muted',
        'checked_in' => 'success',
        'matched' => 'warning',
        'resolved' => 'success',
        'approved' => 'success',
        'handover' => 'info',
        'completed' => 'success',
    ];
    return $map[$status] ?? 'muted';
}

function role_name(string $role): string
{
    $map = [
        'student' => '学生',
        'organizer' => '活动主办方',
        'security' => '保卫处 / 招领中心',
        'admin' => '系统管理员',
    ];
    return $map[$role] ?? $role;
}

function mask_phone(string $phone): string
{
    $phone = trim($phone);
    if (strlen($phone) < 7) {
        return $phone === '' ? '—' : $phone;
    }
    return substr($phone, 0, 3) . '****' . substr($phone, -4);
}

function mask_name(string $name): string
{
    $length = mb_strlen($name);
    if ($length <= 1) {
        return $name;
    }
    if ($length === 2) {
        return mb_substr($name, 0, 1) . '*';
    }
    return mb_substr($name, 0, 1) . str_repeat('*', $length - 2) . mb_substr($name, -1);
}

function str_limit(string $text, int $length = 60, string $suffix = '…'): string
{
    if (mb_strlen($text) <= $length) {
        return $text;
    }
    return mb_substr($text, 0, $length) . $suffix;
}

function ticket_code(): string
{
    return 'T' . date('Ymd') . strtoupper(bin2hex(random_bytes(4)));
}

function claim_no(): string
{
    return 'C' . date('Ymd') . strtoupper(bin2hex(random_bytes(4)));
}

function client_ip(): string
{
    return (string) ($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0');
}

function is_active(string $path): bool
{
    $current = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $base = rtrim((string) config('app.base_path', ''), '/');
    if ($base !== '' && strpos($current, $base) === 0) {
        $current = substr($current, strlen($base)) ?: '/';
    }
    $current = '/' . trim($current, '/');
    return $current === $path || ($path !== '/' && strpos($current, $path) === 0);
}

function json_response(array $data, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function abort(int $status, string $message = ''): void
{
    http_response_code($status);
    $view = VIEW_PATH . '/errors/' . $status . '.php';
    if (is_file($view)) {
        App\Core\View::render('errors/' . $status, ['message' => $message], 'layouts/main');
    } else {
        echo e($message !== '' ? $message : '请求处理失败');
    }
    exit;
}

function request_int(string $key, int $default = 0): int
{
    return isset($_REQUEST[$key]) ? (int) $_REQUEST[$key] : $default;
}

function request_str(string $key, string $default = ''): string
{
    return isset($_REQUEST[$key]) ? trim((string) $_REQUEST[$key]) : $default;
}
