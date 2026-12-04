<?php

declare(strict_types=1);

namespace App\Models;

use App\Database;
use PDO;

final class User
{
    public static function findById(int $id): ?array
    {
        $stmt = Database::connect()->prepare(
            'SELECT id, email, phone, password_hash, role, created_at FROM users WHERE id = :id LIMIT 1'
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public static function findByEmail(string $email): ?array
    {
        $stmt = Database::connect()->prepare(
            'SELECT id, email, phone, password_hash, role, created_at FROM users WHERE email = :email LIMIT 1'
        );
        $stmt->execute(['email' => $email]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public static function findByPhone(string $phone): ?array
    {
        $stmt = Database::connect()->prepare(
            'SELECT id, email, phone, password_hash, role, created_at FROM users WHERE phone = :phone LIMIT 1'
        );
        $stmt->execute(['phone' => $phone]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public static function findByRememberToken(string $token): ?array
    {
        $stmt = Database::connect()->prepare(
            'SELECT id, email, phone, password_hash, role, created_at
             FROM users WHERE remember_token = :token LIMIT 1'
        );
        $stmt->execute(['token' => $token]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public static function create(
        ?string $email,
        ?string $phone,
        string $passwordHash,
        string $role = 'student'
    ): int {
        $pdo = Database::connect();
        $stmt = $pdo->prepare(
            'INSERT INTO users (email, phone, password_hash, role) VALUES (:email, :phone, :password_hash, :role)'
        );
        $stmt->execute([
            'email' => $email,
            'phone' => $phone,
            'password_hash' => $passwordHash,
            'role' => $role,
        ]);

        return (int) $pdo->lastInsertId();
    }

    public static function updateRememberToken(int $userId, string $token): void
    {
        $stmt = Database::connect()->prepare(
            'UPDATE users SET remember_token = :token WHERE id = :id'
        );
        $stmt->execute(['token' => $token, 'id' => $userId]);
    }

    public static function clearRememberToken(int $userId): void
    {
        $stmt = Database::connect()->prepare(
            'UPDATE users SET remember_token = NULL WHERE id = :id'
        );
        $stmt->execute(['id' => $userId]);
    }

    public static function normalizeEmail(?string $email): ?string
    {
        if ($email === null) {
            return null;
        }

        $email = mb_strtolower(trim($email));

        return $email === '' ? null : $email;
    }

    public static function normalizePhone(?string $phone): ?string
    {
        if ($phone === null) {
            return null;
        }

        $phone = trim($phone);
        if ($phone === '') {
            return null;
        }

        $digits = preg_replace('/\D+/', '', $phone);
        if ($digits === null || $digits === '') {
            return null;
        }

        if (strlen($digits) === 11 && str_starts_with($digits, '8')) {
            $digits = '7' . substr($digits, 1);
        }

        return '+' . $digits;
    }

    public static function resolveLoginIdentifier(string $login): array
    {
        $login = trim($login);
        if (str_contains($login, '@')) {
            return ['email' => self::normalizeEmail($login), 'phone' => null];
        }

        return ['email' => null, 'phone' => self::normalizePhone($login)];
    }

    public static function findByLogin(string $login): ?array
    {
        $resolved = self::resolveLoginIdentifier($login);
        if ($resolved['email'] !== null) {
            return self::findByEmail($resolved['email']);
        }
        if ($resolved['phone'] !== null) {
            return self::findByPhone($resolved['phone']);
        }

        return null;
    }

    public static function verifyPassword(array $user, string $password): bool
    {
        return password_verify($password, $user['password_hash']);
    }

    /** @return list<array<string, mixed>> */
    public static function listForAdmin(): array
    {
        $stmt = Database::connect()->query(
            'SELECT u.id, u.email, u.phone, u.role, u.created_at,
                (SELECT COUNT(*) FROM lesson_progress lp
                 WHERE lp.user_id = u.id AND lp.status = \'done\') AS done_lessons
             FROM users u
             ORDER BY u.created_at DESC, u.id DESC'
        );

        return $stmt->fetchAll();
    }

    public static function displayName(array $user): string
    {
        return (string) ($user['email'] ?? $user['phone'] ?? ('#' . ($user['id'] ?? '')));
    }
}