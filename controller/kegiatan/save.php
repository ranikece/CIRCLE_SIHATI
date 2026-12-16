<?php
declare(strict_types=1);
require_once __DIR__ . '/../../model/database.php';
require_once __DIR__ . '/../../model/auth.php';
require_once __DIR__ . '/../../model/response.php';

require_method('POST');
require_admin();

$data = request_data();

$id = isset($data['id']) && $data['id'] !== '' ? (int)$data['id'] : null;
$title = clean_string($data['title'] ?? '');
$category = strtolower(clean_string($data['category'] ?? 'webinar'));
$eventDate = clean_string($data['event_date'] ?? '');
$dateLabel = clean_string($data['date_label'] ?? '');
$startTime = clean_string($data['start_time'] ?? '');
$endTime = clean_string($data['end_time'] ?? '');
$timeLabel = clean_string($data['time_label'] ?? '');
$location = clean_string($data['location'] ?? '');
$mode = strtolower(clean_string($data['mode'] ?? 'online'));
$quota = max(0, (int)($data['quota'] ?? 0));
$registeredCount = max(0, (int)($data['registered_count'] ?? 0));
$description = clean_string($data['description'] ?? '');
$bannerClass = clean_string($data['banner_class'] ?? 'eb-green');
$status = strtolower(clean_string($data['status'] ?? 'published'));
$image = clean_string($data['image'] ?? '');

$allowedCategories = ['webinar', 'workshop', 'seminar', 'komunitas'];
$allowedModes = ['online', 'offline', 'hybrid'];
$allowedBanners = ['eb-green', 'eb-teal', 'eb-amber', 'eb-blue', 'eb-rose', 'eb-purple'];
$allowedStatuses = ['draft', 'published'];

if ($title === '' || $description === '' || $dateLabel === '' || $timeLabel === '' || $location === '') {
    json_response([
        'success' => false,
        'message' => 'Judul, tanggal, waktu, lokasi, dan deskripsi wajib diisi.',
    ], 422);
}

if (!in_array($category, $allowedCategories, true)) {
    $category = 'webinar';
}

if (!in_array($mode, $allowedModes, true)) {
    $mode = 'online';
}

if (!in_array($bannerClass, $allowedBanners, true)) {
    $bannerClass = 'eb-green';
}

if (!in_array($status, $allowedStatuses, true)) {
    $status = 'published';
}

if ($registeredCount > $quota && $quota > 0) {
    json_response([
        'success' => false,
        'message' => 'Jumlah peserta terdaftar tidak boleh melebihi kuota.',
    ], 422);
}

$eventDate = $eventDate !== '' ? $eventDate : null;
$startTime = $startTime !== '' ? $startTime : null;
$endTime = $endTime !== '' ? $endTime : null;

if ($id) {
    $stmt = db()->prepare(
        'UPDATE kegiatan
         SET title = :title, category = :category, event_date = :event_date,
             date_label = :date_label, start_time = :start_time, end_time = :end_time,
             time_label = :time_label, location = :location, mode = :mode,
             quota = :quota, registered_count = :registered_count,
 description = :description, banner_class = :banner_class, status = :status, image = :image
         WHERE id = :id'
    );
    $stmt->execute([
        'id' => $id,
        'title' => $title,
        'category' => $category,
        'event_date' => $eventDate,
        'date_label' => $dateLabel,
        'start_time' => $startTime,
        'end_time' => $endTime,
        'time_label' => $timeLabel,
        'location' => $location,
        'mode' => $mode,
        'quota' => $quota,
        'registered_count' => $registeredCount,
        'description' => $description,
        'banner_class' => $bannerClass,
        'status' => $status,
        'image' => $image,
    ]);
} else {
    $stmt = db()->prepare(
        'INSERT INTO kegiatan
            (title, category, event_date, date_label, start_time, end_time, time_label,
             location, mode, quota, registered_count, description, banner_class, status, image)
         VALUES
            (:title, :category, :event_date, :date_label, :start_time, :end_time, :time_label,
             :location, :mode, :quota, :registered_count, :description, :banner_class, :status, :image)'
    );
    $stmt->execute([
        'title' => $title,
        'category' => $category,
        'event_date' => $eventDate,
        'date_label' => $dateLabel,
        'start_time' => $startTime,
        'end_time' => $endTime,
        'time_label' => $timeLabel,
        'location' => $location,
        'mode' => $mode,
        'quota' => $quota,
        'registered_count' => $registeredCount,
        'description' => $description,
        'banner_class' => $bannerClass,
        'status' => $status,
        'image' => $image,
    ]);
    $id = (int)db()->lastInsertId();
}

json_response([
    'success' => true,
    'message' => 'Data kegiatan berhasil disimpan.',
    'id' => $id,
]);
