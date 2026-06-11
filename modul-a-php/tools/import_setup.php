<?php
header('Content-Type: application/json');
$host = $_GET['host'] ?? '127.0.0.1';
$user = $_GET['user'] ?? 'root';
$pass = $_GET['pass'] ?? '';
$file = realpath(__DIR__ . '/../../setup.sql');
if (!$file || !file_exists($file)) {
    echo json_encode(['ok'=>false,'error'=>'setup.sql not found at ' . __DIR__ . '/../setup.sql']);
    exit;
}
$sql = file_get_contents($file);
$mysqli = new mysqli($host, $user, $pass);
if ($mysqli->connect_errno) {
    echo json_encode(['ok'=>false,'error'=>'Connect error: '.$mysqli->connect_error]);
    exit;
}
$multi = $mysqli->multi_query($sql);
if (!$multi) {
    echo json_encode(['ok'=>false,'error'=>'Multi query failed: '.$mysqli->error]);
    exit;
}
// drain results
do { if ($res = $mysqli->store_result()) { $res->free(); } } while ($mysqli->more_results() && $mysqli->next_result());
echo json_encode(['ok'=>true,'message'=>'setup.sql executed (check DB state)']);
