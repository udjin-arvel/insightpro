<?php

declare(strict_types=1);

namespace App\Support;

final class CourseMetadata
{
    /** @var array<string, string>|null */
    private static ?array $titles = null;

    public static function lessonTitle(int $lessonId): string
    {
        if ($lessonId === -1) {
            return 'Вводный урок';
        }

        $short = self::lessonShortTitle($lessonId);
        if ($short !== '') {
            return 'Урок ' . ($lessonId + 1) . '. ' . $short;
        }

        return 'Урок ' . ($lessonId + 1);
    }

    public static function lessonShortTitle(int $lessonId): string
    {
        if ($lessonId < 0 || $lessonId > 29) {
            return '';
        }

        self::loadTitles();

        return self::$titles[(string) $lessonId] ?? '';
    }

    public static function fileSlugForLesson(int $lessonId): string
    {
        if ($lessonId === -1) {
            return 'Вводный_урок';
        }

        $short = self::lessonShortTitle($lessonId);

        return 'Урок_' . ($lessonId + 1) . '_' . ($short !== '' ? $short : 'модуль');
    }

    private static function loadTitles(): void
    {
        if (self::$titles !== null) {
            return;
        }

        $path = dirname(__DIR__, 2) . '/data/course-lesson-titles.json';
        if (!is_readable($path)) {
            self::$titles = [];

            return;
        }

        $data = json_decode((string) file_get_contents($path), true);
        self::$titles = is_array($data) ? $data : [];
    }
}