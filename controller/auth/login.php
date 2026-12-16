<?php
declare(strict_types=1);


require_once __DIR__ . '/../../model/database.php';
require_once __DIR__ . '/../../model/auth.php';
require_once __DIR__ . '/../../model/response.php';


require_method('POST');

$data = request_data();
$email = strtolower(clean_string($data['email'] ?? ''));
$password = (string)($data['password'] ?? '');

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
    json_response([
        'success' => false,
        'message' => 'Email atau password tidak valid.',
    ], 422);
}

$stmt = db()->prepare('SELECT id, username, email, password, role, status FROM users WHERE email = :email LIMIT 1');
$stmt->execute(['email' => $email]);
$user = $stmt->fetch();

if (!$user || !password_verify($password, $user['password'])) {
    json_response([
        'success' => false,
        'message' => 'Email atau password salah.',
    ], 401);
}

if (($user['status'] ?? '') !== 'active') {
    json_response([
        'success' => false,
        'message' => 'Akun tidak aktif. Hubungi admin.',
    ], 403);
}

auth_login($user);

json_response([
    'success' => true,
    'message' => 'Login berhasil.',
    'user' => public_user($user),
]);
