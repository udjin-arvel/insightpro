<?php

declare(strict_types=1);

namespace App\Support;

use App\Models\Answer;

final class AdminLessonPresenter
{
    /** @return list<array{title: string, rows: list<array{label: string, value: string}>}> */
    public static function fromBundle(int $lessonId, ?array $bundle): array
    {
        if ($bundle === null || $bundle === []) {
            return [];
        }

        $sections = [];

        if (!empty($bundle['writtenAnswers']) && is_array($bundle['writtenAnswers'])) {
            $rows = [];
            foreach ($bundle['writtenAnswers'] as $key => $text) {
                if (!is_string($text) || trim($text) === '') {
                    continue;
                }
                $rows[] = ['label' => (string) $key, 'value' => $text];
            }
            if ($rows !== []) {
                $sections[] = ['title' => 'Текстовые ответы', 'rows' => $rows];
            }
        }

        if (isset($bundle['quizScore'])) {
            $total = is_array($bundle['quizAnswers'] ?? null) ? count($bundle['quizAnswers']) : '—';
            $sections[] = [
                'title' => 'Тест',
                'rows' => [
                    [
                        'label' => 'Результат',
                        'value' => (string) $bundle['quizScore'] . ' из ' . (string) $total,
                    ],
                ],
            ];
        }

        if (!empty($bundle['journal']) && is_array($bundle['journal'])) {
            $labels = [
                'learning' => 'Что понял нового',
                'success' => 'Что получилось',
                'difficulty' => 'Что было сложно',
                'nextSkill' => 'Навык для практики',
                'review1' => 'Повторение +1 день',
                'review3' => 'Повторение +3 дня',
                'review7' => 'Повторение +7 дней',
            ];
            $rows = [];
            foreach ($labels as $field => $label) {
                $val = trim((string) ($bundle['journal'][$field] ?? ''));
                if ($val !== '') {
                    $rows[] = ['label' => $label, 'value' => $val];
                }
            }
            if ($rows !== []) {
                $sections[] = ['title' => 'Учебный журнал', 'rows' => $rows];
            }
        }

        $metaRows = [];
        foreach (
            [
                'studentStatus' => 'Статус сотрудника',
                'ropStatus' => 'Решение РОПа',
                'ropComment' => 'Комментарий РОПа',
            ] as $field => $label
        ) {
            $val = trim((string) ($bundle[$field] ?? ''));
            if ($val !== '') {
                $metaRows[] = ['label' => $label, 'value' => $val];
            }
        }
        if ($metaRows !== []) {
            $sections[] = ['title' => 'Статусы', 'rows' => $metaRows];
        }

        if ($sections === [] && $lessonId >= 0) {
            $sections[] = [
                'title' => 'Данные урока',
                'rows' => [['label' => 'JSON', 'value' => json_encode($bundle, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT)]],
            ];
        }

        return $sections;
    }

    public static function lessonTitle(int $lessonId): string
    {
        if ($lessonId === -1) {
            return 'Вводный урок';
        }

        return 'Урок ' . ($lessonId + 1);
    }

    /** @param array<int, array<string, mixed>> $answersByLesson */
  public static function collectLessons(array $answersByLesson, array $progressMap): array
    {
        $ids = array_merge(array_keys($answersByLesson), array_keys($progressMap));
        $ids = array_values(array_unique(array_map('intval', $ids)));
        $ids = array_values(array_filter($ids, static fn (int $id): bool => $id >= -1 && $id <= 29));
        sort($ids);

        $lessons = [];
        foreach ($ids as $lessonId) {
            $items = $answersByLesson[$lessonId] ?? [];
            $bundle = $items[Answer::BUNDLE_KEY] ?? null;
            $extraKeys = array_diff(array_keys($items), [Answer::BUNDLE_KEY, Answer::PROFILE_KEY]);
            $lessons[] = [
                'id' => $lessonId,
                'title' => self::lessonTitle($lessonId),
                'status' => $progressMap[$lessonId]['status'] ?? null,
                'sections' => self::fromBundle($lessonId, is_array($bundle) ? $bundle : null),
                'extra_keys' => array_values($extraKeys),
            ];
        }

        return $lessons;
    }
}