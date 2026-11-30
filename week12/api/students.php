<?php
declare(strict_types=1);
require __DIR__ . '/bootstrap.php';


$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $stmt = $pdo->query('SELECT id, name, email, year_level FROM students ORDER BY id');
    json_response($stmt->fetchAll());
}

if ($method === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    if (!is_array($data)) {
        api_error(400, 'Send a valid JSON object.');
    }

    $name = is_string($data['name'] ?? null) ? trim($data['name']) : '';
    $email = is_string($data['email'] ?? null) ? trim($data['email']) : '';
    $yearLevel = filter_var($data['year_level'] ?? 1, FILTER_VALIDATE_INT);

    if ($name === '') {
        api_error(400, 'Name is required.');
    }
    if (mb_strlen($name) > 100) {
        api_error(400, 'Name must be 100 characters or fewer.');
    }
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 120) {
        api_error(400, 'A valid email address is required (120 characters or fewer).');
    }
    if ($yearLevel === false || $yearLevel < 1 || $yearLevel > 5) {
        api_error(400, 'Year level must be a number from 1 to 5.');
    }

    try {
        $stmt = $pdo->prepare('INSERT INTO students (name, email, year_level) VALUES (?, ?, ?)');
        $stmt->execute([$name, $email, $yearLevel]);
        $id = (int) $pdo->lastInsertId();

        $stmt = $pdo->prepare('SELECT id, name, email, year_level FROM students WHERE id = ?');
        $stmt->execute([$id]);
        json_response($stmt->fetch(), 201);
    } catch (PDOException $e) {
        if ($e->getCode() === '23000') {
            api_error(409, 'That email is already registered.');
        }
        throw $e;
    }
}

header('Allow: GET, POST');
api_error(405, 'Method not allowed.');
