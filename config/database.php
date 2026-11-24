<?php

declare(strict_types=1);

return [
    'driver' => 'mysql',
    'host' => (string) env('DB_HOST', 'localhost'),
    'port' => (int) env('DB_PORT', 3306),
    'database' => (string) env('DB_NAME', 'pelayanan'),
    'username' => (string) env('DB_USER', 'root'),
    'password' => (string) env('DB_PASS', ''),
    'charset' => (string) env('DB_CHARSET', 'utf8mb4'),
];
