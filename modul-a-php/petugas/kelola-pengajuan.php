<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole(['petugas', 'admin']);

$pageTitle = 'Kelola Pengajuan';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
require_once __DIR__ . '/../config/database.php';
$user = currentUser();
?>

<div class="container-fluid py-4 px-4 px-lg-5">

  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h2 class="fw-bold mb-1">Kelola Pengajuan Surat</h2>
      <p class="text-muted mb-0">Verifikasi berkas dan perbarui status pengajuan dari seluruh warga.</p>
    </div>
  </div>

  <!-- Filter & Search Bar -->
  <div class="card shadow-sm border-0 mb-4">
    <div class="card-body py-3">
      <div class="row g-3 align-items-center">
        <div class="col-md-4">
          <input type="text" class="form-control" id="searchInput" placeholder="🔍  Cari no. tiket atau nama warga...">
        </div>
        <div class="col-md-3">
          <select class="form-select" id="filterStatus">
            <option value="all">Semua Status</option>
            <option value="menunggu_rt">Menunggu RT</option>
            <option value="menunggu_rw">Menunggu RW</option>
            <option value="menunggu">Menunggu Petugas</option>
            <option value="diproses">Diproses</option>
            <option value="selesai">Selesai</option>
            <option value="ditolak">Ditolak</option>
          </select>
        </div>
        <div class="col-md-3">
          <select class="form-select" id="filterJenis">
            <option value="all">Semua Jenis Surat</option>
          </select>
        </div>
        <div class="col-md-2 text-end">
          <button class="btn btn-outline-secondary" onclick="loadData()">
            <i class="fa-solid fa-rotate-right me-1"></i> Refresh
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- Table -->
  <div class="card shadow-sm border-0">
    <div class="card-body p-0">
      <div id="tableLoader" class="text-center py-5">
        <div class="spinner-border text-primary" role="status"></div>
        <p class="text-muted mt-2">Memuat data pengajuan...</p>
      </div>
      <div class="table-responsive" id="tableWrapper" style="display:none;">
        <table class="table align-middle mb-0" id="mainTable">
          <thead class="table-light border-bottom">
            <tr>
              <th class="ps-4" style="min-width:160px;">No. Tiket</th>
              <th style="min-width:160px;">Nama Warga</th>
              <th style="min-width:130px;">Jenis Surat</th>
              <th style="min-width:100px;">Status</th>
              <th style="min-width:130px;">Tanggal Masuk</th>
              <th class="pe-4 text-end" style="min-width:180px;">Aksi</th>
            </tr>
          </thead>
          <tbody id="tableBody"></tbody>
        </table>
        <div id="noResults" class="text-center py-5 d-none">
          <i class="fa-regular fa-folder-open fs-1 text-muted mb-3 d-block"></i>
          <p class="text-muted">Tidak ada data pengajuan yang sesuai filter.</p>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Quick Status Update Modal -->
<div class="modal fade" id="quickUpdateModal" tabindex="-1" aria-labelledby="quickUpdateModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg" style="border-radius: 12px;">
      <div class="modal-header bg-gradient-primary text-white">
        <h5 class="modal-title fw-bold" id="quickUpdateModalLabel">
          <i class="fa-solid fa-pen-to-square me-2"></i> Update Status Pengajuan
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-4">
        <input type="hidden" id="updateId">
        <div class="mb-3">
          <label class="form-label fw-bold">No. Tiket</label>
          <div class="p-2 bg-light rounded fw-mono text-dark" id="updateNoTiket">-</div>
        </div>
        <div class="mb-3">
          <label for="updateStatus" class="form-label fw-bold">Status Baru</label>
          <select class="form-select" id="updateStatus">
            <option value="menunggu_rt">Menunggu RT</option>
            <option value="menunggu_rw">Menunggu RW</option>
            <option value="menunggu">Menunggu Petugas</option>
            <option value="diproses">Diproses</option>
            <option value="selesai">Selesai</option>
            <option value="ditolak">Ditolak</option>
          </select>
        </div>
        <div class="mb-3">
          <label for="updateCatatan" class="form-label fw-bold">Catatan Petugas</label>
          <textarea class="form-control" id="updateCatatan" rows="3" placeholder="Isi catatan verifikasi, alasan penolakan, atau instruksi pengambilan..."></textarea>
        </div>
      </div>
      <div class="modal-footer border-0 pt-0">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="button" class="btn btn-primary" id="btnSaveUpdate">
          <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Perubahan
        </button>
      </div>
    </div>
  </div>
</div>

