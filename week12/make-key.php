<?php
// Command line only:  C:\xampp\php\php.exe make-key.php
if (PHP_SAPI !== 'cli') { http_response_code(403); exit('Command line only.'); }
require __DIR__ . '/db.php';
$key = bin2hex(random_bytes(32));                       // 64 hex chars from the OS's secure random source
$pdo->prepare('INSERT INTO api_keys (api_key, user_id) VALUES (?, ?)')->execute([$key, 1]);
echo "Your API key (copy it now, it is not shown again):\n$key\n";
