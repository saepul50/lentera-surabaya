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
        $stmt = $pdo->prepare('SELECT * FROM jenis_surat WHERE id = ?');
        $stmt->execute([$_GET['id']]);
        echo json_encode($stmt->fetch() ?: []);
        exit;
    }
    $stmt = $pdo->query('SELECT * FROM jenis_surat ORDER BY id DESC LIMIT 200');
    echo json_encode($stmt->fetchAll());
    exit;
}

$input = json_decode(file_get_contents('php://input'), true) ?: [];
if ($method === 'POST') {
    $sql = 'INSERT INTO jenis_surat (kode, nama, deskripsi, persyaratan, is_active) VALUES (?, ?, ?, ?, ?)';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $input['kode'] ?? null,
        $input['nama'] ?? null,
        $input['deskripsi'] ?? null,
        isset($input['persyaratan']) ? json_encode($input['persyaratan']) : null,
        isset($input['is_active']) ? (int)$input['is_active'] : 1
    ]);
    echo json_encode(['id' => $pdo->lastInsertId()]);
    exit;
}

if ($method === 'PUT' || $method === 'PATCH') {
    $id = $input['id'] ?? null;
    if (!$id) { http_response_code(400); echo json_encode(['error'=>'id required']); exit; }
    $fields = [];
    $params = [];
    foreach (['kode','nama','deskripsi','persyaratan','is_active'] as $f) {
        if (isset($input[$f])) { $fields[] = "$f = ?"; $params[] = ($f === 'persyaratan') ? json_encode($input[$f]) : $input[$f]; }
    }
    if (empty($fields)) { echo json_encode(['updated'=>0]); exit; }
    $params[] = $id;
    $sql = 'UPDATE jenis_surat SET ' . implode(', ', $fields) . ' WHERE id = ?';
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    echo json_encode(['updated' => 1]);
    exit;
}

if ($method === 'DELETE') {
    $id = $_GET['id'] ?? null;
    if (!$id) { http_response_code(400); echo json_encode(['error'=>'id required']); exit; }
    $stmt = $pdo->prepare('DELETE FROM jenis_surat WHERE id = ?');
    $stmt->execute([$id]);
    echo json_encode(['deleted' => 1]);
    exit;
}

http_response_code(405);
echo json_encode(['error' => 'method not allowed']);
