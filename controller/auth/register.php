<?php
declare(strict_types=1);

require_once __DIR__ . '/../../model/database.php';
require_once __DIR__ . '/../../model/auth.php';
require_once __DIR__ . '/../../model/response.php';

require_method('POST');

$data = request_data();
$username = clean_string($data['username'] ?? '');
$email = strtolower(clean_string($data['email'] ?? ''));
$password = (string)($data['password'] ?? '');
$confirm = (string)($data['confirm_password'] ?? $data['confirm'] ?? '');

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

if (strlen($password) < 6) {
    json_response([
        'success' => false,
        'message' => 'Password minimal 6 karakter.',
    ], 422);
}

if ($password !== $confirm) {
    json_response([
        'success' => false,
        'message' => 'Password dan konfirmasi tidak sama.',
    ], 422);
}

$exists = db()->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
$exists->execute(['email' => $email]);

if ($exists->fetch()) {
    json_response([
        'success' => false,
        'message' => 'Email sudah terdaftar. Silakan masuk.',
    ], 409);
}

$stmt = db()->prepare(
    'INSERT INTO users (username, email, password, role, status)
     VALUES (:username, :email, :password, :role, :status)'
);
$stmt->execute([
    'username' => $username,
    'email' => $email,
    'password' => password_hash($password, PASSWORD_DEFAULT),
    'role' => 'user',
    'status' => 'active',
]);

$newUser = [
    'id' => (int)db()->lastInsertId(),
    'username' => $username,
    'email' => $email,
    'role' => 'user',
    'status' => 'active',
];

auth_login($newUser);

json_response([
    'success' => true,
    'message' => 'Akun berhasil dibuat.',
    'user' => public_user($newUser),
], 201);
