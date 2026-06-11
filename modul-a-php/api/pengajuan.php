<?php
require __DIR__ . '/../config/database.php';
header('Content-Type: application/json');
session_start();

if ($pdo === null) {
    http_response_code(503);
    echo json_encode(['error' => 'database not connected']);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];
// support method override via header or form field for clients that can't send PATCH/PUT easily
if (isset($_SERVER['HTTP_X_HTTP_METHOD_OVERRIDE'])) {
    $method = strtoupper($_SERVER['HTTP_X_HTTP_METHOD_OVERRIDE']);
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['_method'])) {
    $method = strtoupper($_POST['_method']);
}
if ($method === 'GET') {
    if (isset($_GET['id'])) {
        $stmt = $pdo->prepare('SELECT p.*, u.nama_lengkap as nama_warga FROM pengajuan_surat p JOIN users u ON p.user_id = u.id WHERE p.id = ?');
        $stmt->execute([$_GET['id']]);
        $row = $stmt->fetch();
        echo json_encode($row ?: []);
        exit;
    }
    // support optional filtering by user_id and limit
    $user_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : null;
    $limit = isset($_GET['limit']) ? intval($_GET['limit']) : 200;
    if ($user_id) {
        $stmt = $pdo->prepare('SELECT p.*, u.nama_lengkap as nama_warga FROM pengajuan_surat p JOIN users u ON p.user_id = u.id WHERE p.user_id = ? ORDER BY p.tanggal_pengajuan DESC LIMIT ?');
        $stmt->execute([$user_id, $limit]);
    } else {
        $stmt = $pdo->prepare('SELECT p.*, u.nama_lengkap as nama_warga FROM pengajuan_surat p JOIN users u ON p.user_id = u.id ORDER BY p.tanggal_pengajuan DESC LIMIT ?');
        $stmt->execute([$limit]);
    }
    $rows = $stmt->fetchAll();
    echo json_encode($rows);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true) ?: [];
