<?php
$pageTitle = 'Data Warga & Kependudukan';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
require_once __DIR__ . '/config/database.php';

$user = currentUser();
$penduduk = null;

if ($user && $pdo) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM penduduk WHERE user_id = ? OR nik = ? LIMIT 1");
        $stmt->execute([$user['id'], $user['nik']]);
        $penduduk = $stmt->fetch();
    } catch (Exception $e) {
        error_log("Failed to fetch penduduk profile: " . $e->getMessage());
    }
}

// Global stats logic (simulated demographic data or query if database is populated)
$totalWarga = 2982721; // Surabaya BPS
$rtCount = 12;
$rwCount = 4;
$genderL = 1482000;
$genderP = 1500721;
?>

<!-- Hero Section -->
<header class="bg-gradient-primary text-white py-5 text-center shadow">
  <div class="container py-3">
    <h1 class="display-5 fw-bold mb-2 font-heading">Data & Kependudukan Warga</h1>
    <p class="lead mb-0">Portal integrasi kependudukan Kelurahan Surabaya untuk pendataan terpusat dan transparan.</p>
  </div>
</header>

<div class="container py-5">
  <div class="row g-4">
    <!-- Left Column: Personal Data Warga (Private View or Call to Action) -->
    <div class="col-lg-7">
      <?php if ($user): ?>
        <!-- Logged in state -->
        <h4 class="fw-bold text-dark mb-4 font-heading"><i class="fa-solid fa-id-card text-primary me-2"></i> Identitas Kependudukan Digital (IKD)</h4>
        
        <?php if ($penduduk): ?>
          <!-- KTP Digital Layout -->
          <div class="card border-0 text-white rounded-4 shadow mb-4" style="background: linear-gradient(135deg, #1b4f72 0%, #21618c 100%); min-height: 250px;">
            <div class="card-body p-4 position-relative">
              <!-- Watermark/Background Logo -->
              <div class="position-absolute end-0 bottom-0 opacity-10 p-3" style="font-size: 10rem; line-height: 1;">
                <i class="fa-solid fa-shield-halved"></i>
              </div>
              
              <!-- Card Header -->
              <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="d-flex align-items-center">
                  <i class="fa-solid fa-lightbulb text-warning fs-3 me-2"></i>
                  <div>
                    <h6 class="fw-bold mb-0 tracking-wider font-heading" style="font-size: 0.85rem;">LENTERA SURABAYA</h6>
                    <span class="small text-white-50" style="font-size: 0.65rem;">KARTU IDENTITAS DIGITAL</span>
                  </div>
                </div>
                <div class="text-end">
                  <span class="badge bg-success small py-1 px-2.5 rounded-pill"><i class="fa-solid fa-circle-check me-1"></i> Terverifikasi</span>
                </div>
              </div>
              
              <hr class="my-3 opacity-25">
              
              <!-- Card Content -->
              <div class="row">
                <div class="col-sm-8">
                  <h3 class="fw-bold tracking-widest font-heading mb-3" style="font-size: 1.35rem;"><?= htmlspecialchars($penduduk['nik']) ?></h3>
                  
                  <div class="mb-2">
                    <span class="text-white-50 small d-block" style="font-size: 0.7rem;">NAMA LENGKAP</span>
                    <span class="fw-semibold text-uppercase" style="font-size: 0.95rem;"><?= htmlspecialchars($penduduk['nama_lengkap']) ?></span>
                  </div>

                  <div class="row g-2 mb-2">
                    <div class="col-6">
                      <span class="text-white-50 small d-block" style="font-size: 0.7rem;">TEMPAT / TGL LAHIR</span>
                      <span class="fw-semibold text-uppercase" style="font-size: 0.85rem;"><?= htmlspecialchars($penduduk['tempat_lahir'] ?? '-') ?>, <?= $penduduk['tanggal_lahir'] ? date('d-m-Y', strtotime($penduduk['tanggal_lahir'])) : '-' ?></span>
                    </div>
                    <div class="col-6">
                      <span class="text-white-50 small d-block" style="font-size: 0.7rem;">JENIS KELAMIN</span>
                      <span class="fw-semibold text-uppercase" style="font-size: 0.85rem;"><?= ($penduduk['jenis_kelamin'] === 'L') ? 'LAKI-LAKI' : (($penduduk['jenis_kelamin'] === 'P') ? 'PEREMPUAN' : '-') ?></span>
                    </div>
                  </div>

                  <div class="mb-0">
                    <span class="text-white-50 small d-block" style="font-size: 0.7rem;">ALAMAT DOMISILI</span>
                    <span class="fw-semibold text-uppercase small" style="font-size: 0.8rem;">
                      <?= htmlspecialchars($penduduk['alamat'] ?? '-') ?> RT.<?= htmlspecialchars($penduduk['rt'] ?? '00') ?>/RW.<?= htmlspecialchars($penduduk['rw'] ?? '00') ?><br>
                      KEL. <?= htmlspecialchars($penduduk['kelurahan'] ?? 'SURABAYA') ?>, KEC. <?= htmlspecialchars($penduduk['kecamatan'] ?? '-') ?>
                    </span>
                  </div>
                </div>
                
                <!-- QR Code & Bio Photo placeholder -->
                <div class="col-sm-4 text-center d-flex flex-column align-items-center justify-content-center mt-3 mt-sm-0">
                  <div class="bg-white p-2 rounded shadow-sm mb-2">
                    <!-- Simulating a clean barcode or QR Code with icons/patterns -->
                    <i class="fa-solid fa-qrcode text-dark" style="font-size: 4.5rem;"></i>
                  </div>
                  <span class="text-white-50 small" style="font-size: 0.65rem;">NIK SCAN QR</span>
                </div>
              </div>
            </div>
          </div>
          
          <!-- Detailed Penduduk Info Card -->
          <div class="card border-0 bg-white p-4 shadow-sm">
            <h5 class="fw-bold text-dark mb-4 font-heading"><i class="fa-solid fa-list me-2 text-warning"></i> Detail Informasi Profil</h5>
            <div class="table-responsive">
              <table class="table table-borderless align-middle mb-0">
                <tbody>
                  <tr class="border-bottom">
                    <td class="text-muted py-2.5 small" style="width: 35%;">Agama</td>
                    <td class="fw-semibold text-dark py-2.5 text-end"><?= htmlspecialchars($penduduk['agama'] ?? '-') ?></td>
                  </tr>
                  <tr class="border-bottom">
                    <td class="text-muted py-2.5 small">Status Perkawinan</td>
                    <td class="fw-semibold text-dark py-2.5 text-end"><?= htmlspecialchars($penduduk['status_perkawinan'] ?? '-') ?></td>
                  </tr>
                  <tr class="border-bottom">
                    <td class="text-muted py-2.5 small">Pekerjaan</td>
                    <td class="fw-semibold text-dark py-2.5 text-end"><?= htmlspecialchars($penduduk['pekerjaan'] ?? '-') ?></td>
                  </tr>
                  <tr class="border-bottom">
                    <td class="text-muted py-2.5 small">Kota Kependudukan</td>
                    <td class="fw-semibold text-dark py-2.5 text-end"><?= htmlspecialchars($penduduk['kota'] ?? '-') ?></td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        <?php else: ?>
          <!-- Profile not linked -->
          <div class="card border-0 bg-white p-5 text-center shadow-sm">
            <div class="text-warning mb-3">
              <i class="fa-solid fa-triangle-exclamation display-4"></i>
            </div>
            <h5 class="fw-bold text-dark mb-2 font-heading">Data Kependudukan Belum Sinkron</h5>
            <p class="text-muted small mb-4">
              Akun Anda telah terdaftar namun belum terhubung ke data kependudukan kelurahan. Silakan hubungi admin atau perbarui data di dashboard.
            </p>
            <a href="/warga/dashboard.php" class="btn btn-primary px-4 py-2">
              <i class="fa-solid fa-gauge me-2"></i> Pergi ke Dashboard
            </a>
          </div>
        <?php endif; ?>

      <?php else: ?>
        <!-- Guest View: Call to action to login -->
        <div class="card border-0 bg-white p-5 text-center shadow-sm">
          <div class="text-primary mb-4">
            <i class="fa-solid fa-id-card-clip display-3 text-primary-subtle" style="font-size: 5rem;"></i>
          </div>
          <h4 class="fw-bold text-dark mb-2 font-heading">Akses Identitas Digital Anda</h4>
          <p class="text-muted small mb-4 max-w-sm mx-auto">
            Warga yang terdaftar dapat melihat KTP Digital dan data Kartu Keluarga secara real-time. Masuk ke akun warga Anda untuk mengakses layanan penuh.
          </p>
          <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
            <a href="/auth/login.php" class="btn btn-primary px-4 py-2">
              <i class="fa-solid fa-sign-in-alt me-2"></i> Masuk Sekarang
            </a>
            <a href="/auth/register.php" class="btn btn-outline-secondary px-4 py-2">
              <i class="fa-solid fa-user-plus me-2"></i> Daftar Akun Warga
            </a>
          </div>
        </div>
      <?php endif; ?>
    </div>

    <!-- Right Column: Public Demographic Statistics Info -->
    <div class="col-lg-5">
      <h4 class="fw-bold text-dark mb-4 font-heading"><i class="fa-solid fa-chart-pie text-success me-2"></i> Statistik Demografis Kelurahan</h4>
      
      <!-- Population Stats Cards -->
      <div class="card border-0 bg-white p-4 shadow-sm mb-4 card-hover">
        <h6 class="fw-bold text-muted small text-uppercase font-heading tracking-wider mb-3">Distribusi Gender Penduduk</h6>
        
        <div class="mb-3">
          <div class="d-flex justify-content-between text-dark small mb-1">
            <span><i class="fa-solid fa-mars text-primary me-1.5"></i> Laki-laki</span>
            <span class="fw-bold">49.7% (<?= number_format($genderL, 0, ',', '.') ?>)</span>
          </div>
          <div class="progress" style="height: 10px;">
            <div class="progress-bar bg-primary" role="progressbar" style="width: 49.7%" aria-valuenow="49.7" aria-valuemin="0" aria-valuemax="100"></div>
          </div>
        </div>

        <div class="mb-1">
          <div class="d-flex justify-content-between text-dark small mb-1">
            <span><i class="fa-solid fa-venus text-danger me-1.5"></i> Perempuan</span>
            <span class="fw-bold">50.3% (<?= number_format($genderP, 0, ',', '.') ?>)</span>
          </div>
          <div class="progress" style="height: 10px;">
            <div class="progress-bar bg-danger" role="progressbar" style="width: 50.3%" aria-valuenow="50.3" aria-valuemin="0" aria-valuemax="100"></div>
          </div>
        </div>
      </div>

      <!-- General Info/Structure Cards -->
      <div class="card border-0 bg-white p-4 shadow-sm mb-4 card-hover">
        <h6 class="fw-bold text-muted small text-uppercase font-heading tracking-wider mb-4">Sebaran Wilayah Administratif</h6>
        <div class="row text-center">
          <div class="col-6 border-end">
            <h3 class="fw-bold text-success font-heading mb-1"><?= $rwCount ?></h3>
            <p class="text-muted small mb-0">Rukun Warga (RW)</p>
          </div>
          <div class="col-6">
            <h3 class="fw-bold text-success font-heading mb-1"><?= $rtCount ?></h3>
            <p class="text-muted small mb-0">Rukun Tetangga (RT)</p>
          </div>
        </div>
      </div>

      <!-- Age Group Distribution -->
      <div class="card border-0 bg-white p-4 shadow-sm card-hover">
        <h6 class="fw-bold text-muted small text-uppercase font-heading tracking-wider mb-4">Kelompok Usia Penduduk</h6>
        
        <div class="d-flex align-items-center mb-3">
          <span class="text-muted small" style="width: 25%;">0 - 15 Thn</span>
          <div class="progress flex-grow-1 mx-2" style="height: 8px;">
            <div class="progress-bar bg-success" role="progressbar" style="width: 22%" aria-valuenow="22" aria-valuemin="0" aria-valuemax="100"></div>
          </div>
          <span class="fw-semibold text-dark small" style="width: 10%; text-align: right;">22%</span>
        </div>

        <div class="d-flex align-items-center mb-3">
          <span class="text-muted small" style="width: 25%;">16 - 60 Thn</span>
          <div class="progress flex-grow-1 mx-2" style="height: 8px;">
            <div class="progress-bar bg-info" role="progressbar" style="width: 65%" aria-valuenow="65" aria-valuemin="0" aria-valuemax="100"></div>
          </div>
          <span class="fw-semibold text-dark small" style="width: 10%; text-align: right;">65%</span>
        </div>

        <div class="d-flex align-items-center mb-0">
          <span class="text-muted small" style="width: 25%;">60+ Thn</span>
          <div class="progress flex-grow-1 mx-2" style="height: 8px;">
            <div class="progress-bar bg-warning" role="progressbar" style="width: 13%" aria-valuenow="13" aria-valuemin="0" aria-valuemax="100"></div>
          </div>
          <span class="fw-semibold text-dark small" style="width: 10%; text-align: right;">13%</span>
        </div>
      </div>
    </div>
  </div>
</div>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
