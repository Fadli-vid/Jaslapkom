<?php

declare(strict_types=1);

namespace App\Services;

use RuntimeException;

/**
 * Layanan validasi, pemeriksaan rasio dimensi, dan penyimpanan file upload gambar secara aman.
 */
final class UploadService
{
    private const ALLOWED_MIME = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    private int $maxBytes;

    public function __construct(int $maxBytes = 5_242_880)
    {
        $this->maxBytes = $maxBytes;
    }

    /**
     * Memvalidasi dan memindahkan file upload gambar ke direktori tujuan.
     * Mengembalikan nama file baru yang aman.
     *
     * @param array{name?: string, tmp_name?: string, error?: int, size?: int} $file
     */
    public function uploadImage(array $file, string $targetDirectory, string $prefix = 'img_'): string
    {
        $error = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);
        if ($error !== UPLOAD_ERR_OK) {
            throw new RuntimeException('Upload gambar gagal (kode error: ' . $error . ').');
        }

        $tmpPath = (string) ($file['tmp_name'] ?? '');
        if ($tmpPath === '' || !is_uploaded_file($tmpPath)) {
            throw new RuntimeException('Sumber file upload tidak valid.');
        }

        $size = (int) ($file['size'] ?? 0);
        if ($size <= 0 || $size > $this->maxBytes) {
            $maxMb = round($this->maxBytes / 1_048_576, 1);
            throw new RuntimeException("Ukuran gambar maksimal {$maxMb} MB.");
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($tmpPath);
        if (!is_string($mime) || !isset(self::ALLOWED_MIME[$mime])) {
            throw new RuntimeException('Format gambar harus JPG, PNG, atau WEBP.');
        }

        $ext = self::ALLOWED_MIME[$mime];
        $newFilename = $prefix . bin2hex(random_bytes(8)) . '.' . $ext;

        $dir = rtrim(str_replace('\\', '/', $targetDirectory), '/');
        if (!is_dir($dir) && !mkdir($dir, 0755, true) && !is_dir($dir)) {
            throw new RuntimeException('Gagal membuat direktori upload.');
        }

        $destination = $dir . '/' . $newFilename;
        if (!move_uploaded_file($tmpPath, $destination)) {
            throw new RuntimeException('Gagal menyimpan file gambar.');
        }

        return $newFilename;
    }

    /**
     * Memeriksa rasio aspek gambar terhadap rasio target (misal 11:3 untuk banner).
     *
     * @return array{width: int, height: int, ratio: float, is_close: bool}
     */
    public function inspectAspectRatio(string $filePath, float $targetRatio = 11 / 3, float $tolerance = 0.25): array
    {
        if (!is_file($filePath)) {
            return ['width' => 0, 'height' => 0, 'ratio' => 0.0, 'is_close' => true];
        }

        $info = @getimagesize($filePath);
        if (!is_array($info) || empty($info[0]) || empty($info[1])) {
            return ['width' => 0, 'height' => 0, 'ratio' => 0.0, 'is_close' => true];
        }

        $width = (int) $info[0];
        $height = (int) $info[1];
        $ratio = $width / $height;
        $diff = abs($ratio - $targetRatio) / $targetRatio;

        return [
            'width' => $width,
            'height' => $height,
            'ratio' => round($ratio, 2),
            'is_close' => $diff <= $tolerance,
        ];
    }

    /**
     * Memvalidasi URL gambar eksternal (hanya skema http/https yang aman).
     */
    public function validateImageUrl(string $rawUrl): string
    {
        $url = trim($rawUrl);
        if ($url === '') {
            throw new RuntimeException('Link gambar tidak boleh kosong.');
        }

        if (strlen($url) > 500) {
            throw new RuntimeException('Link gambar terlalu panjang (maksimal 500 karakter).');
        }

        if (!filter_var($url, FILTER_VALIDATE_URL)) {
            throw new RuntimeException('Format link gambar tidak valid. Gunakan URL lengkap diawali http:// atau https://.');
        }

        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));
        if (!in_array($scheme, ['http', 'https'], true)) {
            throw new RuntimeException('Link gambar hanya mendukung protokol http:// atau https://.');
        }

        return $url;
    }

    public function deleteImage(string $filename, string $targetDirectory): bool
    {
        if (preg_match('#^https?://#i', trim($filename))) {
            return false;
        }

        $safeName = basename($filename);
        if ($safeName === '' || $safeName === '.' || $safeName === '..') {
            return false;
        }

        $path = rtrim(str_replace('\\', '/', $targetDirectory), '/') . '/' . $safeName;
        if (is_file($path)) {
            return unlink($path);
        }

        return false;
    }
}
