<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('warga');

$pageTitle = 'Ajukan Surat';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
require_once __DIR__ . '/../config/database.php';
$user = currentUser();

// Resolve penduduk ID
$penduduk = null;
$jenisSuratList = [];

if ($pdo) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM penduduk WHERE user_id = ? OR nik = ? LIMIT 1");
        $stmt->execute([$user['id'], $user['nik']]);
        $penduduk = $stmt->fetch();
        
        // Link user to penduduk if not done yet
        if ($penduduk && empty($penduduk['user_id'])) {
            $upd = $pdo->prepare("UPDATE penduduk SET user_id = ? WHERE id = ?");
            $upd->execute([$user['id'], $penduduk['id']]);
        }

        // Fetch all active jenis surat
        $stmt = $pdo->query("SELECT * FROM jenis_surat WHERE is_active = 1");
        $jenisSuratList = $stmt->fetchAll();
    } catch (Exception $e) {
        error_log("DB error: " . $e->getMessage());
    }
}
?>

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-lg-9">
      
      <?php if (!$penduduk): ?>
        <div class="card p-5 text-center shadow-sm">
          <i class="fa-solid fa-address-card fs-1 text-danger mb-3"></i>
          <h4 class="fw-bold">Data Kependudukan Tidak Ditemukan</h4>
          <p class="text-muted">Profil NIK Anda (<?= htmlspecialchars($user['nik']) ?>) belum terdaftar dalam Data Penduduk Kelurahan. Hubungi petugas kelurahan untuk melengkapi data NIK Anda sebelum dapat mengajukan surat.</p>
          <div class="mt-4">
            <a href="<?= baseUrl('warga/dashboard.php') ?>" class="btn btn-primary"><i class="fa-solid fa-arrow-left me-2"></i> Kembali ke Dashboard</a>
          </div>
        </div>
      <?php else: ?>
        
        <!-- Multi-Step Header -->
        <div class="card p-4 shadow-sm mb-4">
          <div class="row text-center steps-container">
            <div class="col-4 step-item active" id="step-header-1">
              <div class="step-num bg-primary text-white rounded-circle mx-auto mb-2" style="width: 32px; height: 32px; line-height: 32px;">1</div>
              <span class="fw-medium small">Pilih Jenis Surat</span>
            </div>
            <div class="col-4 step-item" id="step-header-2">
              <div class="step-num bg-secondary text-white rounded-circle mx-auto mb-2" style="width: 32px; height: 32px; line-height: 32px;">2</div>
              <span class="fw-medium text-muted small">Data & Berkas</span>
            </div>
            <div class="col-4 step-item" id="step-header-3">
              <div class="step-num bg-secondary text-white rounded-circle mx-auto mb-2" style="width: 32px; height: 32px; line-height: 32px;">3</div>
              <span class="fw-medium text-muted small">Konfirmasi</span>
            </div>
          </div>
        </div>

        <div id="alertContainer"></div>

        <!-- Form Wrapper -->
        <form id="multiStepForm" enctype="multipart/form-data" novalidate>
          <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
          <input type="hidden" name="penduduk_id" value="<?= $penduduk['id'] ?>">
          <input type="hidden" name="jenis_surat_id" id="jenis_surat_id">
          
          <!-- STEP 1: PILIH JENIS SURAT -->
          <div class="step-content" id="step-1">
            <div class="card shadow-sm p-4 bg-white">
              <h5 class="fw-bold mb-4"><i class="fa-solid fa-list-check text-primary me-2"></i> Langkah 1: Pilih Jenis Surat Resmi</h5>
              <div class="row g-3">
                <?php foreach ($jenisSuratList as $surat): ?>
                  <?php 
                    $reqs = json_decode($surat['persyaratan'], true) ?: []; 
                  ?>
                  <div class="col-md-6">
                    <div class="card h-100 card-hover p-3 border cursor-pointer surat-card" 
                         data-id="<?= $surat['id'] ?>" 
                         data-nama="<?= htmlspecialchars($surat['nama']) ?>" 
                         data-reqs='<?= json_encode($reqs) ?>'>
                      <div class="d-flex align-items-center mb-2">
                        <div class="bg-primary-subtle text-primary p-2.5 rounded me-3">
                          <i class="fa-solid fa-file-invoice fs-4"></i>
                        </div>
                        <div>
                          <h6 class="fw-bold mb-0 text-dark"><?= htmlspecialchars($surat['nama']) ?></h6>
                          <span class="badge bg-secondary-subtle text-secondary small">KODE: <?= htmlspecialchars($surat['kode']) ?></span>
                        </div>
                      </div>
                      <p class="text-muted small mb-2"><?= htmlspecialchars($surat['deskripsi']) ?></p>
                      <div class="mt-auto">
                        <span class="text-muted small fw-semibold">Persyaratan:</span>
                        <div class="d-flex flex-wrap gap-1 mt-1">
                          <?php foreach ($reqs as $r): ?>
                            <span class="badge bg-light text-dark border small" style="font-size: 0.65rem;"><?= htmlspecialchars($r) ?></span>
                          <?php endforeach; ?>
                        </div>
                      </div>
                    </div>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>
          </div>
          
          <!-- STEP 2: DATA & BERKAS -->
          <div class="step-content d-none" id="step-2">
            <div class="card shadow-sm p-4 bg-white">
              <h5 class="fw-bold mb-4"><i class="fa-solid fa-file-pen text-primary me-2"></i> Langkah 2: Lengkapi Keperluan & Upload Berkas</h5>
              
              <div class="mb-4">
                <label class="form-label fw-bold">Jenis Surat Terpilih</label>
                <div class="p-3 bg-light rounded d-flex align-items-center justify-content-between">
                  <span class="fw-semibold text-dark" id="selected-surat-name">-</span>
                  <button type="button" class="btn btn-sm btn-outline-secondary btn-back-step" data-target="1">Ubah Jenis</button>
                </div>
              </div>
              
              <div class="mb-4">
                <label for="keperluan" class="form-label fw-bold">Keperluan Pengajuan</label>
                <textarea class="form-control" id="keperluan" name="keperluan" rows="3" required placeholder="Tuliskan tujuan dan kegunaan pengajuan surat ini secara detail..."></textarea>
              </div>
              
              <div class="mb-4">
                <label class="form-label fw-bold text-dark">Unggah Berkas Pendukung (Format PDF/JPG/PNG, Max. 5MB)</label>
                <div id="file-upload-container">
                  <!-- Dynamic file input rows will be appended here -->
                </div>
              </div>
              
              <div class="d-flex justify-content-between mt-4">
                <button type="button" class="btn btn-outline-secondary btn-back-step" data-target="1"><i class="fa-solid fa-arrow-left me-2"></i> Kembali</button>
                <button type="button" class="btn btn-primary" id="btnGoToStep3">Lanjutkan <i class="fa-solid fa-arrow-right ms-2"></i></button>
              </div>
            </div>
          </div>
          
          <!-- STEP 3: KONFIRMASI -->
          <div class="step-content d-none" id="step-3">
            <div class="card shadow-sm p-4 bg-white">
              <h5 class="fw-bold mb-4"><i class="fa-solid fa-circle-check text-primary me-2"></i> Langkah 3: Tinjau & Kirim Pengajuan</h5>
              
              <div class="alert alert-info">
                <i class="fa-solid fa-circle-info me-2"></i> Silakan periksa kembali informasi pengajuan Anda sebelum menekan tombol Kirim.
              </div>
              
              <div class="row g-3 mb-4">
                <div class="col-md-6">
                  <h6 class="text-muted small uppercase">Jenis Surat</h6>
                  <p class="fw-medium text-dark" id="confirm-surat-name">-</p>
                </div>
                <div class="col-md-6">
                  <h6 class="text-muted small uppercase">Data Pemohon (NIK)</h6>
                  <p class="fw-medium text-dark"><?= htmlspecialchars($penduduk['nama_lengkap']) ?> (<?= htmlspecialchars($penduduk['nik']) ?>)</p>
                </div>
                <div class="col-12">
                  <h6 class="text-muted small uppercase">Keperluan</h6>
                  <p class="fw-medium text-dark bg-light p-3 rounded" id="confirm-keperluan">-</p>
                </div>
                <div class="col-12">
                  <h6 class="text-muted small uppercase">Berkas Persyaratan</h6>
                  <ul class="list-group list-group-flush" id="confirm-files-list">
                    <!-- Dynamic file rows will show here -->
                  </ul>
                </div>
              </div>
              
              <div class="d-flex justify-content-between mt-4">
                <button type="button" class="btn btn-outline-secondary btn-back-step" data-target="2"><i class="fa-solid fa-arrow-left me-2"></i> Kembali</button>
                <button type="submit" class="btn btn-success" id="btnSubmitForm"><i class="fa-solid fa-paper-plane me-2"></i> Kirim Pengajuan</button>
              </div>
            </div>
          </div>
        </form>
      <?php endif; ?>
    </div>
  </div>
