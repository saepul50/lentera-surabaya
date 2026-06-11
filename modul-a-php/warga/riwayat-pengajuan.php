<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('warga');

$pageTitle = 'Riwayat Pengajuan';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
require_once __DIR__ . '/../config/database.php';

$user = currentUser();
?>

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-lg-10">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
          <h2 class="fw-bold mb-1">Riwayat Pengajuan</h2>
          <p class="text-muted mb-0">Lacak perkembangan status dan unduh hasil surat di sini.</p>
        </div>
        <a href="<?= baseUrl('warga/ajukan-surat.php') ?>" class="btn btn-primary"><i class="fa-solid fa-plus me-1"></i> Ajukan Baru</a>
      </div>

      <!-- Filter status -->
      <div class="card p-3 shadow-sm mb-4 bg-white">
        <ul class="nav nav-pills" id="statusFilters">
          <li class="nav-item">
            <button class="nav-link active" data-status="all">Semua</button>
          </li>
          <li class="nav-item">
            <button class="nav-link" data-status="menunggu">Menunggu</button>
          </li>
          <li class="nav-item">
            <button class="nav-link" data-status="diproses">Diproses</button>
          </li>
          <li class="nav-item">
            <button class="nav-link" data-status="selesai">Selesai</button>
          </li>
          <li class="nav-item">
            <button class="nav-link" data-status="ditolak">Ditolak</button>
          </li>
        </ul>
      </div>

      <!-- List Container -->
      <div id="loading" class="text-center py-5">
        <div class="spinner-border text-primary" role="status">
          <span class="visually-hidden">Memuat...</span>
        </div>
        <p class="text-muted mt-2">Memuat daftar pengajuan...</p>
      </div>

      <div id="no-data" class="text-center py-5 d-none bg-white rounded shadow-sm p-4">
        <i class="fa-regular fa-folder-open fs-1 text-muted mb-3"></i>
        <p class="text-muted mb-0">Tidak ditemukan pengajuan surat dengan status ini.</p>
      </div>

      <div class="d-grid gap-3" id="submissionsList">
        <!-- Submissions will be injected here as cards -->
      </div>

    </div>
  </div>
</div>

<!-- Details Modal -->
<div class="modal fade" id="detailModal" tabindex="-1" aria-labelledby="detailModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content border-0 shadow-lg" style="border-radius: 12px;">
      <div class="modal-header bg-gradient-primary text-white">
        <h5 class="modal-title fw-bold" id="detailModalLabel"><i class="fa-solid fa-file-invoice me-2"></i> Rincian Pengajuan Surat</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-4" id="modalDetailsBody">
        <!-- details will load dynamically -->
      </div>
    </div>
  </div>
</div>

