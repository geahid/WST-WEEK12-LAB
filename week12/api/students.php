<?php
declare(strict_types=1);
require __DIR__ . '/bootstrap.php';
require __DIR__ . '/guard.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);
    $perPage = filter_input(INPUT_GET, 'per_page', FILTER_VALIDATE_INT);
    $page = ($page === false || $page === null || $page < 1) ? 1 : $page;
    $perPage = ($perPage === false || $perPage === null || $perPage < 1) ? 10 : min($perPage, 100);

    $total = (int) $pdo->query('SELECT COUNT(*) FROM students')->fetchColumn();
    $totalPages = max(1, (int) ceil($total / $perPage));
    $page = min($page, $totalPages);
    $offset = ($page - 1) * $perPage;

    $stmt = $pdo->prepare(
        'SELECT id, name, email, year_level FROM students ORDER BY id ASC LIMIT :limit OFFSET :offset'
    );
    $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();

    json_response([
        'data' => $stmt->fetchAll(),
        'page' => $page,
        'per_page' => $perPage,
        'total' => $total,
        'total_pages' => $totalPages,
    ]);
}

if ($method === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    if (!is_array($data)) {
        api_error(400, 'Send a valid JSON object.');
    }

    $name = is_string($data['name'] ?? null) ? trim($data['name']) : '';
    $email = is_string($data['email'] ?? null) ? trim($data['email']) : '';
    $yearLevel = filter_var($data['year_level'] ?? 1, FILTER_VALIDATE_INT);

    if ($name === '') api_error(400, 'Name is required.');
    if (mb_strlen($name) > 100) api_error(400, 'Name must be 100 characters or fewer.');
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
        if ($e->getCode() === '23000') api_error(409, 'That email is already registered.');
        throw $e;
    }
}

header('Allow: GET, POST');
api_error(405, 'Method not allowed.');
