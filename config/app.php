<?php

declare(strict_types=1);

return [
    'name' => env('APP_NAME', 'TeknoJago Service Center'),
    'env' => env('APP_ENV', 'production'),
    'debug' => filter_var(env('APP_DEBUG', false), FILTER_VALIDATE_BOOLEAN),
    'url' => rtrim((string) env('APP_URL', ''), '/'),
    'timezone' => env('APP_TIMEZONE', 'Asia/Jakarta'),
    'portal_host' => trim((string) env('PORTAL_HOST', '')),
    'demo_mode' => filter_var(env('DEMO_MODE', false), FILTER_VALIDATE_BOOLEAN),
    'discount' => [
        'code' => (string) env('DISCOUNT_CODE', 'WEBPOKE20'),
        'percent' => (int) env('DISCOUNT_PERCENT', 20),
    ],
];
