<?php
$pageTitle = 'Tanya & Bantuan Kelurahan';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';

$user = currentUser();

$faqList = [
    [
        'kategori' => 'Layanan Surat',
        'q' => 'Apa saja jenis surat yang bisa diajukan melalui Lentera Surabaya?',
        'a' => 'Saat ini Lentera Surabaya mendukung 4 jenis surat utama: SKD (Surat Keterangan Domisili), SKTM (Surat Keterangan Tidak Mampu), SKK (Surat Keterangan Kelahiran), dan SKM (Surat Keterangan Kematian). Jenis surat lain akan segera hadir.'
    ],
    [
        'kategori' => 'Layanan Surat',
        'q' => 'Berapa lama proses pengerjaan surat setelah diajukan?',
        'a' => 'Setelah berkas pengajuan lengkap, petugas biasanya akan memverifikasi dalam 1–2 hari kerja. Anda akan mendapat notifikasi status melalui dashboard akun Lentera Surabaya Anda.'
    ],
    [
        'kategori' => 'Layanan Surat',
        'q' => 'Apakah saya harus datang ke kantor kelurahan setelah mengajukan online?',
        'a' => 'Untuk saat ini, pengambilan surat fisik yang sudah ditandatangani dan distempel tetap dilakukan di kantor kelurahan. Kami sedang mengembangkan fitur cetak surat digital yang dapat diunduh langsung dari portal.'
    ],
    [
        'kategori' => 'Akun & Registrasi',
        'q' => 'Saya tidak bisa mendaftar, NIK saya selalu ditolak. Apa yang harus saya lakukan?',
        'a' => 'NIK yang digunakan untuk registrasi harus sudah terdaftar di database kependudukan Kelurahan Surabaya. Jika NIK Anda belum terdaftar, silakan kunjungi kantor kelurahan untuk melakukan pendataan terlebih dahulu.'
    ],
    [
        'kategori' => 'Akun & Registrasi',
        'q' => 'Bagaimana cara mengganti atau mereset password akun saya?',
        'a' => 'Saat ini, fitur reset password mandiri masih dalam pengembangan. Jika Anda lupa password, silakan hubungi petugas kelurahan dengan membawa KTP asli untuk verifikasi identitas, dan petugas akan membantu mereset akun Anda.'
    ],
    [
        'kategori' => 'Teknis & Lainnya',
        'q' => 'Portal tidak bisa dibuka atau tampil error. Apa yang harus saya lakukan?',
        'a' => 'Coba langkah berikut: (1) Muat ulang halaman (Ctrl+F5 / Cmd+Shift+R), (2) Hapus cache browser, (3) Gunakan browser versi terbaru (Chrome, Firefox, atau Edge), (4) Pastikan koneksi internet stabil. Jika masalah berlanjut, hubungi kami melalui WhatsApp.'
    ],
    [
        'kategori' => 'Teknis & Lainnya',
        'q' => 'Apakah data kependudukan saya aman di portal ini?',
        'a' => 'Ya. Semua data yang Anda masukkan dilindungi menggunakan enkripsi dan tidak akan dibagikan kepada pihak ketiga. Portal Lentera Surabaya dikelola langsung oleh pemerintah Kelurahan Surabaya sesuai dengan regulasi perlindungan data pribadi.'
    ],
    [
        'kategori' => 'Laporan & Pengaduan',
        'q' => 'Bagaimana cara melacak status laporan pengaduan yang sudah saya kirim?',
        'a' => 'Simpan nomor tiket laporan yang Anda terima setelah mengirimkan laporan. Saat ini pelacakan masih dilakukan via konfirmasi langsung dengan menghubungi kantor kelurahan menggunakan nomor tiket tersebut. Fitur lacak laporan online sedang kami kembangkan.'
    ],
];
?>

<!-- Hero Section -->
<header class="bg-gradient-primary text-white py-5 text-center shadow">
  <div class="container py-3">
    <h1 class="display-5 fw-bold mb-2 font-heading">Tanya & Bantuan Kelurahan</h1>
    <p class="lead mb-0">Temukan jawaban atas pertanyaan umum Anda atau hubungi petugas kelurahan secara langsung.</p>
  </div>
