<?php

declare(strict_types=1);

namespace App\Models;

use App\Database;

final class Attachment
{
    public static function findById(int $id): ?array
    {
        $stmt = Database::connect()->prepare(
            'SELECT id, user_id, lesson_id, original_name, stored_name, mime_type, size, created_at
             FROM attachments WHERE id = :id LIMIT 1'
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public static function listForUser(int $userId): array
    {
        $stmt = Database::connect()->prepare(
            'SELECT id, lesson_id, original_name, mime_type, size, created_at
             FROM attachments WHERE user_id = :user_id ORDER BY lesson_id, created_at ASC, id ASC'
        );
        $stmt->execute(['user_id' => $userId]);

        return $stmt->fetchAll();
    }

    public static function listForLesson(int $userId, int $lessonId): array
    {
        $stmt = Database::connect()->prepare(
            'SELECT id, lesson_id, original_name, mime_type, size, created_at
             FROM attachments
             WHERE user_id = :user_id AND lesson_id = :lesson_id
             ORDER BY created_at ASC, id ASC'
        );
        $stmt->execute(['user_id' => $userId, 'lesson_id' => $lessonId]);

        return $stmt->fetchAll();
    }

    public static function countForLesson(int $userId, int $lessonId): int
    {
        $stmt = Database::connect()->prepare(
            'SELECT COUNT(*) FROM attachments WHERE user_id = :user_id AND lesson_id = :lesson_id'
        );
        $stmt->execute(['user_id' => $userId, 'lesson_id' => $lessonId]);

        return (int) $stmt->fetchColumn();
    }

    public static function create(
        int $userId,
        int $lessonId,
        string $originalName,
        string $storedName,
        string $mimeType,
        int $size
    ): int {
        $pdo = Database::connect();
        $stmt = $pdo->prepare(
            'INSERT INTO attachments (user_id, lesson_id, original_name, stored_name, mime_type, size)
             VALUES (:user_id, :lesson_id, :original_name, :stored_name, :mime_type, :size)'
        );
        $stmt->execute([
            'user_id' => $userId,
            'lesson_id' => $lessonId,
            'original_name' => $originalName,
            'stored_name' => $storedName,
            'mime_type' => $mimeType,
            'size' => $size,
        ]);

        return (int) $pdo->lastInsertId();
    }

    public static function deleteById(int $id, int $userId): bool
    {
        $stmt = Database::connect()->prepare(
            'DELETE FROM attachments WHERE id = :id AND user_id = :user_id'
        );
        $stmt->execute(['id' => $id, 'user_id' => $userId]);

        return $stmt->rowCount() > 0;
    }
}