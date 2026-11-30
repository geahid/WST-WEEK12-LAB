<?php
declare(strict_types=1);
// Lesson 2 Task 1. Require AFTER bootstrap.php. No valid key -> 401 and nothing else runs.
$GUARD_ENABLED = true;   // set false ONLY to repeat Lesson 1's open-endpoint tests

if ($GUARD_ENABLED) {
    $header = $_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '';
    if ($header === '' && function_exists('getallheaders')) {
        $all = array_change_key_case(getallheaders(), CASE_LOWER);
        $header = $all['authorization'] ?? '';
    }
    if (!preg_match('/^Bearer ([a-f0-9]{64})$/', trim($header), $m)) {
        header('WWW-Authenticate: Bearer');
        fail(401, 'Unauthorized');            // body has an error only - no student data
    }
    $stmt = $pdo->prepare('SELECT user_id FROM api_keys WHERE api_key = ? AND revoked_at IS NULL');
    $stmt->execute([$m[1]]);
    if ($stmt->fetch() === false) {
        header('WWW-Authenticate: Bearer');
        fail(401, 'Unauthorized');
    }
}
