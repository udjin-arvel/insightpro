<?php

declare(strict_types=1);

$root = dirname(__DIR__);
require $root . '/vendor/autoload.php';

Dotenv\Dotenv::createImmutable($root)->safeLoad();

$dumpPath = $root . '/dump.sql';
if (!is_readable($dumpPath)) {
    fwrite(STDERR, "dump.sql not found\n");
    exit(1);
}

$dbName = $_ENV['DB_NAME'] ?? 'insightsales';
$sql = (string) file_get_contents($dumpPath);
$sql = preg_replace('/^CREATE DATABASE IF NOT EXISTS.*?;\\s*/ms', '', $sql) ?? $sql;
$sql = preg_replace('/^USE `[^`]+`;\\s*/m', '', $sql) ?? $sql;

$host = getenv('DB_HOST') ?: ($_ENV['DB_HOST'] ?? '127.0.0.1');
$port = (int) (getenv('DB_PORT') ?: ($_ENV['DB_PORT'] ?? 3306));
$user = getenv('DB_USER') ?: ($_ENV['DB_USER'] ?? 'root');
$pass = getenv('DB_PASSWORD') ?: ($_ENV['DB_PASSWORD'] ?? '');

$dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4', $host, $port, $dbName);

try {
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
} catch (PDOException $e) {
  fwrite(STDERR, "Database connection failed ({$host}:{$port}/{$dbName}): " . $e->getMessage() . "\n");
  fwrite(STDERR, "If DB_HOST=db without Docker, set DB_HOST=127.0.0.1 in .env for OSPanel.\n");
  exit(2);
}

$pdo->exec('SET FOREIGN_KEY_CHECKS=0');

$buffer = '';
$inBlockComment = false;
foreach (explode("\n", $sql) as $line) {
    $trim = trim($line);
    if ($trim === '' || str_starts_with($trim, '--')) {
        continue;
    }
    if (str_starts_with($trim, '/*')) {
        $inBlockComment = true;
    }
    if ($inBlockComment) {
        if (str_contains($trim, '*/')) {
            $inBlockComment = false;
        }
        continue;
    }
    $buffer .= $line . "\n";
    if (!str_ends_with(rtrim($line), ';')) {
        continue;
    }
    $statement = trim($buffer);
    $buffer = '';
    if ($statement === '' || $statement === ';') {
        continue;
    }
    try {
        $pdo->exec($statement);
    } catch (PDOException $e) {
        fwrite(STDERR, "Statement failed: " . $e->getMessage() . "\n");
        fwrite(STDERR, substr($statement, 0, 200) . "...\n");
        exit(3);
    }
}

$pdo->exec('SET FOREIGN_KEY_CHECKS=1');
echo "Imported dump into {$dbName} on {$host}\n";