</header>

<div class="container py-5">
  
  <!-- Search Bar FAQ -->
  <div class="row justify-content-center mb-5">
    <div class="col-lg-6">
      <div class="input-group input-group-lg shadow-sm">
        <span class="input-group-text bg-white border-end-0 text-muted fs-5"><i class="fa-solid fa-magnifying-glass"></i></span>
        <input type="text" id="searchFaq" class="form-control border-start-0 ps-0 fw-medium" placeholder="Cari pertanyaan...">
      </div>
      <p class="text-center text-muted small mt-2" id="faqCount"><?= count($faqList) ?> pertanyaan tersedia</p>
    </div>
  </div>

  <div class="row g-4">
    <!-- FAQ Accordion -->
    <div class="col-lg-8">
      <div class="accordion" id="faqAccordion">
        <?php foreach ($faqList as $i => $faq): ?>
          <div class="accordion-item border-0 bg-white shadow-sm rounded-3 mb-3 faq-item" data-question="<?= htmlspecialchars(strtolower($faq['q'])) ?>" data-answer="<?= htmlspecialchars(strtolower($faq['a'])) ?>">
            <h2 class="accordion-header" id="faq-head-<?= $i ?>">
              <button class="accordion-button collapsed rounded-3 fw-semibold text-dark bg-white" 
                type="button" data-bs-toggle="collapse" data-bs-target="#faq-body-<?= $i ?>" 
                aria-expanded="false" aria-controls="faq-body-<?= $i ?>" style="font-size: 0.95rem;">
                <span class="me-3">
                  <i class="fa-solid fa-circle-question text-primary"></i>
                </span>
                <?= htmlspecialchars($faq['q']) ?>
              </button>
            </h2>
            <div id="faq-body-<?= $i ?>" class="accordion-collapse collapse" aria-labelledby="faq-head-<?= $i ?>" data-bs-parent="#faqAccordion">
              <div class="accordion-body text-muted" style="font-size: 0.9rem; border-left: 3px solid #1B4F72; margin: 0 16px 16px; padding-left: 16px; border-radius: 0;">
                <span class="badge bg-primary-subtle text-primary small rounded-pill me-2 mb-2 d-inline-block"><?= htmlspecialchars($faq['kategori']) ?></span><br>
                <?= htmlspecialchars($faq['a']) ?>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <!-- Empty state (when search finds nothing) -->
      <div id="faqEmpty" class="text-center py-5 d-none">
        <i class="fa-regular fa-face-sad-tear display-1 text-muted mb-3"></i>
        <h5 class="fw-bold text-muted font-heading">Pertanyaan Tidak Ditemukan</h5>
        <p class="text-muted">Coba kata kunci lain, atau hubungi petugas kami langsung.</p>
      </div>
    </div>

    <!-- Contact Sidebar -->
    <div class="col-lg-4">
      <!-- Masih ada pertanyaan? -->
      <div class="card border-0 bg-white p-4 shadow-sm mb-4 card-hover">
        <h5 class="fw-bold text-dark mb-3 font-heading"><i class="fa-solid fa-headset text-primary me-2"></i> Masih Butuh Bantuan?</h5>
        <p class="text-muted small mb-4">Jika jawaban yang Anda cari tidak ada di daftar FAQ, hubungi kami langsung melalui saluran di bawah ini.</p>

        <div class="d-grid gap-2">
          <a href="https://wa.me/6281234567890?text=Halo+Petugas+Lentera+Surabaya%2C+saya+ingin+bertanya+mengenai..." target="_blank" class="btn btn-success py-2.5" style="padding: 0.65rem;">
            <i class="fa-brands fa-whatsapp me-2 fs-5"></i> Chat via WhatsApp
          </a>
          <?php if ($user): ?>
            <button class="btn btn-primary py-2.5" id="btnOpenChatFaq" style="padding: 0.65rem;">
              <i class="fa-solid fa-comments me-2 fs-5"></i> Tanya Petugas (Chat)
            </button>
          <?php else: ?>
            <a href="/auth/login.php" class="btn btn-outline-primary py-2.5" style="padding: 0.65rem;">
              <i class="fa-solid fa-sign-in-alt me-2"></i> Login untuk Chat Petugas
            </a>
          <?php endif; ?>
        </div>
      </div>

      <!-- Kategori FAQ pills -->
      <div class="card border-0 bg-white p-4 shadow-sm mb-4">
        <h6 class="fw-bold text-dark mb-3 font-heading"><i class="fa-solid fa-tags text-warning me-2"></i> Filter Kategori FAQ</h6>
        <div class="d-flex flex-wrap gap-2">
          <button class="btn btn-sm btn-primary rounded-pill px-3 faq-filter-btn" data-filter="all">Semua</button>
          <button class="btn btn-sm btn-outline-secondary rounded-pill px-3 faq-filter-btn" data-filter="Layanan Surat">Layanan Surat</button>
          <button class="btn btn-sm btn-outline-secondary rounded-pill px-3 faq-filter-btn" data-filter="Akun & Registrasi">Akun</button>
          <button class="btn btn-sm btn-outline-secondary rounded-pill px-3 faq-filter-btn" data-filter="Teknis & Lainnya">Teknis</button>
          <button class="btn btn-sm btn-outline-secondary rounded-pill px-3 faq-filter-btn" data-filter="Laporan & Pengaduan">Laporan</button>
        </div>
      </div>

      <!-- Contact Info -->
      <div class="card border-0 bg-light p-4 shadow-sm">
        <h6 class="fw-bold text-dark mb-3 font-heading"><i class="fa-solid fa-building text-primary me-2"></i> Info Kantor</h6>
        <ul class="list-unstyled mb-0">
          <li class="d-flex align-items-start mb-2">
            <i class="fa-solid fa-clock text-muted me-2 mt-0.5"></i>
            <div><p class="fw-semibold text-dark mb-0 small">Jam Pelayanan</p>
            <p class="text-muted small mb-0">Senin–Kamis 08:00–15:00, Jumat 08:00–11:00</p></div>
          </li>
          <li class="d-flex align-items-start mb-2">
            <i class="fa-solid fa-phone text-muted me-2 mt-0.5"></i>
            <div><p class="fw-semibold text-dark mb-0 small">Telepon</p>
            <p class="text-muted small mb-0">(031) 123-4567</p></div>
          </li>
          <li class="d-flex align-items-start">
            <i class="fa-solid fa-envelope text-muted me-2 mt-0.5"></i>
            <div><p class="fw-semibold text-dark mb-0 small">Email</p>
            <a href="mailto:info@lentera-surabaya.id" class="text-muted small text-decoration-none">info@lentera-surabaya.id</a></div>
          </li>
        </ul>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.getElementById('searchFaq');
    const faqItems = document.querySelectorAll('.faq-item');
    const faqEmpty = document.getElementById('faqEmpty');
    const faqCount = document.getElementById('faqCount');
    const filterBtns = document.querySelectorAll('.faq-filter-btn');
    let activeFilter = 'all';

    function applyFilters() {
        const query = searchInput.value.toLowerCase().trim();
        let visible = 0;
        faqItems.forEach(item => {
            const q = item.getAttribute('data-question');
            const a = item.getAttribute('data-answer');
            const kat = item.querySelector('.badge') ? item.querySelector('.badge').textContent.trim() : '';
            const matchSearch = !query || q.includes(query) || a.includes(query);
            const matchFilter = activeFilter === 'all' || kat === activeFilter;
            if (matchSearch && matchFilter) {
                item.style.display = '';
                visible++;
            } else {
                item.style.display = 'none';
            }
        });
        faqEmpty.classList.toggle('d-none', visible > 0);
        faqCount.textContent = `${visible} pertanyaan tersedia`;
    }

    searchInput.addEventListener('input', applyFilters);

    filterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            filterBtns.forEach(b => { b.classList.remove('btn-primary'); b.classList.add('btn-outline-secondary'); });
            btn.classList.add('btn-primary');
            btn.classList.remove('btn-outline-secondary');
            activeFilter = btn.getAttribute('data-filter');
            applyFilters();
        });
    });
});
</script>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
