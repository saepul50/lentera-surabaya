<?php
$pageTitle = 'Info Kelurahan';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<!-- Hero Section -->
<header class="bg-gradient-primary text-white py-5 text-center shadow">
  <div class="container py-3">
    <h1 class="display-5 fw-bold mb-2 font-heading">Info Kelurahan</h1>
    <p class="lead mb-0">Mengenal lebih dekat profil, visi-misi, dan struktur pemerintahan Kelurahan Surabaya.</p>
  </div>
</header>

<div class="container py-5">
  <!-- Tab Navigation -->
  <ul class="nav nav-pills justify-content-center mb-5 gap-2 flex-wrap" id="infoTab" role="tablist">
    <li class="nav-item" role="presentation">
      <button class="nav-link active px-4 py-2 fw-semibold" id="profil-tab" data-bs-toggle="tab" data-bs-target="#profil" type="button" role="tab">
        <i class="fa-solid fa-landmark me-2"></i> Profil Kelurahan
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link px-4 py-2 fw-semibold" id="visi-tab" data-bs-toggle="tab" data-bs-target="#visi" type="button" role="tab">
        <i class="fa-solid fa-bullseye me-2"></i> Visi & Misi
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link px-4 py-2 fw-semibold" id="struktur-tab" data-bs-toggle="tab" data-bs-target="#struktur" type="button" role="tab">
        <i class="fa-solid fa-sitemap me-2"></i> Struktur Organisasi
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link px-4 py-2 fw-semibold" id="lokasi-tab" data-bs-toggle="tab" data-bs-target="#lokasi" type="button" role="tab">
        <i class="fa-solid fa-map-location-dot me-2"></i> Lokasi & Kontak
      </button>
    </li>
  </ul>

  <div class="tab-content" id="infoTabContent">
    <!-- Tab 1: Profil -->
    <div class="tab-pane fade show active" id="profil" role="tabpanel" aria-labelledby="profil-tab">
      <div class="row g-4 align-items-center mb-5">
        <div class="col-lg-6">
          <span class="badge bg-primary mb-3 px-3 py-2">Profil Resmi</span>
          <h2 class="fw-bold text-dark mb-4 font-heading">Kelurahan Surabaya — Melayani dengan Sepenuh Hati</h2>
          <p class="text-muted mb-3">Kelurahan Surabaya merupakan unit administrasi pemerintahan terkecil di bawah Kecamatan yang bertugas memberikan pelayanan langsung kepada masyarakat di bidang pemerintahan, pembangunan, kemasyarakatan, dan administrasi kependudukan.</p>
          <p class="text-muted mb-4">Melalui platform Lentera Surabaya, kami berkomitmen untuk menghadirkan pelayanan publik yang cepat, transparan, dan mudah diakses oleh seluruh warga tanpa harus antre di kantor kelurahan.</p>
          
          <div class="row g-3">
            <div class="col-sm-6">
              <div class="d-flex align-items-center">
                <div class="bg-primary-subtle text-primary rounded-3 p-2.5 me-3" style="padding: 0.6rem;">
                  <i class="fa-solid fa-map-marker-alt fs-5"></i>
                </div>
                <div>
                  <p class="text-muted small mb-0">Wilayah</p>
                  <p class="fw-semibold text-dark mb-0 small">Kota Surabaya, Jawa Timur</p>
                </div>
              </div>
            </div>
            <div class="col-sm-6">
              <div class="d-flex align-items-center">
                <div class="bg-success-subtle text-success rounded-3 p-2.5 me-3" style="padding: 0.6rem;">
                  <i class="fa-solid fa-calendar-check fs-5"></i>
                </div>
                <div>
                  <p class="text-muted small mb-0">Jam Operasional</p>
                  <p class="fw-semibold text-dark mb-0 small">Senin – Jumat, 08:00–15:00</p>
                </div>
              </div>
            </div>
            <div class="col-sm-6">
              <div class="d-flex align-items-center">
                <div class="bg-warning-subtle text-warning rounded-3 p-2.5 me-3" style="padding: 0.6rem;">
                  <i class="fa-solid fa-users fs-5"></i>
                </div>
                <div>
                  <p class="text-muted small mb-0">Jumlah Penduduk</p>
                  <p class="fw-semibold text-dark mb-0 small">± 2.98 Juta Jiwa (BPS)</p>
                </div>
              </div>
            </div>
            <div class="col-sm-6">
              <div class="d-flex align-items-center">
                <div class="bg-info-subtle text-info rounded-3 p-2.5 me-3" style="padding: 0.6rem;">
                  <i class="fa-solid fa-home fs-5"></i>
                </div>
                <div>
                  <p class="text-muted small mb-0">RW / RT</p>
                  <p class="fw-semibold text-dark mb-0 small">4 RW / 12 RT</p>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <div class="col-lg-6">
          <!-- Infographic Stats -->
          <div class="row g-3">
            <div class="col-6">
              <div class="card border-0 bg-white p-4 text-center shadow-sm card-hover">
                <div class="text-primary mb-2"><i class="fa-solid fa-map-location-dot display-6"></i></div>
                <h3 class="fw-bold text-primary font-heading mb-1">31</h3>
                <p class="text-muted small mb-0">Kecamatan di Surabaya</p>
              </div>
            </div>
            <div class="col-6">
              <div class="card border-0 bg-white p-4 text-center shadow-sm card-hover">
                <div class="text-success mb-2"><i class="fa-solid fa-building-flag display-6"></i></div>
                <h3 class="fw-bold text-success font-heading mb-1">154</h3>
                <p class="text-muted small mb-0">Kelurahan di Surabaya</p>
              </div>
            </div>
            <div class="col-6">
              <div class="card border-0 bg-white p-4 text-center shadow-sm card-hover">
                <div class="text-warning mb-2"><i class="fa-solid fa-file-signature display-6"></i></div>
                <h3 class="fw-bold text-warning font-heading mb-1">7+</h3>
                <p class="text-muted small mb-0">Jenis Surat Tersedia</p>
              </div>
            </div>
            <div class="col-6">
              <div class="card border-0 bg-white p-4 text-center shadow-sm card-hover">
                <div class="text-info mb-2"><i class="fa-solid fa-headset display-6"></i></div>
                <h3 class="fw-bold text-info font-heading mb-1">24/7</h3>
                <p class="text-muted small mb-0">Portal Online Aktif</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Tab 2: Visi Misi -->
    <div class="tab-pane fade" id="visi" role="tabpanel" aria-labelledby="visi-tab">
      <div class="row g-4 justify-content-center">
        <div class="col-lg-10">
          <!-- Visi -->
          <div class="card border-0 bg-white shadow-sm mb-4 overflow-hidden">
            <div class="card-header bg-gradient-primary text-white py-4 px-4">
              <div class="d-flex align-items-center">
                <div class="rounded-circle bg-white bg-opacity-20 p-3 me-3">
                  <i class="fa-solid fa-eye text-white fs-3"></i>
                </div>
                <div>
                  <h4 class="fw-bold mb-0 font-heading">Visi</h4>
                  <small class="text-white-50">Tujuan jangka panjang pemerintahan kelurahan</small>
                </div>
              </div>
            </div>
            <div class="card-body p-5">
              <blockquote class="blockquote text-center py-3">
                <p class="lead fw-bold text-dark font-heading mb-4" style="font-size: 1.3rem; line-height: 1.6;">
                  "Mewujudkan Kelurahan yang Inovatif, Bersih, dan Berdaya Saing Tinggi untuk Melayani Masyarakat Surabaya yang Sejahtera dan Berkeadilan."
                </p>
                <footer class="blockquote-footer mt-2">Visi Kelurahan Surabaya 2024–2029</footer>
              </blockquote>
            </div>
          </div>
          
          <!-- Misi -->
          <div class="card border-0 bg-white shadow-sm">
            <div class="card-header bg-light py-4 px-4">
              <div class="d-flex align-items-center">
                <div class="rounded-circle bg-primary bg-opacity-20 p-3 me-3" style="background-color: rgba(27,79,114,0.15) !important;">
                  <i class="fa-solid fa-list-check text-primary fs-3"></i>
                </div>
                <div>
                  <h4 class="fw-bold mb-0 text-dark font-heading">Misi</h4>
                  <small class="text-muted">Program aksi yang dilaksanakan untuk mewujudkan visi</small>
                </div>
              </div>
            </div>
            <div class="card-body p-4">
              <div class="row g-3">
                <?php 
                $misi = [
                  ["icon" => "fa-people-group", "color" => "success", "title" => "Penguatan Pelayanan Publik", "desc" => "Meningkatkan kualitas dan kecepatan pelayanan administrasi kependudukan berbasis digital kepada seluruh masyarakat."],
                  ["icon" => "fa-shield-halved", "color" => "primary", "title" => "Tata Kelola yang Transparan", "desc" => "Menyelenggarakan pemerintahan yang bersih, akuntabel, dan bebas dari praktik korupsi, kolusi, dan nepotisme."],
                  ["icon" => "fa-seedling", "color" => "warning", "title" => "Pemberdayaan Masyarakat", "desc" => "Mendorong partisipasi aktif warga dalam setiap program pembangunan dan kemasyarakatan melalui forum warga."],
                  ["icon" => "fa-wifi", "color" => "info", "title" => "Percepatan Layanan Digital", "desc" => "Mengoptimalkan pemanfaatan teknologi informasi untuk memberikan layanan yang efisien dan mudah diakses."],
                  ["icon" => "fa-hand-holding-heart", "color" => "danger", "title" => "Peningkatan Kesejahteraan", "desc" => "Melaksanakan program sosial dan pemberdayaan ekonomi untuk meningkatkan taraf hidup warga."],
                  ["icon" => "fa-leaf", "color" => "success", "title" => "Lingkungan Berkelanjutan", "desc" => "Menciptakan lingkungan yang bersih, hijau, dan nyaman melalui program pengelolaan lingkungan hidup terpadu."],
                ];
                foreach ($misi as $i => $m): ?>
                  <div class="col-md-6">
                    <div class="d-flex align-items-start p-3 rounded-3 bg-light card-hover">
                      <div class="rounded-3 bg-<?= $m['color'] ?>-subtle text-<?= $m['color'] ?> p-2.5 me-3 flex-shrink-0" style="padding: 0.6rem;">
                        <i class="fa-solid <?= $m['icon'] ?> fs-5"></i>
                      </div>
                      <div>
                        <h6 class="fw-bold text-dark mb-1 font-heading"><?= $i + 1 ?>. <?= $m['title'] ?></h6>
                        <p class="text-muted small mb-0"><?= $m['desc'] ?></p>
                      </div>
                    </div>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Tab 3: Struktur Organisasi -->
    <div class="tab-pane fade" id="struktur" role="tabpanel" aria-labelledby="struktur-tab">
      <h4 class="fw-bold text-center text-dark mb-5 font-heading">Struktur Organisasi Pemerintah Kelurahan</h4>
      
      <!-- Org Chart Tree -->
      <div class="org-chart text-center">
        <style>
          .org-chart .node-card {
            display: inline-block;
            width: 180px;
            background: white;
            border-radius: 12px;
            padding: 16px 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.07);
            border-top: 4px solid;
            position: relative;
            transition: transform 0.2s, box-shadow 0.2s;
            text-align: center;
          }
          .org-chart .node-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 24px rgba(0,0,0,0.12);
          }
          .org-chart .connector {
            width: 2px;
            height: 30px;
            background: #dee2e6;
            margin: 0 auto;
          }
          .org-chart .connector-h {
            height: 2px;
            background: #dee2e6;
          }
          .org-chart .branch-wrapper {
            display: flex;
            align-items: flex-start;
            justify-content: center;
            gap: 16px;
            flex-wrap: wrap;
          }
          .org-chart .branch-item {
            display: flex;
            flex-direction: column;
            align-items: center;
          }
        </style>

        <!-- Level 1: Lurah -->
        <div class="mb-0">
          <div class="node-card mx-auto border-primary" style="border-top-color: #1b4f72; background: linear-gradient(135deg, #1b4f72, #2e86c1); color: white; width: 200px;">
            <div class="rounded-circle bg-white bg-opacity-20 d-flex align-items-center justify-content-center mx-auto mb-2" style="width: 44px; height: 44px;">
              <i class="fa-solid fa-star text-warning fs-5"></i>
            </div>
            <h6 class="fw-bold mb-0 font-heading text-white" style="font-size: 0.85rem;">LURAH</h6>
            <small class="text-white-50" style="font-size: 0.7rem;">Kepala Kelurahan</small>
          </div>
        </div>

        <div class="connector mx-auto"></div>

        <!-- Level 2: Sekretaris -->
        <div class="mb-0">
          <div class="node-card mx-auto" style="border-top-color: #2e86c1; width: 190px;">
            <div class="rounded-circle bg-primary-subtle d-flex align-items-center justify-content-center mx-auto mb-2" style="width: 40px; height: 40px;">
              <i class="fa-solid fa-user-tie text-primary fs-5"></i>
            </div>
            <h6 class="fw-bold mb-0 text-dark font-heading" style="font-size: 0.85rem;">SEKRETARIS</h6>
            <small class="text-muted" style="font-size: 0.7rem;">Kelurahan</small>
          </div>
        </div>

        <div class="connector mx-auto"></div>

        <!-- Level 3: Kasi Sections -->
        <div class="branch-wrapper">
          <?php 
          $kasi = [
            ["title" => "KASI PEMERINTAHAN", "sub" => "Administrasi & Kependudukan", "icon" => "fa-landmark", "color" => "success"],
            ["title" => "KASI EKBANG", "sub" => "Ekonomi & Pembangunan", "icon" => "fa-chart-line", "color" => "warning"],
            ["title" => "KASI KESMAS", "sub" => "Kesejahteraan Masyarakat", "icon" => "fa-heart-pulse", "color" => "danger"],
            ["title" => "KASI TRANTIB", "sub" => "Ketertiban & Ketentraman", "icon" => "fa-shield-halved", "color" => "info"],
          ];
          foreach ($kasi as $k): ?>
            <div class="branch-item">
              <div class="connector mx-auto"></div>
              <div class="node-card" style="border-top-color: var(--bs-<?= $k['color'] ?>);">
                <div class="rounded-circle bg-<?= $k['color'] ?>-subtle d-flex align-items-center justify-content-center mx-auto mb-2" style="width: 36px; height: 36px;">
                  <i class="fa-solid <?= $k['icon'] ?> text-<?= $k['color'] ?> fs-6"></i>
                </div>
                <h6 class="fw-bold mb-0 text-dark font-heading" style="font-size: 0.75rem;"><?= $k['title'] ?></h6>
                <small class="text-muted" style="font-size: 0.65rem;"><?= $k['sub'] ?></small>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <!-- Tab 4: Lokasi & Kontak -->
    <div class="tab-pane fade" id="lokasi" role="tabpanel" aria-labelledby="lokasi-tab">
      <div class="row g-4">
        <div class="col-lg-7">
          <!-- Map Embed Placeholder -->
          <div class="card border-0 shadow-sm overflow-hidden mb-4" style="min-height: 350px;">
            <iframe 
              src="https://www.openstreetmap.org/export/embed.html?bbox=112.5%2C-7.35%2C112.85%2C-7.1&layer=mapnik&marker=-7.2575%2C112.7521"
              width="100%" 
              height="350" 
              style="border:0;" 
              allowfullscreen="" 
              loading="lazy"
              title="Peta Wilayah Surabaya">
            </iframe>
          </div>
          <a href="https://www.openstreetmap.org/?mlat=-7.2575&mlon=112.7521#map=12/-7.2575/112.7521" target="_blank" class="btn btn-outline-primary w-100 py-2">
            <i class="fa-solid fa-map me-2"></i> Buka Peta Penuh di Browser
          </a>
        </div>
        
        <div class="col-lg-5">
          <div class="card border-0 bg-white p-4 shadow-sm mb-4 card-hover">
            <h5 class="fw-bold text-dark mb-4 font-heading"><i class="fa-solid fa-phone text-primary me-2"></i> Kontak & Alamat</h5>
            
            <ul class="list-unstyled">
              <li class="d-flex align-items-start mb-3 pb-3 border-bottom">
                <div class="bg-primary-subtle text-primary rounded-3 p-2 me-3 flex-shrink-0">
                  <i class="fa-solid fa-location-dot fs-5"></i>
                </div>
                <div>
                  <h6 class="fw-bold text-dark mb-1 small">Alamat Kantor</h6>
                  <p class="text-muted small mb-0">Jl. Kelurahan Surabaya No. 12, Surabaya, Jawa Timur 60000</p>
                </div>
              </li>
              <li class="d-flex align-items-start mb-3 pb-3 border-bottom">
                <div class="bg-success-subtle text-success rounded-3 p-2 me-3 flex-shrink-0">
                  <i class="fa-brands fa-whatsapp fs-5"></i>
                </div>
                <div>
                  <h6 class="fw-bold text-dark mb-1 small">WhatsApp Hotline</h6>
                  <a href="https://wa.me/6281234567890" target="_blank" class="text-muted small text-decoration-none">+62 812-3456-7890</a>
                </div>
              </li>
              <li class="d-flex align-items-start mb-3 pb-3 border-bottom">
                <div class="bg-warning-subtle text-warning rounded-3 p-2 me-3 flex-shrink-0">
                  <i class="fa-solid fa-phone fs-5"></i>
                </div>
                <div>
                  <h6 class="fw-bold text-dark mb-1 small">Telepon Kantor</h6>
                  <p class="text-muted small mb-0">(031) 123-4567</p>
                </div>
              </li>
              <li class="d-flex align-items-start mb-0">
                <div class="bg-info-subtle text-info rounded-3 p-2 me-3 flex-shrink-0">
                  <i class="fa-solid fa-envelope fs-5"></i>
                </div>
                <div>
                  <h6 class="fw-bold text-dark mb-1 small">Surel Resmi</h6>
                  <a href="mailto:info@lentera-surabaya.id" class="text-muted small text-decoration-none">info@lentera-surabaya.id</a>
                </div>
              </li>
            </ul>
          </div>
          
          <div class="card border-0 bg-light p-4 shadow-sm">
            <h6 class="fw-bold text-dark mb-3 font-heading"><i class="fa-solid fa-clock text-warning me-2"></i> Jam Operasional</h6>
            <table class="table table-borderless table-sm text-dark mb-0">
              <tr><td class="text-muted small">Senin – Kamis</td><td class="fw-semibold small text-end">08:00 – 15:00 WIB</td></tr>
              <tr><td class="text-muted small">Jumat</td><td class="fw-semibold small text-end">08:00 – 11:00 WIB</td></tr>
              <tr><td class="text-muted small text-danger">Sabtu – Minggu</td><td class="fw-semibold small text-end text-danger">Tutup</td></tr>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