<script>
  let allSubmissions = [];
  const currentUserId = <?= $user['id'] ?>;

  document.addEventListener('DOMContentLoaded', () => {
    loadSubmissions();

    // Setup filter listeners
    const filterButtons = document.querySelectorAll('#statusFilters button');
    filterButtons.forEach(btn => {
      btn.addEventListener('click', () => {
        filterButtons.forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        
        const status = btn.getAttribute('data-status');
        renderSubmissions(status);
      });
    });
  });

  async function loadSubmissions() {
    try {
      // Pastikan window.apiUrl sudah tersedia sebelum digunakan
      if (typeof window.apiUrl !== 'function') {
        throw new Error('window.apiUrl tidak terdefinisi — pastikan header.php sudah di-include.');
      }

      const res = await fetch(window.apiUrl('api/pengajuan.php?user_id=' + currentUserId));
      if (!res.ok) throw new Error('Gagal mengambil data dari API. Status: ' + res.status);
      
      const rawData = await res.json();

      // Tangani jika API mengembalikan objek error
      if (!Array.isArray(rawData)) {
        throw new Error('Respons API tidak valid: ' + JSON.stringify(rawData));
      }

      // Pastikan id selalu integer
      allSubmissions = rawData.map(item => {
        item.id = parseInt(item.id);
        item.jenis_surat_id = parseInt(item.jenis_surat_id);
        return item;
      });
      
      // Load jenis surat details (to map names)
      const jRes = await fetch(window.apiUrl('api/jenis_surat.php'));
      const jenisSurat = await jRes.json();
      const mapping = {};
      jenisSurat.forEach(j => mapping[parseInt(j.id)] = j.nama);
      
      allSubmissions = allSubmissions.map(item => {
        item.nama_surat = mapping[item.jenis_surat_id] || 'Jenis Surat #' + item.jenis_surat_id;
        return item;
      });

      console.log('allSubmissions loaded:', allSubmissions.length, 'items', allSubmissions.map(s => ({id:s.id, status:s.status})));

      renderSubmissions('all');
      
      // Auto-open detail if id parameter is present in URL
      const urlParams = new URLSearchParams(window.location.search);
      const targetId = parseInt(urlParams.get('id'));
      if (targetId) {
        showDetail(targetId);
      }
    } catch (err) {
      console.error('loadSubmissions error:', err);
      document.getElementById('loading').innerHTML = `
        <div class="alert alert-danger py-3">
          <i class="fa-solid fa-triangle-exclamation me-2"></i>
          Gagal memuat data pengajuan: ${err.message}
        </div>
      `;
    }
  }

  function renderSubmissions(statusFilter) {
    document.getElementById('loading').classList.add('d-none');
    
    const filtered = allSubmissions.filter(item => {
      if (statusFilter === 'all') return true;
      return item.status === statusFilter;
    });

    const listContainer = document.getElementById('submissionsList');
    listContainer.innerHTML = '';
    
    if (filtered.length === 0) {
      document.getElementById('no-data').classList.remove('d-none');
      return;
    }
    
    document.getElementById('no-data').classList.add('d-none');

    filtered.forEach(item => {
      const card = document.createElement('div');
      card.className = 'card card-hover p-4 border bg-white shadow-sm d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3';
      
      const statusBadge = `<span class="badge badge-${item.status} rounded-pill px-2.5 py-1.5 align-self-start" style="text-transform:uppercase;font-size:0.75rem;">${item.status}</span>`;
      
      const formattedDate = new Date(item.tanggal_pengajuan).toLocaleDateString('id-ID', {
        day: 'numeric', month: 'long', year: 'numeric'
      });

      card.innerHTML = `
        <div>
          <div class="d-flex align-items-center gap-2 mb-2">
            <h5 class="fw-bold mb-0 text-dark">${item.no_pengajuan}</h5>
            ${statusBadge}
          </div>
          <h6 class="fw-semibold text-primary mb-1">${item.nama_surat}</h6>
          <p class="text-muted small mb-0"><i class="fa-regular fa-clock me-1"></i> Diajukan pada: ${formattedDate}</p>
        </div>
        <div class="d-flex gap-2">
          <button class="btn btn-outline-primary" onclick="showDetail(${item.id})">Rincian</button>
          ${item.status === 'selesai' ? `<a href="${window.APP_BASE}/petugas/cetak-surat.php?id=${item.id}" target="_blank" class="btn btn-success"><i class="fa-solid fa-download me-1"></i> Unduh PDF</a>` : ''}
        </div>
      `;
      listContainer.appendChild(card);
    });
  }

  function showDetail(id) {
    const numId = parseInt(id);
    console.log('showDetail called, id:', numId, '| allSubmissions count:', allSubmissions.length);
    const item = allSubmissions.find(s => s.id === numId);
    if (!item) {
      console.error('Item tidak ditemukan! id:', numId, '| IDs di allSubmissions:', allSubmissions.map(s => s.id));
      alert('Data rincian tidak ditemukan. Muat ulang halaman lalu coba lagi.');
      return;
    }

    const modalBody = document.getElementById('modalDetailsBody');
    const formattedDate = new Date(item.tanggal_pengajuan).toLocaleString('id-ID', {
      day: 'numeric', month: 'long', year: 'numeric', hour: '2-digit', minute: '2-digit'
    });

    let filesHTML = '<p class="text-muted small">Tidak ada berkas diunggah</p>';
    if (item.berkas_pendukung) {
      try {
        const files = JSON.parse(item.berkas_pendukung);
        if (files && files.length > 0) {
          filesHTML = '<ul class="list-group">';
          files.forEach(f => {
            filesHTML += `
              <li class="list-group-item d-flex justify-content-between align-items-center">
                <span><i class="fa-solid fa-file-arrow-up text-primary me-2"></i> ${f.name}</span>
                <a href="${window.APP_BASE}/${f.path}" target="_blank" class="btn btn-sm btn-outline-secondary"><i class="fa-solid fa-eye me-1"></i> Lihat</a>
              </li>
            `;
          });
          filesHTML += '</ul>';
        }
      } catch (e) {
        console.error(e);
      }
    }

    modalBody.innerHTML = `
      <div class="row g-4">
        <div class="col-md-6">
          <label class="text-muted small d-block uppercase mb-1">Nomor Pengajuan</label>
          <span class="fw-bold text-dark fs-5">${item.no_pengajuan}</span>
        </div>
        <div class="col-md-6">
          <label class="text-muted small d-block uppercase mb-1">Status Pengajuan</label>
          <span class="badge badge-${item.status} rounded-pill px-3 py-2 text-uppercase" style="font-size:0.8rem;">${item.status}</span>
        </div>
        <div class="col-md-6">
          <label class="text-muted small d-block uppercase mb-1">Jenis Surat</label>
          <span class="fw-semibold text-dark">${item.nama_surat}</span>
        </div>
        <div class="col-md-6">
          <label class="text-muted small d-block uppercase mb-1">Tanggal Pengajuan</label>
          <span class="text-dark">${formattedDate}</span>
        </div>
        <div class="col-12">
          <label class="text-muted small d-block uppercase mb-1">Keperluan</label>
          <div class="p-3 bg-light rounded text-dark fs-6" style="white-space: pre-wrap;">${item.keperluan}</div>
        </div>
        <div class="col-12">
          <label class="text-muted small d-block uppercase mb-1">Berkas Unggahan</label>
          ${filesHTML}
        </div>
        <div class="col-12">
          <label class="text-muted small d-block uppercase mb-1">Catatan Petugas Kelurahan</label>
          <div class="p-3 rounded border border-warning-subtle text-dark" style="background-color: #fffbeb;">
            <i class="fa-regular fa-comment-dots text-warning me-2"></i>
            ${item.catatan_petugas ? htmlspecialchars(item.catatan_petugas) : '<span class="text-muted">Belum ada catatan dari petugas.</span>'}
          </div>
        </div>
      </div>
    `;

    // Buka modal — gunakan cara aman dengan pengecekan apakah Bootstrap sudah dimuat
    const modalEl = document.getElementById('detailModal');
    if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
      const detailModal = bootstrap.Modal.getOrCreateInstance(modalEl);
      detailModal.show();
    } else {
      // Fallback: Bootstrap belum dimuat, tampilkan secara manual
      console.error('Bootstrap belum dimuat! Pastikan footer.php di-include.');
      modalEl.style.display = 'block';
      modalEl.classList.add('show');
      document.body.classList.add('modal-open');
    }
  }

  function htmlspecialchars(str) {
    if (typeof str !== 'string') return '';
    return str.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
  }
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
