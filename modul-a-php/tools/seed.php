<?php
require __DIR__ . '/../config/database.php';
header('Content-Type: application/json');

if ($pdo === null) {
    http_response_code(503);
    echo json_encode(['error' => 'database not connected']);
    exit;
}

try {
    $pdo->beginTransaction();

    // determine a user id to associate with sample data
    $userId = $pdo->query('SELECT id FROM users LIMIT 1')->fetchColumn();
    if (!$userId) {
        $pdo->prepare('INSERT INTO users (nik, nama_lengkap, email, password, no_hp, role) VALUES (?, ?, ?, ?, ?, ?)')
            ->execute(['3200000000000003','User Demo','user@lentera.test',password_hash('password', PASSWORD_BCRYPT),'081234567892','warga']);
        $userId = $pdo->lastInsertId();
    }

    // create sample penduduk
    $pendudukStmt = $pdo->prepare('INSERT INTO penduduk (nik, nama_lengkap, tempat_lahir, tanggal_lahir, jenis_kelamin, agama, status_perkawinan, pekerjaan, alamat, rt, rw, kelurahan, kecamatan, kota, user_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');

    $penduduks = [
        ['3200000000000004','Penduduk Satu','Surabaya','1985-05-10','L','Islam','Kawin','Wiraswasta','Jl Contoh 1','01','02','Kelurahan A','Kecamatan A','Surabaya',$userId],
        ['3200000000000005','Penduduk Dua','Surabaya','1992-08-21','P','Kristen','Belum Kawin','Pelajar','Jl Contoh 2','02','03','Kelurahan B','Kecamatan B','Surabaya',$userId]
    ];

    $pendudukIds = [];
    foreach ($penduduks as $p) {
        $pendudukStmt->execute($p);
        $pendudukIds[] = $pdo->lastInsertId();
    }

    // create sample pengajuan for first penduduk
    $pengajuanStmt = $pdo->prepare('INSERT INTO pengajuan_surat (no_pengajuan, user_id, penduduk_id, jenis_surat_id, keperluan, berkas_pendukung, status) VALUES (?, ?, ?, ?, ?, ?, ?)');

    $pengajuans = [
        ['LNT-SAMPLE-1', $userId, $pendudukIds[0], 1, 'Contoh pengajuan 1', null, 'menunggu'],
        ['LNT-SAMPLE-2', $userId, $pendudukIds[1], 2, 'Contoh pengajuan 2', null, 'diproses']
    ];

    foreach ($pengajuans as $pj) {
        $pengajuanStmt->execute($pj);
    }

    $pdo->commit();
    echo json_encode(['status'=>'ok','penduduk_ids'=>$pendudukIds]);
} catch (Exception $e) {
    $pdo->rollBack();
    http_response_code(500);
    echo json_encode(['error'=>$e->getMessage()]);
}
