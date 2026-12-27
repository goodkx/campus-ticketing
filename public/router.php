<?php
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$file = __DIR__ . $path;
if (preg_match('#^/assets/(css|js|img)/[a-zA-Z0-9_-]+\.(css|js|webp|svg)$#D', $path, $match) && is_file($file)) {
    $types = ['css' => 'text/css', 'js' => 'text/javascript', 'webp' => 'image/webp', 'svg' => 'image/svg+xml'];
    header('Content-Type: ' . $types[$match[2]]);
    header('Cache-Control: public, max-age=604800');
    header('Content-Length: ' . filesize($file));
    if ($_SERVER['REQUEST_METHOD'] !== 'HEAD') {
        readfile($file);
    }
    return;
}
if ($path !== '/' && is_file($file)) {
    return false;
}
require __DIR__ . '/index.php';
