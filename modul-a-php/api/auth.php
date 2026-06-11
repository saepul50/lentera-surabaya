<?php
// Simple HMAC token generator for demo authentication
header('Content-Type: application/json');
require __DIR__ . '/../config/database.php';

$input = json_decode(file_get_contents('php://input'), true) ?: [];
$id = $input['id'] ?? ($input['userId'] ?? null);
$nama = $input['nama'] ?? 'Demo User';
$role = $input['role'] ?? 'warga';

if (!$id) {
    http_response_code(400);
    echo json_encode(['error' => 'id required']);
    exit;
}

$secret = getenv('JWT_SECRET') ?: 'change_me';
$payload = ['id' => $id, 'nama' => $nama, 'role' => $role];
$payloadJson = json_encode($payload);
$payloadB64 = base64_encode($payloadJson);
$signature = hash_hmac('sha256', $payloadB64, $secret);
$token = $payloadB64 . '.' . $signature;

echo json_encode(['token' => $token, 'user' => $payload]);
