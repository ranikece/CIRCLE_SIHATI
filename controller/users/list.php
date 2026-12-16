<?php
declare(strict_types=1);
require_once __DIR__ . '/../../model/database.php';
require_once __DIR__ . '/../../model/auth.php';
require_once __DIR__ . '/../../model/response.php';

require_admin();

$stmt = db()->query(
    'SELECT id, username, email, role, status, created_at, updated_at
     FROM users
     ORDER BY created_at DESC, id DESC'
);

json_response([
    'success' => true,
    'data' => $stmt->fetchAll(),
]);
