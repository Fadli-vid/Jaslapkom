<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Router ringan berbasis GET/POST dengan dukungan middleware pipeline.
 */
final class Router
{
    /** @var array<string, array<string, array{handler: callable|array{0: class-string, 1: string}, middleware: list<callable>}>> */
    private array $routes = [
        'GET' => [],
        'POST' => [],
    ];

    /**
     * @param callable|array{0: class-string, 1: string} $handler
     * @param list<callable> $middleware
     */
    public function get(string $path, callable|array $handler, array $middleware = []): void
    {
        $this->add('GET', $path, $handler, $middleware);
    }

    /**
     * @param callable|array{0: class-string, 1: string} $handler
     * @param list<callable> $middleware
     */
    public function post(string $path, callable|array $handler, array $middleware = []): void
    {
        $this->add('POST', $path, $handler, $middleware);
    }

    /**
     * @param callable|array{0: class-string, 1: string} $handler
     * @param list<callable> $middleware
     */
    private function add(string $method, string $path, callable|array $handler, array $middleware): void
    {
        $normalized = '/' . trim($path, '/');
        $this->routes[$method][$normalized] = [
            'handler' => $handler,
            'middleware' => $middleware,
        ];
    }

    public function dispatch(Request $request): mixed
    {
        $method = $request->method();
        $path = $request->path();

        $route = $this->routes[$method][$path] ?? null;
        if ($route === null) {
            Response::abort(404, 'Halaman tidak ditemukan.');
            return null;
        }

        foreach ($route['middleware'] as $middleware) {
            $result = $middleware($request);
            if ($result === false) {
                return null;
            }
        }

        $handler = $route['handler'];
        if (is_array($handler)) {
            [$class, $action] = $handler;
            $controller = new $class();
            return $controller->$action($request);
        }

        return $handler($request);
    }
}
