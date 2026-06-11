<?php
require_once __DIR__ . '/auth.php';
$user = currentUser();
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-gradient-primary sticky-top py-3 shadow-sm">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="<?= baseUrl() ?>">
      <i class="fa-solid fa-lightbulb me-2 text-warning fs-3"></i>
      <div>
        <span class="fw-bold tracking-wide d-block mb-0" style="line-height: 1.1;">LENTERA</span>
        <span class="fs-7 fw-normal text-white-50" style="font-size: 0.75rem;">Surabaya Kelurahan</span>
      </div>
    </a>
    
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-4">
        <li class="nav-item">
          <a class="nav-link" href="<?= baseUrl() ?>"><i class="fa-solid fa-house me-1"></i> Beranda</a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="layananDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="fa-solid fa-grip me-1"></i> Layanan
          </a>
          <ul class="dropdown-menu shadow-sm border-0 mt-2" aria-labelledby="layananDropdown">
            <li><a class="dropdown-item" href="<?= baseUrl('data-warga.php') ?>"><i class="fa-solid fa-users text-success me-2"></i> Data Warga</a></li>
            <li><a class="dropdown-item" href="<?= baseUrl('layanan-surat.php') ?>"><i class="fa-solid fa-file-signature text-primary me-2"></i> Layanan Surat</a></li>
            <li><a class="dropdown-item" href="<?= baseUrl('info-desa.php') ?>"><i class="fa-solid fa-circle-info text-warning me-2"></i> Info Kelurahan</a></li>
            <li><a class="dropdown-item" href="<?= baseUrl('berita-desa.php') ?>"><i class="fa-solid fa-newspaper text-info me-2"></i> Berita Kelurahan</a></li>
            <li><a class="dropdown-item" href="<?= baseUrl('lapor-desa.php') ?>"><i class="fa-solid fa-bullhorn text-danger me-2"></i> Lapor Kelurahan</a></li>
            <li><a class="dropdown-item" href="<?= baseUrl('tanya-desa.php') ?>"><i class="fa-solid fa-comments text-secondary me-2"></i> Tanya Kelurahan</a></li>
            <li><a class="dropdown-item" href="<?= baseUrl('survey-desa.php') ?>"><i class="fa-solid fa-square-poll-horizontal text-warning me-2"></i> Survey Kepuasan</a></li>
          </ul>
        </li>
        
        <?php if ($user): ?>
          <?php if ($user['role'] === 'warga'): ?>
            <li class="nav-item">
              <a class="nav-link" href="<?= baseUrl('warga/dashboard.php') ?>"><i class="fa-solid fa-gauge me-1"></i> Dashboard</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="<?= baseUrl('warga/ajukan-surat.php') ?>"><i class="fa-solid fa-file-pen me-1"></i> Ajukan Surat</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="<?= baseUrl('warga/riwayat-pengajuan.php') ?>"><i class="fa-solid fa-history me-1"></i> Riwayat</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="<?= baseUrl('warga/lacak-surat.php') ?>"><i class="fa-solid fa-magnifying-glass me-1"></i> Lacak Surat</a>
            </li>
          <?php elseif ($user['role'] === 'rt' || $user['role'] === 'rw'): ?>
            <li class="nav-item">
              <a class="nav-link" href="<?= baseUrl('rt-rw/dashboard.php') ?>"><i class="fa-solid fa-gauge me-1"></i> Dashboard RT/RW</a>
            </li>
          <?php else: ?>
            <li class="nav-item">
              <a class="nav-link" href="<?= baseUrl('petugas/dashboard.php') ?>"><i class="fa-solid fa-chart-line me-1"></i> Dashboard</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="<?= baseUrl('petugas/kelola-pengajuan.php') ?>"><i class="fa-solid fa-tasks me-1"></i> Kelola Pengajuan</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="<?= baseUrl('petugas/kelola-penduduk.php') ?>"><i class="fa-solid fa-users me-1"></i> Kelola Penduduk</a>
            </li>
          <?php endif; ?>
        <?php endif; ?>
      </ul>
      
      <div class="d-flex align-items-center">
        <?php if ($user): ?>
          <div class="dropdown">
            <button class="btn btn-outline-light dropdown-toggle d-flex align-items-center" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
              <i class="fa-solid fa-circle-user me-2 fs-5"></i>
              <span><?= htmlspecialchars($user['nama_lengkap']) ?></span>
              <span class="badge bg-warning text-dark ms-2" style="font-size: 0.7rem; text-transform: uppercase;"><?= $user['role'] ?></span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2" aria-labelledby="userDropdown">
              <li><div class="dropdown-header">NIK: <?= htmlspecialchars($user['nik']) ?></div></li>
              <li><hr class="dropdown-divider"></li>
              <li>
                <a class="dropdown-item text-danger" href="<?= baseUrl('auth/logout.php') ?>">
                  <i class="fa-solid fa-sign-out-alt me-2"></i> Keluar
                </a>
              </li>
            </ul>
          </div>
        <?php else: ?>
          <a class="btn btn-outline-light me-2" href="<?= baseUrl('auth/login.php') ?>"><i class="fa-solid fa-sign-in-alt me-1"></i> Masuk</a>
          <a class="btn btn-accent" href="<?= baseUrl('auth/register.php') ?>"><i class="fa-solid fa-user-plus me-1"></i> Daftar</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>

