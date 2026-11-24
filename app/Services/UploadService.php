<?php

declare(strict_types=1);

namespace App\Services;

use RuntimeException;

/**
 * Layanan validasi dan penyimpanan file upload gambar secara aman.
 */
final class UploadService
{
    private const ALLOWED_MIME = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    private int $maxBytes;

    public function __construct(int $maxBytes = 2_097_152)
    {
        $this->maxBytes = $maxBytes;
    }

    /**
     * Memvalidasi dan memindahkan file upload gambar ke direktori tujuan.
     * Mengembalikan nama file baru yang aman.
     *
     * @param array{name?: string, tmp_name?: string, error?: int, size?: int} $file
     */
    public function uploadImage(array $file, string $targetDirectory): string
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
            throw new RuntimeException('Ukuran gambar maksimal 2 MB.');
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($tmpPath);
        if (!is_string($mime) || !isset(self::ALLOWED_MIME[$mime])) {
            throw new RuntimeException('Format gambar harus JPG, PNG, atau WEBP.');
        }

        $ext = self::ALLOWED_MIME[$mime];
        $newFilename = 'img_' . bin2hex(random_bytes(8)) . '.' . $ext;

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

    public function deleteImage(string $filename, string $targetDirectory): bool
    {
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
