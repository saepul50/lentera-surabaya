<?php
require __DIR__ . '/../config/database.php';
header('Content-Type: application/json');
if ($pdo === null) { http_response_code(503); echo json_encode(['error'=>'db']); exit; }
$pdo->exec("CREATE TABLE IF NOT EXISTS notifications (
		id INT PRIMARY KEY AUTO_INCREMENT,
		user_id INT NOT NULL,
		pengajuan_id INT,
		message TEXT,
		is_read BOOLEAN DEFAULT FALSE,
		created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
	) ENGINE=InnoDB");
$stmt = $pdo->query('SELECT * FROM notifications ORDER BY created_at DESC LIMIT 50');
$rows = $stmt ? $stmt->fetchAll() : [];
echo json_encode($rows);
