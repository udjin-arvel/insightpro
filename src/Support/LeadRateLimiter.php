<?php

declare(strict_types=1);

namespace App\Support;

final class LeadRateLimiter
{
    private const MAX_PER_HOUR = 5;

    public static function isLimited(string $clientIp): bool
    {
        return count(self::hitsForIp($clientIp)) >= self::MAX_PER_HOUR;
    }

    public static function record(string $clientIp): void
    {
        $file = self::storagePath();
        $now = time();
        $key = hash('sha256', $clientIp);
        $data = self::loadCleaned($now - 3600);
        $hits = $data[$key] ?? [];
        $hits[] = $now;
        $data[$key] = $hits;

        $dir = dirname($file);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        file_put_contents($file, (string) json_encode($data), LOCK_EX);
    }

    /**
     * @return list<int>
     */
    private static function hitsForIp(string $clientIp): array
    {
        $data = self::loadCleaned(time() - 3600);
        $key = hash('sha256', $clientIp);

        return $data[$key] ?? [];
    }

    /**
     * @return array<string, list<int>>
     */
    private static function loadCleaned(int $windowStart): array
    {
        $file = self::storagePath();
        $data = [];
        if (is_readable($file)) {
            $decoded = json_decode((string) file_get_contents($file), true);
            if (is_array($decoded)) {
                $data = $decoded;
            }
        }

        foreach ($data as $ipHash => $timestamps) {
            if (!is_array($timestamps)) {
                unset($data[$ipHash]);
                continue;
            }
            $data[$ipHash] = array_values(array_filter(
                $timestamps,
                static fn (mixed $ts): bool => is_int($ts) && $ts >= $windowStart,
            ));
            if ($data[$ipHash] === []) {
                unset($data[$ipHash]);
            }
        }

        return $data;
    }

    private static function storagePath(): string
    {
        return dirname(__DIR__, 2) . '/storage/lead-rate-limits.json';
    }
}