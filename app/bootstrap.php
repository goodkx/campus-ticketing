<?php
declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));
define('APP_PATH', BASE_PATH . '/app');
define('VIEW_PATH', APP_PATH . '/Views');
define('PUBLIC_PATH', BASE_PATH . '/public');
define('STORAGE_PATH', BASE_PATH . '/storage');

$config = require BASE_PATH . '/config/config.php';
define('CONFIG', $config);

require_once APP_PATH . '/helpers.php';
require_once APP_PATH . '/presentation.php';

date_default_timezone_set((string) config('app.timezone', 'Asia/Shanghai'));
mb_internal_encoding('UTF-8');

error_reporting(E_ALL);
ini_set('display_errors', config('app.debug', false) ? '1' : '0');

$runtimeDirs = [STORAGE_PATH . '/sessions', STORAGE_PATH . '/tmp'];
foreach ($runtimeDirs as $runtimeDir) {
    if (!is_dir($runtimeDir)) {
        @mkdir($runtimeDir, 0775, true);
    }
}
ini_set('upload_tmp_dir', STORAGE_PATH . '/tmp');

spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    if (strncmp($class, $prefix, strlen($prefix)) !== 0) {
        return;
    }
    $relative = substr($class, strlen($prefix));
    $file = APP_PATH . '/' . str_replace('\\', '/', $relative) . '.php';
    if (is_file($file)) {
        require_once $file;
    }
});

if (PHP_SAPI !== 'cli') {
    App\Core\Auth::start();
}
