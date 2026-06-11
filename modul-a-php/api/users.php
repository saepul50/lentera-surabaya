<?php
require __DIR__ . '/../config/database.php';
header('Content-Type: application/json');

if ($pdo === null) {
    http_response_code(503);
    echo json_encode(['error' => 'database not connected']);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];
if ($method === 'GET') {
    if (isset($_GET['id'])) {
        $stmt = $pdo->prepare('SELECT id, nik, nama_lengkap, email, role FROM users WHERE id = ?');
        $stmt->execute([$_GET['id']]);
        $row = $stmt->fetch();
        echo json_encode($row ?: []);
        exit;
    }
    $stmt = $pdo->query('SELECT id, nik, nama_lengkap, email, role FROM users ORDER BY id DESC LIMIT 200');
    $rows = $stmt->fetchAll();
    echo json_encode($rows);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true) ?: [];
if ($method === 'POST') {
    $sql = 'INSERT INTO users (nik, nama_lengkap, email, password, no_hp, role) VALUES (?, ?, ?, ?, ?, ?)';
    $stmt = $pdo->prepare($sql);
    $pw = isset($input['password']) ? password_hash($input['password'], PASSWORD_DEFAULT) : password_hash('password', PASSWORD_DEFAULT);
    $stmt->execute([
        $input['nik'] ?? null,
        $input['nama_lengkap'] ?? null,
        $input['email'] ?? null,
        $pw,
        $input['no_hp'] ?? null,
        $input['role'] ?? 'warga'
    ]);
    echo json_encode(['id' => $pdo->lastInsertId()]);
    exit;
}

if ($method === 'DELETE') {
    $id = $_GET['id'] ?? null;
    if (!$id) { http_response_code(400); echo json_encode(['error'=>'id required']); exit; }
    $stmt = $pdo->prepare('DELETE FROM users WHERE id = ?');
    $stmt->execute([$id]);
    echo json_encode(['deleted' => 1]);
    exit;
}

// Basic PUT handler for updating (expects JSON body including id)
if ($method === 'PUT' || $method === 'PATCH') {
    $id = $input['id'] ?? null;
    if (!$id) { http_response_code(400); echo json_encode(['error'=>'id required']); exit; }
    $fields = [];
    $params = [];
    foreach (['nik','nama_lengkap','email','no_hp','role'] as $f) {
        if (isset($input[$f])) { $fields[] = "$f = ?"; $params[] = $input[$f]; }
    }
    if (isset($input['password'])) { $fields[] = "password = ?"; $params[] = password_hash($input['password'], PASSWORD_DEFAULT); }
    if (empty($fields)) { echo json_encode(['updated'=>0]); exit; }
    $params[] = $id;
    $sql = 'UPDATE users SET ' . implode(', ', $fields) . ' WHERE id = ?';
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    echo json_encode(['updated' => 1]);
    exit;
}

http_response_code(405);
echo json_encode(['error' => 'method not allowed']);
