<?php
$pageTitle = 'Lacak Surat';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>

<div class="container py-5 my-auto">
  <div class="row justify-content-center">
    <div class="col-md-7">
      <div class="card p-4 shadow border-0">
        <div class="text-center mb-4">
          <i class="fa-solid fa-magnifying-glass-location text-primary fs-1 mb-2"></i>
          <h3 class="fw-bold">Lacak Status Surat</h3>
          <p class="text-muted">Masukkan nomor pengajuan Anda untuk memantau status secara langsung.</p>
        </div>

        <form id="trackForm" class="mb-4">
          <div class="input-group input-group-lg">
            <span class="input-group-text bg-white border-end-0"><i class="fa-solid fa-ticket text-muted"></i></span>
            <input type="text" class="form-control border-start-0" id="ticketNumber" placeholder="Contoh: LNT-xxxxxxxx" required>
            <button class="btn btn-primary" type="submit" id="btnTrack"><i class="fa-solid fa-search"></i> Lacak</button>
          </div>
        </form>

        <div id="loader" class="text-center py-4 d-none">
          <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Mencari...</span>
          </div>
          <p class="text-muted mt-2 small">Menghubungi sistem kelurahan...</p>
        </div>

        <div id="resultContainer"></div>

      </div>
    </div>
  </div>
</div>

<script>
  document.getElementById('trackForm').addEventListener('submit', async e => {
    e.preventDefault();
    const ticket = document.getElementById('ticketNumber').value.trim();
    const btn = document.getElementById('btnTrack');
    const loader = document.getElementById('loader');
    const result = document.getElementById('resultContainer');
    
    if (!ticket) return;

    result.innerHTML = '';
    loader.classList.remove('d-none');
    btn.disabled = true;

    try {
      // Fetch all submissions and search by ticket name
      const res = await fetch(window.apiUrl('api/pengajuan.php'));
      if (!res.ok) throw new Error("Terjadi kesalahan koneksi sistem.");
      const list = await res.json();
      
      const match = list.find(item => item.no_pengajuan.toLowerCase() === ticket.toLowerCase());
      
      loader.classList.add('d-none');
      btn.disabled = false;
      
      if (!match) {
        result.innerHTML = `
          <div class="alert alert-warning text-center py-4 shadow-sm">
            <i class="fa-solid fa-circle-exclamation fs-3 d-block mb-2 text-warning"></i>
            <strong>Nomor Pengajuan Tidak Ditemukan</strong>
            <p class="mb-0 small text-muted mt-1">Periksa kembali penulisan nomor tiket Anda (contoh format: LNT-1717904222 atau LNT-timestamp).</p>
          </div>
        `;
        return;
      }
      
      // Load jenis surat details (to map name)
      const jRes = await fetch(window.apiUrl('api/jenis_surat.php'));
      const jenisSurat = await jRes.json();
      const sName = (jenisSurat.find(j => j.id == match.jenis_surat_id) || {nama: `Jenis Surat #${match.jenis_surat_id}`}).nama;
      
      const formattedDate = new Date(match.tanggal_pengajuan).toLocaleDateString('id-ID', {
        day: 'numeric', month: 'long', year: 'numeric', hour: '2-digit', minute: '2-digit'
      });

      result.innerHTML = `
        <div class="card p-4 border border-primary-subtle shadow-sm bg-light-subtle">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0 text-dark">${match.no_pengajuan}</h5>
            <span class="badge badge-${match.status} rounded-pill px-3 py-2 text-uppercase" style="font-size:0.8rem;">${match.status}</span>
          </div>
          
          <div class="row g-3">
            <div class="col-md-6">
              <span class="text-muted small d-block">Jenis Layanan</span>
              <strong class="text-dark">${sName}</strong>
            </div>
            <div class="col-md-6">
              <span class="text-muted small d-block">Tanggal Pengajuan</span>
              <strong class="text-dark">${formattedDate}</strong>
            </div>
            <div class="col-12">
              <hr class="my-2">
              <span class="text-muted small d-block">Tujuan/Keperluan</span>
              <p class="mb-0 text-dark">${match.keperluan || '-'}</p>
            </div>
            <div class="col-12">
              <span class="text-muted small d-block">Catatan Verifikator</span>
              <div class="p-3 rounded border border-warning-subtle text-dark" style="background-color: #fffbeb;">
                <i class="fa-regular fa-comment-dots text-warning me-2"></i>
                ${match.catatan_petugas ? htmlspecialchars(match.catatan_petugas) : '<span class="text-muted">Sedang dalam proses verifikasi berkas.</span>'}
              </div>
            </div>
          </div>
        </div>
      `;
      
    } catch (err) {
      loader.classList.add('d-none');
      btn.disabled = false;
      result.innerHTML = `
        <div class="alert alert-danger text-center">
          <i class="fa-solid fa-triangle-exclamation me-2"></i> ${err.message}
        </div>
      `;
    }
  });

  function htmlspecialchars(str) {
    if (typeof str !== 'string') return '';
    return str.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
  }
</script>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>
