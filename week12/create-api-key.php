<?php
declare(strict_types=1);
require __DIR__ . '/api/bootstrap.php';

// Run once through localhost, copy the key, then DELETE this file.
$key = bin2hex(random_bytes(32));
$hash = hash('sha256', $key);
$stmt = $pdo->prepare('INSERT INTO api_keys (label, key_hash) VALUES (?, ?)');
$stmt->execute(['My local Week 12 key', $hash]);

json_response([
    'api_key' => $key,
    'warning' => 'Copy this key now. It is not stored in plain text. Delete create-api-key.php immediately.',
], 201);
