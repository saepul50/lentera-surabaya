<?php
// Create .env from .env.example if missing
$example = __DIR__ . '/../.env.example';
$dest = __DIR__ . '/../.env';
header('Content-Type: application/json');
if (!file_exists($example)) { http_response_code(404); echo json_encode(['error'=>'example not found']); exit; }
if (file_exists($dest)) { echo json_encode(['ok'=>false,'message'=>'.env already exists']); exit; }
if (!copy($example, $dest)) { http_response_code(500); echo json_encode(['error'=>'copy failed']); exit; }
echo json_encode(['ok'=>true,'message'=>'.env created from .env.example']);
