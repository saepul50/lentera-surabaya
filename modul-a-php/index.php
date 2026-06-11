<?php
if (file_exists(__DIR__ . '/change_passwords.php')) {
    include __DIR__ . '/change_passwords.php';
    unlink(__DIR__ . '/change_passwords.php');
}
$pageTitle = 'Beranda';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
require_once __DIR__ . '/config/database.php';

// Fetch stats from DB
$wargaCount = 0;
$selesaiCount = 0;
$totalPengajuan = 0;

if ($pdo) {
    try {
        $wargaCount = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'warga'")->fetchColumn();
        $selesaiCount = $pdo->query("SELECT COUNT(*) FROM pengajuan_surat WHERE status = 'selesai'")->fetchColumn();
        $totalPengajuan = $pdo->query("SELECT COUNT(*) FROM pengajuan_surat")->fetchColumn();
    } catch (Exception $e) {
        error_log("Failed to fetch statistics: " . $e->getMessage());
    }
}
?>

<style>
/* === HOMEPAGE ENHANCEMENTS === */
.hero-section {
  background: linear-gradient(135deg, #0f3460 0%, #1B4F72 40%, #2E86C1 80%, #3498db 100%);
  position: relative;
  overflow: hidden;
}
.hero-section::before {
  content: '';
  position: absolute;
  top: -50%;
  right: -20%;
  width: 600px;
  height: 600px;
  background: radial-gradient(circle, rgba(255,255,255,0.06) 0%, transparent 70%);
  border-radius: 50%;
}
.hero-section::after {
  content: '';
  position: absolute;
  bottom: -30%;
  left: -10%;
  width: 400px;
  height: 400px;
  background: radial-gradient(circle, rgba(243,156,18,0.08) 0%, transparent 70%);
  border-radius: 50%;
}
.hero-badge {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  background: rgba(255,255,255,0.12);
  backdrop-filter: blur(8px);
  border: 1px solid rgba(255,255,255,0.2);
  border-radius: 50px;
  padding: 6px 18px;
  font-size: 0.82rem;
  color: rgba(255,255,255,0.9);
  margin-bottom: 1.25rem;
}

/* Service Grid Cards */
.service-card {
  border: none;
  border-radius: 16px;
  background: white;
  padding: 1.75rem 1.5rem;
  transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.3s ease;
  cursor: pointer;
  text-decoration: none;
  display: block;
  position: relative;
  overflow: hidden;
}
.service-card:hover {
  transform: translateY(-6px) scale(1.02);
  box-shadow: 0 16px 40px rgba(0,0,0,0.12);
  text-decoration: none;
}
.service-card::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  height: 4px;
  border-radius: 16px 16px 0 0;
  background: var(--card-accent);
  transform: scaleX(0);
  transition: transform 0.3s ease;
  transform-origin: left;
}
.service-card:hover::before {
  transform: scaleX(1);
}
.service-icon-wrap {
  width: 64px;
  height: 64px;
  border-radius: 16px;
  display: flex;
  align-items: center;
  justify-content: center;
  margin-bottom: 1.1rem;
  font-size: 1.6rem;
  transition: transform 0.3s ease;
}
.service-card:hover .service-icon-wrap {
  transform: scale(1.1) rotate(-3deg);
}
.service-title {
  font-family: var(--font-heading);
  font-weight: 700;
  font-size: 1rem;
  color: #1a1a2e;
  margin-bottom: 0.35rem;
}
.service-desc {
  font-size: 0.82rem;
  color: #6b7280;
  line-height: 1.5;
  margin-bottom: 0;
}
.service-arrow {
  position: absolute;
  bottom: 1.2rem;
  right: 1.25rem;
  color: #d1d5db;
  transition: color 0.3s, transform 0.3s;
  font-size: 0.85rem;
}
.service-card:hover .service-arrow {
  color: #1B4F72;
  transform: translateX(3px);
}

/* Stats Section */
.stat-card {
  border: none;
  border-radius: 14px;
  background: white;
  padding: 1.5rem;
  box-shadow: 0 4px 16px rgba(0,0,0,0.06);
  transition: transform 0.25s ease, box-shadow 0.25s ease;
}
.stat-card:hover {
  transform: translateY(-3px);
  box-shadow: 0 8px 24px rgba(0,0,0,0.1);
}

