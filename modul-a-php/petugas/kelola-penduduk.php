<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole(['petugas', 'admin']);

$pageTitle = 'Kelola Data Penduduk';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';

$user = currentUser();
?>

<div class="container-fluid py-4 px-4 px-lg-5">

  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h2 class="fw-bold mb-1">Kelola Data Penduduk</h2>
      <p class="text-muted mb-0">Tambah, sunting, dan verifikasi data kependudukan warga terdaftar.</p>
    </div>
    <button class="btn btn-primary" id="btnTambah">
      <i class="fa-solid fa-user-plus me-2"></i> Tambah Penduduk
    </button>
  </div>

  <!-- Search Bar -->
  <div class="card shadow-sm border-0 mb-4">
    <div class="card-body py-3">
      <div class="row g-3 align-items-center">
        <div class="col-md-5">
          <input type="text" class="form-control" id="searchInput" placeholder="🔍  Cari NIK atau nama lengkap...">
        </div>
        <div class="col-md-2">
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
        <p class="text-muted mt-2">Memuat data penduduk...</p>
      </div>
      <div class="table-responsive" id="tableWrapper" style="display:none;">
        <table class="table align-middle mb-0">
          <thead class="table-light border-bottom">
            <tr>
              <th class="ps-4">NIK</th>
              <th>Nama Lengkap</th>
              <th>Kelamin</th>
              <th>Kelurahan</th>
              <th>Kecamatan</th>
              <th>Kota</th>
              <th class="pe-4 text-end">Aksi</th>
            </tr>
          </thead>
          <tbody id="tableBody"></tbody>
        </table>
        <div id="noResults" class="text-center py-5 d-none">
          <i class="fa-regular fa-folder-open fs-1 text-muted mb-3 d-block"></i>
          <p class="text-muted">Tidak ada data penduduk yang sesuai pencarian.</p>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Add / Edit Modal -->
<div class="modal fade" id="formModal" tabindex="-1" aria-labelledby="formModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content border-0 shadow-lg" style="border-radius: 12px;">
      <div class="modal-header bg-gradient-primary text-white">
        <h5 class="modal-title fw-bold" id="formModalLabel">
          <i class="fa-solid fa-id-card me-2"></i> <span id="modalTitleText">Tambah Penduduk</span>
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-4">
        <input type="hidden" id="fId">
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label fw-semibold">NIK (16 digit) *</label>
            <input type="text" class="form-control" id="fNik" maxlength="16" placeholder="NIK Kartu Tanda Penduduk">
          </div>
          <div class="col-md-6">
            <label class="form-label fw-semibold">Nama Lengkap *</label>
            <input type="text" class="form-control" id="fNama" placeholder="Nama sesuai KTP">
          </div>
          <div class="col-md-4">
            <label class="form-label fw-semibold">Tempat Lahir</label>
            <input type="text" class="form-control" id="fTempatLahir" placeholder="Kota">
          </div>
          <div class="col-md-4">
            <label class="form-label fw-semibold">Tanggal Lahir</label>
            <input type="date" class="form-control" id="fTanggalLahir">
          </div>
          <div class="col-md-4">
            <label class="form-label fw-semibold">Jenis Kelamin</label>
            <select class="form-select" id="fJK">
              <option value="">-- Pilih --</option>
              <option value="L">Laki-laki</option>
              <option value="P">Perempuan</option>
            </select>
          </div>
          <div class="col-md-4">
            <label class="form-label fw-semibold">Agama</label>
            <select class="form-select" id="fAgama">
              <option value="">-- Pilih --</option>
              <option value="Islam">Islam</option>
              <option value="Kristen">Kristen</option>
              <option value="Katolik">Katolik</option>
              <option value="Hindu">Hindu</option>
              <option value="Buddha">Buddha</option>
              <option value="Konghucu">Konghucu</option>
            </select>
          </div>
          <div class="col-md-4">
            <label class="form-label fw-semibold">Status Perkawinan</label>
            <select class="form-select" id="fStatusKawin">
              <option value="">-- Pilih --</option>
              <option value="Belum Kawin">Belum Kawin</option>
              <option value="Kawin">Kawin</option>
              <option value="Cerai Hidup">Cerai Hidup</option>
              <option value="Cerai Mati">Cerai Mati</option>
            </select>
          </div>
          <div class="col-md-4">
            <label class="form-label fw-semibold">Pekerjaan</label>
            <input type="text" class="form-control" id="fPekerjaan" placeholder="Misal: Wiraswasta">
          </div>
          <div class="col-12">
            <label class="form-label fw-semibold">Alamat Lengkap</label>
            <textarea class="form-control" id="fAlamat" rows="2" placeholder="Jl. nama jalan, nomor..."></textarea>
          </div>
          <div class="col-md-2">
            <label class="form-label fw-semibold">RT</label>
            <input type="text" class="form-control" id="fRt" placeholder="001">
          </div>
          <div class="col-md-2">
            <label class="form-label fw-semibold">RW</label>
            <input type="text" class="form-control" id="fRw" placeholder="002">
          </div>
          <div class="col-md-4">
            <label class="form-label fw-semibold">Kelurahan</label>
            <input type="text" class="form-control" id="fKelurahan" placeholder="Nama kelurahan">
          </div>
          <div class="col-md-4">
            <label class="form-label fw-semibold">Kecamatan</label>
            <input type="text" class="form-control" id="fKecamatan" placeholder="Nama kecamatan">
          </div>
          <div class="col-md-4">
            <label class="form-label fw-semibold">Kota</label>
            <input type="text" class="form-control" id="fKota" placeholder="Surabaya">
          </div>
        </div>
      </div>
      <div class="modal-footer border-0 pt-0">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="button" class="btn btn-primary" id="btnSave">
          <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Data
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Delete Confirm Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg" style="border-radius: 12px;">
      <div class="modal-body p-4 text-center">
        <i class="fa-solid fa-trash-can text-danger fs-1 mb-3"></i>
        <h5 class="fw-bold">Hapus Data Penduduk?</h5>
        <p class="text-muted">Tindakan ini bersifat permanen dan tidak dapat dibatalkan.</p>
        <input type="hidden" id="deleteId">
      </div>
      <div class="modal-footer border-0 justify-content-center pt-0 pb-4">
        <button class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
        <button class="btn btn-danger" id="btnConfirmDelete"><i class="fa-solid fa-trash me-1"></i> Hapus Sekarang</button>
      </div>
    </div>
  </div>
