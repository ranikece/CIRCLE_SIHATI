<?php
declare(strict_types=1);

require_once __DIR__ . '/../../model/auth.php';
require_once __DIR__ . '/../../model/response.php';

$user = current_user();

json_response([
    'success' => true,
    'authenticated' => $user !== null,
    'user' => $user,
    'timeout_seconds' => session_timeout_seconds(),
]);
