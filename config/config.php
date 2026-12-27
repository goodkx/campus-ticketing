<?php
return [
    'app' => [
        'name' => '校园活动报名与电子票务系统',
        'short_name' => '校园票务',
        'base_path' => '',
        'timezone' => 'Asia/Shanghai',
        'debug' => false,
        'per_page' => 8,
    ],
    'db' => [
        'host' => getenv('TICKET_DB_HOST') ?: '127.0.0.1',
        'port' => (int) (getenv('TICKET_DB_PORT') ?: 3306),
        'name' => 'campus_ticketing',
        'user' => getenv('TICKET_DB_USER') ?: 'campus_web',
        'pass' => (string) getenv('TICKET_DB_PASS'),
        'charset' => 'utf8mb4',
    ],
    'session' => [
        'name' => 'CAMPUS_TICKET_SESSION',
    ],
    'upload' => [
        'dir' => BASE_PATH . '/public/uploads',
        'max_size' => 2 * 1024 * 1024,
        'image_ext' => ['jpg', 'jpeg', 'png', 'gif', 'webp'],
        'image_mime' => ['image/jpeg', 'image/png', 'image/gif', 'image/webp'],
    ],
];
