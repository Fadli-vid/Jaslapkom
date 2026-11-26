<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Auth;
use App\Models\AdminModel;
use App\Models\PelangganModel;
use App\Models\StaffModel;
use InvalidArgumentException;

/**
 * Layanan autentikasi dengan dukungan password_hash() dan auto-upgrade
 * transparan dari password plain-text lama saat user berhasil login.
 */
final class AuthService
{
    private AdminModel $adminModel;
    private StaffModel $staffModel;
    private PelangganModel $pelangganModel;

    public function __construct(
        ?AdminModel $adminModel = null,
        ?StaffModel $staffModel = null,
        ?PelangganModel $pelangganModel = null
    ) {
        $this->adminModel = $adminModel ?? new AdminModel();
        $this->staffModel = $staffModel ?? new StaffModel();
        $this->pelangganModel = $pelangganModel ?? new PelangganModel();
    }

    public static function hashPassword(string $plain): string
    {
        return password_hash($plain, PASSWORD_DEFAULT);
    }

    /**
     * Memverifikasi kredensial berdasarkan role ('admin', 'staff', 'pelanggan').
     * Mengembalikan objek user jika valid, atau null jika gagal.
     */
    public function attempt(string $role, string $identifier, string $password): ?object
    {
        $user = match ($role) {
            Auth::ROLE_ADMIN => $this->adminModel->findByUsername($identifier),
            Auth::ROLE_STAFF => $this->staffModel->findByUsername($identifier),
            Auth::ROLE_PELANGGAN => $this->pelangganModel->find($identifier),
            default => throw new InvalidArgumentException("Role tidak dikenal: {$role}"),
        };

        if ($user === null) {
            return null;
        }

        $stored = (string) ($user->password ?? '');
        if ($stored === '') {
            return null;
        }

        $info = password_get_info($stored);
        $isHashed = ($info['algo'] ?? null) !== null;

        if ($isHashed) {
            if (!password_verify($password, $stored)) {
                return null;
            }

            if (password_needs_rehash($stored, PASSWORD_DEFAULT)) {
                $this->upgradePassword($role, $user, $password);
            }

            return $user;
        }

        // Kompatibilitas password lama (plain text) -> auto-upgrade ke password_hash()
        if (!hash_equals($stored, $password)) {
            return null;
        }

        $this->upgradePassword($role, $user, $password);
        return $user;
    }

    /**
     * Mendeteksi otomatis role Portal (Admin atau Staff) dari kredensial login.
     *
     * @return array{role: string, user: object}|null
     */
    public function attemptPortal(string $identifier, string $password): ?array
    {
        if ($identifier === '' || $password === '') {
            return null;
        }

        foreach ([Auth::ROLE_ADMIN, Auth::ROLE_STAFF] as $role) {
            $user = $this->attempt($role, $identifier, $password);
            if ($user !== null) {
                return [
                    'role' => $role,
                    'user' => $user,
                ];
            }
        }

        return null;
    }

    private function upgradePassword(string $role, object $user, string $plainPassword): void
    {
        $newHash = self::hashPassword($plainPassword);

        match ($role) {
            Auth::ROLE_ADMIN => $this->adminModel->updatePassword((int) $user->id, $newHash),
            Auth::ROLE_STAFF => $this->staffModel->updatePassword((int) $user->id, $newHash),
            Auth::ROLE_PELANGGAN => $this->pelangganModel->updatePassword((string) $user->id_pelanggan, $newHash),
            default => null,
        };
    }
}