<script>
  let allData = [];
  let jenisSuratMap = {};
  let userMap = {};
  const currentPetugasId = <?= $user['id'] ?>;

  document.addEventListener('DOMContentLoaded', () => {
    loadData();

    document.getElementById('searchInput').addEventListener('input', renderTable);
    document.getElementById('filterStatus').addEventListener('change', renderTable);
    document.getElementById('filterJenis').addEventListener('change', renderTable);

    document.getElementById('btnSaveUpdate').addEventListener('click', saveStatusUpdate);
  });

  async function loadData() {
    document.getElementById('tableLoader').style.display = 'block';
    document.getElementById('tableWrapper').style.display = 'none';

    try {
      // Load jenis surat for mapping and filter dropdown
      const jRes = await fetch(window.apiUrl('api/jenis_surat.php'));
      const jenisList = await jRes.json();
      jenisList.forEach(j => jenisSuratMap[j.id] = j.nama);

      const filterJenis = document.getElementById('filterJenis');
      filterJenis.innerHTML = '<option value="all">Semua Jenis Surat</option>';
      jenisList.forEach(j => {
        const opt = document.createElement('option');
        opt.value = j.id;
        opt.textContent = j.nama;
        filterJenis.appendChild(opt);
      });

      // Load all submissions
      const pRes = await fetch(window.apiUrl('api/pengajuan.php'));
      allData = await pRes.json();

      // Load all users for name mapping
      // (We won't call a dedicated endpoint; name comes from JOIN data if available,
      //  else we embed it from the API. For now we use user_id as fallback.)

      document.getElementById('tableLoader').style.display = 'none';
      document.getElementById('tableWrapper').style.display = 'block';
      renderTable();

    } catch(err) {
      document.getElementById('tableLoader').innerHTML = `
        <div class="alert alert-danger m-4"><i class="fa-solid fa-triangle-exclamation me-2"></i> Gagal memuat data: ${err.message}</div>
      `;
    }
  }

  function renderTable() {
    const search = document.getElementById('searchInput').value.toLowerCase().trim();
    const statusFilter = document.getElementById('filterStatus').value;
    const jenisFilter = document.getElementById('filterJenis').value;

    const filtered = allData.filter(item => {
      const matchStatus = statusFilter === 'all' || item.status === statusFilter;
      const matchJenis = jenisFilter === 'all' || String(item.jenis_surat_id) === jenisFilter;
      const matchSearch = !search ||
        item.no_pengajuan.toLowerCase().includes(search) ||
        String(item.user_id).includes(search) ||
        (item.keperluan || '').toLowerCase().includes(search);
      return matchStatus && matchJenis && matchSearch;
    });

    const tbody = document.getElementById('tableBody');
    tbody.innerHTML = '';

    const noResults = document.getElementById('noResults');

    if (filtered.length === 0) {
      noResults.classList.remove('d-none');
      return;
    }
    noResults.classList.add('d-none');

    filtered.forEach(item => {
      const namaJenis = jenisSuratMap[item.jenis_surat_id] || `Jenis #${item.jenis_surat_id}`;
      const formattedDate = new Date(item.tanggal_pengajuan).toLocaleDateString('id-ID', {
        day: 'numeric', month: 'short', year: 'numeric'
      });

      const statusColors = { 
        menunggu_rt: 'warning', 
        menunggu_rw: 'info', 
        menunggu: 'primary', 
        diproses: 'secondary', 
        selesai: 'success', 
        ditolak: 'danger' 
      };
      const statusLabels = {
        menunggu_rt: 'Menunggu RT',
        menunggu_rw: 'Menunggu RW',
        menunggu: 'Menunggu Petugas',
        diproses: 'Diproses',
        selesai: 'Selesai',
        ditolak: 'Ditolak'
      };
      const badgeColor = statusColors[item.status] || 'secondary';
      const statusLabel = statusLabels[item.status] || item.status;

      const tr = document.createElement('tr');
      tr.innerHTML = `
        <td class="ps-4">
          <span class="fw-semibold text-dark" style="font-size:0.9rem;">${esc(item.no_pengajuan)}</span>
        </td>
        <td>
          <span class="fw-semibold text-dark" style="font-size:0.9rem;">${esc(item.nama_warga || `User #${item.user_id}`)}</span>
        </td>
        <td>${esc(namaJenis)}</td>
        <td>
          <span class="badge bg-${badgeColor}-subtle text-${badgeColor} border border-${badgeColor}-subtle rounded-pill px-3 py-1 text-uppercase" style="font-size:0.7rem;">${statusLabel}</span>
        </td>
        <td><span class="text-muted small">${formattedDate}</span></td>
        <td class="pe-4 text-end">
          <div class="d-flex gap-2 justify-content-end">
            <a href="${window.APP_BASE}/petugas/detail-pengajuan.php?id=${item.id}" class="btn btn-sm btn-outline-primary">
              <i class="fa-solid fa-eye me-1"></i> Detail
            </a>
            <button class="btn btn-sm btn-primary" onclick="openQuickUpdate(${item.id}, '${esc(item.no_pengajuan)}', '${item.status}', ${JSON.stringify(esc(item.catatan_petugas || ''))})">
              <i class="fa-solid fa-pen-to-square me-1"></i> Update
            </button>
          </div>
        </td>
      `;
      tbody.appendChild(tr);
    });
  }

  function openQuickUpdate(id, noTiket, status, catatan) {
    document.getElementById('updateId').value = id;
    document.getElementById('updateNoTiket').textContent = noTiket;
    document.getElementById('updateStatus').value = status;
    document.getElementById('updateCatatan').value = catatan;
    const modal = new bootstrap.Modal(document.getElementById('quickUpdateModal'));
    modal.show();
  }

  async function saveStatusUpdate() {
    const id = parseInt(document.getElementById('updateId').value);
    const status = document.getElementById('updateStatus').value;
    const catatan = document.getElementById('updateCatatan').value || null;
    const btn = document.getElementById('btnSaveUpdate');

    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Menyimpan...';

    try {
      const res = await fetch(window.apiUrl('api/pengajuan.php'), {
        method: 'PATCH',
        headers: { 'Content-Type': 'application/json' },
        credentials: 'include',
        body: JSON.stringify({ id, status, catatan_petugas: catatan, petugas_id: currentPetugasId })
      });
      const data = await res.json();
      if (!res.ok) throw new Error(data.error || 'Gagal menyimpan perubahan.');

      bootstrap.Modal.getInstance(document.getElementById('quickUpdateModal')).hide();
      await loadData();

    } catch(err) {
      alert('Error: ' + err.message);
    } finally {
      btn.disabled = false;
      btn.innerHTML = '<i class="fa-solid fa-floppy-disk me-1"></i> Simpan Perubahan';
    }
  }

  function esc(str) {
    if (typeof str !== 'string') return str ?? '';
    return str.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
  }
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
