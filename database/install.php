<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    exit("请在命令行中运行：php database/install.php\n");
}

require_once dirname(__DIR__) . '/app/bootstrap.php';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $mysqli = new mysqli(
        (string) config('db.host'),
        (string) config('db.user'),
        (string) config('db.pass'),
        '',
        (int) config('db.port', 3306)
    );
    $mysqli->set_charset((string) config('db.charset', 'utf8mb4'));

    $existing = $mysqli->query("SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = 'campus_ticketing'");
    if ((int) $existing->fetch_row()[0] > 0) {
        throw new RuntimeException('campus_ticketing 已有数据表。为避免覆盖，安装已停止。');
    }

    $accounts = [];
    $hashes = [];
    foreach (['admin', 'organizer', 'student', 'student2'] as $username) {
        $accounts[$username] = bin2hex(random_bytes(10));
        $hashes['{{' . $username . '}}'] = password_hash($accounts[$username], PASSWORD_DEFAULT);
    }

    foreach (['schema.sql', 'seed.sql', 'events.sql', 'covers-2027.sql'] as $file) {
        $path = __DIR__ . '/' . $file;
        $sql = file_get_contents($path);
        if ($sql === false) {
            throw new RuntimeException('无法读取 SQL 文件：' . $path);
        }
        if ($file === 'seed.sql') {
            $sql = strtr($sql, $hashes);
        }
        if (!$mysqli->multi_query($sql)) {
            throw new RuntimeException($file . ' 执行失败：' . $mysqli->error);
        }
        while ($mysqli->more_results() && $mysqli->next_result()) {
            // 继续消费 multi_query 的后续结果
        }
        echo $file . " 执行成功\n";
    }

    $mysqli->select_db((string) config('db.name'));
    $result = $mysqli->query('SELECT COUNT(*) AS total FROM events');
    $row = $result ? $result->fetch_assoc() : ['total' => 0];
    echo "安装完成，当前活动数量：" . (int) ($row['total'] ?? 0) . "\n";
    echo "请保存本次生成的演示账号和密码：\n";
    foreach ($accounts as $username => $password) {
        echo $username . ' / ' . $password . PHP_EOL;
    }
} catch (Throwable $e) {
    fwrite(STDERR, '安装失败：' . $e->getMessage() . "\n");
    exit(1);
}
