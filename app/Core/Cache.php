<?php
declare(strict_types=1);

namespace App\Core;

class Cache
{
    public static function get(string $key, int $ttl = 60)
    {
        $file = self::path($key);
        if (!is_file($file)) {
            return null;
        }
        $raw = @file_get_contents($file);
        if ($raw === false) {
            return null;
        }
        $data = json_decode($raw, true);
        if (!is_array($data) || ($data['expires'] ?? 0) < time()) {
            @unlink($file);
            return null;
        }
        return $data['value'] ?? null;
    }

    public static function put(string $key, $value, int $ttl = 60): void
    {
        $dir = STORAGE_PATH . '/cache';
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }
        $payload = json_encode(['expires' => time() + $ttl, 'value' => $value], JSON_UNESCAPED_UNICODE);
        @file_put_contents(self::path($key), $payload, LOCK_EX);
    }

    public static function forget(string $key): void
    {
        $file = self::path($key);
        if (is_file($file)) {
            @unlink($file);
        }
    }

    private static function path(string $key): string
    {
        return STORAGE_PATH . '/cache/' . preg_replace('/[^a-zA-Z0-9_\-]/', '_', $key) . '.json';
    }
}
