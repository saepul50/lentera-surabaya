<?php
require_once __DIR__ . '/includes/auth.php';
requireLogin();

$pageTitle = 'Lapor Kelurahan';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
require_once __DIR__ . '/config/database.php';

$user = currentUser();
$sukses = false;
$nomorLaporan = '';
$error = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['kirim_laporan'])) {
    $nama_pelapor = trim($_POST['nama_pelapor'] ?? '');
    $no_hp = trim($_POST['no_hp'] ?? '');
    $kategori = $_POST['kategori'] ?? '';
    $subjek = trim($_POST['subjek'] ?? '');
    $lokasi = trim($_POST['lokasi'] ?? '');
    $detail = trim($_POST['detail'] ?? '');
    
    if (!$nama_pelapor || !$no_hp || !$kategori || !$subjek || !$detail) {
        $error = 'Semua field wajib diisi.';
    } else {
        // Handle file upload -> base64
        $fotoBase64 = null;
        if (isset($_FILES['bukti_foto']) && !empty($_FILES['bukti_foto']['tmp_name'][0])) {
            $tmpName = $_FILES['bukti_foto']['tmp_name'][0];
            $type = $_FILES['bukti_foto']['type'][0];
            if (is_uploaded_file($tmpName) && strpos($type, 'image/') === 0) {
                $data = file_get_contents($tmpName);
                $fotoBase64 = 'data:' . $type . ';base64,' . base64_encode($data);
            }
        }
        
        $nomorLaporan = 'LPR-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -5));
        
        try {
            $stmt = $pdo->prepare('INSERT INTO pengaduan (no_pengaduan, user_id, nama_pelapor, no_hp, kategori, subjek, lokasi, detail, foto_bukti) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
            $stmt->execute([
                $nomorLaporan,
                $user['id'] ?? null,
                $nama_pelapor,
                $no_hp,
                $kategori,
                $subjek,
                $lokasi,
                $detail,
                $fotoBase64
            ]);
            $sukses = true;
        } catch (Exception $e) {
            $error = 'Gagal menyimpan pengaduan: ' . $e->getMessage();
        }
    }
}
?>

<!-- Hero Section -->
<header class="bg-gradient-primary text-white py-5 text-center shadow">
  <div class="container py-3">
    <h1 class="display-5 fw-bold mb-2 font-heading">Lapor Kelurahan</h1>
    <p class="lead mb-0">Sampaikan laporan, aduan, atau masukan Anda kepada petugas kelurahan secara langsung dan terstruktur.</p>
  </div>
</header>

<div class="container py-5">
  <div class="row g-4">
    <!-- Form Laporan -->
    <div class="col-lg-7">
      <?php if ($sukses): ?>
        <!-- Success State -->
        <div class="card border-0 bg-white shadow p-5 text-center rounded-4">
          <div class="text-success mb-4">
            <i class="fa-solid fa-circle-check display-1"></i>
          </div>
          <h3 class="fw-bold text-dark mb-2 font-heading">Laporan Berhasil Dikirim!</h3>
          <p class="text-muted mb-4">Terima kasih telah menyampaikan laporan Anda. Petugas kelurahan akan menindaklanjuti dalam 1x24 jam kerja.</p>
          
          <div class="card bg-light border-0 p-4 mb-4 rounded-3">
            <p class="text-muted small mb-1">Nomor Tiket Laporan Anda:</p>
            <h4 class="fw-bold text-primary font-heading mb-0"><?= htmlspecialchars($nomorLaporan) ?></h4>
            <p class="text-muted small mt-2 mb-0">Simpan nomor ini untuk melacak status laporan Anda.</p>
          </div>
          
          <div class="d-flex gap-2 justify-content-center flex-wrap">
            <a href="/lapor-desa.php" class="btn btn-outline-primary px-4">
              <i class="fa-solid fa-plus me-2"></i> Buat Laporan Baru
            </a>
            <a href="/" class="btn btn-primary px-4">
              <i class="fa-solid fa-house me-2"></i> Kembali ke Beranda
            </a>
          </div>
        </div>

      <?php else: ?>
        <!-- Form -->
        <div class="card border-0 bg-white shadow-sm rounded-4 overflow-hidden">
          <div class="card-header bg-white py-4 px-4 border-bottom">
            <h4 class="fw-bold text-dark mb-0 font-heading">
              <i class="fa-solid fa-pen-to-square text-primary me-2"></i> Form Pengaduan Warga
            </h4>
          </div>
          <div class="card-body p-4">
            <?php if ($error): ?>
              <div class="alert alert-danger rounded-3 border-0 shadow-sm mb-4" role="alert">
                <i class="fa-solid fa-circle-exclamation me-2"></i>
                <strong>Error:</strong> <?= htmlspecialchars($error) ?>
              </div>
            <?php endif; ?>

            <form method="POST" action="/lapor-desa.php" enctype="multipart/form-data" id="formLaporan" novalidate>
              
              <!-- Nama Pelapor -->
              <div class="mb-4">
                <label for="nama_pelapor" class="form-label fw-semibold text-dark">Nama Pelapor <span class="text-danger">*</span></label>
                <input type="text" class="form-control py-2.5" id="nama_pelapor" name="nama_pelapor" 
                  value="<?= $user ? htmlspecialchars($user['nama_lengkap']) : '' ?>"
                  <?= $user ? 'readonly' : '' ?>
                  placeholder="Masukkan nama lengkap Anda" required style="padding: 0.65rem 0.85rem;">
              </div>

              <!-- No HP -->
              <div class="mb-4">
                <label for="no_hp" class="form-label fw-semibold text-dark">No. HP / WhatsApp <span class="text-danger">*</span></label>
                <input type="tel" class="form-control py-2.5" id="no_hp" name="no_hp" 
                  placeholder="08xx-xxxx-xxxx" required style="padding: 0.65rem 0.85rem;">
              </div>

              <!-- Kategori -->
              <div class="mb-4">
                <label class="form-label fw-semibold text-dark">Kategori Laporan <span class="text-danger">*</span></label>
                <div class="row g-2">
                  <?php 
                  $kategoriLaporan = [
                    ["val" => "infrastruktur", "label" => "Infrastruktur", "icon" => "fa-road", "color" => "danger"],
                    ["val" => "keamanan", "label" => "Keamanan", "icon" => "fa-shield-halved", "color" => "warning"],
                    ["val" => "fasilitas_umum", "label" => "Fasilitas Umum", "icon" => "fa-building-flag", "color" => "success"],
                    ["val" => "pelayanan", "label" => "Pelayanan", "icon" => "fa-headset", "color" => "info"],
                    ["val" => "sosial", "label" => "Sosial & Lingkungan", "icon" => "fa-leaf", "color" => "primary"],
                    ["val" => "lainnya", "label" => "Lainnya", "icon" => "fa-ellipsis", "color" => "secondary"],
                  ];
                  foreach ($kategoriLaporan as $kat): ?>
                    <div class="col-6 col-md-4">
                      <input type="radio" class="btn-check" name="kategori" id="kat_<?= $kat['val'] ?>" value="<?= $kat['val'] ?>" required autocomplete="off">
                      <label class="btn btn-outline-<?= $kat['color'] ?> w-100 py-2.5 text-start rounded-3" for="kat_<?= $kat['val'] ?>" style="font-size: 0.85rem; padding: 0.6rem 0.85rem;">
                        <i class="fa-solid <?= $kat['icon'] ?> me-2"></i><?= $kat['label'] ?>
                      </label>
                    </div>
                  <?php endforeach; ?>
                </div>
              </div>

              <!-- Subjek Laporan -->
              <div class="mb-4">
                <label for="subjek" class="form-label fw-semibold text-dark">Subjek / Judul Laporan <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="subjek" name="subjek" 
                  placeholder="Contoh: Lampu Jalan RT 05 Mati Sejak 3 Hari Lalu" required style="padding: 0.65rem 0.85rem;">
              </div>

              <!-- Lokasi -->
              <div class="mb-4">
                <label for="lokasi" class="form-label fw-semibold text-dark">Lokasi Kejadian</label>
                <input type="text" class="form-control" id="lokasi" name="lokasi" 
                  placeholder="Contoh: Jl. Melati No. 5, RT 03/RW 02" style="padding: 0.65rem 0.85rem;">
              </div>

              <!-- Detail Laporan -->
              <div class="mb-4">
                <label for="detail" class="form-label fw-semibold text-dark">Detail Laporan <span class="text-danger">*</span></label>
                <textarea class="form-control" id="detail" name="detail" rows="5" 
                  placeholder="Jelaskan secara lengkap kejadian, permasalahan, atau masukan Anda..." 
                  required style="padding: 0.65rem 0.85rem; resize: vertical;"></textarea>
                <div class="text-muted small mt-1">Minimal 20 karakter.</div>
              </div>

              <!-- Upload Bukti -->
              <div class="mb-4">
                <label for="bukti_foto" class="form-label fw-semibold text-dark">Upload Foto Bukti (Opsional)</label>
                <div class="upload-zone border-2 border-dashed rounded-3 p-4 text-center" style="border-color: #dee2e6; cursor: pointer;" id="uploadZone">
                  <input type="file" class="d-none" id="bukti_foto" name="bukti_foto[]" multiple accept="image/*">
                  <div id="uploadPrompt">
                    <i class="fa-solid fa-cloud-arrow-up text-muted mb-2" style="font-size: 2rem;"></i>
                    <p class="text-muted small mb-1">Klik atau seret foto ke sini</p>
                    <p class="text-muted" style="font-size: 0.7rem;">Format: JPG, PNG, WEBP. Maks. 5MB per file.</p>
                  </div>
                  <div id="filePreview" class="d-flex flex-wrap gap-2 justify-content-center"></div>
                </div>
              </div>

              <input type="hidden" name="kirim_laporan" value="1">
              <button type="submit" class="btn btn-primary w-100 py-3 fw-semibold" style="font-size: 1rem;">
                <i class="fa-solid fa-paper-plane me-2"></i> Kirim Laporan
              </button>
            </form>
          </div>
        </div>
      <?php endif; ?>
    </div>

    <!-- Sidebar Info -->
    <div class="col-lg-5">
      <!-- Panduan -->
      <div class="card border-0 bg-white p-4 shadow-sm mb-4 card-hover">
        <h5 class="fw-bold text-dark mb-4 font-heading"><i class="fa-solid fa-circle-question text-primary me-2"></i> Cara Melapor</h5>
        
        <?php 
        $steps = [
          ["icon" => "fa-pen-to-square", "color" => "primary", "title" => "Isi Form dengan Lengkap", "desc" => "Masukkan kategori, subjek, lokasi, dan detail masalah yang Anda temui."],
          ["icon" => "fa-camera", "color" => "success", "title" => "Sertakan Foto Bukti", "desc" => "Upload foto untuk memperjelas laporan Anda (sangat dianjurkan)."],
          ["icon" => "fa-paper-plane", "color" => "info", "title" => "Kirim Laporan", "desc" => "Tekan tombol kirim dan Anda akan menerima nomor tiket laporan."],
          ["icon" => "fa-hourglass", "color" => "warning", "title" => "Ditindaklanjuti Petugas", "desc" => "Petugas akan memproses laporan Anda maksimal 1x24 jam kerja."],
        ];
        foreach ($steps as $i => $s): ?>
          <div class="d-flex align-items-start <?= $i < count($steps) - 1 ? 'mb-3 pb-3 border-bottom' : '' ?>">
            <div class="rounded-circle bg-<?= $s['color'] ?>-subtle text-<?= $s['color'] ?> d-flex align-items-center justify-content-center me-3 flex-shrink-0" style="width: 36px; height: 36px;">
              <i class="fa-solid <?= $s['icon'] ?> fs-6"></i>
            </div>
            <div>
              <h6 class="fw-bold text-dark mb-1 small font-heading"><?= $s['title'] ?></h6>
              <p class="text-muted mb-0 small"><?= $s['desc'] ?></p>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <!-- SLA Promise Card -->
      <div class="card border-0 shadow-sm p-4 mb-4" style="background: linear-gradient(135deg, #27ae60, #1e8449);">
        <div class="d-flex align-items-center mb-3">
          <i class="fa-solid fa-shield-check text-white fs-3 me-3"></i>
          <div>
            <h5 class="fw-bold text-white mb-0 font-heading">Komitmen Penanganan</h5>
            <small class="text-white-50">SLA Kelurahan Surabaya</small>
          </div>
        </div>
        <ul class="list-unstyled text-white mb-0">
          <li class="mb-2 small"><i class="fa-solid fa-check-circle me-2 text-white-50"></i> Laporan diterima & dikonfirmasi otomatis</li>
          <li class="mb-2 small"><i class="fa-solid fa-check-circle me-2 text-white-50"></i> Tindak lanjut pertama dalam 24 jam</li>
          <li class="mb-0 small"><i class="fa-solid fa-check-circle me-2 text-white-50"></i> Penyelesaian masalah dalam 7 hari kerja</li>
        </ul>
      </div>

      <!-- Contact -->
      <div class="card border-0 bg-white p-4 shadow-sm">
        <h6 class="fw-bold text-dark mb-3 font-heading"><i class="fa-solid fa-phone text-warning me-2"></i> Kontak Darurat</h6>
        <div class="d-flex align-items-center mb-2">
          <i class="fa-brands fa-whatsapp text-success me-3 fs-5"></i>
          <div>
            <p class="small text-dark mb-0 fw-semibold">WhatsApp Kelurahan</p>
            <a href="https://wa.me/6281234567890" class="text-muted small text-decoration-none">+62 812-3456-7890</a>
          </div>
        </div>
        <div class="d-flex align-items-center">
          <i class="fa-solid fa-phone text-primary me-3 fs-5"></i>
          <div>
            <p class="small text-dark mb-0 fw-semibold">Telepon Kantor</p>
            <span class="text-muted small">(031) 123-4567</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const uploadZone = document.getElementById('uploadZone');
    const fileInput = document.getElementById('bukti_foto');
    const filePreview = document.getElementById('filePreview');
    const uploadPrompt = document.getElementById('uploadPrompt');

    uploadZone.addEventListener('click', () => fileInput.click());
    uploadZone.addEventListener('dragover', e => { e.preventDefault(); uploadZone.style.borderColor = '#1b4f72'; });
    uploadZone.addEventListener('dragleave', () => uploadZone.style.borderColor = '#dee2e6');
    uploadZone.addEventListener('drop', e => {
        e.preventDefault();
        uploadZone.style.borderColor = '#dee2e6';
        fileInput.files = e.dataTransfer.files;
        showPreviews(e.dataTransfer.files);
    });
    fileInput.addEventListener('change', () => showPreviews(fileInput.files));

    function showPreviews(files) {
        filePreview.innerHTML = '';
        if (files.length > 0) uploadPrompt.classList.add('d-none');
        Array.from(files).forEach(file => {
            if (!file.type.startsWith('image/')) return;
            const reader = new FileReader();
            reader.onload = e => {
                const img = document.createElement('img');
                img.src = e.target.result;
                img.className = 'rounded-2 shadow-sm';
                img.style.cssText = 'width: 80px; height: 80px; object-fit: cover;';
                filePreview.appendChild(img);
            };
            reader.readAsDataURL(file);
        });
    }
});
</script>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
