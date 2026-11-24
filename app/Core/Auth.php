<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Helper autentikasi berbasis role ('admin', 'staff', 'pelanggan').
 * Kompatibel dengan key session lama agar migrasi bertahap berjalan mulus.
 */
final class Auth
{
    public const ROLE_ADMIN = 'admin';
    public const ROLE_STAFF = 'staff';
    public const ROLE_PELANGGAN = 'pelanggan';

    private const NAME_KEYS = [
        self::ROLE_ADMIN => 'admin_nama',
        self::ROLE_STAFF => 'staff_nama',
        self::ROLE_PELANGGAN => 'pelanggan_nama',
    ];

    public static function login(string $role, string|int $id, string $name): void
    {
        Session::regenerate();
        Session::set($role, $id);

        $nameKey = self::NAME_KEYS[$role] ?? "{$role}_nama";
        Session::set($nameKey, $name);
    }

    public static function logout(?string $role = null): void
    {
        if ($role === null) {
            Session::destroy();
            return;
        }

        Session::remove($role);
        $nameKey = self::NAME_KEYS[$role] ?? "{$role}_nama";
        Session::remove($nameKey);
    }

    public static function check(string $role): bool
    {
        $val = Session::get($role);
        return $val !== null && $val !== '';
    }

    public static function id(string $role): string|int|null
    {
        return self::check($role) ? Session::get($role) : null;
    }

    public static function name(string $role, string $fallback = 'User'): string
    {
        $nameKey = self::NAME_KEYS[$role] ?? "{$role}_nama";
        $name = Session::get($nameKey);
        return is_string($name) && $name !== '' ? $name : $fallback;
    }

    public static function hasAnyRole(string ...$roles): bool
    {
        foreach ($roles as $role) {
            if (self::check($role)) {
                return true;
            }
        }
        return false;
    }
}