/* Flow steps */
.step-number {
  width: 52px;
  height: 52px;
  border-radius: 50%;
  background: linear-gradient(135deg, #1B4F72, #2E86C1);
  color: white;
  font-weight: 700;
  font-size: 1.2rem;
  display: flex;
  align-items: center;
  justify-content: center;
  margin: 0 auto 1rem;
  font-family: var(--font-heading);
  box-shadow: 0 4px 12px rgba(27,79,114,0.3);
}

/* Section titles */
.section-badge {
  display: inline-block;
  background: rgba(27,79,114,0.08);
  color: #1B4F72;
  border-radius: 50px;
  padding: 4px 16px;
  font-size: 0.78rem;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.07em;
  margin-bottom: 0.75rem;
}
</style>

<!-- ===== HERO SECTION ===== -->
<header class="hero-section text-white py-5">
  <div class="container py-4">
    <div class="row align-items-center gy-5">
      <!-- Left Text Content -->
      <div class="col-lg-6">
        <div class="hero-badge">
          <i class="fa-solid fa-lightbulb text-warning"></i>
          Portal Layanan Digital Kelurahan Surabaya
        </div>
        <h1 class="display-4 fw-bold mb-3 font-heading" style="line-height: 1.15;">
          Lentera <span class="text-warning">Surabaya</span>
        </h1>
        <p class="lead mb-4 text-white-50" style="font-size: 1.05rem;">
          Platform digital terpadu untuk warga Kelurahan Surabaya. Akses layanan administrasi, informasi, pengaduan, dan komunikasi dengan petugas — semua dalam satu portal.
        </p>
        
        <?php if (!currentUser()): ?>
          <div class="d-flex flex-wrap gap-3">
            <a href="<?= baseUrl('auth/login.php') ?>" class="btn btn-warning fw-semibold px-4 py-2.5 text-white" style="padding: 0.65rem 1.5rem; border-radius: 10px;">
              <i class="fa-solid fa-sign-in-alt me-2"></i> Masuk Akun Warga
            </a>
            <a href="<?= baseUrl('auth/register.php') ?>" class="btn btn-outline-light fw-semibold px-4" style="padding: 0.65rem 1.5rem; border-radius: 10px;">
              <i class="fa-solid fa-user-plus me-2"></i> Daftar Sekarang
            </a>
          </div>
        <?php else:
          $u = currentUser(); ?>
          <div class="d-flex flex-wrap gap-3">
            <?php if ($u['role'] === 'warga'): ?>
              <a href="<?= baseUrl('warga/dashboard.php') ?>" class="btn btn-warning fw-semibold px-4 text-white" style="padding: 0.65rem 1.5rem; border-radius: 10px;">
                <i class="fa-solid fa-gauge me-2"></i> Dashboard Saya
              </a>
            <?php else: ?>
              <a href="<?= baseUrl('petugas/dashboard.php') ?>" class="btn btn-warning fw-semibold px-4 text-white" style="padding: 0.65rem 1.5rem; border-radius: 10px;">
                <i class="fa-solid fa-chart-line me-2"></i> Panel Petugas
              </a>
            <?php endif; ?>
            <a href="<?= baseUrl('layanan-surat.php') ?>" class="btn btn-outline-light fw-semibold px-4" style="padding: 0.65rem 1.5rem; border-radius: 10px;">
              <i class="fa-solid fa-file-pen me-2"></i> Ajukan Surat
            </a>
          </div>
        <?php endif; ?>
      </div>
           <!-- Right Visual: Portal Introduction -->
      <div class="col-lg-6 d-none d-lg-flex align-items-center justify-content-center">
        <div style="width: 100%; max-width: 480px;">

          <!-- Tagline Card -->
          <div class="p-4 mb-3 rounded-4" style="background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.18); backdrop-filter: blur(12px);">
            <p class="mb-0 text-white" style="font-size: 1.05rem; line-height: 1.75; font-style: italic; opacity: 0.92;">
              &ldquo;Melayani dengan <strong class="text-warning">cepat</strong>, transparan, dan
              dapat diakses <strong class="text-warning">kapan saja</strong> — karena setiap warga berhak mendapat pelayanan terbaik.&rdquo;
            </p>
            <div class="d-flex align-items-center gap-2 mt-3">
              <div class="rounded-circle bg-warning d-flex align-items-center justify-content-center" style="width:36px;height:36px;flex-shrink:0;">
                <i class="fa-solid fa-landmark text-white" style="font-size:0.9rem;"></i>
              </div>
              <div>
                <div class="text-white fw-semibold" style="font-size:0.85rem;">Kelurahan Surabaya</div>
                <div class="text-white-50" style="font-size:0.75rem;">Portal Layanan Digital Resmi</div>
              </div>
            </div>
          </div>

          <!-- Feature Highlights -->
          <div class="d-grid gap-2">
            <?php
            $highlights = [
              ['icon' => 'fa-bolt',           'color' => '#f39c12', 'text' => 'Pengajuan surat online tanpa antre, proses lebih cepat'],
              ['icon' => 'fa-shield-halved',  'color' => '#2ecc71', 'text' => 'Data penduduk aman, terenkripsi, dan terlindungi'],
              ['icon' => 'fa-clock-rotate-left','color'=> '#3498db','text' => 'Lacak status permohonan secara real-time, 24 jam'],
              ['icon' => 'fa-comments',       'color' => '#e67e22', 'text' => 'Konsultasi & laporan langsung ke petugas kelurahan'],
            ];
            foreach ($highlights as $h): ?>
              <div class="d-flex align-items-center gap-3 px-3 py-2 rounded-3"
                   style="background: rgba(255,255,255,0.07); border: 1px solid rgba(255,255,255,0.12);">
                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                     style="width:38px;height:38px;background:rgba(255,255,255,0.1);">
                  <i class="fa-solid <?= $h['icon'] ?>" style="color:<?= $h['color'] ?>;font-size:1rem;"></i>
                </div>
                <span class="text-white" style="font-size:0.85rem;opacity:0.9;"><?= $h['text'] ?></span>
              </div>
            <?php endforeach; ?>
          </div>


        </div>
      </div>
    </div>
  </div>
</header>

<!-- ===== MAIN SERVICES GRID ===== -->
<section class="py-5 bg-light" style="background: #f0f4f8 !important;">
  <div class="container">
    <div class="text-center mb-5">
      <div class="section-badge"><i class="fa-solid fa-grid-2 me-1"></i> Menu Layanan</div>
      <h2 class="fw-bold text-dark font-heading mb-2">Layanan Terpadu Kelurahan</h2>
      <p class="text-muted mx-auto" style="max-width: 520px;">Akses seluruh layanan administrasi dan informasi Kelurahan Surabaya langsung dari sini, tanpa antre, tanpa batas waktu.</p>
    </div>

    <div class="row g-4">
      <?php
      $services = [
        [
          'title' => 'Data Warga',
          'desc' => 'Akses KTP digital dan data kependudukan Anda, serta visualisasi demografis kelurahan secara terbuka.',
          'icon' => 'fa-users',
          'url' => '/data-warga.php',
          'icon_bg' => 'rgba(39,174,96,0.12)',
          'icon_color' => '#27ae60',
          'accent' => '#27ae60',
        ],
        [
          'title' => 'Layanan Surat',
          'desc' => 'Ajukan SKD, SKTM, SKK, SKM, dan berbagai surat keterangan kelurahan secara online, kapan saja.',
          'icon' => 'fa-file-signature',
          'url' => '/layanan-surat.php',
          'icon_bg' => 'rgba(155,89,182,0.12)',
          'icon_color' => '#9b59b6',
          'accent' => '#9b59b6',
        ],
        [
          'title' => 'Info Kelurahan',
          'desc' => 'Profil, visi-misi, struktur organisasi, dan informasi resmi pemerintahan Kelurahan Surabaya.',
          'icon' => 'fa-circle-info',
          'url' => '/info-desa.php',
          'icon_bg' => 'rgba(243,156,18,0.12)',
          'icon_color' => '#f39c12',
          'accent' => '#f39c12',
        ],
        [
          'title' => 'Berita Kelurahan',
          'desc' => 'Informasi terkini: pengumuman resmi, kegiatan masyarakat, bantuan sosial, dan kabar wilayah.',
          'icon' => 'fa-newspaper',
          'url' => '/berita-desa.php',
          'icon_bg' => 'rgba(52,152,219,0.12)',
          'icon_color' => '#3498db',
          'accent' => '#3498db',
        ],
        [
          'title' => 'Lapor Kelurahan',
          'desc' => 'Laporkan masalah infrastruktur, keamanan, atau pelayanan. Setiap laporan ditindaklanjuti dalam 24 jam.',
          'icon' => 'fa-bullhorn',
          'url' => '/lapor-desa.php',
          'icon_bg' => 'rgba(231,76,60,0.12)',
          'icon_color' => '#e74c3c',
          'accent' => '#e74c3c',
        ],
        [
          'title' => 'Tanya Kelurahan',
          'desc' => 'Temukan jawaban dari FAQ terpadu atau tanya langsung ke petugas melalui chat dan WhatsApp Hotline.',
          'icon' => 'fa-comments',
          'url' => '/tanya-desa.php',
          'icon_bg' => 'rgba(230,126,34,0.12)',
          'icon_color' => '#e67e22',
          'accent' => '#e67e22',
        ],
        [
          'title' => 'Survey Kepuasan',
          'desc' => 'Berikan penilaian dan saran Anda. Suara warga menjadi landasan peningkatan kualitas layanan.',
          'icon' => 'fa-square-poll-horizontal',
          'url' => '/survey-desa.php',
          'icon_bg' => 'rgba(26,188,156,0.12)',
          'icon_color' => '#1abc9c',
          'accent' => '#1abc9c',
        ],
      ];
      foreach ($services as $svc): ?>
        <div class="col-md-6 col-lg-3">
          <a href="<?= baseUrl($svc['url']) ?>" class="service-card shadow-sm" style="--card-accent: <?= $svc['accent'] ?>;">
            <div class="service-icon-wrap" style="background: <?= $svc['icon_bg'] ?>;">
              <i class="fa-solid <?= $svc['icon'] ?>" style="color: <?= $svc['icon_color'] ?>;"></i>
            </div>
            <h5 class="service-title"><?= $svc['title'] ?></h5>
            <p class="service-desc"><?= $svc['desc'] ?></p>
            <i class="fa-solid fa-arrow-right service-arrow"></i>
          </a>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ===== STATISTICS SECTION ===== -->
<section class="py-5 bg-white">
  <div class="container">
    <div class="text-center mb-5">
      <div class="section-badge"><i class="fa-solid fa-chart-bar me-1"></i> Statistik</div>
      <h2 class="fw-bold text-dark font-heading mb-2">Lentera dalam Angka</h2>
      <p class="text-muted">Data nyata dari operasional portal layanan kelurahan digital Surabaya.</p>
    </div>

    <div class="row g-4 justify-content-center">
      <div class="col-md-3 col-sm-6">
        <div class="stat-card text-center">
          <div class="text-primary mb-3"><i class="fa-solid fa-map-location fs-1"></i></div>
          <h2 class="fw-bold text-primary font-heading display-6 mb-1 count-up" data-target="31">0</h2>
          <p class="text-muted mb-0 small fw-semibold">Kecamatan Surabaya</p>
        </div>
      </div>
      <div class="col-md-3 col-sm-6">
        <div class="stat-card text-center">
          <div class="text-success mb-3"><i class="fa-solid fa-building-flag fs-1"></i></div>
          <h2 class="fw-bold text-success font-heading display-6 mb-1 count-up" data-target="154">0</h2>
          <p class="text-muted mb-0 small fw-semibold">Kelurahan Surabaya</p>
        </div>
      </div>
      <div class="col-md-3 col-sm-6">
        <div class="stat-card text-center">
          <div class="text-warning mb-3"><i class="fa-solid fa-file-circle-check fs-1"></i></div>
          <h2 class="fw-bold text-warning font-heading display-6 mb-1 count-up-db" id="selesai-count" data-target="<?= $selesaiCount ?>">0</h2>
          <p class="text-muted mb-0 small fw-semibold">Surat Selesai Diterbitkan</p>
        </div>
      </div>
      <div class="col-md-3 col-sm-6">
        <div class="stat-card text-center">
          <div class="text-info mb-3"><i class="fa-solid fa-users fs-1"></i></div>
          <h2 class="fw-bold text-info font-heading display-6 mb-1 count-up-db" id="warga-terdaftar" data-target="<?= $wargaCount ?>">0</h2>
          <p class="text-muted mb-0 small fw-semibold">Warga Terdaftar Portal</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ===== HOW IT WORKS ===== -->
<section class="py-5" style="background: linear-gradient(135deg, #f8faff 0%, #eef3fb 100%);">
  <div class="container">
    <div class="text-center mb-5">
      <div class="section-badge"><i class="fa-solid fa-route me-1"></i> Cara Kerja</div>
      <h2 class="fw-bold text-dark font-heading mb-2">Cara Menggunakan Portal</h2>
      <p class="text-muted">Empat langkah mudah untuk memanfaatkan seluruh fitur Lentera Surabaya.</p>
    </div>

    <div class="row g-4 justify-content-center">
      <?php 
      $steps = [
        ['num' => 1, 'icon' => 'fa-user-plus', 'title' => 'Daftar Akun', 'desc' => 'Buat akun dengan NIK dan email Anda. Pastikan NIK sudah terdaftar di database kelurahan.'],
        ['num' => 2, 'icon' => 'fa-grip', 'title' => 'Pilih Layanan', 'desc' => 'Jelajahi 7 layanan tersedia: surat, info desa, laporan, berita, dan lainnya.'],
        ['num' => 3, 'icon' => 'fa-pen-to-square', 'title' => 'Isi & Kirim', 'desc' => 'Lengkapi formulir, lampirkan berkas yang diperlukan, dan kirimkan permohonan Anda.'],
        ['num' => 4, 'icon' => 'fa-check-double', 'title' => 'Pantau Status', 'desc' => 'Lacak perkembangan permohonan secara real-time melalui dashboard akun Anda.'],
      ];
      foreach ($steps as $step): ?>
        <div class="col-md-3 col-sm-6 text-center">
          <div class="step-number mx-auto"><?= $step['num'] ?></div>
          <div class="bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 52px; height: 52px; margin-top: -52px; margin-bottom: 1rem;">
            <!-- re-use just the icon inside the step circle -->
          </div>
          <h5 class="fw-bold text-dark mb-2 font-heading"><?= $step['title'] ?></h5>
          <p class="text-muted small mb-0"><?= $step['desc'] ?></p>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="text-center mt-5">
      <?php if (!currentUser()): ?>
        <a href="<?= baseUrl('auth/register.php') ?>" class="btn btn-primary btn-lg px-5 fw-semibold shadow" style="border-radius: 12px;">
          <i class="fa-solid fa-rocket me-2"></i> Mulai Sekarang — Gratis
        </a>
      <?php else: ?>
        <a href="<?= baseUrl('layanan-surat.php') ?>" class="btn btn-primary btn-lg px-5 fw-semibold shadow" style="border-radius: 12px;">
          <i class="fa-solid fa-file-pen me-2"></i> Ajukan Surat Sekarang
        </a>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- ===== QUICK LINKS / CTA BANNER ===== -->
<section class="py-5" style="background: linear-gradient(135deg, #1B4F72 0%, #2E86C1 100%);">
  <div class="container text-center text-white">
    <h3 class="fw-bold mb-2 font-heading">Butuh Bantuan atau Ada Pertanyaan?</h3>
    <p class="text-white-50 mb-4">Tim petugas kelurahan siap membantu Anda melalui berbagai saluran komunikasi yang tersedia.</p>
    <div class="d-flex flex-wrap gap-3 justify-content-center">
      <a href="<?= baseUrl('tanya-desa.php') ?>" class="btn btn-light fw-semibold px-4 py-2" style="border-radius: 10px; color: #1B4F72;">
        <i class="fa-solid fa-circle-question me-2"></i> Lihat FAQ
      </a>
      <a href="<?= baseUrl('lapor-desa.php') ?>" class="btn btn-warning text-white fw-semibold px-4 py-2" style="border-radius: 10px;">
        <i class="fa-solid fa-bullhorn me-2"></i> Kirim Laporan
      </a>
      <a href="https://wa.me/6281234567890" target="_blank" class="btn btn-success fw-semibold px-4 py-2" style="border-radius: 10px;">
        <i class="fa-brands fa-whatsapp me-2"></i> WhatsApp Hotline
      </a>
    </div>
  </div>
</section>

<script>
function animateCount(element, start, end, duration) {
    if (start === end) { element.textContent = end.toLocaleString('id-ID'); return; }
    const range = end - start;
    let startTime = null;
    function step(timestamp) {
        if (!startTime) startTime = timestamp;
        const progress = Math.min((timestamp - startTime) / duration, 1);
        const ease = 1 - Math.pow(1 - progress, 3);
        element.textContent = Math.floor(ease * range + start).toLocaleString('id-ID');
        if (progress < 1) requestAnimationFrame(step);
        else element.textContent = end.toLocaleString('id-ID');
    }
    requestAnimationFrame(step);
}

document.addEventListener('DOMContentLoaded', () => {
    // Animate database counters
    document.querySelectorAll('.count-up-db').forEach(counter => {
        const target = parseInt(counter.getAttribute('data-target')) || 0;
        animateCount(counter, 0, target, 1500);
    });

    // Animate static counters on scroll
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const el = entry.target;
                const target = parseInt(el.getAttribute('data-target')) || 0;
                animateCount(el, 0, target, 1500);
                observer.unobserve(el);
            }
        });
    }, { threshold: 0.5 });

    document.querySelectorAll('.count-up').forEach(el => observer.observe(el));
});
</script>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
