<?php
$pageTitle = 'Segera Hadir';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<div class="container py-5 my-5 text-center">
  <div class="row justify-content-center">
    <div class="col-lg-6 col-md-8">
      <div class="card shadow border-0 p-5 bg-white rounded-4 position-relative overflow-hidden">
        <!-- Accent stripe on top -->
        <div class="position-absolute top-0 start-0 end-0 bg-warning" style="height: 6px;"></div>
        
        <div class="mb-4 text-warning">
          <i class="fa-solid fa-hourglass-half display-1 fa-spin" style="animation-duration: 3s;"></i>
        </div>
        
        <h2 class="fw-bold mb-3 font-heading text-dark">Fitur Sedang Disiapkan</h2>
        <p class="text-muted mb-4">
          Kami sedang bekerja keras untuk menghadirkan fitur ini guna memberikan pelayanan terbaik bagi warga Kelurahan Surabaya. Silakan kembali lagi nanti!
        </p>
        
        <!-- Interactive progress bar -->
        <div class="mb-4">
          <div class="d-flex justify-content-between text-muted small mb-2">
            <span>Progres Pengembangan</span>
            <span class="fw-bold text-primary">85%</span>
          </div>
          <div class="progress" style="height: 12px; border-radius: 6px;">
            <div class="progress-bar progress-bar-striped progress-bar-animated bg-gradient-primary" role="progressbar" style="width: 85%;" aria-valuenow="85" aria-valuemin="0" aria-valuemax="100"></div>
          </div>
        </div>
        
        <hr class="my-4 opacity-25">
        
        <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
          <a href="/" class="btn btn-primary px-4 py-2">
            <i class="fa-solid fa-house me-2"></i> Kembali ke Beranda
          </a>
          <a href="/tanya-desa.php" class="btn btn-outline-secondary px-4 py-2">
            <i class="fa-solid fa-circle-question me-2"></i> Hubungi Bantuan
          </a>
        </div>
      </div>
    </div>
  </div>
</div>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
