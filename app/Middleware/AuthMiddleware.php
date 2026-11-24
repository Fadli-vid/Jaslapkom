<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Core\Auth;
use App\Core\Request;
use App\Core\Response;

/**
 * Middleware proteksi route berdasarkan role yang diizinkan.
 */
final class AuthMiddleware
{
    /** @var list<string> */
    private array $roles;
    private string $redirectTo;

    /**
     * @param string|list<string> $roles
     */
    public function __construct(string|array $roles, string $redirectTo = '/login')
    {
        $this->roles = is_array($roles) ? $roles : [$roles];
        $this->redirectTo = $redirectTo;
    }

    public function __invoke(Request $request): bool
    {
        if (Auth::hasAnyRole(...$this->roles)) {
            return true;
        }

        if ($request->wantsJson()) {
            Response::json(['error' => 'Akses ditolak. Silakan login terlebih dahulu.'], 403);
            return false;
        }

        Response::redirect(url($this->redirectTo));
    }
}