</div>

<style>
  .cursor-pointer { cursor: pointer; }
  .surat-card.selected {
    border-color: var(--primary) !important;
    background-color: rgba(27, 79, 114, 0.03);
    box-shadow: 0 0 0 3px rgba(27, 79, 114, 0.15);
  }
</style>

<script>
  let selectedId = null;
  let selectedName = "";
  let selectedReqs = [];

  document.addEventListener('DOMContentLoaded', () => {
    // Step 1: Card Selection
    const cards = document.querySelectorAll('.surat-card');
    cards.forEach(card => {
      card.addEventListener('click', () => {
        cards.forEach(c => c.classList.remove('selected'));
        card.classList.add('selected');
        
        selectedId = card.getAttribute('data-id');
        selectedName = card.getAttribute('data-nama');
        selectedReqs = JSON.parse(card.getAttribute('data-reqs') || '[]');
        
        document.getElementById('jenis_surat_id').value = selectedId;
        
        // Go to Step 2
        goToStep(2);
      });
    });

    // Step navigation
    document.querySelectorAll('.btn-back-step').forEach(btn => {
      btn.addEventListener('click', () => {
        const target = parseInt(btn.getAttribute('data-target'));
        goToStep(target);
      });
    });

    // Go to Step 3 validations
    document.getElementById('btnGoToStep3').addEventListener('click', () => {
      const keperluan = document.getElementById('keperluan').value.trim();
      if (!keperluan) {
        alert('Mohon isi keperluan pengajuan surat.');
        return;
      }
      
      // validate files uploaded (at least check if they chose a file or show visual checks)
      const fileInputs = document.querySelectorAll('#file-upload-container input[type=file]');
      let allFilesOk = true;
      fileInputs.forEach(input => {
        if (!input.files || input.files.length === 0) {
          allFilesOk = false;
        }
      });

      if (!allFilesOk) {
        if (!confirm('Beberapa berkas persyaratan kosong. Anda yakin ingin melanjutkan?')) {
          return;
        }
      }
      
      // Set confirm values
      document.getElementById('confirm-surat-name').textContent = selectedName;
      document.getElementById('confirm-keperluan').textContent = keperluan;
      
      const filesList = document.getElementById('confirm-files-list');
      filesList.innerHTML = '';
      fileInputs.forEach(input => {
        const fieldName = input.getAttribute('data-field-name');
        const fileChosen = input.files && input.files[0] ? input.files[0].name : '<span class="text-danger">Belum diunggah</span>';
        const li = document.createElement('li');
        li.className = 'list-group-item d-flex justify-content-between align-items-center px-0 bg-transparent';
        li.innerHTML = `<span><strong>${fieldName}</strong>: ${fileChosen}</span>`;
        filesList.appendChild(li);
      });
      
      goToStep(3);
    });

    // Submit multi-step form
    document.getElementById('multiStepForm')?.addEventListener('submit', async e => {
      e.preventDefault();
      const form = e.target;
      const btn = document.getElementById('btnSubmitForm');
      const alertContainer = document.getElementById('alertContainer');
      alertContainer.innerHTML = '';
      
      btn.disabled = true;
      btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Mengirim...';
      
      const fd = new FormData(form);
      
      try {
        const res = await fetch(window.apiUrl('api/pengajuan.php'), {
          method: 'POST',
          credentials: 'include',
          body: fd
        });
        
        const data = await res.json();
        if (!res.ok) {
          throw new Error(data.error || 'Gagal mengirim pengajuan.');
        }
        
        showAlert('success', `Pengajuan berhasil dikirim! Nomor tiket Anda: <strong>${data.no_pengajuan}</strong>. Mengarahkan...`);
        
        setTimeout(() => {
          location.href = window.APP_BASE + `/warga/riwayat-pengajuan.php?id=${data.id}`;
        }, 2000);
        
      } catch (err) {
        showAlert('danger', err.message);
        btn.disabled = false;
        btn.innerHTML = '<i class="fa-solid fa-paper-plane me-2"></i> Kirim Pengajuan';
      }
    });
  });

  function goToStep(num) {
    // Hide all contents
    document.querySelectorAll('.step-content').forEach(el => el.classList.add('d-none'));
    // Show target content
    document.getElementById(`step-${num}`).classList.remove('d-none');
    
    // Update headers
    document.querySelectorAll('.step-item').forEach((item, index) => {
      const stepNum = item.querySelector('.step-num');
      const stepText = item.querySelector('span');
      
      if (index + 1 === num) {
        item.classList.add('active');
        stepNum.className = "step-num bg-primary text-white rounded-circle mx-auto mb-2";
        stepText.className = "fw-medium text-primary small";
      } else if (index + 1 < num) {
        item.classList.remove('active');
        stepNum.className = "step-num bg-success text-white rounded-circle mx-auto mb-2";
        stepText.className = "fw-medium text-success small";
      } else {
        item.classList.remove('active');
        stepNum.className = "step-num bg-secondary text-white rounded-circle mx-auto mb-2";
        stepText.className = "fw-medium text-muted small";
      }
    });

    if (num === 2) {
      document.getElementById('selected-surat-name').textContent = selectedName;
      renderFileUploadFields();
    }
  }

  function renderFileUploadFields() {
    const container = document.getElementById('file-upload-container');
    container.innerHTML = '';
    
    if (selectedReqs.length === 0) {
      container.innerHTML = '<div class="alert alert-warning py-2 mb-0">Tidak membutuhkan berkas pendukung.</div>';
      return;
    }
    
    selectedReqs.forEach((req, idx) => {
      const fieldId = `file_upload_${idx}`;
      const nameAttr = `berkas_upload_${idx}`;
      
      const div = document.createElement('div');
      div.className = 'mb-3';
      div.innerHTML = `
        <label for="${fieldId}" class="form-label small fw-semibold text-muted">${req} *</label>
        <input class="form-control" type="file" id="${fieldId}" name="${nameAttr}" data-field-name="${req}" required accept=".pdf,.png,.jpg,.jpeg">
      `;
      container.appendChild(div);
    });
  }

  function showAlert(type, message) {
    const alertContainer = document.getElementById('alertContainer');
    alertContainer.innerHTML = `
      <div class="alert alert-${type} alert-dismissible fade show shadow-sm" role="alert">
        <i class="fa-solid ${type === 'danger' ? 'fa-triangle-exclamation' : 'fa-circle-check'} me-2"></i>
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    `;
    window.scrollTo({ top: 0, behavior: 'smooth' });
  }
</script>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>
