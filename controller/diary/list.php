<?php
declare(strict_types=1);

require_once __DIR__ . '/../../model/response.php';
require_once __DIR__ . '/../../model/auth.php';

$user = require_login();

$stmt = db()->prepare('SELECT id, diary_date, title, content, mood, mood_label, content_hash, created_at FROM diaries WHERE user_id = :user_id ORDER BY diary_date DESC, id DESC');
$stmt->execute(['user_id' => (int) $user['id']]);

json_response([
    'success' => true,
    'data' => $stmt->fetchAll(),
]);
