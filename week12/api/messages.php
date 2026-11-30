<?php
declare(strict_types=1);
require __DIR__ . '/bootstrap.php';
require __DIR__ . '/guard.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    header('Allow: GET');
    api_error(405, 'Method not allowed.');
}

$since = filter_input(INPUT_GET, 'since', FILTER_VALIDATE_INT);
if ($since === false || $since === null || $since < 0) {
    api_error(400, 'since must be a non-negative message id.');
}

$stmt = $pdo->prepare(
    'SELECT id, sender, body, created_at FROM messages WHERE id > ? ORDER BY id ASC LIMIT 100'
);
$stmt->execute([$since]);
$data = $stmt->fetchAll();
$newestId = $data ? (int) $data[count($data) - 1]['id'] : $since;

json_response([
    'data' => $data,
    'newest_id' => $newestId,
]);
