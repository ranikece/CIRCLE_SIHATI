<?php
declare(strict_types=1);
require_once __DIR__ . '/../../model/database.php';
require_once __DIR__ . '/../../model/auth.php';
require_once __DIR__ . '/../../model/response.php';

require_method('POST');
$admin = require_admin();

$data = request_data();

$id = isset($data['id']) && $data['id'] !== '' ? (int)$data['id'] : null;
$username = clean_string($data['username'] ?? '');
$email = strtolower(clean_string($data['email'] ?? ''));
$password = (string)($data['password'] ?? '');
$role = strtolower(clean_string($data['role'] ?? 'user'));
$status = strtolower(clean_string($data['status'] ?? 'active'));

if (strlen($username) < 3) {
    json_response([
        'success' => false,
        'message' => 'Username minimal 3 karakter.',
    ], 422);
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    json_response([
        'success' => false,
        'message' => 'Format email tidak valid.',
    ], 422);
}

if (!in_array($role, ['admin', 'user'], true)) {
    $role = 'user';
}

if (!in_array($status, ['active', 'inactive'], true)) {
    $status = 'active';
}

if (!$id && strlen($password) < 6) {
    json_response([
        'success' => false,
        'message' => 'Password user baru minimal 6 karakter.',
    ], 422);
}

if ($id && (int)$admin['id'] === $id && ($status !== 'active' || $role !== 'admin')) {
    json_response([
        'success' => false,
        'message' => 'Admin tidak dapat menurunkan role atau menonaktifkan akunnya sendiri.',
    ], 422);
}

$exists = db()->prepare('SELECT id FROM users WHERE email = :email AND id <> :id LIMIT 1');
$exists->execute([
    'email' => $email,
    'id' => $id ?: 0,
]);

if ($exists->fetch()) {
    json_response([
        'success' => false,
        'message' => 'Email sudah digunakan oleh user lain.',
    ], 409);
}

if ($id) {
    $fields = [
        'username = :username',
        'email = :email',
        'role = :role',
        'status = :status',
    ];
    $params = [
        'id' => $id,
        'username' => $username,
        'email' => $email,
        'role' => $role,
        'status' => $status,
    ];

    if ($password !== '') {
        if (strlen($password) < 6) {
            json_response([
                'success' => false,
                'message' => 'Password minimal 6 karakter.',
            ], 422);
        }
        $fields[] = 'password = :password';
        $params['password'] = password_hash($password, PASSWORD_DEFAULT);
    }

    $sql = 'UPDATE users SET ' . implode(', ', $fields) . ' WHERE id = :id';
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
} else {
    $stmt = db()->prepare(
        'INSERT INTO users (username, email, password, role, status)
         VALUES (:username, :email, :password, :role, :status)'
    );
    $stmt->execute([
        'username' => $username,
        'email' => $email,
        'password' => password_hash($password, PASSWORD_DEFAULT),
        'role' => $role,
        'status' => $status,
    ]);
    $id = (int)db()->lastInsertId();
}

json_response([
    'success' => true,
    'message' => 'Data user berhasil disimpan.',
    'id' => $id,
]);
