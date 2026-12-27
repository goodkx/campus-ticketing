<?php
declare(strict_types=1);

namespace App\Core;

class Audit
{
    public static function log(string $action, ?string $targetType = null, ?int $targetId = null, string $detail = ''): void
    {
        try {
            Database::instance()->insert(
                'INSERT INTO audit_logs (user_id, action, target_type, target_id, detail, ip, user_agent, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())',
                [
                    Auth::id() ?: null,
                    $action,
                    $targetType,
                    $targetId,
                    $detail,
                    client_ip(),
                    substr((string) ($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 255),
                ]
            );
        } catch (\Throwable $e) {
            // 审计日志失败不能影响主业务。
        }
    }
}
