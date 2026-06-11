<?php
require __DIR__ . '/../config/database.php';
header('Content-Type: application/json');

// Load Composer autoloader if present
$autoload = __DIR__ . '/../vendor/autoload.php';
if (file_exists($autoload)) {
    require $autoload;
}

if ($pdo === null) {
    http_response_code(503);
    echo json_encode(['error' => 'database not connected']);
    exit;
}

$id = isset($_GET['id']) ? intval($_GET['id']) : null;
if (!$id) { http_response_code(400); echo json_encode(['error'=>'id required']); exit; }

$stmt = $pdo->prepare('SELECT p.*, ped.nama_lengkap AS penduduk_nama, ped.nik AS penduduk_nik, j.nama AS jenis_nama FROM pengajuan_surat p JOIN penduduk ped ON p.penduduk_id = ped.id JOIN jenis_surat j ON p.jenis_surat_id = j.id WHERE p.id = ? LIMIT 1');
$stmt->execute([$id]);
$peng = $stmt->fetch();
if (!$peng) { http_response_code(404); echo json_encode(['error'=>'not found']); exit; }

// build HTML via template
ob_start();
$pengajuan = $peng; // expose to template
include __DIR__ . '/../templates/pengajuan_template.php';
$html = ob_get_clean();

// Try using Dompdf if available
if (class_exists('\Dompdf\Dompdf')) {
    try {
        $dompdf = new \Dompdf\Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $pdf = $dompdf->output();
        header('Content-Type: application/pdf');
        header('Content-Disposition: inline; filename="pengajuan_' . $peng['no_pengajuan'] . '.pdf"');
        echo $pdf;
        exit;
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => 'pdf generation failed', 'message' => $e->getMessage()]);
        exit;
    }
}

// Dompdf not installed — return HTML or instruction
if (isset($_GET['html'])) {
    header('Content-Type: text/html; charset=utf-8');
    echo $html;
    exit;
}

http_response_code(501);
echo json_encode(['error' => 'Dompdf not installed. Run `composer require dompdf/dompdf` in modul-a-php and retry, or request ?html=1 to preview.']);
