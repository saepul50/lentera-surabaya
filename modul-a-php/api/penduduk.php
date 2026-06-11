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
        $stmt = $pdo->prepare('SELECT * FROM penduduk WHERE id = ?');
        $stmt->execute([$_GET['id']]);
        echo json_encode($stmt->fetch() ?: []);
        exit;
    }
    $stmt = $pdo->query('SELECT * FROM penduduk ORDER BY id DESC LIMIT 500');
    echo json_encode($stmt->fetchAll());
    exit;
}

$input = json_decode(file_get_contents('php://input'), true) ?: [];
if ($method === 'POST') {
    $sql = 'INSERT INTO penduduk (nik, nama_lengkap, tempat_lahir, tanggal_lahir, jenis_kelamin, agama, status_perkawinan, pekerjaan, alamat, rt, rw, kelurahan, kecamatan, kota, user_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $input['nik'] ?? null,
        $input['nama_lengkap'] ?? null,
        $input['tempat_lahir'] ?? null,
        $input['tanggal_lahir'] ?? null,
        $input['jenis_kelamin'] ?? null,
        $input['agama'] ?? null,
        $input['status_perkawinan'] ?? null,
        $input['pekerjaan'] ?? null,
        $input['alamat'] ?? null,
        $input['rt'] ?? null,
        $input['rw'] ?? null,
        $input['kelurahan'] ?? null,
        $input['kecamatan'] ?? null,
        $input['kota'] ?? null,
        $input['user_id'] ?? null
    ]);
    echo json_encode(['id' => $pdo->lastInsertId()]);
    exit;
}

if ($method === 'PUT' || $method === 'PATCH') {
    $id = $input['id'] ?? null;
    if (!$id) { http_response_code(400); echo json_encode(['error'=>'id required']); exit; }
    $fields = [];
    $params = [];
    $cols = ['nik','nama_lengkap','tempat_lahir','tanggal_lahir','jenis_kelamin','agama','status_perkawinan','pekerjaan','alamat','rt','rw','kelurahan','kecamatan','kota','user_id'];
    foreach ($cols as $c) {
        if (isset($input[$c])) { $fields[] = "$c = ?"; $params[] = $input[$c]; }
    }
    if (empty($fields)) { echo json_encode(['updated'=>0]); exit; }
    $params[] = $id;
    $sql = 'UPDATE penduduk SET ' . implode(', ', $fields) . ' WHERE id = ?';
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    echo json_encode(['updated' => 1]);
    exit;
}

if ($method === 'DELETE') {
    $id = $_GET['id'] ?? null;
    if (!$id) { http_response_code(400); echo json_encode(['error'=>'id required']); exit; }
    $stmt = $pdo->prepare('DELETE FROM penduduk WHERE id = ?');
    $stmt->execute([$id]);
    echo json_encode(['deleted' => 1]);
    exit;
}

http_response_code(405);
echo json_encode(['error' => 'method not allowed']);
