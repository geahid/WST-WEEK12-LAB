<?php
declare(strict_types=1);
require __DIR__ . '/bootstrap.php';
require __DIR__ . '/guard.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($id === false || $id === null || $id < 1) {
    api_error(400, 'A valid student id is required.');
}

$stmt = $pdo->prepare('SELECT id, name, email, year_level FROM students WHERE id = ?');
$stmt->execute([$id]);
$student = $stmt->fetch();

if (!$student) api_error(404, 'Student not found.');
json_response($student);
