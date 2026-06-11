<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole(['petugas', 'admin']);

$pageTitle = 'Detail Pengajuan';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
require_once __DIR__ . '/../config/database.php';

$user = currentUser();

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$pengajuan = null;
$penduduk  = null;
$namaJenis = '';

if ($pdo && $id) {
    try {
        $stmt = $pdo->prepare("
            SELECT p.*, u.nama_lengkap as nama_warga, u.email as email_warga, u.nik as nik_warga,
                   j.nama as nama_jenis, j.kode as kode_jenis, j.persyaratan
            FROM pengajuan_surat p
            JOIN users u ON p.user_id = u.id
            JOIN jenis_surat j ON p.jenis_surat_id = j.id
            WHERE p.id = ?
            LIMIT 1
        ");
        $stmt->execute([$id]);
        $pengajuan = $stmt->fetch();

        if ($pengajuan) {
            $stmt2 = $pdo->prepare("SELECT * FROM penduduk WHERE id = ? LIMIT 1");
            $stmt2->execute([$pengajuan['penduduk_id']]);
            $penduduk = $stmt2->fetch();
        }
    } catch (Exception $e) {
        error_log("detail-pengajuan db error: " . $e->getMessage());
    }
}
?>

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-lg-10">

      <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
          <a href="<?= baseUrl('petugas/kelola-pengajuan.php') ?>" class="btn btn-sm btn-outline-secondary mb-2">
            <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Daftar
          </a>
          <h2 class="fw-bold mb-0">Detail Pengajuan Surat</h2>
        </div>
        <?php if ($pengajuan): ?>
          <a href="<?= baseUrl('petugas/cetak-surat.php?id=' . $pengajuan['id']) ?>" target="_blank" class="btn btn-success">
            <i class="fa-solid fa-print me-2"></i> Cetak Surat PDF
          </a>
        <?php endif; ?>
      </div>

      <?php if (!$pengajuan): ?>
        <div class="alert alert-danger shadow-sm">
          <i class="fa-solid fa-triangle-exclamation me-2"></i>
          Data pengajuan tidak ditemukan. Pastikan ID yang Anda akses benar.
        </div>
      <?php else: ?>

        <div id="alertContainer" class="mb-3"></div>

        <div class="row g-4">

          <!-- Left: Ticket Info -->
          <div class="col-lg-7">

            <!-- Ticket Header Card -->
            <div class="card shadow-sm border-0 mb-4">
              <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0 text-dark">
                  <i class="fa-solid fa-file-invoice text-primary me-2"></i>
                  <?= htmlspecialchars($pengajuan['no_pengajuan']) ?>
                </h5>
                <?php
                  $sc = ['menunggu' => 'warning', 'diproses' => 'primary', 'selesai' => 'success', 'ditolak' => 'danger'];
                  $color = $sc[$pengajuan['status']] ?? 'secondary';
                ?>
                <span class="badge bg-<?= $color ?>-subtle text-<?= $color ?> border border-<?= $color ?>-subtle rounded-pill px-3 py-2 text-uppercase" style="font-size:0.8rem;">
                  <?= $pengajuan['status'] ?>
                </span>
              </div>
              <div class="card-body p-4">
                <div class="row g-3">
                  <div class="col-6">
                    <span class="text-muted small d-block mb-1">Jenis Surat</span>
                    <strong class="text-dark"><?= htmlspecialchars($pengajuan['nama_jenis']) ?></strong>
                    <span class="badge bg-secondary-subtle text-secondary ms-1"><?= htmlspecialchars($pengajuan['kode_jenis']) ?></span>
                  </div>
                  <div class="col-6">
                    <span class="text-muted small d-block mb-1">Tanggal Pengajuan</span>
                    <strong class="text-dark"><?= date('d F Y, H:i', strtotime($pengajuan['tanggal_pengajuan'])) ?></strong>
                  </div>
                  <div class="col-12">
                    <span class="text-muted small d-block mb-1">Keperluan / Tujuan</span>
                    <div class="p-3 bg-light rounded text-dark" style="white-space: pre-wrap;"><?= htmlspecialchars($pengajuan['keperluan'] ?? '-') ?></div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Berkas Pendukung -->
            <div class="card shadow-sm border-0 mb-4">
              <div class="card-header bg-white border-bottom py-3">
                <h5 class="fw-bold mb-0 text-dark"><i class="fa-solid fa-paperclip text-warning me-2"></i> Berkas Pendukung Warga</h5>
              </div>
              <div class="card-body">
                <?php
                  $berkasList = [];
                  if (!empty($pengajuan['berkas_pendukung'])) {
                    try {
                      $berkasList = json_decode($pengajuan['berkas_pendukung'], true) ?: [];
                    } catch (Exception $e) {}
                  }
                ?>
                <?php if (empty($berkasList)): ?>
                  <p class="text-muted mb-0"><i class="fa-solid fa-circle-info me-2"></i> Tidak ada berkas yang diunggah oleh warga.</p>
                <?php else: ?>
                  <div class="list-group list-group-flush">
                    <?php foreach ($berkasList as $berkas): ?>
                      <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                        <div>
                          <i class="fa-solid fa-file-arrow-up text-primary me-2"></i>
                          <strong><?= htmlspecialchars($berkas['field'] ?? '') ?></strong>:
                          <span class="text-dark"><?= htmlspecialchars($berkas['name'] ?? '') ?></span>
                        </div>
                        <a href="<?= baseUrl(htmlspecialchars($berkas['path'] ?? '')) ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                          <i class="fa-solid fa-eye me-1"></i> Buka
                        </a>
                      </div>
                    <?php endforeach; ?>
                  </div>
                <?php endif; ?>
              </div>
            </div>
          </div>

          <!-- Right: Pemohon Info + Verifikasi -->
          <div class="col-lg-5">

            <!-- Data Pemohon Card -->
            <div class="card shadow-sm border-0 mb-4">
              <div class="card-header bg-white border-bottom py-3">
                <h5 class="fw-bold mb-0 text-dark"><i class="fa-solid fa-user-circle text-success me-2"></i> Data Pemohon</h5>
              </div>
              <div class="card-body p-4">
                <dl class="row g-2 mb-0">
                  <dt class="col-5 text-muted small">Nama Lengkap</dt>
                  <dd class="col-7 fw-semibold text-dark"><?= htmlspecialchars($pengajuan['nama_warga']) ?></dd>

                  <dt class="col-5 text-muted small">Email</dt>
                  <dd class="col-7 text-dark"><?= htmlspecialchars($pengajuan['email_warga']) ?></dd>

                  <dt class="col-5 text-muted small">NIK</dt>
                  <dd class="col-7 text-dark fw-mono"><?= htmlspecialchars($pengajuan['nik_warga']) ?></dd>

                  <?php if ($penduduk): ?>
                    <dt class="col-5 text-muted small">Tempat Lahir</dt>
                    <dd class="col-7 text-dark"><?= htmlspecialchars($penduduk['tempat_lahir'] ?? '-') ?></dd>

                    <dt class="col-5 text-muted small">Tanggal Lahir</dt>
                    <dd class="col-7 text-dark"><?= $penduduk['tanggal_lahir'] ? date('d/m/Y', strtotime($penduduk['tanggal_lahir'])) : '-' ?></dd>

                    <dt class="col-5 text-muted small">Alamat</dt>
                    <dd class="col-7 text-dark"><?= htmlspecialchars($penduduk['alamat'] ?? '-') ?></dd>

                    <dt class="col-5 text-muted small">RT/RW</dt>
                    <dd class="col-7 text-dark"><?= htmlspecialchars(($penduduk['rt'] ?? '-') . ' / ' . ($penduduk['rw'] ?? '-')) ?></dd>

                    <dt class="col-5 text-muted small">Kelurahan</dt>
                    <dd class="col-7 text-dark"><?= htmlspecialchars($penduduk['kelurahan'] ?? '-') ?></dd>
                  <?php endif; ?>
                </dl>
              </div>
            </div>

            <!-- Verifikasi Petugas Card -->
            <div class="card shadow-sm border-0 border-start border-primary border-3">
              <div class="card-header bg-white border-bottom py-3">
                <h5 class="fw-bold mb-0 text-dark"><i class="fa-solid fa-shield-halved text-primary me-2"></i> Verifikasi Petugas</h5>
              </div>
              <div class="card-body p-4">
                <div class="mb-3">
                  <label for="statusSel" class="form-label fw-semibold">Update Status</label>
                  <select class="form-select" id="statusSel">
                    <option value="menunggu" <?= $pengajuan['status']==='menunggu'?'selected':''?>>Menunggu</option>
                    <option value="diproses" <?= $pengajuan['status']==='diproses'?'selected':''?>>Diproses</option>
                    <option value="selesai"  <?= $pengajuan['status']==='selesai' ?'selected':''?>>Selesai</option>
                    <option value="ditolak"  <?= $pengajuan['status']==='ditolak' ?'selected':''?>>Ditolak</option>
                  </select>
                </div>
                <div class="mb-4">
                  <label for="catatanPetugas" class="form-label fw-semibold">Catatan / Keterangan</label>
                  <textarea class="form-control" id="catatanPetugas" rows="4" placeholder="Tuliskan catatan verifikasi, alasan penolakan, atau instruksi pengambilan surat..."><?= htmlspecialchars($pengajuan['catatan_petugas'] ?? '') ?></textarea>
                </div>
                <button class="btn btn-primary w-100 py-2" id="btnUpdate">
                  <i class="fa-solid fa-floppy-disk me-2"></i> Simpan Verifikasi
                </button>
              </div>
            </div>

          </div>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<script>
  document.getElementById('btnUpdate')?.addEventListener('click', async () => {
    const btn = document.getElementById('btnUpdate');
    const status = document.getElementById('statusSel').value;
    const catatan = document.getElementById('catatanPetugas').value || null;
    const alertContainer = document.getElementById('alertContainer');

    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Menyimpan...';

    try {
      const res = await fetch(window.apiUrl('api/pengajuan.php'), {
        method: 'PATCH',
        headers: { 'Content-Type': 'application/json' },
        credentials: 'include',
        body: JSON.stringify({
          id: <?= $pengajuan ? $pengajuan['id'] : 0 ?>,
          status: status,
          catatan_petugas: catatan,
          petugas_id: <?= $user['id'] ?>
        })
      });

      const data = await res.json();
      if (!res.ok) throw new Error(data.error || 'Gagal menyimpan perubahan.');

      alertContainer.innerHTML = `
        <div class="alert alert-success alert-dismissible fade show shadow-sm">
          <i class="fa-solid fa-circle-check me-2"></i>
          Status berhasil diperbarui menjadi <strong>${status}</strong>. Notifikasi warga terkirim.
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      `;
      window.scrollTo({ top: 0, behavior: 'smooth' });

      // Update badge in header visually
      setTimeout(() => location.reload(), 1500);

    } catch(err) {
      alertContainer.innerHTML = `
        <div class="alert alert-danger alert-dismissible fade show shadow-sm">
          <i class="fa-solid fa-triangle-exclamation me-2"></i> ${err.message}
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      `;
    } finally {
      btn.disabled = false;
      btn.innerHTML = '<i class="fa-solid fa-floppy-disk me-2"></i> Simpan Verifikasi';
    }
  });
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