</div>

<script>
  let allData = [];

  document.addEventListener('DOMContentLoaded', () => {
    loadData();
    document.getElementById('searchInput').addEventListener('input', renderTable);

    document.getElementById('btnTambah').addEventListener('click', () => {
      resetForm();
      document.getElementById('modalTitleText').textContent = 'Tambah Penduduk Baru';
      new bootstrap.Modal(document.getElementById('formModal')).show();
    });

    document.getElementById('btnSave').addEventListener('click', saveData);
    document.getElementById('btnConfirmDelete').addEventListener('click', doDelete);
  });

  async function loadData() {
    document.getElementById('tableLoader').style.display = 'block';
    document.getElementById('tableWrapper').style.display = 'none';
    try {
      const res = await fetch(window.apiUrl('api/penduduk.php'));
      allData = await res.json();
      document.getElementById('tableLoader').style.display = 'none';
      document.getElementById('tableWrapper').style.display = 'block';
      renderTable();
    } catch(err) {
      document.getElementById('tableLoader').innerHTML = `<div class="alert alert-danger m-4">Gagal memuat data: ${err.message}</div>`;
    }
  }

  function renderTable() {
    const search = document.getElementById('searchInput').value.toLowerCase();
    const filtered = allData.filter(p =>
      (!search || p.nik.includes(search) || (p.nama_lengkap||'').toLowerCase().includes(search))
    );
    const tbody = document.getElementById('tableBody');
    tbody.innerHTML = '';
    const noResults = document.getElementById('noResults');

    if (filtered.length === 0) { noResults.classList.remove('d-none'); return; }
    noResults.classList.add('d-none');

    filtered.forEach(p => {
      const tr = document.createElement('tr');
      tr.innerHTML = `
        <td class="ps-4 fw-mono text-dark" style="font-size:0.85rem;">${esc(p.nik)}</td>
        <td class="fw-semibold">${esc(p.nama_lengkap)}</td>
        <td>${p.jenis_kelamin === 'L' ? '♂ Laki-laki' : p.jenis_kelamin === 'P' ? '♀ Perempuan' : '-'}</td>
        <td>${esc(p.kelurahan||'-')}</td>
        <td>${esc(p.kecamatan||'-')}</td>
        <td>${esc(p.kota||'-')}</td>
        <td class="pe-4 text-end">
          <div class="d-flex gap-2 justify-content-end">
            <button class="btn btn-sm btn-outline-primary" onclick="editRow(${p.id})"><i class="fa-solid fa-pen me-1"></i> Edit</button>
            <button class="btn btn-sm btn-outline-danger" onclick="openDelete(${p.id})"><i class="fa-solid fa-trash me-1"></i> Hapus</button>
          </div>
        </td>
      `;
      tbody.appendChild(tr);
    });
  }

  function editRow(id) {
    const p = allData.find(x => x.id === id);
    if (!p) return;
    document.getElementById('fId').value = p.id;
    document.getElementById('fNik').value = p.nik || '';
    document.getElementById('fNama').value = p.nama_lengkap || '';
    document.getElementById('fTempatLahir').value = p.tempat_lahir || '';
    document.getElementById('fTanggalLahir').value = p.tanggal_lahir ? p.tanggal_lahir.split(' ')[0] : '';
    document.getElementById('fJK').value = p.jenis_kelamin || '';
    document.getElementById('fAgama').value = p.agama || '';
    document.getElementById('fStatusKawin').value = p.status_perkawinan || '';
    document.getElementById('fPekerjaan').value = p.pekerjaan || '';
    document.getElementById('fAlamat').value = p.alamat || '';
    document.getElementById('fRt').value = p.rt || '';
    document.getElementById('fRw').value = p.rw || '';
    document.getElementById('fKelurahan').value = p.kelurahan || '';
    document.getElementById('fKecamatan').value = p.kecamatan || '';
    document.getElementById('fKota').value = p.kota || '';
    document.getElementById('modalTitleText').textContent = 'Edit Data Penduduk';
    new bootstrap.Modal(document.getElementById('formModal')).show();
  }

  async function saveData() {
    const id = document.getElementById('fId').value;
    const nik = document.getElementById('fNik').value.trim();
    const nama = document.getElementById('fNama').value.trim();
    if (!nik || !nama) { alert('NIK dan Nama Lengkap wajib diisi.'); return; }

    const payload = {
      id: id ? parseInt(id) : undefined,
      nik, nama_lengkap: nama,
      tempat_lahir: document.getElementById('fTempatLahir').value || null,
      tanggal_lahir: document.getElementById('fTanggalLahir').value || null,
      jenis_kelamin: document.getElementById('fJK').value || null,
      agama: document.getElementById('fAgama').value || null,
      status_perkawinan: document.getElementById('fStatusKawin').value || null,
      pekerjaan: document.getElementById('fPekerjaan').value || null,
      alamat: document.getElementById('fAlamat').value || null,
      rt: document.getElementById('fRt').value || null,
      rw: document.getElementById('fRw').value || null,
      kelurahan: document.getElementById('fKelurahan').value || null,
      kecamatan: document.getElementById('fKecamatan').value || null,
      kota: document.getElementById('fKota').value || null,
    };

    const method = id ? 'PATCH' : 'POST';
    const btn = document.getElementById('btnSave');
    btn.disabled = true;

    try {
      const res = await fetch(window.apiUrl('api/penduduk.php'), {
        method,
        headers: { 'Content-Type': 'application/json' },
        credentials: 'include',
        body: JSON.stringify(payload)
      });
      const data = await res.json();
      if (!res.ok) throw new Error(data.error || 'Gagal menyimpan.');
      bootstrap.Modal.getInstance(document.getElementById('formModal')).hide();
      await loadData();
    } catch(err) {
      alert('Error: ' + err.message);
    } finally {
      btn.disabled = false;
    }
  }

  function openDelete(id) {
    document.getElementById('deleteId').value = id;
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
  }

  async function doDelete() {
    const id = document.getElementById('deleteId').value;
    try {
      const res = await fetch(window.apiUrl(`api/penduduk.php?id=${id}`), { method: 'DELETE', credentials: 'include' });
      const data = await res.json();
      if (!res.ok) throw new Error(data.error || 'Gagal menghapus.');
      bootstrap.Modal.getInstance(document.getElementById('deleteModal')).hide();
      await loadData();
    } catch(err) {
      alert('Error: ' + err.message);
    }
  }

  function resetForm() {
    ['fId','fNik','fNama','fTempatLahir','fTanggalLahir','fJK','fAgama','fStatusKawin','fPekerjaan','fAlamat','fRt','fRw','fKelurahan','fKecamatan','fKota'].forEach(id => {
      document.getElementById(id).value = '';
    });
  }

  function esc(str) {
    if (typeof str !== 'string') return str ?? '';
    return str.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');
  }
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
