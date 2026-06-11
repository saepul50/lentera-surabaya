<?php
// Detail view for a pengajuan
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Detail Pengajuan - Lentera</title>
  <link rel="stylesheet" href="/modul-a-php/style.css">
</head>
<body>
  <main class="container">
    <h1>Detail Pengajuan</h1>
    <div id="content"></div>
    <div id="adminControls" style="margin-top:12px"></div>
    <pre id="out"></pre>
    <p><a href="/modul-a-php/pengajuan_list.php">Kembali ke daftar</a></p>
  </main>
  <script>
    const out = document.getElementById('out');
    const content = document.getElementById('content');
    const qs = new URLSearchParams(location.search);
    const id = qs.get('id');
    if(!id){ out.textContent='id required'; }
    async function load(){
      const r = await fetch('/api/pengajuan.php?id='+encodeURIComponent(id));
      const j = await r.json();
      if(!j || !j.id){ out.textContent = 'Not found'; return; }
      content.innerHTML = `<dl>
        <dt>No Pengajuan</dt><dd>${j.no_pengajuan}</dd>
        <dt>User ID</dt><dd>${j.user_id}</dd>
        <dt>Penduduk ID</dt><dd>${j.penduduk_id}</dd>
        <dt>Jenis Surat</dt><dd>${j.jenis_surat_id}</dd>
        <dt>Keperluan</dt><dd>${j.keperluan}</dd>
        <dt>Status</dt><dd>${j.status}</dd>
        <dt>Tanggal Pengajuan</dt><dd>${j.tanggal_pengajuan}</dd>
      </dl>`;
      if(j.berkas_pendukung){
        try{
          const files = JSON.parse(j.berkas_pendukung);
          const list = document.createElement('ul');
          files.forEach(f=>{ const li=document.createElement('li'); const a=document.createElement('a'); a.href='/' + f.path; a.textContent = f.name; a.target='_blank'; li.appendChild(a); list.appendChild(li); });
          content.appendChild(document.createElement('h3')).textContent = 'Berkas Pendukung';
          content.appendChild(list);
        }catch(e){ }
      }
      // show petugas controls if authorized
      try{
        const meRes = await fetch('/api/me.php',{credentials:'include'});
        if(meRes.ok){
          const me = await meRes.json();
          if(me.role === 'petugas' || me.role === 'admin'){
            const ctl = document.getElementById('adminControls');
            ctl.innerHTML = `
              <h3>Petugas Actions</h3>
              <label for="status_sel">Status</label>
              <select id="status_sel"><option value="menunggu">menunggu</option><option value="diproses">diproses</option><option value="selesai">selesai</option><option value="ditolak">ditolak</option></select>
              <label for="note">Catatan Petugas</label>
              <textarea id="note"></textarea>
              <button id="btnUpdate">Update Status</button>
            `;
            document.getElementById('status_sel').value = j.status || 'menunggu';
            document.getElementById('btnUpdate').addEventListener('click', async ()=>{
              const status = document.getElementById('status_sel').value;
              const catatan = document.getElementById('note').value || null;
              const body = { id: j.id, status: status, catatan_petugas: catatan, petugas_id: me.id };
              const upd = await fetch('/api/pengajuan.php', { method: 'PATCH', headers: {'Content-Type':'application/json'}, credentials:'include', body: JSON.stringify(body) });
              const res = await upd.json();
              out.textContent = JSON.stringify(res, null, 2);
              if (upd.ok) setTimeout(()=>location.reload(), 600);
            });
          }
        }
      }catch(e){}
    }
    load();
  </script>
</body>
</html>
