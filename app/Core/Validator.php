<?php
declare(strict_types=1);

namespace App\Core;

class Validator
{
    private $errors = [];

    public function required(string $field, $value, string $label): self
    {
        if ($value === null || (is_string($value) && trim($value) === '') || (is_array($value) && !$value)) {
            $this->errors[$field] = $label . '不能为空。';
        }
        return $this;
    }

    public function length(string $field, $value, int $min, int $max, string $label): self
    {
        $length = mb_strlen((string) $value);
        if ($length < $min || $length > $max) {
            $this->errors[$field] = $label . '长度应为 ' . $min . '-' . $max . ' 个字符。';
        }
        return $this;
    }

    public function regex(string $field, $value, string $pattern, string $message): self
    {
        if (!preg_match($pattern, (string) $value)) {
            $this->errors[$field] = $message;
        }
        return $this;
    }

    public function email(string $field, $value, string $label = '邮箱'): self
    {
        if ($value !== '' && filter_var((string) $value, FILTER_VALIDATE_EMAIL) === false) {
            $this->errors[$field] = $label . '格式不正确。';
        }
        return $this;
    }

    public function integer(string $field, $value, string $label): self
    {
        if ($value === '' || filter_var($value, FILTER_VALIDATE_INT) === false) {
            $this->errors[$field] = $label . '必须是整数。';
        }
        return $this;
    }

    public function min(string $field, $value, $min, string $label): self
    {
        if ((float) $value < (float) $min) {
            $this->errors[$field] = $label . '不能小于 ' . $min . '。';
        }
        return $this;
    }

    public function max(string $field, $value, $max, string $label): self
    {
        if ((float) $value > (float) $max) {
            $this->errors[$field] = $label . '不能大于 ' . $max . '。';
        }
        return $this;
    }

    public function in(string $field, $value, array $allowed, string $label): self
    {
        if (!in_array($value, $allowed, true)) {
            $this->errors[$field] = $label . '不在允许范围内。';
        }
        return $this;
    }

    public function dateTime(string $field, $value, string $label): self
    {
        if ($value === '' || strtotime((string) $value) === false) {
            $this->errors[$field] = $label . '格式不正确。';
        }
        return $this;
    }

    public function add(string $field, string $message): self
    {
        $this->errors[$field] = $message;
        return $this;
    }

    public function fails(): bool
    {
        return !empty($this->errors);
    }

    public function errors(): array
    {
        return $this->errors;
    }

    public function first(): string
    {
        return (string) reset($this->errors);
    }
}
