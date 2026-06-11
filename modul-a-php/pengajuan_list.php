<?php
// List pengajuan submissions (warga sees own, petugas/admin sees all)
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Daftar Pengajuan - Lentera</title>
  <link rel="stylesheet" href="/modul-a-php/style.css">
</head>
<body>
  <main class="container">
    <h1>Daftar Pengajuan</h1>
    <div id="controls"></div>
    <table id="tbl" border="0" style="width:100%;border-collapse:collapse">
      <thead><tr><th>No</th><th>No Pengajuan</th><th>Penduduk</th><th>Jenis</th><th>Status</th><th>Tanggal</th><th></th></tr></thead>
      <tbody></tbody>
    </table>
    <pre id="out"></pre>
  </main>
  <script>
    const out = document.getElementById('out');
    const tbody = document.querySelector('#tbl tbody');
    async function load(){
      out.textContent = '';
      let me = {};
      try{ const r=await fetch('/api/me.php',{credentials:'include'}); if(r.ok) me=await r.json(); }catch(e){}
      // load unread notifications count
      try{
        if (me && me.id) {
          const not = await fetch('/api/notifications.php?user_id=' + me.id);
          if (not.ok) throw null;
          const arr = await not.json();
          const unread = arr.filter(n=>!n.is_read).length;
          const ctrl = document.getElementById('controls');
          ctrl.innerHTML = `<strong>${me.nama_lengkap||''}</strong> &middot; <a href="/modul-a-php/pengajuan_list.php">Pengajuan</a> <span style="background:#e53;color:#fff;padding:4px 8px;border-radius:12px;margin-left:8px">${unread}</span>`;
        }
      }catch(e){}
      const params = new URLSearchParams();
      if(me.role === 'warga') params.set('user_id', me.id);
      const list = await fetch('/api/pengajuan.php?'+params.toString());
      const rows = await list.json();
      tbody.innerHTML = '';
      for(let i=0;i<rows.length;i++){
        const r = rows[i];
        const tr = document.createElement('tr');
        tr.innerHTML = `<td>${i+1}</td><td>${r.no_pengajuan}</td><td>${r.penduduk_id}</td><td>${r.jenis_surat_id}</td><td>${r.status}</td><td>${r.tanggal_pengajuan}</td><td><a href="/modul-a-php/pengajuan_detail.php?id=${r.id}">Detail</a></td>`;
        tbody.appendChild(tr);
      }
    }
    load();
  </script>
</body>
</html>
