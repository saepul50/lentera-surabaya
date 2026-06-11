<?php
require_once __DIR__ . '/includes/auth.php';
requireLogin();

$pageTitle = 'Survey Kepuasan Warga';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';

$user = currentUser();
$sukses = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['kirim_survey'])) {
    // In production: validate, save to DB, track per-user to prevent duplicate
    $sukses = true;
}

// Simulated average scores (would come from DB in production)
$avgScores = [
    ['label' => 'Kecepatan Pelayanan', 'score' => 4.2, 'icon' => 'fa-bolt', 'color' => 'success'],
    ['label' => 'Keramahan Petugas', 'score' => 4.5, 'icon' => 'fa-face-smile', 'color' => 'warning'],
    ['label' => 'Kemudahan Proses Online', 'score' => 4.0, 'icon' => 'fa-laptop', 'color' => 'info'],
    ['label' => 'Kepuasan Keseluruhan', 'score' => 4.3, 'icon' => 'fa-star', 'color' => 'primary'],
];
$totalResponden = 247;
?>

<!-- Hero Section -->
<header class="bg-gradient-primary text-white py-5 text-center shadow">
  <div class="container py-3">
    <h1 class="display-5 fw-bold mb-2 font-heading">Survey Kepuasan Warga</h1>
    <p class="lead mb-0">Bantu kami meningkatkan pelayanan dengan memberikan penilaian dan saran yang jujur.</p>
  </div>
</header>

