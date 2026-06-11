<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole(['rt', 'rw']);

$pageTitle = 'Dashboard RT/RW';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
require_once __DIR__ . '/../config/database.php';
$user = currentUser();
$role = $user['role'];

// Fetch RT & RW code from logged-in user's resident data
$userRt = '';
$userRw = '';
$namaPenduduk = '';

if ($pdo) {
    try {
        $stmt = $pdo->prepare("SELECT nama_lengkap, rt, rw FROM penduduk WHERE user_id = ? OR nik = ? LIMIT 1");
        $stmt->execute([$user['id'], $user['nik']]);
        $penduduk = $stmt->fetch();
        if ($penduduk) {
            $userRt = $penduduk['rt'];
            $userRw = $penduduk['rw'];
            $namaPenduduk = $penduduk['nama_lengkap'];
        }
    } catch (Exception $e) {
        error_log("Failed to fetch RT/RW info: " . $e->getMessage());
    }
}

// Fetch applications depending on role
$pengajuanList = [];
$stats = [
    'pending' => 0,
    'disetujui' => 0,
    'ditolak' => 0
];

if ($pdo) {
    try {
        if ($role === 'rt') {
            // RT reviews letters from their RT/RW with status = 'menunggu_rt'
            $stmt = $pdo->prepare("
                SELECT ps.*, js.nama as nama_surat, p.nama_lengkap, p.nik as nik_penduduk, p.rt, p.rw 
                FROM pengajuan_surat ps
                JOIN penduduk p ON ps.penduduk_id = p.id
                JOIN jenis_surat js ON ps.jenis_surat_id = js.id
                WHERE p.rt = ? AND p.rw = ?
                ORDER BY ps.tanggal_pengajuan DESC
            ");
            $stmt->execute([$userRt, $userRw]);
            $pengajuanList = $stmt->fetchAll();
            
            // Calculate stats
            foreach ($pengajuanList as $p) {
                if ($p['status_rt'] === 'menunggu') {
                    $stats['pending']++;
                } elseif ($p['status_rt'] === 'disetujui') {
                    $stats['disetujui']++;
                } elseif ($p['status_rt'] === 'ditolak') {
                    $stats['ditolak']++;
                }
            }
        } else {
            // RW reviews letters from their RW with status_rt = 'disetujui' and status_rw = 'menunggu'
            $stmt = $pdo->prepare("
                SELECT ps.*, js.nama as nama_surat, p.nama_lengkap, p.nik as nik_penduduk, p.rt, p.rw 
                FROM pengajuan_surat ps
                JOIN penduduk p ON ps.penduduk_id = p.id
                JOIN jenis_surat js ON ps.jenis_surat_id = js.id
                WHERE p.rw = ?
                ORDER BY ps.tanggal_pengajuan DESC
            ");
            $stmt->execute([$userRw]);
            $pengajuanList = $stmt->fetchAll();
            
            // Calculate stats
            foreach ($pengajuanList as $p) {
                if ($p['status_rt'] === 'disetujui' && $p['status_rw'] === 'menunggu') {
                    $stats['pending']++;
                } elseif ($p['status_rw'] === 'disetujui') {
                    $stats['disetujui']++;
                } elseif ($p['status_rw'] === 'ditolak') {
                    $stats['ditolak']++;
                }
            }
        }
    } catch (Exception $e) {
        error_log("Failed to fetch pengajuan: " . $e->getMessage());
    }
}
?>

<div class="container py-5">
  <!-- Header Info -->
  <div class="card bg-gradient-primary border-0 rounded-4 p-4 shadow-sm text-white mb-5">
    <div class="row align-items-center">
      <div class="col-md-8">
        <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-bold text-uppercase mb-2">Panel Ketua <?= strtoupper($role) ?></span>
        <h2 class="fw-bold font-heading mb-1">Selamat Datang, <?= htmlspecialchars($namaPenduduk ?: $user['nama_lengkap']) ?></h2>
        <p class="text-white-50 mb-0">
          Anda bertugas memvalidasi pengajuan surat warga untuk wilayah: 
          <strong>RT <?= htmlspecialchars($userRt) ?> / RW <?= htmlspecialchars($userRw) ?></strong>, Kelurahan Mojo.
        </p>
      </div>
      <div class="col-md-4 text-md-end mt-3 mt-md-0">
        <div class="bg-white bg-opacity-10 rounded-3 p-3 d-inline-block text-start border border-white border-opacity-10">
          <small class="d-block text-white-50 small text-uppercase">Wilayah Penugasan</small>
          <span class="fs-4 fw-bold font-heading">RT <?= htmlspecialchars($userRt) ?> / RW <?= htmlspecialchars($userRw) ?></span>
        </div>
      </div>
    </div>
  </div>

  <!-- Statistik Ringkas -->
  <div class="row g-4 mb-5">
    <div class="col-md-4">
      <div class="card border-0 bg-white p-4 shadow-sm rounded-3 d-flex flex-row align-items-center">
        <div class="bg-warning bg-opacity-10 text-warning p-3 rounded-3 me-3">
          <i class="fa-solid fa-clock-rotate-left fs-3"></i>
        </div>
        <div>
          <h6 class="text-muted small mb-1">Menunggu Persetujuan</h6>
          <h3 class="fw-bold text-dark font-heading mb-0"><?= $stats['pending'] ?></h3>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card border-0 bg-white p-4 shadow-sm rounded-3 d-flex flex-row align-items-center">
        <div class="bg-success bg-opacity-10 text-success p-3 rounded-3 me-3">
          <i class="fa-solid fa-square-check fs-3"></i>
        </div>
        <div>
          <h6 class="text-muted small mb-1">Telah Disetujui</h6>
          <h3 class="fw-bold text-dark font-heading mb-0"><?= $stats['disetujui'] ?></h3>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card border-0 bg-white p-4 shadow-sm rounded-3 d-flex flex-row align-items-center">
        <div class="bg-danger bg-opacity-10 text-danger p-3 rounded-3 me-3">
          <i class="fa-solid fa-square-xmark fs-3"></i>
        </div>
        <div>
          <h6 class="text-muted small mb-1">Telah Ditolak</h6>
          <h3 class="fw-bold text-dark font-heading mb-0"><?= $stats['ditolak'] ?></h3>
        </div>
      </div>
    </div>
  </div>

  <!-- Main Content Area -->
  <div class="card border-0 bg-white shadow-sm rounded-4 overflow-hidden">
    <div class="card-header bg-white py-4 px-4 border-bottom d-flex flex-wrap justify-content-between align-items-center">
      <h5 class="fw-bold text-dark mb-0 font-heading">
        <i class="fa-solid fa-file-invoice-dollar text-primary me-2"></i> Daftar Validasi Surat
      </h5>
      
      <!-- Nav Tabs -->
      <ul class="nav nav-pills mt-3 mt-sm-0" id="approvalTabs" role="tablist">
        <li class="nav-item" role="presentation">
          <button class="nav-link active" id="pending-tab" data-bs-toggle="tab" data-bs-target="#pending-list" type="button" role="tab">
            Butuh Tindakan <span class="badge bg-warning text-dark ms-1"><?= $stats['pending'] ?></span>
          </button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link" id="history-tab" data-bs-toggle="tab" data-bs-target="#history-list" type="button" role="tab">
            Riwayat Validasi
          </button>
        </li>
      </ul>
    </div>
    
    <div class="card-body p-4">
      <div class="tab-content" id="approvalTabsContent">
        <!-- BUTUH TINDAKAN TAB -->
        <div class="tab-pane fade show active" id="pending-list" role="tabpanel">
          <?php 
          $pendingItems = [];
          foreach ($pengajuanList as $p) {
              if ($role === 'rt' && $p['status_rt'] === 'menunggu') {
                  $pendingItems[] = $p;
              } elseif ($role === 'rw' && $p['status_rt'] === 'disetujui' && $p['status_rw'] === 'menunggu') {
                  $pendingItems[] = $p;
              }
          }
          
          if (empty($pendingItems)): ?>
            <div class="text-center py-5">
              <i class="fa-solid fa-folder-open text-muted display-4 mb-3"></i>
              <h5 class="text-muted fw-semibold">Tidak Ada Pengajuan Menunggu</h5>
              <p class="text-muted small">Semua berkas pengajuan warga di wilayah Anda telah diproses.</p>
            </div>
          <?php else: ?>
            <div class="table-responsive">
              <table class="table table-hover align-middle border-0">
                <thead class="table-light text-muted small">
                  <tr>
                    <th>TANGGAL / NO TIKET</th>
                    <th>NAMA WARGA / NIK</th>
                    <th>JENIS SURAT</th>
                    <th>KEPERLUAN</th>
                    <th>BERKAS</th>
                    <th class="text-end">AKSI</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($pendingItems as $p): 
                      $berkas = json_decode($p['berkas_pendukung'], true) ?: [];
                  ?>
                    <tr>
                      <td>
                        <span class="d-block fw-semibold text-dark"><?= date('d M Y, H:i', strtotime($p['tanggal_pengajuan'])) ?></span>
                        <span class="badge bg-light text-muted border"><?= htmlspecialchars($p['no_pengajuan']) ?></span>
                      </td>
                      <td>
                        <strong class="text-dark d-block"><?= htmlspecialchars($p['nama_lengkap']) ?></strong>
                        <span class="text-muted small">NIK: <?= htmlspecialchars($p['nik_penduduk']) ?> (RT <?= htmlspecialchars($p['rt']) ?>)</span>
                      </td>
                      <td>
                        <span class="badge bg-primary bg-opacity-10 text-primary fw-medium px-2 py-1"><?= htmlspecialchars($p['nama_surat']) ?></span>
                      </td>
                      <td>
                        <span class="text-muted small text-truncate d-inline-block" style="max-width: 200px;" title="<?= htmlspecialchars($p['keperluan']) ?>">
                          <?= htmlspecialchars($p['keperluan']) ?>
                        </span>
                      </td>
                      <td>
                        <?php if (empty($berkas)): ?>
                          <span class="text-muted small">Tidak ada berkas</span>
                        <?php else: ?>
                          <div class="dropdown">
                            <button class="btn btn-sm btn-outline-secondary dropdown-toggle py-0.5 px-2" type="button" data-bs-toggle="dropdown" style="font-size: 0.8rem;">
                              Lihat (<?= count($berkas) ?>)
                            </button>
                            <ul class="dropdown-menu shadow-sm">
                              <?php foreach ($berkas as $b): ?>
                                <li>
                                  <a class="dropdown-item small d-flex align-items-center" href="<?= baseUrl(htmlspecialchars($b['path'])) ?>" target="_blank">
                                    <i class="fa-solid fa-file-pdf text-danger me-2"></i><?= htmlspecialchars($b['name']) ?>
                                  </a>
                                </li>
                              <?php endforeach; ?>
                            </ul>
                          </div>
                        <?php endif; ?>
                      </td>
                      <td class="text-end">
                        <button class="btn btn-sm btn-success px-3 me-1 btn-action" 
                                data-id="<?= $p['id'] ?>" 
                                data-action="disetujui" 
                                data-no="<?= htmlspecialchars($p['no_pengajuan']) ?>"
                                data-nama="<?= htmlspecialchars($p['nama_lengkap']) ?>">
                          <i class="fa-solid fa-check me-1"></i> Setujui
                        </button>
                        <button class="btn btn-sm btn-danger px-3 btn-action" 
                                data-id="<?= $p['id'] ?>" 
                                data-action="ditolak" 
                                data-no="<?= htmlspecialchars($p['no_pengajuan']) ?>"
                                data-nama="<?= htmlspecialchars($p['nama_lengkap']) ?>">
                          <i class="fa-solid fa-xmark me-1"></i> Tolak
                        </button>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php endif; ?>
        </div>
        
        <!-- RIWAYAT VALIDASI TAB -->
        <div class="tab-pane fade" id="history-list" role="tabpanel">
          <?php 
          $historyItems = [];
          foreach ($pengajuanList as $p) {
              if ($role === 'rt' && $p['status_rt'] !== 'menunggu') {
                  $historyItems[] = $p;
              } elseif ($role === 'rw' && $p['status_rw'] !== 'menunggu') {
                  $historyItems[] = $p;
              }
          }
          
          if (empty($historyItems)): ?>
            <div class="text-center py-5">
              <i class="fa-solid fa-history text-muted display-4 mb-3"></i>
              <h5 class="text-muted fw-semibold">Belum Ada Riwayat</h5>
              <p class="text-muted small">Anda belum memproses pengajuan surat apa pun.</p>
            </div>
          <?php else: ?>
            <div class="table-responsive">
              <table class="table table-hover align-middle border-0">
                <thead class="table-light text-muted small">
                  <tr>
                    <th>TANGGAL / NO TIKET</th>
                    <th>NAMA WARGA / RT</th>
                    <th>JENIS SURAT</th>
                    <th>KEPUTUSAN ANDA</th>
                    <th>CATATAN KEPUTUSAN</th>
                    <th>STATUS AKHIR</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($historyItems as $p): 
                      $myDecision = $role === 'rt' ? $p['status_rt'] : $p['status_rw'];
                      $myNote = $role === 'rt' ? $p['catatan_rt'] : $p['catatan_rw'];
                      $myTime = $role === 'rt' ? $p['tanggal_diproses_rt'] : $p['tanggal_diproses_rw'];
                  ?>
                    <tr>
                      <td>
                        <span class="d-block fw-semibold text-dark"><?= date('d M Y, H:i', strtotime($p['tanggal_pengajuan'])) ?></span>
                        <span class="badge bg-light text-muted border"><?= htmlspecialchars($p['no_pengajuan']) ?></span>
                      </td>
                      <td>
                        <strong class="text-dark d-block"><?= htmlspecialchars($p['nama_lengkap']) ?></strong>
                        <span class="text-muted small">RT <?= htmlspecialchars($p['rt']) ?> / RW <?= htmlspecialchars($p['rw']) ?></span>
                      </td>
                      <td>
                        <span class="badge bg-light text-dark border fw-medium"><?= htmlspecialchars($p['nama_surat']) ?></span>
                      </td>
                      <td>
                        <?php if ($myDecision === 'disetujui'): ?>
                          <span class="badge bg-success-subtle text-success px-2 py-1">
                            <i class="fa-solid fa-circle-check me-1"></i> Disetujui
                          </span>
                        <?php else: ?>
                          <span class="badge bg-danger-subtle text-danger px-2 py-1">
                            <i class="fa-solid fa-circle-xmark me-1"></i> Ditolak
                          </span>
                        <?php endif; ?>
                        <small class="d-block text-muted mt-1" style="font-size: 0.75rem;">Diproses: <?= date('d M, H:i', strtotime($myTime)) ?></small>
                      </td>
                      <td>
                        <span class="text-muted small text-truncate d-inline-block" style="max-width: 220px;" title="<?= htmlspecialchars($myNote ?: '') ?>">
                          <?= htmlspecialchars($myNote ?: '-') ?>
                        </span>
                      </td>
                      <td>
                        <?php 
                          $finalStatusClass = 'badge-menunggu';
                          $finalStatusLabel = $p['status'];
                          if ($p['status'] === 'menunggu_rt') {
                              $finalStatusLabel = 'Menunggu RT';
                              $finalStatusClass = 'bg-warning text-dark';
                          } elseif ($p['status'] === 'menunggu_rw') {
                              $finalStatusLabel = 'Menunggu RW';
                              $finalStatusClass = 'bg-info text-white';
                          } elseif ($p['status'] === 'menunggu') {
                              $finalStatusLabel = 'Menunggu Petugas';
                              $finalStatusClass = 'bg-primary text-white';
                          } elseif ($p['status'] === 'diproses') {
                              $finalStatusLabel = 'Sedang Diproses';
                              $finalStatusClass = 'bg-secondary text-white';
                          } elseif ($p['status'] === 'selesai') {
                              $finalStatusLabel = 'Selesai / Dicetak';
                              $finalStatusClass = 'bg-success text-white';
                          } elseif ($p['status'] === 'ditolak') {
                              $finalStatusLabel = 'Ditolak';
                              $finalStatusClass = 'bg-danger text-white';
                          }
                        ?>
                        <span class="badge <?= $finalStatusClass ?>"><?= $finalStatusLabel ?></span>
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
  </div>
</div>

<!-- Modal Aksi (Approve / Reject) -->
<div class="modal fade" id="actionModal" tabindex="-1" aria-labelledby="actionModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content border-0 shadow-lg rounded-4">
      <div class="modal-header border-bottom py-3">
        <h5 class="modal-title fw-bold font-heading" id="actionModalLabel">Konfirmasi Validasi</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="formAction">
        <input type="hidden" name="id" id="action_id">
        <input type="hidden" name="action" id="action_type">
        
        <div class="modal-body p-4">
          <div class="alert alert-light border rounded-3 mb-4 py-2 px-3">
            <p class="mb-1 text-muted small">Pengajuan:</p>
            <h6 class="fw-bold mb-1 font-heading text-dark" id="modal_no_pengajuan">LNT-XXXXXX</h6>
            <p class="mb-0 text-muted small" id="modal_nama_warga">Warga: -</p>
          </div>
          
          <div class="mb-3">
            <label for="catatan" class="form-label fw-semibold text-dark" id="catatan_label">Catatan Keputusan</label>
            <textarea class="form-control" id="catatan" name="catatan" rows="3" placeholder="Masukkan alasan penolakan atau catatan tambahan jika disetujui..."></textarea>
            <div id="catatan_help" class="text-danger small mt-1 d-none">Alasan penolakan wajib diisi.</div>
          </div>
        </div>
        
        <div class="modal-footer border-top py-3">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" id="btnSubmitAction" class="btn btn-primary">Konfirmasi</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const actionModalEl = document.getElementById('actionModal');
    const actionModal = new bootstrap.Modal(actionModalEl);
    const formAction = document.getElementById('formAction');
    
    const actionIdInput = document.getElementById('action_id');
    const actionTypeInput = document.getElementById('action_type');
    const modalNoInput = document.getElementById('modal_no_pengajuan');
    const modalNamaWarga = document.getElementById('modal_nama_warga');
    
    const catatanInput = document.getElementById('catatan');
    const catatanLabel = document.getElementById('catatan_label');
    const catatanHelp = document.getElementById('catatan_help');
    
    const btnSubmit = document.getElementById('btnSubmitAction');
    
    // Bind buttons
    document.querySelectorAll('.btn-action').forEach(btn => {
        btn.addEventListener('click', () => {
            const id = btn.getAttribute('data-id');
            const action = btn.getAttribute('data-action');
            const no = btn.getAttribute('data-no');
            const nama = btn.getAttribute('data-nama');
            
            actionIdInput.value = id;
            actionTypeInput.value = action;
            modalNoInput.textContent = no;
            modalNamaWarga.textContent = `Warga: ${nama}`;
            
            catatanInput.value = '';
            catatanHelp.classList.add('d-none');
            catatanInput.classList.remove('is-invalid');
            
            if (action === 'disetujui') {
                actionModalEl.querySelector('.modal-title').textContent = 'Setujui Pengajuan Surat';
                catatanLabel.innerHTML = 'Catatan Tambahan <span class="text-muted small">(Opsional)</span>';
                btnSubmit.className = 'btn btn-success';
                btnSubmit.textContent = 'Setujui Pengajuan';
                catatanInput.required = false;
            } else {
                actionModalEl.querySelector('.modal-title').textContent = 'Tolak Pengajuan Surat';
                catatanLabel.innerHTML = 'Alasan Penolakan <span class="text-danger">*</span>';
                btnSubmit.className = 'btn btn-danger';
                btnSubmit.textContent = 'Tolak Pengajuan';
                catatanInput.required = true;
            }
            
            actionModal.show();
        });
    });
    
    // Form Submit
    formAction.addEventListener('submit', async e => {
        e.preventDefault();
        
        const id = actionIdInput.value;
        const action = actionTypeInput.value;
        const catatan = catatanInput.value.trim();
        
        if (action === 'ditolak' && !catatan) {
            catatanInput.classList.add('is-invalid');
            catatanHelp.classList.remove('d-none');
            return;
        }
        
        btnSubmit.disabled = true;
        btnSubmit.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status"></span> Menyimpan...';
        
        // Build payload
        const role = '<?= $role ?>';
        const userId = '<?= $user['id'] ?>';
        
        const payload = { id: id };
        if (role === 'rt') {
            payload.status_rt = action;
            payload.catatan_rt = catatan;
            payload.rt_id = userId;
        } else {
            payload.status_rw = action;
            payload.catatan_rw = catatan;
            payload.rw_id = userId;
        }
        
        try {
            const res = await fetch(window.apiUrl('api/pengajuan.php'), {
                method: 'PATCH',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });
            
            const data = await res.json();
            if (!res.ok) {
                throw new Error(data.error || 'Gagal menyimpan persetujuan.');
            }
            
            actionModal.hide();
            // Show success alert and reload
            alert('Status validasi berhasil diperbarui!');
            location.reload();
        } catch (err) {
            alert(err.message);
        } finally {
            btnSubmit.disabled = false;
            btnSubmit.innerHTML = 'Konfirmasi';
        }
    });
});
</script>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>
