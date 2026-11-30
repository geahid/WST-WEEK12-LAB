<?php
declare(strict_types=1);

// Requires bootstrap.php first so $pdo and JSON response helpers are available.
$providedKey = $_SERVER['HTTP_X_API_KEY'] ?? '';
if (!is_string($providedKey) || $providedKey === '') {
    api_error(401, 'API key is required.');
}

$keyHash = hash('sha256', $providedKey);
$stmt = $pdo->prepare(
    'SELECT id FROM api_keys WHERE key_hash = ? AND revoked_at IS NULL LIMIT 1'
);
$stmt->execute([$keyHash]);

if (!$stmt->fetch()) {
    api_error(401, 'Invalid API key.');
}
