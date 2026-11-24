<?php

declare(strict_types=1);

use App\Core\Config;
use App\Core\Env;

$basePath = dirname(__DIR__);

if (!defined('BASE_PATH')) {
    define('BASE_PATH', $basePath);
}

// Gunakan Composer autoload jika tersedia, jika tidak gunakan PSR-4 autoloader built-in
// agar aplikasi tetap berjalan di shared hosting (InfinityFree) tanpa CLI/SSH.
$composerAutoload = $basePath . '/vendor/autoload.php';
if (is_file($composerAutoload)) {
    require_once $composerAutoload;
} else {
    spl_autoload_register(static function (string $class) use ($basePath): void {
        $prefix = 'App\\';
        if (strncmp($class, $prefix, strlen($prefix)) !== 0) {
            return;
        }

        $relativeClass = substr($class, strlen($prefix));
        $file = $basePath . '/app/' . str_replace('\\', '/', $relativeClass) . '.php';

        if (is_file($file)) {
            require_once $file;
        }
    });

    require_once $basePath . '/app/Support/helpers.php';
}

Env::load($basePath . '/.env');

Config::load([
    'app' => require $basePath . '/config/app.php',
    'database' => require $basePath . '/config/database.php',
]);

date_default_timezone_set((string) Config::get('app.timezone', 'Asia/Jakarta'));

if (Config::get('app.debug', false)) {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
    error_reporting(E_ALL & ~E_DEPRECATED);
}
