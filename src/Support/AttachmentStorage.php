<?php

declare(strict_types=1);

namespace App\Support;

final class AttachmentStorage
{
    public const MAX_FILES_PER_LESSON = 5;
    public const MAX_FILE_BYTES = 10 * 1024 * 1024;

    /** @var array<string, list<string>> */
    public const ALLOWED = [
        'pdf' => ['application/pdf'],
        'doc' => ['application/msword'],
        'docx' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document'],
        'xls' => ['application/vnd.ms-excel'],
        'xlsx' => ['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'],
        'png' => ['image/png'],
        'jpg' => ['image/jpeg'],
        'jpeg' => ['image/jpeg'],
        'zip' => ['application/zip', 'application/x-zip-compressed'],
    ];

    public static function root(): string
    {
        return dirname(__DIR__, 2) . '/storage/attachments';
    }

    public static function pathForStoredName(string $storedName): string
    {
        return self::root() . '/' . $storedName;
    }

    public static function extensionFromFilename(string $filename): ?string
    {
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        return $ext !== '' ? $ext : null;
    }

    public static function isAllowedExtension(?string $ext): bool
    {
        return $ext !== null && isset(self::ALLOWED[$ext]);
    }

    public static function detectMime(string $path): string
    {
        $mime = '';
        if (function_exists('mime_content_type')) {
            $mime = (string) mime_content_type($path);
        }
        if ($mime === '' && class_exists(\finfo::class)) {
            $finfo = new \finfo(FILEINFO_MIME_TYPE);
            $mime = (string) $finfo->file($path);
        }

        return $mime !== '' ? $mime : 'application/octet-stream';
    }

    public static function mimeMatchesExtension(string $ext, string $mime): bool
    {
        if (!isset(self::ALLOWED[$ext])) {
            return false;
        }

        $mime = strtolower(trim(explode(';', $mime)[0]));

        return in_array($mime, self::ALLOWED[$ext], true);
    }

    public static function generateStoredName(string $ext): string
    {
        return bin2hex(random_bytes(16)) . '.' . $ext;
    }

    public static function safeOriginalName(string $name): string
    {
        $name = basename(str_replace(['\\', '/'], '/', $name));
        $name = preg_replace('/[^\p{L}\p{N}._\-\s()]+/u', '_', $name) ?? 'file';

        return mb_substr(trim($name), 0, 255) ?: 'file';
    }
}