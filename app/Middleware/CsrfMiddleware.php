<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Core\Csrf;
use App\Core\Request;
use App\Core\Response;

/**
 * Middleware validasi token CSRF untuk seluruh request POST.
 */
final class CsrfMiddleware
{
    public function __invoke(Request $request): bool
    {
        if (!$request->isPost()) {
            return true;
        }

        $token = $request->input('_token');
        if (Csrf::verify(is_string($token) ? $token : null)) {
            return true;
        }

        if ($request->wantsJson()) {
            Response::json(['error' => 'Token CSRF tidak valid atau kedaluwarsa.'], 419);
            return false;
        }

        Response::abort(419, 'Permintaan tidak valid (CSRF token mismatch).');
        return false;
    }
}
