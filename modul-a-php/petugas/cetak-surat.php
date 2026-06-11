<?php
/**
 * cetak-surat.php — PDF generator menggunakan DOMPDF
 * Query: ?id=<pengajuan_id>
 * Hanya petugas/admin ATAU warga pemilik pengajuan yang boleh akses.
 */
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

requireLogin();
$me = currentUser();

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if (!$id) {
    http_response_code(400);
    die('Parameter id tidak ditemukan.');
}

if (!$pdo) {
    http_response_code(503);
    die('Database tidak terhubung.');
}

// Ambil data pengajuan beserta JOIN ke jenis_surat
$stmt = $pdo->prepare("
    SELECT p.*, j.nama as nama_jenis, j.kode as kode_jenis,
           u.nama_lengkap as nama_warga, u.nik as nik_warga
    FROM pengajuan_surat p
    JOIN jenis_surat j ON p.jenis_surat_id = j.id
    JOIN users u ON p.user_id = u.id
    WHERE p.id = ?
    LIMIT 1
");
$stmt->execute([$id]);
$pengajuan = $stmt->fetch();

if (!$pengajuan) {
    http_response_code(404);
    die('Pengajuan tidak ditemukan.');
}

// Otorisasi: hanya petugas/admin atau warga pemilik
if ($me['role'] === 'warga' && $pengajuan['user_id'] != $me['id']) {
    http_response_code(403);
    die('Anda tidak memiliki izin untuk mencetak surat ini.');
}

// Hanya izinkan cetak jika status sudah selesai (kecuali petugas/admin)
if ($me['role'] === 'warga' && $pengajuan['status'] !== 'selesai') {
    http_response_code(403);
    die('Surat hanya dapat dicetak setelah berstatus Selesai.');
}

// Ambil data penduduk
$stmt2 = $pdo->prepare("SELECT * FROM penduduk WHERE id = ? LIMIT 1");
$stmt2->execute([$pengajuan['penduduk_id']]);
$penduduk = $stmt2->fetch();

if (!$penduduk) {
    http_response_code(404);
    die('Data penduduk tidak ditemukan untuk pengajuan ini.');
}

// Nomor surat unik
$noSurat = $pengajuan['kode_jenis'] . '/' . date('Y') . '/' . str_pad($pengajuan['id'], 4, '0', STR_PAD_LEFT);

// Pilih template berdasarkan kode jenis surat
$templateMap = [
    'SKD'  => __DIR__ . '/../surat/template-domisili.php',
    'SKTM' => __DIR__ . '/../surat/template-tidak-mampu.php',
];

$kode = strtoupper(trim($pengajuan['kode_jenis']));
$templateFile = $templateMap[$kode] ?? null;

// Fallback: jika kode tidak dikenal, gunakan domisili
if (!$templateFile || !file_exists($templateFile)) {
    $templateFile = __DIR__ . '/../surat/template-domisili.php';
}

// Render template ke string HTML
ob_start();
include $templateFile;
$html = ob_get_clean();

// Setup DOMPDF
$options = new Options();
$options->set('isRemoteEnabled', false);
$options->set('isPhpEnabled', false);
$options->set('defaultFont', 'Times New Roman');
$options->set('chroot', realpath(__DIR__ . '/..'));

$dompdf = new Dompdf($options);
$dompdf->loadHtml($html, 'UTF-8');
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

// Nama file PDF
$filename = 'Surat_' . $kode . '_' . str_replace(['/', ' '], '_', $pengajuan['no_pengajuan']) . '.pdf';

// Stream ke browser
$dompdf->stream($filename, ['Attachment' => false]);
exit;
