<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Representasi HTTP Request yang mendukung subdirektori maupun root domain.
 */
final class Request
{
    private string $method;
    private string $path;

    /** @var array<string, mixed> */
    private array $query;

    /** @var array<string, mixed> */
    private array $body;

    /**
     * @param array<string, mixed>|null $query
     * @param array<string, mixed>|null $body
     */
    public function __construct(
        ?string $method = null,
        ?string $uri = null,
        ?array $query = null,
        ?array $body = null
    ) {
        $this->method = strtoupper($method ?? ($_SERVER['REQUEST_METHOD'] ?? 'GET'));
        $this->query = $query ?? $_GET;
        $this->body = $body ?? $_POST;

        $rawUri = $uri ?? ($_SERVER['REQUEST_URI'] ?? '/');
        $parsedPath = (string) (parse_url($rawUri, PHP_URL_PATH) ?? '/');

        // Normalisasi base path saat di-host pada subdirektori (mis. /pelayanan/)
        $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
        $baseDir = rtrim(dirname($scriptName), '/');
        if ($baseDir !== '' && $baseDir !== '.' && str_starts_with($parsedPath, $baseDir)) {
            $parsedPath = substr($parsedPath, strlen($baseDir));
        }

        $normalized = '/' . trim($parsedPath, '/');
        $this->path = $normalized === '' ? '/' : $normalized;
    }

    public function method(): string
    {
        return $this->method;
    }

    public function path(): string
    {
        return $this->path;
    }

    public function isPost(): bool
    {
        return $this->method === 'POST';
    }

    public function query(string $key, mixed $default = null): mixed
    {
        return $this->query[$key] ?? $default;
    }

    public function input(string $key, mixed $default = null): mixed
    {
        return $this->body[$key] ?? $this->query[$key] ?? $default;
    }

    /**
     * @return array<string, mixed>
     */
    public function all(): array
    {
        return array_merge($this->query, $this->body);
    }

    public function wantsJson(): bool
    {
        $accept = $_SERVER['HTTP_ACCEPT'] ?? '';
        $xhr = $_SERVER['HTTP_X_REQUESTED_WITH'] ?? '';
        return str_contains($accept, 'application/json') || strtolower($xhr) === 'xmlhttprequest';
    }
}
