<?php

declare(strict_types=1);

namespace App\Models;

use App\Database;

final class LessonProgress
{
    public static function forUser(int $userId): array
    {
        $stmt = Database::connect()->prepare(
            'SELECT lesson_id, status, completed_at FROM lesson_progress WHERE user_id = :user_id'
        );
        $stmt->execute(['user_id' => $userId]);
        $rows = $stmt->fetchAll();
        $map = [];
        foreach ($rows as $row) {
            $map[(int) $row['lesson_id']] = [
                'status' => (string) $row['status'],
                'completed_at' => $row['completed_at'],
            ];
        }

        return $map;
    }

    public static function setStatus(int $userId, int $lessonId, string $status): void
    {
        if (!in_array($status, ['in_progress', 'done'], true)) {
            $status = 'in_progress';
        }

        $completedAt = $status === 'done' ? date('Y-m-d H:i:s') : null;
        $pdo = Database::connect();
        $stmt = $pdo->prepare(
            'INSERT INTO lesson_progress (user_id, lesson_id, status, completed_at)
             VALUES (:user_id, :lesson_id, :status, :completed_at)
             ON DUPLICATE KEY UPDATE status = VALUES(status),
                 completed_at = CASE WHEN VALUES(status) = \'done\' THEN COALESCE(completed_at, VALUES(completed_at)) ELSE NULL END'
        );
        $stmt->execute([
            'user_id' => $userId,
            'lesson_id' => $lessonId,
            'status' => $status,
            'completed_at' => $completedAt,
        ]);
    }

    public static function syncDoneFromBundle(int $userId, int $lessonId, array $bundle): void
    {
        if ($lessonId < 0) {
            return;
        }

        $done = !empty($bundle['done']);
        $quizScore = $bundle['quizScore'] ?? null;
        $quizAnswers = $bundle['quizAnswers'] ?? null;
        if (!$done && is_numeric($quizScore) && is_array($quizAnswers)) {
            $count = count($quizAnswers);
            $passMark = ($lessonId === 0 || $lessonId === 29) ? $count : 12;
            if ($count > 0 && (int) $quizScore >= $passMark) {
                $done = true;
            }
        }

        self::setStatus($userId, $lessonId, $done ? 'done' : 'in_progress');
    }

    public static function deleteAllForUser(int $userId): void
    {
        $stmt = Database::connect()->prepare('DELETE FROM lesson_progress WHERE user_id = :user_id');
        $stmt->execute(['user_id' => $userId]);
    }

    public static function countDoneForUser(int $userId): int
    {
        $stmt = Database::connect()->prepare(
            'SELECT COUNT(*) FROM lesson_progress WHERE user_id = :user_id AND status = :status'
        );
        $stmt->execute(['user_id' => $userId, 'status' => 'done']);

        return (int) $stmt->fetchColumn();
    }
}