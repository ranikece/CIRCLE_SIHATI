<?php
declare(strict_types=1);

require_once __DIR__ . '/../../model/response.php';
require_once __DIR__ . '/../../model/auth.php';

$user = require_login();
$input = json_decode(file_get_contents('php://input'), true);
if (!is_array($input)) {
    json_response(['success' => false, 'message' => 'Request tidak valid.'], 400);
}

$date = trim((string) ($input['date'] ?? ''));
$title = trim((string) ($input['title'] ?? ''));
$content = trim((string) ($input['content'] ?? ''));
$mood = trim((string) ($input['mood'] ?? ''));
$moodLabel = trim((string) ($input['moodLabel'] ?? ''));

$allowedMoods = ['senang', 'tenang', 'biasa', 'sedih', 'cemas', 'marah', 'lelah'];
if ($date === '' || $title === '' || $content === '' || $mood === '') {
    json_response(['success' => false, 'message' => 'Tanggal, judul, mood, dan isi catatan wajib diisi.'], 422);
}
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
    json_response(['success' => false, 'message' => 'Format tanggal tidak valid.'], 422);
}
if (!in_array($mood, $allowedMoods, true)) {
    json_response(['success' => false, 'message' => 'Mood tidak valid.'], 422);
}

$contentHash = hash('sha256', $content);

$stmt = db()->prepare('INSERT INTO diaries (user_id, diary_date, title, content, mood, mood_label, content_hash) VALUES (:user_id, :diary_date, :title, :content, :mood, :mood_label, :content_hash)');
$stmt->execute([
    'user_id' => (int) $user['id'],
    'diary_date' => $date,
    'title' => $title,
    'content' => $content,
    'mood' => $mood,
    'mood_label' => $moodLabel ?: ucfirst($mood),
    'content_hash' => $contentHash,
]);

json_response([
    'success' => true,
    'message' => 'Catatan berhasil disimpan ke database.',
    'id' => (int) db()->lastInsertId(),
    'content_hash' => $contentHash,
]);
