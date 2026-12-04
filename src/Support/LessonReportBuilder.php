<?php

declare(strict_types=1);

namespace App\Support;

use App\Models\Answer;
use App\Models\Attachment;

final class LessonReportBuilder
{
    /**
     * @return list<array{0: string, 1: string}>
     */
    public static function collectRows(int $lessonId, ?array $bundle): array
    {
        if ($bundle === null || $bundle === []) {
            return [];
        }

        $rows = [];
        $prompts = is_array($bundle['answerPrompts'] ?? null) ? $bundle['answerPrompts'] : [];

        if (!empty($bundle['writtenAnswers']) && is_array($bundle['writtenAnswers'])) {
            $index = 0;
            foreach ($bundle['writtenAnswers'] as $key => $text) {
                if (!is_string($text)) {
                    continue;
                }
                $label = is_string($prompts[$key] ?? null) && trim($prompts[$key]) !== ''
                    ? trim($prompts[$key])
                    : self::labelForAnswerKey((string) $key, $lessonId, $index);
                $rows[] = [$label, trim($text) !== '' ? $text : 'Не заполнено'];
                $index++;
            }
        }

        $quizAnswers = $bundle['quizAnswers'] ?? $bundle['reportQuizAnswers'] ?? null;
        if (is_array($quizAnswers) && $quizAnswers !== []) {
            if (isset($bundle['quizScore'])) {
                $rows[] = [
                    'Результат теста',
                    (string) $bundle['quizScore'] . ' из ' . count($quizAnswers),
                ];
            }
            foreach ($quizAnswers as $qi => $choice) {
                $answer = 'Не отвечено';
                if (is_numeric($choice) && (int) $choice >= 0) {
                    $answer = 'Вариант ' . ((int) $choice + 1);
                }
                $rows[] = ['Тест: вопрос ' . ((int) $qi + 1), $answer];
            }
        } elseif (isset($bundle['quizScore'])) {
            $rows[] = ['Результат теста', (string) $bundle['quizScore']];
        }

        if ($lessonId >= 0) {
            $rows[] = ['Статус сотрудника', (string) ($bundle['studentStatus'] ?? 'Не начато')];
            $rows[] = ['Решение РОПа (локальная отметка)', (string) ($bundle['ropStatus'] ?? 'Не рассмотрено')];
            if (!empty($bundle['ropComment'])) {
                $rows[] = ['Комментарий РОПа', (string) $bundle['ropComment']];
            }

            $journal = is_array($bundle['journal'] ?? null) ? $bundle['journal'] : [];
            $journalRows = [
                'learning' => 'Учебный журнал — что я понял нового',
                'success' => 'Учебный журнал — что получилось',
                'difficulty' => 'Учебный журнал — что было сложно',
                'nextSkill' => 'Учебный журнал — какой навык укрепить',
                'review1' => 'Повторение через 1 день',
                'review3' => 'Повторение через 3 дня',
                'review7' => 'Повторение через 7 дней',
            ];
            foreach ($journalRows as $field => $label) {
                $val = trim((string) ($journal[$field] ?? ''));
                $rows[] = [$label, $val !== '' ? $val : ($field === 'review1' || $field === 'review3' || $field === 'review7' ? 'Не назначено' : 'Не заполнено')];
            }
        }

        if ($lessonId === 29) {
            $rows = array_merge($rows, self::finalExamRows($bundle));
        }

        return $rows;
    }

    /**
     * @param array<string, mixed> $bundle
     * @return list<array{0: string, 1: string}>
     */
    private static function finalExamRows(array $bundle): array
    {
        $rows = [];
        $labels = [
            'finalScorePercent' => 'Оценка по критерию (%)',
            'finalEvidence' => 'Подтверждение / пояснение',
            'finalReadiness' => 'Готовность',
        ];
        foreach ($labels as $field => $prefix) {
            if (!isset($bundle[$field]) || !is_array($bundle[$field])) {
                continue;
            }
            foreach ($bundle[$field] as $n => $val) {
                $rows[] = [$prefix . ' #' . ((int) $n + 1), trim((string) $val) !== '' ? (string) $val : 'Не выбрано'];
            }
        }
        if (isset($bundle['finalDevelopmentPlan'])) {
            $rows[] = [
                'План развития',
                trim((string) $bundle['finalDevelopmentPlan']) !== '' ? (string) $bundle['finalDevelopmentPlan'] : 'Не заполнено',
            ];
        }

        return $rows;
    }

