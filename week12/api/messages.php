<?php
declare(strict_types=1);
require __DIR__ . '/bootstrap.php';
require __DIR__ . '/guard.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {          // handy for testing; phpMyAdmin insert also works
    $data = json_decode(file_get_contents('php://input'), true);
    $body = is_array($data) && is_string($data['body'] ?? null) ? trim($data['body']) : '';
    if ($body === '' || mb_strlen($body) > 500) {
        fail(400, 'body is required (up to 500 characters).');
    }
    $pdo->prepare('INSERT INTO messages (body) VALUES (?)')->execute([$body]);
    json_out(201, ['id' => (int) $pdo->lastInsertId()]);
}
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    header('Allow: GET, POST');
    fail(405, 'Method not allowed.');
}

$since = filter_input(INPUT_GET, 'since', FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
$since = $since === false || $since === null ? 0 : $since;

$stmt = $pdo->prepare('SELECT id, body, created_at FROM messages WHERE id > ? ORDER BY id LIMIT 100');
$stmt->execute([$since]);
$rows = $stmt->fetchAll();

// newest id: the last row returned, or the id the client already had (so it never goes backwards)
$newest = $rows ? (int) end($rows)['id'] : $since;
json_out(200, ['messages' => $rows, 'newest_id' => $newest]);
