<?php

declare(strict_types=1);

namespace App\Support;

use App\Models\User;

final class SessionAuth
{
    public const REMEMBER_COOKIE = 'remember_token';
    private const SESSION_USER_ID = 'user_id';

    public static function id(): ?int
    {
        return isset($_SESSION[self::SESSION_USER_ID])
            ? (int) $_SESSION[self::SESSION_USER_ID]
            : null;
    }

    public static function user(): ?array
    {
        $id = self::id();
        if ($id === null) {
            return null;
        }

        return User::findById($id);
    }

    public static function check(): bool
    {
        return self::id() !== null;
    }

    public static function login(array $user, bool $remember): void
    {
        $_SESSION[self::SESSION_USER_ID] = (int) $user['id'];
        session_regenerate_id(true);

        if (!$remember) {
            User::clearRememberToken((int) $user['id']);
            self::clearRememberCookie();

            return;
        }

        $token = bin2hex(random_bytes(32));
        User::updateRememberToken((int) $user['id'], $token);
        self::setRememberCookie($token);
    }

    public static function logout(): void
    {
        $id = self::id();
        if ($id !== null) {
            User::clearRememberToken($id);
        }

        self::clearRememberCookie();
        unset($_SESSION[self::SESSION_USER_ID]);

        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }
    }

    public static function attemptRememberFromCookie(): void
    {
        if (self::check()) {
            return;
        }

        $token = $_COOKIE[self::REMEMBER_COOKIE] ?? '';
        if (!is_string($token) || strlen($token) < 32) {
            return;
        }

        $user = User::findByRememberToken($token);
        if ($user === null) {
            self::clearRememberCookie();

            return;
        }

        $_SESSION[self::SESSION_USER_ID] = (int) $user['id'];
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }
    }

    public static function setRememberCookie(string $token): void
    {
        setcookie(self::REMEMBER_COOKIE, $token, [
            'expires' => time() + 60 * 60 * 24 * 30,
            'path' => '/',
            'secure' => self::cookieSecure(),
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }

    public static function clearRememberCookie(): void
    {
        if (!isset($_COOKIE[self::REMEMBER_COOKIE])) {
            return;
        }

        setcookie(self::REMEMBER_COOKIE, '', [
            'expires' => time() - 3600,
            'path' => '/',
            'secure' => self::cookieSecure(),
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        unset($_COOKIE[self::REMEMBER_COOKIE]);
    }

    public static function cookieSecureForIni(): bool
    {
        return self::cookieSecure();
    }

    private static function cookieSecure(): bool
    {
        $env = $_ENV['COOKIE_SECURE'] ?? 'auto';
        if ($env === '1' || $env === 'true') {
            return true;
        }
        if ($env === '0' || $env === 'false') {
            return false;
        }

        return ($_ENV['APP_ENV'] ?? 'production') !== 'local';
    }
}