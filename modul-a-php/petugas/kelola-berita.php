<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole(['petugas', 'admin']);

$pageTitle = 'Kelola Berita';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
require_once __DIR__ . '/../config/database.php';
$user = currentUser();

$error = '';
$sukses = '';

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['tambah_berita'])) {
        $judul = trim($_POST['judul'] ?? '');
        $ringkasan = trim($_POST['ringkasan'] ?? '');
        $isi = trim($_POST['isi'] ?? '');
        $kategori = trim($_POST['kategori'] ?? '');
        $ikon = trim($_POST['ikon'] ?? 'bi-newspaper');
        $is_published = isset($_POST['is_published']) ? 1 : 0;
        
        if (!$judul || !$ringkasan || !$isi || !$kategori) {
            $error = 'Judul, Kategori, Ringkasan, dan Isi Berita wajib diisi!';
        } else {
            try {
                $stmt = $pdo->prepare("INSERT INTO berita (judul, ringkasan, isi, kategori, ikon, created_by, is_published) VALUES (?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$judul, $ringkasan, $isi, $kategori, $ikon, $user['id'], $is_published]);
                $sukses = 'Berita berhasil ditambahkan!';
            } catch (Exception $e) {
                $error = 'Gagal menambahkan berita: ' . $e->getMessage();
            }
        }
    } elseif (isset($_POST['edit_berita'])) {
        $id = intval($_POST['id'] ?? 0);
        $judul = trim($_POST['judul'] ?? '');
        $ringkasan = trim($_POST['ringkasan'] ?? '');
        $isi = trim($_POST['isi'] ?? '');
        $kategori = trim($_POST['kategori'] ?? '');
        $ikon = trim($_POST['ikon'] ?? 'bi-newspaper');
        $is_published = isset($_POST['is_published']) ? 1 : 0;
        
        if (!$id || !$judul || !$ringkasan || !$isi || !$kategori) {
            $error = 'Semua field wajib diisi!';
        } else {
            try {
                $stmt = $pdo->prepare("UPDATE berita SET judul = ?, ringkasan = ?, isi = ?, kategori = ?, ikon = ?, is_published = ? WHERE id = ?");
                $stmt->execute([$judul, $ringkasan, $isi, $kategori, $ikon, $is_published, $id]);
                $sukses = 'Berita berhasil diperbarui!';
            } catch (Exception $e) {
                $error = 'Gagal memperbarui berita: ' . $e->getMessage();
            }
        }
    } elseif (isset($_POST['delete_berita'])) {
        $id = intval($_POST['id'] ?? 0);
        try {
            $stmt = $pdo->prepare("DELETE FROM berita WHERE id = ?");
            $stmt->execute([$id]);
            $sukses = 'Berita berhasil dihapus!';
        } catch (Exception $e) {
            $error = 'Gagal menghapus berita: ' . $e->getMessage();
        }
    } elseif (isset($_POST['toggle_publish'])) {
        $id = intval($_POST['id'] ?? 0);
        $status = intval($_POST['status'] ?? 0);
        try {
            $stmt = $pdo->prepare("UPDATE berita SET is_published = ? WHERE id = ?");
            $stmt->execute([$status, $id]);
            $sukses = 'Status publikasi berita berhasil diperbarui!';
        } catch (Exception $e) {
            $error = 'Gagal memperbarui status publikasi: ' . $e->getMessage();
        }
    }
}

