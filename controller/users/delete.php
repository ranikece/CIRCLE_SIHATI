<?php
declare(strict_types=1);

require_once __DIR__ . '/../../model/database.php';
require_once __DIR__ . '/../../model/auth.php';
require_once __DIR__ . '/../../model/response.php';

require_method('POST');
$admin = require_admin();

$data = request_data();
$id = (int) ($data['id'] ?? 0);

if ($id <= 0) {
    json_response([
        'success' => false,
        'message' => 'ID user tidak valid.',
    ], 422);
}

if ((int) $admin['id'] === $id) {
    json_response([
        'success' => false,
        'message' => 'Admin tidak dapat menghapus akunnya sendiri.',
    ], 422);
}

$stmt = db()->prepare('DELETE FROM users WHERE id = :id');
$stmt->execute(['id' => $id]);

json_response([
    'success' => true,
    'message' => 'Data user berhasil dihapus.',
]);
