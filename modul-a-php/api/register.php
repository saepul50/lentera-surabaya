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
$nik = $input['nik'] ?? null;
$nama = $input['nama_lengkap'] ?? ($input['nama'] ?? null);
$email = $input['email'] ?? null;
$password = $input['password'] ?? null;
$no_hp = $input['no_hp'] ?? null;

if (!$nik || !$nama || !$email || !$password) {
    http_response_code(400);
    echo json_encode(['error' => 'nik, nama_lengkap, email, password required']);
    exit;
}

// basic uniqueness checks
$stmt = $pdo->prepare('SELECT id FROM users WHERE nik = ? OR email = ? LIMIT 1');
$stmt->execute([$nik, $email]);
if ($stmt->fetch()) {
    http_response_code(409);
    echo json_encode(['error' => 'nik or email already registered']);
    exit;
}

$pwHash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $pdo->prepare('INSERT INTO users (nik, nama_lengkap, email, password, no_hp) VALUES (?, ?, ?, ?, ?)');
$stmt->execute([$nik, $nama, $email, $pwHash, $no_hp]);
$id = $pdo->lastInsertId();

// create session
$_SESSION['user'] = ['id' => $id, 'nik' => $nik, 'nama_lengkap' => $nama, 'email' => $email];

echo json_encode(['id' => $id, 'user' => $_SESSION['user']]);
