<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Daftar Pengajuan - Lentera Surabaya</title>
</head>
<body>
  <h1>Daftar Pengajuan</h1>
  <p><a href="/modul-a-php/www/ajukan.html">Ajukan Surat</a> | <a href="/modul-a-php/tools/test_form_pengajuan.html">Form Uji (debug)</a></p>
  <ul id="list"></ul>

  <script>
    async function load() {
      const res = await fetch('/api/pengajuan.php');
      const data = await res.json();
      const list = document.getElementById('list');
      list.innerHTML = '';
      data.forEach(p => {
        const li = document.createElement('li');
        li.innerHTML = `<a href="/modul-a-php/www/pengajuan.html?id=${p.id}">${p.no_pengajuan}</a> — ${p.keperluan || ''}`;
        list.appendChild(li);
      });
    }
    load().catch(err => { document.getElementById('list').textContent = err; });
  </script>
</body>
</html>
