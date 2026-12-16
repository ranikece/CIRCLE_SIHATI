<?php
declare(strict_types=1);

require_once __DIR__ . '/../../model/auth.php';
require_once __DIR__ . '/../../model/response.php';

auth_logout();

json_response([
    'success' => true,
    'message' => 'Logout berhasil.',
]);
