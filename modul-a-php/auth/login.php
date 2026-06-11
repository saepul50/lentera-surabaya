<?php
require_once __DIR__ . '/../includes/auth.php';

// Read the session redirect URL and then unset it
$redirectUrl = $_SESSION['redirect_after_login'] ?? '';

if (isset($_GET['redirect'])) {
    $redirectUrl = $_GET['redirect'];
}

// Redirect if already logged in
if (currentUser()) {
    if (!$redirectUrl) {
        $role = currentUser()['role'];
        if ($role === 'warga') {
            $redirectUrl = baseUrl('warga/dashboard.php');
        } elseif ($role === 'rt' || $role === 'rw') {
            $redirectUrl = baseUrl('rt-rw/dashboard.php');
        } else {
            $redirectUrl = baseUrl('petugas/dashboard.php');
        }
    }
    unset($_SESSION['redirect_after_login']);
    header("Location: $redirectUrl");
    exit;
}

unset($_SESSION['redirect_after_login']);

$pageTitle = 'Masuk';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>

<div class="container py-5 my-auto">
  <div class="row justify-content-center">
    <div class="col-md-5">
      <div class="card p-4 shadow border-0">
        <div class="text-center mb-4">
          <i class="fa-solid fa-lightbulb text-warning fs-1 mb-2"></i>
          <h3 class="fw-bold">Masuk Lentera</h3>
          <p class="text-muted">Akses Layanan Administrasi Kelurahan</p>
        </div>
        
        <div id="alertContainer"></div>

        <form id="loginForm" novalidate>
          <div class="mb-3">
            <label for="identity" class="form-label">Nomor Identitas (NIK atau Email)</label>
            <div class="input-group">
              <span class="input-group-text"><i class="fa-solid fa-id-card"></i></span>
              <input type="text" class="form-control" id="identity" name="identity" required placeholder="Masukkan NIK atau email Anda">
            </div>
          </div>
          
          <div class="mb-4">
            <label for="password" class="form-label">Password</label>
            <div class="input-group">
              <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
              <input type="password" class="form-control" id="password" name="password" required placeholder="Masukkan password">
            </div>
          </div>
          
          <div class="d-grid mb-3">
            <button type="submit" id="btnLogin" class="btn btn-primary btn-lg">
              <i class="fa-solid fa-sign-in-alt me-2"></i> Masuk
            </button>
          </div>
        </form>
        
        <div class="text-center mt-3">
          <p class="mb-0 text-muted small">Belum terdaftar? <a href="<?= baseUrl('auth/register.php') ?>" class="text-primary fw-bold text-decoration-none">Daftar Akun Warga</a></p>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  document.getElementById('loginForm').addEventListener('submit', async e => {
    e.preventDefault();
    const form = e.target;
    const btn = document.getElementById('btnLogin');
    const alertContainer = document.getElementById('alertContainer');
    
    // reset alert
    alertContainer.innerHTML = '';
    
    const identity = document.getElementById('identity').value.trim();
    const password = document.getElementById('password').value;
    
    if (!identity || !password) {
      showAlert('danger', 'Semua kolom harus diisi.');
      return;
    }
    
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Memvalidasi...';
    
    try {
      const res = await fetch(apiUrl('api/login.php'), {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        credentials: 'include',
        body: JSON.stringify({ identity, password })
      });
      
      const data = await res.json();
      
      if (!res.ok) {
        throw new Error(data.error || 'Terjadi kesalahan sistem.');
      }
      
      showAlert('success', 'Masuk berhasil! Mengarahkan...');
      
      setTimeout(() => {
        const urlParams = new URLSearchParams(window.location.search);
        let redirect = urlParams.get('redirect');
        
        if (!redirect) {
          redirect = <?= json_encode($redirectUrl) ?>;
        }
        
        if (!redirect) {
          const role = data.user.role;
          if (role === 'warga') {
            redirect = window.APP_BASE + '/warga/dashboard.php';
          } else if (role === 'rt' || role === 'rw') {
            redirect = window.APP_BASE + '/rt-rw/dashboard.php';
          } else {
            redirect = window.APP_BASE + '/petugas/dashboard.php';
          }
        }
        
        location.href = redirect;
      }, 1000);
      
    } catch (err) {
      showAlert('danger', err.message);
      btn.disabled = false;
      btn.innerHTML = '<i class="fa-solid fa-sign-in-alt me-2"></i> Masuk';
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
