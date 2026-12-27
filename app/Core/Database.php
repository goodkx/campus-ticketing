<?php
declare(strict_types=1);

namespace App\Core;

use mysqli;
use mysqli_stmt;
use mysqli_sql_exception;
use RuntimeException;
use Throwable;

class Database
{
    private static $instance;
    private $conn;

    private function __construct()
    {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $this->conn = new mysqli(
            (string) config('db.host'),
            (string) config('db.user'),
            (string) config('db.pass'),
            (string) config('db.name'),
            (int) config('db.port', 3306)
        );
        $this->conn->set_charset((string) config('db.charset', 'utf8mb4'));
    }

    public static function instance(): self
    {
        if (!self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function connection(): mysqli
    {
        return $this->conn;
    }

    public function fetchAll(string $sql, array $params = []): array
    {
        $result = $this->run($sql, $params)->get_result();
        $rows = [];
        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }
        $result->free();
        return $rows;
    }

    public function fetchOne(string $sql, array $params = []): ?array
    {
        $result = $this->run($sql, $params)->get_result();
        $row = $result->fetch_assoc();
        $result->free();
        return $row ?: null;
    }

    public function fetchValue(string $sql, array $params = [])
    {
        $row = $this->fetchOne($sql, $params);
        if (!$row) {
            return null;
        }
        return array_values($row)[0];
    }

    public function execute(string $sql, array $params = []): int
    {
        return $this->run($sql, $params)->affected_rows;
    }

    public function insert(string $sql, array $params = []): int
    {
        return (int) $this->run($sql, $params)->insert_id;
    }

    public function transaction(callable $callback)
    {
        $this->conn->begin_transaction();
        try {
            $result = $callback($this);
            $this->conn->commit();
            return $result;
        } catch (Throwable $e) {
            $this->conn->rollback();
            throw $e;
        }
    }

    private function run(string $sql, array $params = []): mysqli_stmt
    {
        $stmt = $this->conn->prepare($sql);
        if (!$stmt instanceof mysqli_stmt) {
            throw new RuntimeException('SQL prepare failed');
        }
        if ($params) {
            $types = '';
            foreach ($params as $param) {
                if (is_int($param)) {
                    $types .= 'i';
                } elseif (is_float($param)) {
                    $types .= 'd';
                } else {
                    $types .= 's';
                }
            }
            $bind = [$types];
            foreach ($params as $key => $value) {
                $bind[] = &$params[$key];
            }
            call_user_func_array([$stmt, 'bind_param'], $bind);
        }
        $stmt->execute();
        return $stmt;
    }
}
