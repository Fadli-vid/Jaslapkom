<?php

declare(strict_types=1);

namespace App\Core;

use RuntimeException;

/**
 * Renderer tampilan PHP terisolasi dengan dukungan layout bersama.
 */
final class View
{
    /**
     * @param array<string, mixed> $data
     */
    public static function render(string $template, array $data = [], ?string $layout = null): string
    {
        $viewFile = self::resolvePath($template);
        if (!is_file($viewFile)) {
            throw new RuntimeException("View tidak ditemukan: {$template}");
        }

        $content = self::capture($viewFile, $data);

        if ($layout === null) {
            return $content;
        }

        $layoutFile = self::resolvePath($layout);
        if (!is_file($layoutFile)) {
            throw new RuntimeException("Layout tidak ditemukan: {$layout}");
        }

        $data['content'] = $content;
        return self::capture($layoutFile, $data);
    }

    /**
     * @param array<string, mixed> $__viewData
     */
    private static function capture(string $__viewFile, array $__viewData): string
    {
        extract($__viewData, EXTR_SKIP);
        ob_start();
        require $__viewFile;
        return (string) ob_get_clean();
    }

    private static function resolvePath(string $template): string
    {
        $base = defined('BASE_PATH') ? BASE_PATH : dirname(__DIR__, 2);
        $clean = str_replace(['..', '\\'], ['', '/'], ltrim($template, '/'));
        if (!str_ends_with($clean, '.php')) {
            $clean .= '.php';
        }
        return $base . '/views/' . $clean;
    }
}
