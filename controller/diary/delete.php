<?php
declare(strict_types=1);

require_once __DIR__ . '/../../model/response.php';
require_once __DIR__ . '/../../model/auth.php';

$user = require_login();
$input = json_decode(file_get_contents('php://input'), true);
if (!is_array($input)) {
    json_response(['success' => false, 'message' => 'Request tidak valid.'], 400);
}

$id = (int) ($input['id'] ?? 0);
if ($id <= 0) {
    json_response(['success' => false, 'message' => 'ID catatan tidak valid.'], 422);
}

$stmt = db()->prepare('DELETE FROM diaries WHERE id = :id AND user_id = :user_id');
$stmt->execute(['id' => $id, 'user_id' => (int) $user['id']]);

json_response([
    'success' => true,
    'message' => $stmt->rowCount() ? 'Catatan dihapus.' : 'Catatan tidak ditemukan.',
]);