if ($method === 'POST') {
    // Support JSON body, form-data (with or without files), or urlencoded POST
    $hasPost = !empty($_POST);
    $hasFiles = !empty($_FILES);
    $isForm = $hasPost || $hasFiles;
    $files_meta = [];

    if ($isForm) {
        // basic validation for required fields in form-data or urlencoded
        $user_id = $_POST['user_id'] ?? null;
        $penduduk_id = $_POST['penduduk_id'] ?? null;
        $jenis_surat_id = $_POST['jenis_surat_id'] ?? null;
        $keperluan = $_POST['keperluan'] ?? null;
    } else {
        $user_id = $input['user_id'] ?? null;
        $penduduk_id = $input['penduduk_id'] ?? null;
        $jenis_surat_id = $input['jenis_surat_id'] ?? null;
        $keperluan = $input['keperluan'] ?? null;
    }

    // required fields
    // if user_id not provided, try session
    if (!$user_id && isset($_SESSION['user']['id'])) {
        $user_id = $_SESSION['user']['id'];
    }

    if (!$user_id || !$penduduk_id || !$jenis_surat_id) {
        http_response_code(400);
        echo json_encode(['error' => 'user_id, penduduk_id, jenis_surat_id are required']);
        exit;
    }

    // verify referenced records exist
    $existsStmt = $pdo->prepare('SELECT COUNT(*) FROM users WHERE id = ?');
    if (!$existsStmt) { http_response_code(500); echo json_encode(['error'=>'db prepare failed']); exit; }
    if (!$pdo->prepare('SELECT 1 FROM users WHERE id = ?')->execute([$user_id])) { /* noop - keep compatibility */ }
    $u = $pdo->prepare('SELECT id FROM users WHERE id = ? LIMIT 1'); $u->execute([$user_id]); if (!$u->fetchColumn()) { http_response_code(400); echo json_encode(['error'=>'user not found']); exit; }
    $p = $pdo->prepare('SELECT id FROM penduduk WHERE id = ? LIMIT 1'); $p->execute([$penduduk_id]); if (!$p->fetchColumn()) { http_response_code(400); echo json_encode(['error'=>'penduduk not found']); exit; }
    $j = $pdo->prepare('SELECT id FROM jenis_surat WHERE id = ? LIMIT 1'); $j->execute([$jenis_surat_id]); if (!$j->fetchColumn()) { http_response_code(400); echo json_encode(['error'=>'jenis_surat not found']); exit; }

    // handle file uploads
    if ($hasFiles) {
        $uploadDir = __DIR__ . '/../uploads/berkas';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
        $allowed = ['pdf','jpg','jpeg','png'];
        $maxBytes = 5 * 1024 * 1024; // 5MB
        foreach ($_FILES as $field => $fileinfo) {
            if (is_array($fileinfo['name'])) {
                for ($i=0;$i<count($fileinfo['name']);$i++) {
                    if ($fileinfo['error'][$i] !== UPLOAD_ERR_OK) continue;
                    if ($fileinfo['size'][$i] > $maxBytes) continue;
                    $ext = strtolower(pathinfo($fileinfo['name'][$i], PATHINFO_EXTENSION));
                    if (!in_array($ext, $allowed)) continue;
                    $fn = uniqid('file_') . '.' . $ext;
                    $dest = $uploadDir . DIRECTORY_SEPARATOR . $fn;
                    if (move_uploaded_file($fileinfo['tmp_name'][$i], $dest)) {
                        $files_meta[] = ['field'=>$field,'path'=>'uploads/berkas/'.$fn,'name'=>basename($fileinfo['name'][$i]),'size'=>$fileinfo['size'][$i]];
                    }
                }
            } else {
                if ($fileinfo['error'] === UPLOAD_ERR_OK && $fileinfo['size'] <= $maxBytes) {
                    $ext = strtolower(pathinfo($fileinfo['name'], PATHINFO_EXTENSION));
                    if (!in_array($ext, $allowed)) continue;
                    $fn = uniqid('file_') . '.' . $ext;
                    $dest = $uploadDir . DIRECTORY_SEPARATOR . $fn;
                    if (move_uploaded_file($fileinfo['tmp_name'], $dest)) {
                        $files_meta[] = ['field'=>$field,'path'=>'uploads/berkas/'.$fn,'name'=>basename($fileinfo['name']),'size'=>$fileinfo['size']];
                    }
                }
            }
        }
    }

    $sql = 'INSERT INTO pengajuan_surat (no_pengajuan, user_id, penduduk_id, jenis_surat_id, keperluan, berkas_pendukung, status, catatan_petugas, petugas_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)';
    $stmt = $pdo->prepare($sql);
    $no = $input['no_pengajuan'] ?? ('LNT-' . time());
    $berkas_json = !empty($files_meta) ? json_encode($files_meta) : (isset($input['berkas_pendukung']) ? json_encode($input['berkas_pendukung']) : null);
    try {
        $stmt->execute([
            $no,
            $user_id,
            $penduduk_id,
            $jenis_surat_id,
            $keperluan,
            $berkas_json,
            $input['status'] ?? 'menunggu_rt',
            $input['catatan_petugas'] ?? null,
            $input['petugas_id'] ?? null
        ]);
        echo json_encode(['id' => $pdo->lastInsertId(), 'no_pengajuan' => $no, 'berkas' => $files_meta]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error'=>'insert failed','message'=>$e->getMessage()]);
    }
    exit;
}

if ($method === 'PATCH' || $method === 'PUT') {
    // accept JSON body or form override
    $id = $input['id'] ?? ($_POST['id'] ?? null);
    if (!$id) { http_response_code(400); echo json_encode(['error'=>'id required']); exit; }
    
    // Read input values
    $status_rt = $input['status_rt'] ?? ($_POST['status_rt'] ?? null);
    $catatan_rt = $input['catatan_rt'] ?? ($_POST['catatan_rt'] ?? null);
    $rt_id = $input['rt_id'] ?? ($_POST['rt_id'] ?? null);
    
    $status_rw = $input['status_rw'] ?? ($_POST['status_rw'] ?? null);
    $catatan_rw = $input['catatan_rw'] ?? ($_POST['catatan_rw'] ?? null);
    $rw_id = $input['rw_id'] ?? ($_POST['rw_id'] ?? null);
    
    $status = $input['status'] ?? ($_POST['status'] ?? null);
    $catatan_petugas = $input['catatan_petugas'] ?? ($_POST['catatan_petugas'] ?? null);
    $petugas_id = $input['petugas_id'] ?? ($_POST['petugas_id'] ?? null);
    
    // Auto transition status
    if ($status_rt !== null) {
        if ($status_rt === 'disetujui') {
            $status = 'menunggu_rw';
        } elseif ($status_rt === 'ditolak') {
            $status = 'ditolak';
        }
    }
    
    if ($status_rw !== null) {
        if ($status_rw === 'disetujui') {
            $status = 'menunggu'; // ready for petugas
        } elseif ($status_rw === 'ditolak') {
            $status = 'ditolak';
        }
    }
    
    $fields = [];
    $params = [];
    
    // Map variables to update
    $updates = [
        'status' => $status,
        'catatan_petugas' => $catatan_petugas,
        'petugas_id' => $petugas_id,
        'status_rt' => $status_rt,
        'catatan_rt' => $catatan_rt,
        'rt_id' => $rt_id,
        'status_rw' => $status_rw,
        'catatan_rw' => $catatan_rw,
        'rw_id' => $rw_id
    ];
    
    // Special: set timestamps if status is approved/rejected
    if ($status_rt !== null) {
        $updates['tanggal_diproses_rt'] = date('Y-m-d H:i:s');
    }
    if ($status_rw !== null) {
        $updates['tanggal_diproses_rw'] = date('Y-m-d H:i:s');
    }
    if ($status === 'diproses' || $status === 'selesai' || $status === 'ditolak') {
        if ($status === 'diproses') {
            $updates['tanggal_diproses'] = date('Y-m-d H:i:s');
        } elseif ($status === 'selesai') {
            $updates['tanggal_selesai'] = date('Y-m-d H:i:s');
        }
    }
    
    foreach ($updates as $col => $val) {
        if ($val !== null) {
            $fields[] = "$col = ?";
            $params[] = $val;
        }
    }
    
    if (empty($fields)) { echo json_encode(['updated'=>0]); exit; }
    
    $params[] = $id;
    $sql = 'UPDATE pengajuan_surat SET ' . implode(', ', $fields) . ' WHERE id = ?';
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    
    // Send notification
    $newStatus = $status;
    if ($newStatus === null) {
        // Fetch current status
        $st = $pdo->prepare('SELECT status FROM pengajuan_surat WHERE id = ?');
        $st->execute([$id]);
        $newStatus = $st->fetchColumn();
    }
    send_notification($pdo, $id, $newStatus, $petugas_id);
    
    echo json_encode(['updated' => 1, 'status' => $newStatus]);
    exit;
}

// send notification helper on status change (used by PATCH flow)
function send_notification($pdo, $pengajuan_id, $status, $petugas_id=null){
    // ensure notifications table exists
    $pdo->exec("CREATE TABLE IF NOT EXISTS notifications (
        id INT PRIMARY KEY AUTO_INCREMENT,
        user_id INT NOT NULL,
        pengajuan_id INT,
        message TEXT,
        is_read BOOLEAN DEFAULT FALSE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB");

    // get pengajuan no and user
    $stmt = $pdo->prepare('SELECT no_pengajuan, user_id FROM pengajuan_surat WHERE id = ? LIMIT 1');
    $stmt->execute([$pengajuan_id]);
    $row = $stmt->fetch();
    if (!$row) return false;
    $msg = sprintf('Pengajuan %s status berubah menjadi %s', $row['no_pengajuan'], $status);
    $ins = $pdo->prepare('INSERT INTO notifications (user_id, pengajuan_id, message) VALUES (?, ?, ?)');
    $ins->execute([$row['user_id'], $pengajuan_id, $msg]);
    return true;
}

http_response_code(405);
echo json_encode(['error' => 'method not allowed']);