    private static function labelForAnswerKey(string $key, int $lessonId, int $index): string
    {
        if (preg_match('/^lesson_-?\d+_answer_\d+_(\d+)$/', $key, $m)) {
            return 'Практический ответ ' . ((int) $m[1] + 1);
        }

        return 'Практический ответ ' . ($index + 1);
    }

    public static function buildHtml(int $userId, int $lessonId): string
    {
        $bundle = Answer::getBundle($userId, $lessonId);
        $profile = self::loadProfile($userId);
        $title = CourseMetadata::lessonTitle($lessonId);
        $rows = self::collectRows($lessonId, $bundle);
        $studentName = trim((string) ($profile['name'] ?? ''));
        $taskRef = trim((string) ($profile['taskRef'] ?? ''));
        $date = (new \DateTimeImmutable('now'))->format('d.m.Y');
        $st = is_array($bundle) ? $bundle : [];

        $rowsHtml = '';
        if ($rows === []) {
            $rowsHtml = '<tr><td colspan="2">Ответы пока не заполнены.</td></tr>';
        } else {
            foreach ($rows as $n => $row) {
                $rowsHtml .= '<tr><td>' . ($n + 1) . '. ' . self::escape($row[0]) . '</td><td>'
                    . nl2br(self::escape($row[1]), false) . '</td></tr>';
            }
        }

        $attachmentHtml = '<p class="small">Файлы не прикреплены.</p>';
        if ($lessonId >= 0) {
            $files = Attachment::listForLesson($userId, $lessonId);
            if ($files !== []) {
                $chunks = [];
                foreach ($files as $n => $file) {
                    $size = self::formatSize((int) $file['size']);
                    $href = '/api/attachments/download/' . (int) $file['id'];
                    $chunks[] = '<div class="attachment"><b>' . ($n + 1) . '. ' . self::escape($file['original_name'])
                        . '</b> · ' . self::escape($size) . '<br><a href="' . self::escape($href) . '">Скачать вложение</a></div>';
                }
                $attachmentHtml = implode('', $chunks);
            }
        }

        $ropCommentBlock = '';
        if (!empty($st['ropComment'])) {
            $ropCommentBlock = '<div class="callout"><b>Комментарий РОПа:</b> ' . self::escape((string) $st['ropComment']) . '</div>';
        }

        return '<!doctype html><html lang="ru"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">'
            . '<title>' . self::escape($title) . ' — отчёт INSIGHTPRO</title>'
            . self::reportCss() . '</head><body>'
            . '<header class="report-header"><img class="report-logo" src="/assets/logo.webp" alt="INSIGHTPRO"><div>'
            . '<div class="report-kicker">INSIGHTPRO · КВАНТ · ОТДЕЛ ПРОДАЖ</div>'
            . '<h1>Отчёт о выполнении: ' . self::escape($title) . '</h1>'
            . '<div class="small">Индивидуальные ответы, результаты проверки и приложенные файлы</div></div></header>'
            . '<div class="meta">'
            . '<div><b>Сотрудник:</b> ' . self::escape($studentName !== '' ? $studentName : 'Не указано') . '</div>'
            . '<div><b>Дата формирования:</b> ' . self::escape($date) . '</div>'
            . '<div><b>Задача в КВАНТ:</b> ' . self::escape($taskRef !== '' ? $taskRef : 'Не указана') . '</div>'
            . '<div><b>Статус сотрудника:</b> ' . self::escape((string) ($st['studentStatus'] ?? 'Не начато')) . '</div>'
            . '<div><b>Решение РОПа:</b> ' . self::escape((string) ($st['ropStatus'] ?? 'Не рассмотрено')) . '</div>'
            . '</div>'
            . $ropCommentBlock
            . '<section><h2>Ответы и результаты</h2><table><thead><tr>'
            . '<th style="width:44%">Вопрос / задание / критерий</th><th>Ответ сотрудника</th>'
            . '</tr></thead><tbody>' . $rowsHtml . '</tbody></table></section>'
            . '<section><h2>Приложенные файлы</h2>' . $attachmentHtml . '</section>'
            . '<footer>INSIGHTPRO · Отчёт сформирован на сервере insightsales.pro. '
            . 'Ссылки на вложения работают при открытии в браузере под той же учётной записью.</footer>'
            . '</body></html>';
    }

