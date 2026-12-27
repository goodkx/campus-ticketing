<?php
declare(strict_types=1);

namespace App\Core;

class Flash
{
    public static function add(string $type, string $message): void
    {
        $_SESSION['_flash'][] = ['type' => $type, 'message' => $message];
    }

    public static function get(): array
    {
        $items = $_SESSION['_flash'] ?? [];
        unset($_SESSION['_flash']);
        return $items;
    }

    public static function setInput(array $input): void
    {
        unset($input['_token'], $input['password'], $input['password_confirm']);
        $_SESSION['_old'] = $input;
    }

    public static function old(string $key, $default = '')
    {
        return $_SESSION['_old'][$key] ?? $default;
    }

    public static function clearInput(): void
    {
        unset($_SESSION['_old']);
    }
}
