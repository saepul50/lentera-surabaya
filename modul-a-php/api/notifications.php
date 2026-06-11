<?php
require __DIR__ . '/../config/database.php';
header('Content-Type: application/json');

if ($pdo === null) {
    http_response_code(503);
    echo json_encode(['error' => 'database not connected']);
    exit;
}

// ensure table exists for older imports
$pdo->exec("CREATE TABLE IF NOT EXISTS notifications (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    pengajuan_id INT,
    message TEXT,
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB");

$method = $_SERVER['REQUEST_METHOD'];
if ($method === 'GET') {
    $user_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : null;
    if (!$user_id) { http_response_code(400); echo json_encode(['error'=>'user_id required']); exit; }
    $stmt = $pdo->prepare('SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT 200');
    $stmt->execute([$user_id]);
    echo json_encode($stmt->fetchAll());
    exit;
}

if ($method === 'PATCH') {
    $input = json_decode(file_get_contents('php://input'), true) ?: [];
    $id = $input['id'] ?? null;
    $setRead = isset($input['is_read']) ? (bool)$input['is_read'] : null;
    if (!$id || $setRead === null) { http_response_code(400); echo json_encode(['error'=>'id and is_read required']); exit; }
    $stmt = $pdo->prepare('UPDATE notifications SET is_read = ? WHERE id = ?');
    $stmt->execute([$setRead, $id]);
    echo json_encode(['updated' => 1]);
    exit;
}

http_response_code(405);
echo json_encode(['error'=>'method not allowed']);
