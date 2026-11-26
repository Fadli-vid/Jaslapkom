<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Core\Request;
use App\Core\Response;
use App\Core\Session;

/**
 * Middleware pelindung mutasi data saat DEMO_MODE=true (khusus showcase portofolio publik).
 * Pengunjung tetap dapat masuk dan melihat seluruh halaman, namun perubahan data tidak disimpan.
 */
final class DemoModeMiddleware
{
    public const DEMO_MESSAGE = 'Mode Demo Aktif: perubahan data dinonaktifkan agar tampilan portofolio tetap rapi.';

    private string $fallbackRedirect;

    public function __construct(string $fallbackRedirect = '/')
    {
        $this->fallbackRedirect = $fallbackRedirect;
    }

    public function __invoke(Request $request): bool
    {
        if (!is_demo_mode() || !$request->isPost()) {
            return true;
        }

        if ($request->wantsJson()) {
            Response::json([
                'ok' => false,
                'demo' => true,
                'error' => self::DEMO_MESSAGE,
            ], 403);
            return false;
        }

        Session::flash('error', self::DEMO_MESSAGE);
        Response::redirect($this->resolveRedirectTarget());
        return false;
    }

    private function resolveRedirectTarget(): string
    {
        $referer = trim((string) ($_SERVER['HTTP_REFERER'] ?? ''));
        $currentHost = strtolower((string) ($_SERVER['HTTP_HOST'] ?? ''));

        if ($referer !== '' && $currentHost !== '') {
            $refHost = strtolower((string) (parse_url($referer, PHP_URL_HOST) ?? ''));
            $refPort = parse_url($referer, PHP_URL_PORT);
            $refAuthority = $refPort !== null ? "{$refHost}:{$refPort}" : $refHost;
            if ($refHost === $currentHost || $refAuthority === $currentHost) {
                return $referer;
            }
        }

        return url($this->fallbackRedirect);
    }
}
