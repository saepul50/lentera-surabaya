<?php
// Simple frontend for login
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Login - Lentera</title>
  <link rel="stylesheet" href="/modul-a-php/style.css">
</head>
<body>
  <main class="container">
    <h1>Login</h1>
    <form id="form" role="form" aria-labelledby="h1">
      <label for="identity">Nomor Identitas (NIK atau email)</label>
      <input id="identity" name="identity" aria-required="true" required>

      <label for="password">Password</label>
      <input id="password" name="password" type="password" aria-required="true" required>
      <button type="submit">Masuk</button>
    </form>
    <pre id="out"></pre>
    <p><a href="/modul-a-php/register.php">Belum punya akun? Daftar</a></p>
  </main>
  <script>
    const form = document.getElementById('form');
    const out = document.getElementById('out');
    const btn = form.querySelector('button[type=submit]');

    form.addEventListener('submit', async e => {
      e.preventDefault();
      const data = Object.fromEntries(new FormData(form).entries());
      btn.disabled = true; btn.textContent = 'Masuk...';
      try{
        const res = await fetch('/api/login.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          credentials: 'include',
          body: JSON.stringify(data)
        });
        const j = await res.json();
        out.textContent = JSON.stringify(j, null, 2);
        if (res.ok) location.href = '/ajukan.php';
      } catch(err){ out.textContent = err.message }
      finally{ btn.disabled = false; btn.textContent = 'Masuk'; }
    });
  </script>
</body>
</html>
