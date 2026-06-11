<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole(['petugas', 'admin']);

$pageTitle = 'Dashboard Petugas';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
require_once __DIR__ . '/../config/database.php';
$user = currentUser();

// Generate auth token for chat (Modul B)
$secret = getenv('JWT_SECRET') ?: 'change_me';
$payload = ['id' => $user['id'], 'nama' => $user['nama_lengkap'], 'role' => 'petugas'];
$payloadJson = json_encode($payload);
$payloadB64 = base64_encode($payloadJson);
$signature = hash_hmac('sha256', $payloadB64, $secret);
$chatToken = $payloadB64 . '.' . $signature;

// Fetch stats of letters
$menungguCount = 0;
$diprosesCount = 0;
$selesaiCount = 0;
$ditolakCount = 0;
$recentSubmissions = [];

if ($pdo) {
    try {
        $stmt = $pdo->query("SELECT status, COUNT(*) as qty FROM pengajuan_surat GROUP BY status");
        $stats = $stmt->fetchAll();
        foreach ($stats as $s) {
            if ($s['status'] === 'menunggu') $menungguCount = $s['qty'];
            if ($s['status'] === 'diproses') $diprosesCount = $s['qty'];
            if ($s['status'] === 'selesai') $selesaiCount = $s['qty'];
            if ($s['status'] === 'ditolak') $ditolakCount = $s['qty'];
        }

        // Fetch 5 latest pending/incoming pengajuan
        $stmt = $pdo->query("
            SELECT p.*, u.nama_lengkap as nama_warga, j.nama as nama_surat 
            FROM pengajuan_surat p 
            JOIN users u ON p.user_id = u.id
            JOIN jenis_surat j ON p.jenis_surat_id = j.id 
            WHERE p.status = 'menunggu'
            ORDER BY p.tanggal_pengajuan DESC 
            LIMIT 5
        ");
        $recentSubmissions = $stmt->fetchAll();
    } catch (Exception $e) {
        error_log("Failed to fetch dashboard info: " . $e->getMessage());
    }
}
?>

<div class="container py-5">
  <div class="row">
    <!-- Main Content -->
    <div class="col-lg-8">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
          <h2 class="fw-bold mb-1">Panel Petugas Kelurahan</h2>
          <p class="text-muted mb-0">Verifikasi berkas persyaratan dan update status pengajuan warga.</p>
        </div>
      </div>

      <!-- Stats row -->
      <div class="row g-3 mb-5">
        <div class="col-md-3">
          <div class="card p-3 bg-white border-start border-warning border-4 shadow-sm">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <h6 class="text-muted text-uppercase small font-heading mb-1" style="font-size:0.75rem;">Menunggu</h6>
                <h3 class="fw-bold mb-0 text-dark"><?= $menungguCount ?></h3>
              </div>
              <div class="bg-warning-subtle text-warning p-2.5 rounded-circle">
                <i class="fa-solid fa-hourglass-half fs-5"></i>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card p-3 bg-white border-start border-primary border-4 shadow-sm">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <h6 class="text-muted text-uppercase small font-heading mb-1" style="font-size:0.75rem;">Diproses</h6>
                <h3 class="fw-bold mb-0 text-dark"><?= $diprosesCount ?></h3>
              </div>
              <div class="bg-primary-subtle text-primary p-2.5 rounded-circle">
                <i class="fa-solid fa-spinner fs-5"></i>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card p-3 bg-white border-start border-success border-4 shadow-sm">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <h6 class="text-muted text-uppercase small font-heading mb-1" style="font-size:0.75rem;">Selesai</h6>
                <h3 class="fw-bold mb-0 text-dark"><?= $selesaiCount ?></h3>
              </div>
              <div class="bg-success-subtle text-success p-2.5 rounded-circle">
                <i class="fa-solid fa-check-double fs-5"></i>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card p-3 bg-white border-start border-danger border-4 shadow-sm">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <h6 class="text-muted text-uppercase small font-heading mb-1" style="font-size:0.75rem;">Ditolak</h6>
                <h3 class="fw-bold mb-0 text-dark"><?= $ditolakCount ?></h3>
              </div>
              <div class="bg-danger-subtle text-danger p-2.5 rounded-circle">
                <i class="fa-solid fa-circle-xmark fs-5"></i>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Pending Submissions Card -->
      <div class="card shadow-sm mb-4">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
          <h5 class="fw-bold text-dark mb-0"><i class="fa-solid fa-bell text-warning me-2"></i> Pengajuan Perlu Verifikasi</h5>
          <a href="<?= baseUrl('petugas/kelola-pengajuan.php') ?>" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
        </div>
        <div class="card-body p-0">
          <?php if (empty($recentSubmissions)): ?>
            <div class="text-center py-5">
              <i class="fa-regular fa-circle-check fs-1 text-success mb-3"></i>
              <p class="text-muted mb-0">Semua pengajuan telah diproses! Kerja bagus.</p>
            </div>
          <?php else: ?>
            <div class="table-responsive">
              <table class="table align-middle mb-0">
                <thead class="table-light">
                  <tr>
                    <th class="ps-4">No. Tiket</th>
                    <th>Nama Pemohon</th>
                    <th>Jenis Surat</th>
                    <th>Tanggal Masuk</th>
                    <th class="pe-4">Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($recentSubmissions as $row): ?>
                    <tr>
                      <td class="ps-4 fw-medium text-dark"><?= htmlspecialchars($row['no_pengajuan']) ?></td>
                      <td class="fw-semibold"><?= htmlspecialchars($row['nama_warga']) ?></td>
                      <td><?= htmlspecialchars($row['nama_surat']) ?></td>
                      <td><?= date('d-m-Y H:i', strtotime($row['tanggal_pengajuan'])) ?></td>
                      <td class="pe-4">
                        <a href="<?= baseUrl('petugas/detail-pengajuan.php?id=' . $row['id']) ?>" class="btn btn-sm btn-primary">Verifikasi</a>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <!-- Right Column -->
    <div class="col-lg-4">
      <div class="card shadow-sm p-4 bg-white mb-4">
        <h5 class="fw-bold mb-3 text-dark"><i class="fa-solid fa-comments text-primary me-2"></i> Konsol Chat Layanan</h5>
        <p class="text-muted small">Pantau ruang chat warga yang sedang online dan butuh bantuan administrasi.</p>
        <button class="btn btn-primary w-100 py-2.5" id="btnOpenChatMonitor">
          <i class="fa-solid fa-headset me-2"></i> Buka Monitor Chat
        </button>
      </div>

      <div class="card shadow-sm p-4 bg-white">
        <h5 class="fw-bold mb-3 text-dark"><i class="fa-solid fa-folder-open text-success me-2"></i> Akses Cepat</h5>
        <div class="d-grid gap-2">
          <a href="<?= baseUrl('petugas/kelola-penduduk.php') ?>" class="btn btn-outline-success text-start py-2.5">
            <i class="fa-solid fa-users me-2"></i> Kelola Data Kependudukan
          </a>
          <a href="<?= baseUrl('petugas/kelola-pengajuan.php') ?>" class="btn btn-outline-primary text-start py-2.5">
            <i class="fa-solid fa-list-check me-2"></i> Daftar Seluruh Pengajuan
          </a>
          <a href="<?= baseUrl('petugas/kelola-berita.php') ?>" class="btn btn-outline-info text-start py-2.5">
            <i class="fa-solid fa-newspaper me-2"></i> Kelola Berita Kelurahan
          </a>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Chat Monitor Modal -->
<div class="modal fade" id="chatMonitorModal" tabindex="-1" aria-labelledby="chatMonitorModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-xl" style="max-width: 90%;">
    <div class="modal-content border-0 shadow-lg" style="border-radius: 12px; overflow: hidden;">
      <div class="modal-header bg-gradient-primary text-white">
        <h5 class="modal-title fw-bold" id="chatMonitorModalLabel">
          <i class="fa-solid fa-headset text-warning me-2"></i> Konsol Monitoring Chat Kelurahan
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-0">
        <!-- Node.js Chat App Petugas View -->
        <iframe src="http://localhost:3000/?role=petugas&token=<?= urlencode($chatToken) ?>" style="width: 100%; height: 650px; border: none; display: block;"></iframe>
      </div>
    </div>
  </div>
</div>

<script>
  document.getElementById('btnOpenChatMonitor').addEventListener('click', () => {
    const chatMonitorModal = new bootstrap.Modal(document.getElementById('chatMonitorModal'));
    chatMonitorModal.show();
  });
</script>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>
