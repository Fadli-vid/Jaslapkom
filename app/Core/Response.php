<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Helper untuk mengirim HTTP response (HTML, Redirect, JSON, Error status).
 */
final class Response
{
    public static function html(string $content, int $status = 200): void
    {
        if (!headers_sent()) {
            http_response_code($status);
            header('Content-Type: text/html; charset=UTF-8');
        }
        echo $content;
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function json(array $data, int $status = 200): void
    {
        if (!headers_sent()) {
            http_response_code($status);
            header('Content-Type: application/json; charset=UTF-8');
        }
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
    }

    public static function redirect(string $url, int $status = 302): never
    {
        if (!headers_sent()) {
            http_response_code($status);
            header("Location: {$url}");
        }
        exit;
    }

    public static function abort(int $status, string $message = ''): void
    {
        if (!headers_sent()) {
            http_response_code($status);
        }
        echo $message !== '' ? htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') : "HTTP Error {$status}";
    }
}
