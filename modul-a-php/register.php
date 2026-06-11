<?php
// Simple frontend for registration
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Register - Lentera</title>
  <link rel="stylesheet" href="/modul-a-php/style.css">
</head>
<body>
  <main class="container">
    <h1>Register</h1>
    <form id="form" role="form" aria-labelledby="h1">
      <label for="nik">NIK</label>
      <input id="nik" name="nik" inputmode="numeric" pattern="[0-9]{16}" aria-required="true" required>

      <label for="nama_lengkap">Nama Lengkap</label>
      <input id="nama_lengkap" name="nama_lengkap" aria-required="true" required>

      <label for="email">Email</label>
      <input id="email" name="email" type="email" aria-required="true" required>

      <label for="password">Password</label>
      <input id="password" name="password" type="password" aria-required="true" required>
      <button type="submit">Daftar</button>
    </form>
    <pre id="out"></pre>
    <p><a href="/modul-a-php/login.php">Sudah punya akun? Login</a></p>
  </main>
  <script>
    const form = document.getElementById('form');
    const out = document.getElementById('out');
    const btn = form.querySelector('button[type=submit]');

    function setMessage(obj){ out.textContent = JSON.stringify(obj, null, 2); }

    form.addEventListener('submit', async e => {
      e.preventDefault();
      const data = Object.fromEntries(new FormData(form).entries());
      // basic client validation
      if (!data.nik || data.nik.length !== 16) { setMessage({error:'NIK harus 16 digit'}); return; }
      if (!data.nama_lengkap) { setMessage({error:'Nama lengkap required'}); return; }
      btn.disabled = true; btn.textContent = 'Mendaftarkan...';
      try{
        const res = await fetch('/api/register.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          credentials: 'include',
          body: JSON.stringify(data)
        });
        const j = await res.json();
        setMessage(j);
        if (res.ok) location.href = '/ajukan.php';
      } catch(err){ setMessage({error: err.message}); }
      finally{ btn.disabled = false; btn.textContent = 'Daftar'; }
    });
  </script>
</body>
</html>