<div class="container py-5">
  <div class="row g-4">
    <!-- Left: Survey Form -->
    <div class="col-lg-7">
      <?php if ($sukses): ?>
        <div class="card border-0 bg-white shadow p-5 text-center rounded-4">
          <div class="text-success mb-4">
            <i class="fa-solid fa-circle-check display-1"></i>
          </div>
          <h3 class="fw-bold text-dark mb-2 font-heading">Terima Kasih atas Partisipasi Anda!</h3>
          <p class="text-muted mb-4">Penilaian Anda sangat berarti bagi kami untuk terus meningkatkan kualitas pelayanan Kelurahan Surabaya.</p>
          <div class="d-flex gap-2 justify-content-center flex-wrap">
            <a href="/" class="btn btn-primary px-4"><i class="fa-solid fa-house me-2"></i> Kembali ke Beranda</a>
            <a href="/layanan-surat.php" class="btn btn-outline-primary px-4"><i class="fa-solid fa-file-signature me-2"></i> Ajukan Surat</a>
          </div>
        </div>

      <?php else: ?>
        <div class="card border-0 bg-white shadow-sm rounded-4 overflow-hidden">
          <div class="card-header bg-white py-4 px-4 border-bottom">
            <h4 class="fw-bold text-dark mb-0 font-heading">
              <i class="fa-solid fa-star text-warning me-2"></i> Formulir Survey Kepuasan
            </h4>
            <p class="text-muted small mb-0 mt-1">Semua penilaian bersifat anonim dan hanya digunakan untuk peningkatan layanan.</p>
          </div>
          <div class="card-body p-4">
            <?php if (!$user): ?>
              <div class="alert alert-info border-0 rounded-3 mb-4">
                <i class="fa-solid fa-circle-info me-2"></i>
                Anda mengisi survey sebagai tamu. <a href="/auth/login.php" class="alert-link">Masuk akun</a> agar survey Anda dapat terlacak.
              </div>
            <?php endif; ?>

            <form method="POST" action="/survey-desa.php" id="surveyForm">
              
              <!-- Star Rating Sections -->
              <style>
                .star-group { display: flex; flex-direction: row-reverse; justify-content: flex-end; gap: 6px; }
                .star-group input { display: none; }
                .star-group label { font-size: 2rem; color: #dee2e6; cursor: pointer; transition: color 0.15s, transform 0.15s; }
                .star-group input:checked ~ label,
                .star-group label:hover,
                .star-group label:hover ~ label { color: #F39C12; }
                .star-group label:hover { transform: scale(1.15); }
              </style>

              <?php 
              $surveyItems = [
                ['name' => 'rating_kecepatan', 'label' => 'Kecepatan Pelayanan', 'icon' => 'fa-bolt', 'color' => 'success', 'desc' => 'Seberapa cepat pengajuan Anda diproses oleh petugas?'],
                ['name' => 'rating_keramahan', 'label' => 'Keramahan Petugas', 'icon' => 'fa-face-smile', 'color' => 'warning', 'desc' => 'Bagaimana sikap dan keramahan petugas kelurahan?'],
                ['name' => 'rating_kemudahan', 'label' => 'Kemudahan Portal Online', 'icon' => 'fa-laptop', 'color' => 'info', 'desc' => 'Seberapa mudah menggunakan portal Lentera Surabaya ini?'],
                ['name' => 'rating_kejelasan', 'label' => 'Kejelasan Informasi', 'icon' => 'fa-circle-info', 'color' => 'primary', 'desc' => 'Apakah informasi persyaratan dan proses cukup jelas?'],
                ['name' => 'rating_keseluruhan', 'label' => 'Kepuasan Keseluruhan', 'icon' => 'fa-star', 'color' => 'danger', 'desc' => 'Secara keseluruhan, seberapa puas Anda dengan pelayanan kami?'],
              ];
              foreach ($surveyItems as $item): ?>
                <div class="mb-5">
                  <div class="d-flex align-items-center mb-2">
                    <div class="rounded-circle bg-<?= $item['color'] ?>-subtle text-<?= $item['color'] ?> d-flex align-items-center justify-content-center me-2 flex-shrink-0" style="width: 32px; height: 32px;">
                      <i class="fa-solid <?= $item['icon'] ?> fs-6"></i>
                    </div>
                    <label class="fw-bold text-dark mb-0 font-heading" style="font-size: 0.95rem;"><?= $item['label'] ?></label>
                  </div>
                  <p class="text-muted small mb-2 ms-5"><?= $item['desc'] ?></p>
                  <div class="star-group ms-5">
                    <?php for ($s = 5; $s >= 1; $s--): ?>
                      <input type="radio" id="<?= $item['name'] ?>_<?= $s ?>" name="<?= $item['name'] ?>" value="<?= $s ?>" required>
                      <label for="<?= $item['name'] ?>_<?= $s ?>" title="<?= $s ?> bintang"><i class="fa-solid fa-star"></i></label>
                    <?php endfor; ?>
                  </div>
                  <div class="d-flex justify-content-between text-muted ms-5 mt-1" style="max-width: 185px; font-size: 0.7rem;">
                    <span>Sangat Kurang</span>
                    <span>Sangat Baik</span>
                  </div>
                </div>
              <?php endforeach; ?>
              
              <hr class="my-4 opacity-25">

              <!-- Saran & Masukan -->
              <div class="mb-4">
                <label for="saran" class="form-label fw-semibold text-dark">Saran & Masukan Tambahan (Opsional)</label>
                <textarea class="form-control" id="saran" name="saran" rows="4" 
                  placeholder="Tuliskan saran, kritik, atau harapan Anda untuk kemajuan pelayanan kelurahan..." 
                  style="padding: 0.7rem; resize: vertical;"></textarea>
              </div>



              <input type="hidden" name="kirim_survey" value="1">
              <button type="submit" class="btn btn-primary w-100 py-3 fw-semibold" style="font-size: 1.05rem;">
                <i class="fa-solid fa-paper-plane me-2"></i> Kirim Penilaian Saya
              </button>
              <p class="text-muted text-center small mt-2 mb-0">Data Anda aman dan tidak dibagikan ke pihak ketiga.</p>
            </form>
          </div>
        </div>
      <?php endif; ?>
    </div>

    <!-- Right: Survey Statistics -->
    <div class="col-lg-5">
      <div class="card border-0 bg-white p-4 shadow-sm mb-4">
        <div class="d-flex align-items-center justify-content-between mb-4">
          <h5 class="fw-bold text-dark mb-0 font-heading"><i class="fa-solid fa-chart-bar text-primary me-2"></i> Hasil Survey Terkini</h5>
          <span class="badge bg-light text-muted border small"><?= number_format($totalResponden) ?> Responden</span>
        </div>

        <?php foreach ($avgScores as $score): 
            $pct = ($score['score'] / 5) * 100;
        ?>
          <div class="mb-4">
            <div class="d-flex align-items-center justify-content-between mb-1">
              <div class="d-flex align-items-center">
                <i class="fa-solid <?= $score['icon'] ?> text-<?= $score['color'] ?> me-2 fs-6"></i>
                <span class="text-dark small fw-semibold"><?= $score['label'] ?></span>
              </div>
              <div class="d-flex align-items-center">
                <i class="fa-solid fa-star text-warning me-1 small"></i>
                <span class="fw-bold text-dark"><?= number_format($score['score'], 1) ?></span>
                <span class="text-muted small">/5</span>
              </div>
            </div>
            <div class="progress" style="height: 10px; border-radius: 5px; background: #f1f3f5;">
              <div class="progress-bar bg-<?= $score['color'] ?>" role="progressbar" 
                style="width: <?= $pct ?>%; border-radius: 5px;" 
                aria-valuenow="<?= $pct ?>" aria-valuemin="0" aria-valuemax="100">
              </div>
            </div>
          </div>
        <?php endforeach; ?>

        <!-- Overall Score -->
        <div class="card border-0 p-4 text-center rounded-3 mt-3" style="background: linear-gradient(135deg, #1B4F72, #2E86C1);">
          <h6 class="text-white-50 small text-uppercase fw-semibold mb-1 font-heading">Indeks Kepuasan Masyarakat</h6>
          <div class="display-4 fw-bold text-white font-heading mb-1">86<span class="fs-4 text-white-50">%</span></div>
          <div class="d-flex justify-content-center gap-1 mb-2">
            <?php for ($i = 1; $i <= 5; $i++): ?>
              <i class="fa-solid fa-star text-warning<?= $i <= 4 ? '' : '-50' ?>" style="font-size: 1.1rem; <?= $i > 4.3 ? 'color: rgba(243,156,18,0.4) !important;' : '' ?>"></i>
            <?php endfor; ?>
          </div>
          <p class="text-white-50 small mb-0">Rata-rata dari <?= number_format($totalResponden) ?> penilaian warga</p>
        </div>
      </div>

      <!-- Why Survey Matters -->
      <div class="card border-0 bg-light p-4 shadow-sm">
        <h6 class="fw-bold text-dark mb-3 font-heading"><i class="fa-solid fa-lightbulb text-warning me-2"></i> Mengapa Survey Ini Penting?</h6>
        <ul class="list-unstyled mb-0">
          <li class="d-flex align-items-start mb-2">
            <i class="fa-solid fa-circle-check text-success me-2 mt-1 fs-6"></i>
            <p class="text-muted small mb-0">Membantu kami mengidentifikasi area yang perlu diperbaiki.</p>
          </li>
          <li class="d-flex align-items-start mb-2">
            <i class="fa-solid fa-circle-check text-success me-2 mt-1 fs-6"></i>
            <p class="text-muted small mb-0">Mendorong transparansi dan akuntabilitas pemerintahan kelurahan.</p>
          </li>
          <li class="d-flex align-items-start mb-0">
            <i class="fa-solid fa-circle-check text-success me-2 mt-1 fs-6"></i>
            <p class="text-muted small mb-0">Setiap suara warga langsung berdampak pada kebijakan pelayanan.</p>
          </li>
        </ul>
      </div>
    </div>
  </div>
</div>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
