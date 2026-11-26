<?php

declare(strict_types=1);

use App\Core\Config;
use App\Core\Csrf;
use App\Core\Env;
use App\Core\Session;

if (!function_exists('env')) {
    function env(string $key, mixed $default = null): mixed
    {
        return Env::get($key, $default);
    }
}

if (!function_exists('config')) {
    function config(string $key, mixed $default = null): mixed
    {
        return Config::get($key, $default);
    }
}

if (!function_exists('e')) {
    function e(mixed $value): string
    {
        return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (!function_exists('url')) {
    function url(string $path = ''): string
    {
        $baseUrl = '';
        if (isset($_SERVER['HTTP_HOST']) && $_SERVER['HTTP_HOST'] !== '') {
            $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
                || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')
                || ((int) ($_SERVER['SERVER_PORT'] ?? 80) === 443);
            $scheme = $isHttps ? 'https' : 'http';
            $scriptDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
            if ($scriptDir === '.' || $scriptDir === '/public') {
                $scriptDir = '';
            }
            $baseUrl = $scheme . '://' . $_SERVER['HTTP_HOST'] . $scriptDir;
        } else {
            $baseUrl = rtrim((string) Config::get('app.url', ''), '/');
        }

        $cleanPath = ltrim($path, '/');
        return $cleanPath === '' ? ($baseUrl !== '' ? $baseUrl : '/') : ($baseUrl . '/' . $cleanPath);
    }
}

if (!function_exists('asset')) {
    function asset(string $path): string
    {
        return url($path);
    }
}

if (!function_exists('csrf_token')) {
    function csrf_token(): string
    {
        return Csrf::token();
    }
}

if (!function_exists('csrf_field')) {
    function csrf_field(): string
    {
        return Csrf::field();
    }
}

if (!function_exists('flash')) {
    function flash(string $key, mixed $default = null): mixed
    {
        $val = Session::flash($key);
        return $val ?? $default;
    }
}

if (!function_exists('is_external_url')) {
    function is_external_url(?string $value): bool
    {
        $trimmed = trim((string) ($value ?? ''));
        return $trimmed !== '' && (bool) preg_match('#^https?://#i', $trimmed);
    }
}

if (!function_exists('media_url')) {
    function media_url(?string $value, string $localPrefix, string $fallbackAsset = ''): string
    {
        $trimmed = trim((string) ($value ?? ''));
        if (is_external_url($trimmed)) {
            return $trimmed;
        }

        $prefix = trim(str_replace('\\', '/', $localPrefix), '/');
        if ($trimmed !== '') {
            $safeName = basename($trimmed);
            if ($safeName !== '' && $safeName !== '.' && $safeName !== '..') {
                $relPath = $prefix . '/' . $safeName;
                if (is_file(BASE_PATH . '/' . $relPath)) {
                    return asset($relPath);
                }
            }
        }

        return $fallbackAsset !== '' ? asset(ltrim($fallbackAsset, '/')) : '';
    }
}

if (!function_exists('service_icon_class')) {
    function service_icon_class(?string $icon, string $default = 'ri-tools-line'): string
    {
        $trimmed = trim((string) ($icon ?? ''));
        if ($trimmed !== '' && preg_match('/^ri-[a-z0-9-]+$/i', $trimmed)) {
            return strtolower($trimmed);
        }

        return $default;
    }
}

if (!function_exists('is_demo_mode')) {
    function is_demo_mode(): bool
    {
        return (bool) config('app.demo_mode', false);
    }
}