// Fetch all news
$beritaList = [];
if ($pdo) {
    try {
        $stmt = $pdo->query("
            SELECT b.*, u.nama_lengkap as pembuat 
            FROM berita b 
            LEFT JOIN users u ON b.created_by = u.id 
            ORDER BY b.created_at DESC
        ");
        $beritaList = $stmt->fetchAll();
    } catch (Exception $e) {
        error_log("Failed to fetch news: " . $e->getMessage());
    }
}
?>

<div class="container py-5">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h2 class="fw-bold mb-1">Kelola Berita & Informasi</h2>
      <p class="text-muted mb-0">Kelola publikasi artikel, pengumuman, dan berita kelurahan Lentera Surabaya.</p>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addNewsModal">
      <i class="fa-solid fa-plus me-2"></i> Tulis Berita Baru
    </button>
  </div>

  <?php if ($error): ?>
    <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-4 border-0 rounded-3" role="alert">
      <i class="fa-solid fa-triangle-exclamation me-2"></i> <?= htmlspecialchars($error) ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  <?php endif; ?>

  <?php if ($sukses): ?>
    <div class="alert alert-success alert-dismissible fade show shadow-sm mb-4 border-0 rounded-3" role="alert">
      <i class="fa-solid fa-circle-check me-2"></i> <?= htmlspecialchars($sukses) ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  <?php endif; ?>

  <!-- Table Card -->
  <div class="card border-0 bg-white shadow-sm rounded-4 overflow-hidden">
    <div class="card-body p-0">
      <?php if (empty($beritaList)): ?>
        <div class="text-center py-5">
          <i class="fa-regular fa-newspaper text-muted display-4 mb-3"></i>
          <h5 class="text-muted fw-semibold">Belum Ada Berita</h5>
          <p class="text-muted small">Mulai tulis berita pertama dengan menekan tombol di atas.</p>
        </div>
      <?php else: ?>
        <div class="table-responsive">
          <table class="table table-hover align-middle border-0 mb-0">
            <thead class="table-light text-muted small">
              <tr>
                <th class="ps-4">JUDUL & KATEGORI</th>
                <th>RINGKASAN</th>
                <th>TANGGAL & PENULIS</th>
                <th>STATUS</th>
                <th class="pe-4 text-end">AKSI</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($beritaList as $b): ?>
                <tr>
                  <td class="ps-4" style="max-width: 250px;">
                    <div class="d-flex align-items-center">
                      <div class="bg-info bg-opacity-10 text-info p-2 rounded-3 me-3">
                        <i class="fa-solid <?= htmlspecialchars($b['ikon'] ?: 'fa-newspaper') ?> fs-5"></i>
                      </div>
                      <div>
                        <strong class="text-dark d-block text-truncate" title="<?= htmlspecialchars($b['judul']) ?>"><?= htmlspecialchars($b['judul']) ?></strong>
                        <span class="badge bg-light text-secondary border small mt-1"><?= htmlspecialchars($b['kategori']) ?></span>
                      </div>
                    </div>
                  </td>
                  <td>
                    <span class="text-muted small text-truncate d-inline-block" style="max-width: 280px;" title="<?= htmlspecialchars($b['ringkasan']) ?>">
                      <?= htmlspecialchars($b['ringkasan']) ?>
                    </span>
                  </td>
                  <td>
                    <span class="d-block text-dark small fw-medium"><?= date('d M Y, H:i', strtotime($b['created_at'])) ?></span>
                    <span class="text-muted small">Oleh: <?= htmlspecialchars($b['pembuat'] ?: 'Petugas') ?></span>
                  </td>
                  <td>
                    <?php if ($b['is_published']): ?>
                      <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">
                        <i class="fa-solid fa-circle-check me-1"></i> Terbit
                      </span>
                    <?php else: ?>
                      <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2 py-1">
                        <i class="fa-solid fa-file-pen me-1"></i> Draf
                      </span>
                    <?php endif; ?>
                  </td>
                  <td class="pe-4 text-end">
                    <div class="d-flex gap-1 justify-content-end">
                      <!-- Toggle Publish -->
                      <form method="POST" action="" style="display:inline;">
                        <input type="hidden" name="toggle_publish" value="1">
                        <input type="hidden" name="id" value="<?= $b['id'] ?>">
                        <input type="hidden" name="status" value="<?= $b['is_published'] ? 0 : 1 ?>">
                        <button type="submit" class="btn btn-sm btn-outline-secondary" title="<?= $b['is_published'] ? 'Ubah ke Draf' : 'Terbitkan' ?>">
                          <i class="fa-solid <?= $b['is_published'] ? 'fa-eye-slash' : 'fa-eye' ?>"></i>
                        </button>
                      </form>
                      
                      <!-- Edit Button -->
                      <button class="btn btn-sm btn-outline-primary btn-edit" 
                              data-id="<?= $b['id'] ?>" 
                              data-judul="<?= htmlspecialchars($b['judul']) ?>" 
                              data-ringkasan="<?= htmlspecialchars($b['ringkasan']) ?>" 
                              data-isi="<?= htmlspecialchars($b['isi']) ?>" 
                              data-kategori="<?= htmlspecialchars($b['kategori']) ?>" 
                              data-ikon="<?= htmlspecialchars($b['ikon']) ?>" 
                              data-published="<?= $b['is_published'] ?>">
                        <i class="fa-solid fa-pen"></i>
                      </button>
                      
                      <!-- Delete Button -->
                      <form method="POST" action="" onsubmit="return confirm('Apakah Anda yakin ingin menghapus berita ini?');" style="display:inline;">
                        <input type="hidden" name="delete_berita" value="1">
                        <input type="hidden" name="id" value="<?= $b['id'] ?>">
                        <button type="submit" class="btn btn-sm btn-outline-danger">
                          <i class="fa-solid fa-trash"></i>
                        </button>
                      </form>
                    </div>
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

<!-- Modal Add News -->
<div class="modal fade" id="addNewsModal" tabindex="-1" aria-labelledby="addNewsModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content border-0 shadow-lg rounded-4">
      <div class="modal-header border-bottom py-3">
        <h5 class="modal-title fw-bold font-heading" id="addNewsModalLabel">Tulis Berita Kelurahan Baru</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form method="POST" action="">
        <input type="hidden" name="tambah_berita" value="1">
        <div class="modal-body p-4">
          <div class="row">
            <div class="col-md-8 mb-3">
              <label for="add_judul" class="form-label fw-semibold text-dark">Judul Berita *</label>
              <input type="text" class="form-control" id="add_judul" name="judul" required placeholder="Ketik judul berita menarik...">
            </div>
            <div class="col-md-4 mb-3">
              <label for="add_kategori" class="form-label fw-semibold text-dark">Kategori *</label>
              <select class="form-select" id="add_kategori" name="kategori" required>
                <option value="Kegiatan Warga">Kegiatan Warga</option>
                <option value="Info Kesehatan">Info Kesehatan</option>
                <option value="Pembangunan">Pembangunan</option>
                <option value="Pengumuman">Pengumuman</option>
              </select>
            </div>
          </div>
          
          <div class="row">
            <div class="col-md-8 mb-3">
              <label for="add_ringkasan" class="form-label fw-semibold text-dark">Ringkasan Berita *</label>
              <input type="text" class="form-control" id="add_ringkasan" name="ringkasan" required placeholder="Ringkasan singkat 1 kalimat untuk card berita...">
            </div>
            <div class="col-md-4 mb-3">
              <label for="add_ikon" class="form-label fw-semibold text-dark">Ikon (FontAwesome)</label>
              <select class="form-select" id="add_ikon" name="ikon">
                <option value="fa-newspaper">Newspaper (Koran)</option>
                <option value="fa-people-fill">People (Warga)</option>
                <option value="fa-heart-pulse-fill">Health (Kesehatan)</option>
                <option value="fa-tools">Tools (Pembangunan)</option>
                <option value="fa-award-fill">Award (Prestasi/Beasiswa)</option>
                <option value="fa-trophy-fill">Trophy (Lomba)</option>
                <option value="fa-bullhorn">Bullhorn (Pengumuman)</option>
              </select>
            </div>
          </div>
          
          <div class="mb-3">
            <label for="add_isi" class="form-label fw-semibold text-dark">Isi Lengkap Berita (Mendukung HTML dasar) *</label>
            <textarea class="form-control" id="add_isi" name="isi" rows="8" required placeholder="Tuliskan detail berita lengkap di sini. Gunakan tag HTML seperti <p> untuk paragraf, <strong> untuk tebal, dll."></textarea>
          </div>
          
          <div class="form-check form-switch mt-2">
            <input class="form-check-input" type="checkbox" role="switch" id="add_publish" name="is_published" checked value="1">
            <label class="form-check-label fw-semibold text-dark" for="add_publish">Terbitkan Langsung ke Halaman Publik</label>
          </div>
        </div>
        <div class="modal-footer border-top py-3">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">Simpan & Terbitkan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Edit News -->
<div class="modal fade" id="editNewsModal" tabindex="-1" aria-labelledby="editNewsModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content border-0 shadow-lg rounded-4">
      <div class="modal-header border-bottom py-3">
        <h5 class="modal-title fw-bold font-heading" id="editNewsModalLabel">Edit Berita Kelurahan</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form method="POST" action="">
        <input type="hidden" name="edit_berita" value="1">
        <input type="hidden" name="id" id="edit_id">
        <div class="modal-body p-4">
          <div class="row">
            <div class="col-md-8 mb-3">
              <label for="edit_judul" class="form-label fw-semibold text-dark">Judul Berita *</label>
              <input type="text" class="form-control" id="edit_judul" name="judul" required>
            </div>
            <div class="col-md-4 mb-3">
              <label for="edit_kategori" class="form-label fw-semibold text-dark">Kategori *</label>
              <select class="form-select" id="edit_kategori" name="kategori" required>
                <option value="Kegiatan Warga">Kegiatan Warga</option>
                <option value="Info Kesehatan">Info Kesehatan</option>
                <option value="Pembangunan">Pembangunan</option>
                <option value="Pengumuman">Pengumuman</option>
              </select>
            </div>
          </div>
          
          <div class="row">
            <div class="col-md-8 mb-3">
              <label for="edit_ringkasan" class="form-label fw-semibold text-dark">Ringkasan Berita *</label>
              <input type="text" class="form-control" id="edit_ringkasan" name="ringkasan" required>
            </div>
            <div class="col-md-4 mb-3">
              <label for="edit_ikon" class="form-label fw-semibold text-dark">Ikon (FontAwesome)</label>
              <select class="form-select" id="edit_ikon" name="ikon">
                <option value="fa-newspaper">Newspaper (Koran)</option>
                <option value="fa-people-fill">People (Warga)</option>
                <option value="fa-heart-pulse-fill">Health (Kesehatan)</option>
                <option value="fa-tools">Tools (Pembangunan)</option>
                <option value="fa-award-fill">Award (Prestasi/Beasiswa)</option>
                <option value="fa-trophy-fill">Trophy (Lomba)</option>
                <option value="fa-bullhorn">Bullhorn (Pengumuman)</option>
              </select>
            </div>
          </div>
          
          <div class="mb-3">
            <label for="edit_isi" class="form-label fw-semibold text-dark">Isi Lengkap Berita (Mendukung HTML dasar) *</label>
            <textarea class="form-control" id="edit_isi" name="isi" rows="8" required></textarea>
          </div>
          
          <div class="form-check form-switch mt-2">
            <input class="form-check-input" type="checkbox" role="switch" id="edit_publish" name="is_published" value="1">
            <label class="form-check-label fw-semibold text-dark" for="edit_publish">Terbitkan ke Halaman Publik</label>
          </div>
        </div>
        <div class="modal-footer border-top py-3">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const editModal = new bootstrap.Modal(document.getElementById('editNewsModal'));
    
    document.querySelectorAll('.btn-edit').forEach(btn => {
        btn.addEventListener('click', () => {
            document.getElementById('edit_id').value = btn.getAttribute('data-id');
            document.getElementById('edit_judul').value = btn.getAttribute('data-judul');
            document.getElementById('edit_ringkasan').value = btn.getAttribute('data-ringkasan');
            document.getElementById('edit_isi').value = btn.getAttribute('data-isi');
            document.getElementById('edit_kategori').value = btn.getAttribute('data-kategori');
            
            const ikon = btn.getAttribute('data-ikon');
            // convert solid name to compatible select class
            document.getElementById('edit_ikon').value = ikon.includes('fa-') ? ikon : 'fa-' + ikon;
            
            const isPub = btn.getAttribute('data-published') === '1';
            document.getElementById('edit_publish').checked = isPub;
            
            editModal.show();
        });
    });
});
</script>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>
