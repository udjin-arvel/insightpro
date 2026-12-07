<?php

declare(strict_types=1);

namespace App\Models;

use App\Database;
use PDO;

final class Answer
{
    public const BUNDLE_KEY = '__lesson_bundle__';
    public const PROFILE_KEY = '__profile__';
    public const NAVIGATOR_CARD_KEY = '__navigator_card__';
    public const KP_CARD_KEY = '__kp_card__';
    public const PEREPISKA_CARD_KEY = '__perepiska_card__';

    public static function upsert(int $userId, int $lessonId, string $activityKey, array $data): void
    {
        $json = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        $pdo = Database::connect();
        $stmt = $pdo->prepare(
            'INSERT INTO answers (user_id, lesson_id, activity_key, answer_data)
             VALUES (:user_id, :lesson_id, :activity_key, :answer_data)
             ON DUPLICATE KEY UPDATE answer_data = VALUES(answer_data), updated_at = CURRENT_TIMESTAMP'
        );
        $stmt->execute([
            'user_id' => $userId,
            'lesson_id' => $lessonId,
            'activity_key' => $activityKey,
            'answer_data' => $json,
        ]);
    }

    public static function forUser(int $userId): array
    {
        $stmt = Database::connect()->prepare(
            'SELECT lesson_id, activity_key, answer_data FROM answers WHERE user_id = :user_id'
        );
        $stmt->execute(['user_id' => $userId]);
        $rows = $stmt->fetchAll();

        $out = [];
        foreach ($rows as $row) {
            $lessonId = (int) $row['lesson_id'];
            $key = (string) $row['activity_key'];
            $data = json_decode((string) $row['answer_data'], true);
            if (!is_array($data)) {
                continue;
            }
            if (!isset($out[$lessonId])) {
                $out[$lessonId] = [];
            }
            $out[$lessonId][$key] = $data;
        }

        return $out;
    }

    public static function getBundle(int $userId, int $lessonId): ?array
    {
        $stmt = Database::connect()->prepare(
            'SELECT answer_data FROM answers
             WHERE user_id = :user_id AND lesson_id = :lesson_id AND activity_key = :activity_key LIMIT 1'
        );
        $stmt->execute([
            'user_id' => $userId,
            'lesson_id' => $lessonId,
            'activity_key' => self::BUNDLE_KEY,
        ]);
        $row = $stmt->fetch();
        if (!$row) {
            return null;
        }
        $data = json_decode((string) $row['answer_data'], true);

        return is_array($data) ? $data : null;
    }

    public static function getByKey(int $userId, int $lessonId, string $activityKey): ?array
    {
        $stmt = Database::connect()->prepare(
            'SELECT answer_data FROM answers
             WHERE user_id = :user_id AND lesson_id = :lesson_id AND activity_key = :activity_key LIMIT 1'
        );
        $stmt->execute([
            'user_id' => $userId,
            'lesson_id' => $lessonId,
            'activity_key' => $activityKey,
        ]);
        $row = $stmt->fetch();
        if (!$row) {
            return null;
        }
        $data = json_decode((string) $row['answer_data'], true);

        return is_array($data) ? $data : null;
    }

    public static function deleteAllForUser(int $userId): void
    {
        $stmt = Database::connect()->prepare(
            'DELETE FROM answers
             WHERE user_id = :user_id
               AND NOT (
                 (lesson_id = :nav_lesson AND activity_key = :nav_key)
                 OR (lesson_id = :kp_lesson AND activity_key = :kp_key)
                 OR (lesson_id = :per_lesson AND activity_key = :per_key)
               )'
        );
        $stmt->execute([
            'user_id' => $userId,
            'nav_lesson' => -2,
            'nav_key' => self::NAVIGATOR_CARD_KEY,
            'kp_lesson' => -3,
            'kp_key' => self::KP_CARD_KEY,
            'per_lesson' => -4,
            'per_key' => self::PEREPISKA_CARD_KEY,
        ]);
    }
}