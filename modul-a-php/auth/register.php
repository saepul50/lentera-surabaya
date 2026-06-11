<?php
require_once __DIR__ . '/../includes/auth.php';

// Redirect if already logged in
if (currentUser()) {
    if (currentUser()['role'] === 'warga') {
        header('Location: ' . baseUrl('warga/dashboard.php'));
    } else {
        header('Location: ' . baseUrl('petugas/dashboard.php'));
    }
    exit;
}

$pageTitle = 'Daftar Akun';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>

<div class="container py-5 my-auto">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card p-4 shadow border-0">
        <div class="text-center mb-4">
          <i class="fa-solid fa-user-plus text-primary fs-1 mb-2"></i>
          <h3 class="fw-bold">Pendaftaran Warga</h3>
          <p class="text-muted">Buat akun untuk mengakses pelayanan kelurahan</p>
        </div>
        
        <div id="alertContainer"></div>

        <form id="registerForm" novalidate>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label for="nik" class="form-label">NIK (16 Digit)</label>
              <input type="text" class="form-control" id="nik" name="nik" required maxlength="16" pattern="[0-9]{16}" placeholder="Masukkan NIK KTP Anda">
            </div>
            
            <div class="col-md-6 mb-3">
              <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
              <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" required placeholder="Masukkan nama lengkap">
            </div>
          </div>
          
          <div class="row">
            <div class="col-md-6 mb-3">
              <label for="email" class="form-label">Alamat Email</label>
              <input type="email" class="form-control" id="email" name="email" required placeholder="nama@domain.com">
            </div>
            
            <div class="col-md-6 mb-3">
              <label for="no_hp" class="form-label">Nomor HP / WA</label>
              <input type="text" class="form-control" id="no_hp" name="no_hp" placeholder="08xxxxxxxxxx">
            </div>
          </div>
          
          <div class="mb-4">
            <label for="password" class="form-label">Password</label>
            <input type="password" class="form-control" id="password" name="password" required minlength="6" placeholder="Masukkan password (min. 6 karakter)">
          </div>
          
          <div class="d-grid mb-3">
            <button type="submit" id="btnRegister" class="btn btn-primary btn-lg">
              <i class="fa-solid fa-user-plus me-2"></i> Daftar Akun Warga
            </button>
          </div>
        </form>
        
        <div class="text-center mt-2">
          <p class="mb-0 text-muted small">Sudah memiliki akun? <a href="<?= baseUrl('auth/login.php') ?>" class="text-primary fw-bold text-decoration-none">Login ke Akun</a></p>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  document.getElementById('registerForm').addEventListener('submit', async e => {
    e.preventDefault();
    const form = e.target;
    const btn = document.getElementById('btnRegister');
    const alertContainer = document.getElementById('alertContainer');
    
    // reset alert
    alertContainer.innerHTML = '';
    
    const nik = document.getElementById('nik').value.trim();
    const nama_lengkap = document.getElementById('nama_lengkap').value.trim();
    const email = document.getElementById('email').value.trim();
    const no_hp = document.getElementById('no_hp').value.trim();
    const password = document.getElementById('password').value;
    
    if (!nik || !nama_lengkap || !email || !password) {
      showAlert('danger', 'Mohon isi semua kolom yang wajib.');
      return;
    }
    
    if (nik.length !== 16 || isNaN(nik)) {
      showAlert('danger', 'NIK harus terdiri dari 16 digit angka.');
      return;
    }
    
    if (password.length < 6) {
      showAlert('danger', 'Password harus minimal 6 karakter.');
      return;
    }
    
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Mendaftarkan...';
    
    try {
      const res = await fetch(apiUrl('api/register.php'), {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        credentials: 'include',
        body: JSON.stringify({ nik, nama_lengkap, email, no_hp, password })
      });
      
      const data = await res.json();
      
      if (!res.ok) {
        throw new Error(data.error || 'Gagal mendaftarkan akun.');
      }
      
      showAlert('success', 'Akun berhasil dibuat! Mengarahkan ke formulir pengajuan...');
      
      setTimeout(() => {
        location.href = window.APP_BASE + '/warga/dashboard.php';
      }, 1200);
      
    } catch (err) {
      showAlert('danger', err.message);
      btn.disabled = false;
      btn.innerHTML = '<i class="fa-solid fa-user-plus me-2"></i> Daftar Akun Warga';
    }
  });
  
  function showAlert(type, message) {
    const alertContainer = document.getElementById('alertContainer');
    alertContainer.innerHTML = `
      <div class="alert alert-${type} alert-dismissible fade show" role="alert">
        <i class="fa-solid ${type === 'danger' ? 'fa-triangle-exclamation' : 'fa-circle-check'} me-2"></i>
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    `;
  }
</script>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>
