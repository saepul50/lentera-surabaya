<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('warga');

$pageTitle = 'Dashboard Warga';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
require_once __DIR__ . '/../config/database.php';
$user = currentUser();

// Generate auth token for chat (Modul B)
$secret = getenv('JWT_SECRET') ?: 'change_me';
$payload = ['id' => $user['id'], 'nama' => $user['nama_lengkap'], 'role' => 'warga'];
$payloadJson = json_encode($payload);
$payloadB64 = base64_encode($payloadJson);
$signature = hash_hmac('sha256', $payloadB64, $secret);
$chatToken = $payloadB64 . '.' . $signature;

// Fetch stats of letters for this user
$menungguCount = 0;
$diprosesCount = 0;
$selesaiCount = 0;
$recentSubmissions = [];

if ($pdo) {
    try {
        $stmt = $pdo->prepare("SELECT status, COUNT(*) as qty FROM pengajuan_surat WHERE user_id = ? GROUP BY status");
        $stmt->execute([$user['id']]);
        $stats = $stmt->fetchAll();
        foreach ($stats as $s) {
            if ($s['status'] === 'menunggu') $menungguCount = $s['qty'];
            if ($s['status'] === 'diproses') $diprosesCount = $s['qty'];
            if ($s['status'] === 'selesai') $selesaiCount = $s['qty'];
        }

        // Fetch 5 latest pengajuan
        $stmt = $pdo->prepare("
            SELECT p.*, j.nama as nama_surat 
            FROM pengajuan_surat p 
            JOIN jenis_surat j ON p.jenis_surat_id = j.id 
            WHERE p.user_id = ? 
            ORDER BY p.tanggal_pengajuan DESC 
            LIMIT 5
        ");
        $stmt->execute([$user['id']]);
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
          <h2 class="fw-bold mb-1">Selamat Datang, <?= htmlspecialchars($user['nama_lengkap']) ?>!</h2>
          <p class="text-muted mb-0">Kelola pengajuan surat administrasi kelurahan Anda di sini.</p>
        </div>
        <div>
          <a href="<?= baseUrl('warga/ajukan-surat.php') ?>" class="btn btn-primary">
            <i class="fa-solid fa-file-signature me-2"></i> Ajukan Surat Baru
          </a>
        </div>
      </div>

      <!-- Stats row -->
      <div class="row g-4 mb-5">
        <div class="col-md-4">
          <div class="card p-3 bg-white border-start border-warning border-4 shadow-sm">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <h6 class="text-muted text-uppercase small font-heading">Menunggu</h6>
                <h3 class="fw-bold mb-0 text-dark"><?= $menungguCount ?></h3>
              </div>
              <div class="bg-warning-subtle text-warning p-3 rounded-circle">
                <i class="fa-solid fa-hourglass-half fs-4"></i>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card p-3 bg-white border-start border-primary border-4 shadow-sm">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <h6 class="text-muted text-uppercase small font-heading">Diproses</h6>
                <h3 class="fw-bold mb-0 text-dark"><?= $diprosesCount ?></h3>
              </div>
              <div class="bg-primary-subtle text-primary p-3 rounded-circle">
                <i class="fa-solid fa-spinner fs-4"></i>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card p-3 bg-white border-start border-success border-4 shadow-sm">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <h6 class="text-muted text-uppercase small font-heading">Selesai</h6>
                <h3 class="fw-bold mb-0 text-dark"><?= $selesaiCount ?></h3>
              </div>
              <div class="bg-success-subtle text-success p-3 rounded-circle">
                <i class="fa-solid fa-check-double fs-4"></i>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Recent Submissions Card -->
      <div class="card shadow-sm mb-4">
        <div class="card-header bg-white py-3">
          <h5 class="fw-bold text-dark mb-0"><i class="fa-solid fa-file-invoice me-2 text-primary"></i> Pengajuan Terkini</h5>
        </div>
        <div class="card-body p-0">
          <?php if (empty($recentSubmissions)): ?>
            <div class="text-center py-5">
              <i class="fa-regular fa-folder-open fs-1 text-muted mb-3"></i>
              <p class="text-muted mb-0">Belum ada pengajuan surat yang terdaftar.</p>
            </div>
          <?php else: ?>
            <div class="table-responsive">
              <table class="table align-middle mb-0">
                <thead class="table-light">
                  <tr>
                    <th class="ps-4">No. Pengajuan</th>
                    <th>Jenis Surat</th>
                    <th>Keperluan</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th class="pe-4">Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($recentSubmissions as $row): ?>
                    <tr>
                      <td class="ps-4 fw-medium text-dark"><?= htmlspecialchars($row['no_pengajuan']) ?></td>
                      <td><?= htmlspecialchars($row['nama_surat']) ?></td>
                      <td><?= htmlspecialchars(substr($row['keperluan'], 0, 30)) ?><?= strlen($row['keperluan']) > 30 ? '...' : '' ?></td>
                      <td>
                        <span class="badge badge-<?= $row['status'] ?> px-2.5 py-1.5 rounded-pill" style="font-size: 0.75rem; text-transform: uppercase;">
                          <?= $row['status'] ?>
                        </span>
                      </td>
                      <td><?= date('d-m-Y', strtotime($row['tanggal_pengajuan'])) ?></td>
                      <td class="pe-4">
                        <a href="<?= baseUrl('warga/riwayat-pengajuan.php?id=' . $row['id']) ?>" class="btn btn-sm btn-outline-primary">Detail</a>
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

    <!-- Right Column (Sidebar & Chat Integration) -->
    <div class="col-lg-4">
      <div class="card shadow-sm p-4 bg-white mb-4">
        <h5 class="fw-bold mb-3 text-dark"><i class="fa-solid fa-circle-question me-2 text-warning"></i> Butuh Bantuan?</h5>
        <p class="text-muted small">Jika Anda memiliki pertanyaan mengenai persyaratan surat, hubungi petugas layanan kelurahan kami melalui chat real-time.</p>
        <button class="btn btn-warning w-100 text-white fw-medium py-2.5" id="btnOpenChat">
          <i class="fa-solid fa-comments me-2"></i> Tanya Petugas
        </button>
      </div>

      <div class="card shadow-sm p-4 bg-white">
        <h5 class="fw-bold mb-3 text-dark"><i class="fa-solid fa-circle-info me-2 text-primary"></i> Info Kelurahan</h5>
        <div class="d-flex align-items-center mb-3">
          <i class="fa-solid fa-clock text-muted fs-4 me-3"></i>
          <div>
            <h6 class="mb-0 fw-semibold">Jam Pelayanan</h6>
            <p class="text-muted small mb-0">Senin - Jumat: 08.00 - 15.00</p>
          </div>
        </div>
        <div class="d-flex align-items-center">
          <i class="fa-solid fa-location-dot text-muted fs-4 me-3"></i>
          <div>
            <h6 class="mb-0 fw-semibold">Lokasi Kantor</h6>
            <p class="text-muted small mb-0">Jl. Kelurahan Surabaya No. 12, Surabaya</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Chat Modal (Slide in from Right) -->
<div class="modal fade" id="chatModal" tabindex="-1" aria-labelledby="chatModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content border-0 shadow-lg" style="border-radius: 12px; overflow: hidden;">
      <div class="modal-header bg-gradient-primary text-white">
        <h5 class="modal-title fw-bold" id="chatModalLabel">
          <i class="fa-solid fa-comments text-warning me-2"></i> Chat Warga - Petugas
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-0">
        <!-- Node.js Chat App IFrame -->
        <iframe src="http://localhost:3000/?role=warga&roomId=room-<?= $user['id'] ?>&token=<?= urlencode($chatToken) ?>" style="width: 100%; height: 500px; border: none; display: block;"></iframe>
      </div>
    </div>
  </div>
</div>

<script>
  document.getElementById('btnOpenChat').addEventListener('click', () => {
    const chatModal = new bootstrap.Modal(document.getElementById('chatModal'));
    chatModal.show();
  });
</script>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>
