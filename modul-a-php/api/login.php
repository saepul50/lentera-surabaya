<?php
require __DIR__ . '/../config/database.php';
header('Content-Type: application/json');
session_start();

if ($pdo === null) {
    http_response_code(503);
    echo json_encode(['error' => 'database not connected']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true) ?: [];
$identity = $input['identity'] ?? null; // nik or email
$password = $input['password'] ?? null;

if (!$identity || !$password) {
    http_response_code(400);
    echo json_encode(['error' => 'identity and password required']);
    exit;
}

$stmt = $pdo->prepare('SELECT id, nik, nama_lengkap, email, password, role FROM users WHERE nik = ? OR email = ? LIMIT 1');
$stmt->execute([$identity, $identity]);
$user = $stmt->fetch();
if (!$user) { http_response_code(401); echo json_encode(['error' => 'invalid credentials']); exit; }

if (!password_verify($password, $user['password'])) { http_response_code(401); echo json_encode(['error' => 'invalid credentials']); exit; }

// set session
unset($user['password']);
$_SESSION['user'] = $user;

echo json_encode(['user' => $user]);
