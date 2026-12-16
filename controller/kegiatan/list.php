<?php
declare(strict_types=1);

require_once __DIR__ . '/../../model/database.php';
require_once __DIR__ . '/../../model/auth.php';
require_once __DIR__ . '/../../model/response.php';

$includeAll = isset($_GET['all']) && $_GET['all'] === '1';

if ($includeAll) {
    require_admin();
    $stmt = db()->query(
        'SELECT id, title, category, event_date, date_label, start_time, end_time, time_label,
                location, mode, quota, registered_count, description, banner_class, status,
                created_at, updated_at
         FROM kegiatan
         ORDER BY event_date IS NULL, event_date ASC, id DESC'
    );
} else {
    $stmt = db()->prepare(
        'SELECT id, title, category, event_date, date_label, start_time, end_time, time_label,
                location, mode, quota, registered_count, description, banner_class, status,
                created_at, updated_at
         FROM kegiatan
         WHERE status = :status
         ORDER BY event_date IS NULL, event_date ASC, id DESC'
    );
    $stmt->execute(['status' => 'published']);
}

json_response([
    'success' => true,
    'data' => $stmt->fetchAll(),
]);
