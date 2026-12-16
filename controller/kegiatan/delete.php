<?php
declare(strict_types=1);

require_once __DIR__ . '/../../model/database.php';
require_once __DIR__ . '/../../model/auth.php';
require_once __DIR__ . '/../../model/response.php';

require_method('POST');
require_admin();

$data = request_data();
$id = (int)($data['id'] ?? 0);

if ($id <= 0) {
    json_response([
        'success' => false,
        'message' => 'ID kegiatan tidak valid.',
    ], 422);
}

$stmt = db()->prepare('DELETE FROM kegiatan WHERE id = :id');
$stmt->execute(['id' => $id]);

json_response([
    'success' => true,
    'message' => 'Data kegiatan berhasil dihapus.',
]);
