<?php
// Simple script to create the smart_tree_db database using PDO.
// Reads credentials from .env if available, else defaults to root/no password.

function env_read($key, $default = null) {
    $envFile = __DIR__ . '/../.env';
    if (!is_file($envFile)) return $default;
    foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        if (str_starts_with($line, '#')) continue;
        if (!str_contains($line, '=')) continue;
        [$k, $v] = array_map('trim', explode('=', $line, 2));
        $v = trim($v, "\"'");
        if ($k === $key) return $v;
    }
    return $default;
}

$host = env_read('DB_HOST', '127.0.0.1');
$port = env_read('DB_PORT', '3306');
$user = env_read('DB_USERNAME', 'root');
$pass = env_read('DB_PASSWORD', '');
$name = env_read('DB_DATABASE', 'smart_tree_db');

try {
    $dsn = "mysql:host={$host};port={$port}";
    $pdo = new PDO($dsn, $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$name}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    fwrite(STDOUT, "Database '{$name}' ensured.\n");
    exit(0);
} catch (Throwable $e) {
    fwrite(STDERR, "DB create failed: " . $e->getMessage() . "\n");
    exit(1);
}
