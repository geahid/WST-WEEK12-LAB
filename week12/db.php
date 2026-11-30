<?php
declare(strict_types=1);
// Shared PDO connection. For API requests, failures must come back as JSON, never an HTML page.
$configFile = __DIR__ . '/config.php';
if (!is_file($configFile)) {
    http_response_code(500);
    header('Content-Type: application/json');
    exit(json_encode(['error' => 'Missing config.php (copy config.example.php).']));
}
$db = (require $configFile)['db'];
try {
    $pdo = new PDO("mysql:host={$db['host']};dbname={$db['name']};charset={$db['charset']}", $db['user'], $db['pass'], [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
} catch (PDOException $e) {
    error_log('DB connection failed: ' . $e->getMessage());
    http_response_code(500);
    header('Content-Type: application/json');
    exit(json_encode(['error' => 'Database unavailable.']));
}
unset($db, $configFile);
