<?php
$pageTitle = 'Berita & Pengumuman Kelurahan';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
require_once __DIR__ . '/config/database.php';

$beritaList = [];
if ($pdo) {
    try {
        $stmt = $pdo->query("
            SELECT b.*, u.nama_lengkap as penulis 
            FROM berita b 
            LEFT JOIN users u ON b.created_by = u.id 
            WHERE b.is_published = 1 
            ORDER BY b.created_at DESC
        ");
        $beritaList = $stmt->fetchAll();
    } catch (Exception $e) {
        error_log("Failed to fetch news: " . $e->getMessage());
    }
}

$kategoris = ['Semua', 'Pengumuman', 'Kegiatan Warga', 'Info Kesehatan', 'Pembangunan'];

$colorMap = [
    'Pengumuman' => 'primary',
    'Kegiatan Warga' => 'success',
    'Info Kesehatan' => 'warning',
    'Pembangunan' => 'danger'
];
?>

<!-- Hero Section -->
<header class="bg-gradient-primary text-white py-5 text-center shadow">
  <div class="container py-3">
    <h1 class="display-5 fw-bold mb-2 font-heading">Berita & Pengumuman Kelurahan</h1>
    <p class="lead mb-0">Informasi terkini, kegiatan, dan pengumuman resmi dari Kelurahan Surabaya untuk warga.</p>
  </div>
</header>

<div class="container py-5">
  <!-- Search & Filter Row -->
  <div class="row align-items-center mb-5 g-3">
    <div class="col-md-5">
      <div class="input-group">
        <span class="input-group-text bg-white border-end-0 text-muted"><i class="fa-solid fa-search"></i></span>
        <input type="text" id="searchBerita" class="form-control border-start-0 ps-0" placeholder="Cari berita atau pengumuman...">
      </div>
    </div>
    <div class="col-md-7">
      <div class="d-flex flex-wrap gap-2">
        <?php foreach ($kategoris as $kat): ?>
          <button class="btn filter-btn <?= $kat === 'Semua' ? 'btn-primary' : 'btn-outline-secondary' ?> btn-sm px-3 rounded-pill" data-filter="<?= $kat ?>">
            <?= $kat ?>
          </button>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <!-- Berita Grid -->
  <div class="row g-4" id="beritaContainer">
    <?php foreach ($beritaList as $berita): 
        $katColor = $colorMap[$berita['kategori']] ?? 'secondary';
        $iconClass = $berita['ikon'] ?: 'bi-newspaper';
        $isBi = strpos($iconClass, 'bi-') === 0;
        $iconHtml = $isBi ? "<i class=\"bi $iconClass text-white\" style=\"font-size: 3.5rem; opacity: 0.85;\"></i>" : "<i class=\"fa-solid $iconClass text-white\" style=\"font-size: 3.5rem; opacity: 0.85;\"></i>";
        $formattedDate = date('d M Y', strtotime($berita['created_at']));
    ?>
      <div class="col-md-6 col-lg-4 berita-item" data-kategori="<?= $berita['kategori'] ?>">
        <div class="card h-100 border-0 bg-white shadow-sm card-hover overflow-hidden d-flex flex-column">
          <!-- Colored Header Accent -->
          <div class="card-header-accent bg-<?= $katColor ?> d-flex align-items-center justify-content-center py-4" style="min-height: 120px; background: linear-gradient(135deg, var(--bs-<?= $katColor ?>), rgba(0,0,0,0.05));">
            <?= $iconHtml ?>
          </div>
          
          <div class="card-body p-4 d-flex flex-column">
            <div class="d-flex align-items-center justify-content-between mb-3">
              <span class="badge bg-<?= $katColor ?> rounded-pill px-3 py-1.5 small"><?= $berita['kategori'] ?></span>
              <span class="text-muted small"><i class="fa-regular fa-calendar me-1"></i><?= $formattedDate ?></span>
            </div>
            
            <h5 class="fw-bold text-dark mb-2 font-heading flex-grow-1" style="font-size: 1rem; line-height: 1.4;"><?= htmlspecialchars($berita['judul']) ?></h5>
            <p class="text-muted small mb-4"><?= htmlspecialchars($berita['ringkasan']) ?></p>
            
            <div class="d-flex align-items-center justify-content-between mt-auto">
              <div class="d-flex align-items-center">
                <div class="rounded-circle bg-light d-flex align-items-center justify-content-center me-2" style="width: 28px; height: 28px;">
                  <i class="fa-solid fa-user text-muted" style="font-size: 0.7rem;"></i>
                </div>
                <span class="text-muted small"><?= htmlspecialchars($berita['penulis'] ?: 'Petugas') ?></span>
              </div>
              <a href="/coming-soon.php" class="btn btn-sm btn-outline-<?= $katColor ?> rounded-pill px-3">
                Baca <i class="fa-solid fa-arrow-right ms-1"></i>
              </a>
            </div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <!-- Empty state (hidden by default) -->
  <div id="emptyBerita" class="text-center py-5 d-none">
    <i class="fa-regular fa-newspaper display-1 text-muted mb-4"></i>
    <h5 class="fw-bold text-muted font-heading">Tidak ada berita ditemukan</h5>
    <p class="text-muted">Coba kata kunci atau kategori yang berbeda.</p>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.getElementById('searchBerita');
    const filterBtns = document.querySelectorAll('.filter-btn');
    const items = document.querySelectorAll('.berita-item');
    const emptyState = document.getElementById('emptyBerita');
    let activeFilter = 'Semua';

    function applyFilters() {
        const query = searchInput.value.toLowerCase().trim();
        let visibleCount = 0;
        items.forEach(item => {
            const title = item.querySelector('h5').textContent.toLowerCase();
            const desc = item.querySelector('p').textContent.toLowerCase();
            const kat = item.getAttribute('data-kategori');
            const matchSearch = title.includes(query) || desc.includes(query);
            const matchFilter = activeFilter === 'Semua' || kat === activeFilter;
            if (matchSearch && matchFilter) {
                item.style.display = 'block';
                visibleCount++;
            } else {
                item.style.display = 'none';
            }
        });
        emptyState.classList.toggle('d-none', visibleCount > 0);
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