    /** @return array{name: string, taskRef: string} */
    private static function loadProfile(int $userId): array
    {
        $stmt = \App\Database::connect()->prepare(
            'SELECT answer_data FROM answers
             WHERE user_id = :user_id AND lesson_id = -1 AND activity_key = :key LIMIT 1'
        );
        $stmt->execute(['user_id' => $userId, 'key' => Answer::PROFILE_KEY]);
        $row = $stmt->fetch();
        if (!$row) {
            return ['name' => '', 'taskRef' => ''];
        }
        $data = json_decode((string) $row['answer_data'], true);

        return is_array($data)
            ? ['name' => (string) ($data['name'] ?? ''), 'taskRef' => (string) ($data['taskRef'] ?? '')]
            : ['name' => '', 'taskRef' => ''];
    }

    public static function attachmentFilename(int $userId, int $lessonId): string
    {
        $profile = self::loadProfile($userId);
        $student = self::sanitizeFilenamePart($profile['name'] !== '' ? $profile['name'] : 'Сотрудник');
        $lesson = self::sanitizeFilenamePart(CourseMetadata::fileSlugForLesson($lessonId));

        return $student . '_' . $lesson . '_отчёт_с_ответами.html';
    }

    private static function sanitizeFilenamePart(string $value): string
    {
        $value = preg_replace('/[^\p{L}\p{N}_-]+/u', '_', $value) ?? 'report';

        return trim($value, '_') !== '' ? trim($value, '_') : 'report';
    }

    private static function formatSize(int $bytes): string
    {
        if ($bytes < 1024) {
            return $bytes . ' Б';
        }
        if ($bytes < 1024 * 1024) {
            return round($bytes / 1024, 1) . ' КБ';
        }

        return round($bytes / (1024 * 1024), 1) . ' МБ';
    }

    private static function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    private static function reportCss(): string
    {
        return '<style>
@page{size:A4;margin:16mm 15mm 18mm}*{box-sizing:border-box}body{font:12px/1.5 Arial,sans-serif;color:#1d2935;margin:0}.report-header{display:flex;align-items:center;gap:12px;border-bottom:3px solid #00bfe7;padding-bottom:12px;margin-bottom:16px}.report-logo{width:58px;height:58px;object-fit:contain;flex:none}.report-kicker{font-size:10px;letter-spacing:1px;color:#008eaf;font-weight:bold}h1{font-size:21px;color:#092746;margin:4px 0}h2{font-size:16px;color:#092746;margin:18px 0 8px}h3{font-size:14px;color:#123b5a;margin:0 0 8px}h4{font-size:12px;color:#087d9e;margin:12px 0 5px}.meta{display:grid;grid-template-columns:1fr 1fr;gap:6px 16px;margin:12px 0 18px;padding:10px;background:#f0f8fc;border:1px solid #d3e7f0}.meta div{font-size:11px}.section{border-top:1px solid #dce8ef;padding:12px 0}.callout{background:#eefaff;border-left:3px solid #00bfe7;padding:8px 10px;margin:8px 0}.taskbox{border:1px solid #dce8ef;padding:8px 10px;border-radius:7px;margin:7px 0}.answer-entry{border:1px solid #dce8ef;border-left:3px solid #00aeca;padding:8px 10px;margin:7px 0;border-radius:7px}.answer-prompt{font-weight:bold}.checkline{display:block;margin:5px 0}.small{color:#667482;font-size:10px}li{margin:4px 0}table{width:100%;border-collapse:collapse;margin:8px 0 18px;font-size:10px;table-layout:fixed}th{background:#092746;color:#fff;text-align:left;padding:8px}td{border:1px solid #ccdce6;vertical-align:top;padding:7px;white-space:normal;overflow-wrap:anywhere}tr:nth-child(even) td{background:#f4f8fb}a{color:#007eaa;overflow-wrap:anywhere}.attachment{margin:6px 0;padding:7px;border:1px solid #dce8ef;border-radius:6px}footer{margin-top:20px;border-top:1px solid #dce8ef;padding-top:8px;color:#667482;font-size:9px}@media print{.report-header{print-color-adjust:exact;-webkit-print-color-adjust:exact}th{print-color-adjust:exact;-webkit-print-color-adjust:exact}}
</style>';
    }
}