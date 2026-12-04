<?php

declare(strict_types=1);

/**
 * Создание или сброс пароля администратора.
 * Пример: php bin/create-admin.php admin@insightsales.pro "SecretPass1"
 */

require dirname(__DIR__) . '/vendor/autoload.php';

$root = dirname(__DIR__);
if (is_readable($root . '/.env')) {
    Dotenv\Dotenv::createImmutable($root)->safeLoad();
}

use App\Database;
use App\Models\User;

$email = User::normalizeEmail($argv[1] ?? null);
$password = $argv[2] ?? '';

if ($email === null || $password === '') {
    fwrite(STDERR, "Usage: php bin/create-admin.php <email> <password>\n");
    exit(1);
}

if (strlen($password) < 8) {
    fwrite(STDERR, "Password must be at least 8 characters.\n");
    exit(1);
}

$hash = password_hash($password, PASSWORD_DEFAULT);
$pdo = Database::connect();

$existing = User::findByEmail($email);
if ($existing !== null) {
    $stmt = $pdo->prepare('UPDATE users SET password_hash = :hash, role = :role WHERE id = :id');
    $stmt->execute(['hash' => $hash, 'role' => 'admin', 'id' => $existing['id']]);
    echo "Admin updated: {$email} (id {$existing['id']})\n";
    exit(0);
}

$id = User::create($email, null, $hash, 'admin');
echo "Admin created: {$email} (id {$id})\n";