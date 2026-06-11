<?php
// Simple frontend for pengajuan surat
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Ajukan Surat - Lentera</title>
  <link rel="stylesheet" href="/modul-a-php/style.css">
</head>
<body>
  <main class="container">
    <h1>Ajukan Surat</h1>
    <form id="form" enctype="multipart/form-data" role="form" aria-labelledby="h1">
      <label for="user_id">User ID (session user)</label>
      <input id="user_id" name="user_id" required>

      <label for="penduduk_id">Penduduk</label>
      <input id="penduduk_id" name="penduduk_id" required>

      <label for="jenis_surat_id">Jenis Surat</label>
      <select id="jenis_surat_id" name="jenis_surat_id"></select>

      <label for="keperluan">Keperluan</label>
      <textarea id="keperluan" name="keperluan"></textarea>

      <label for="upload">Berkas pendukung</label>
      <input id="upload" type="file" name="upload" aria-describedby="fileName">
      <div id="fileName" aria-live="polite" style="margin-top:6px;color:#444"></div>
      <button type="submit">Kirim Pengajuan</button>
    </form>
    <pre id="out"></pre>
  </main>
  <script>
    const out = document.getElementById('out');
    const form = document.getElementById('form');
    // prefill user_id from session via /api/me.php
    (async function init(){
      try{
        const me = await fetch('/api/me.php',{credentials:'include'});
        if(me.ok){
          const j = await me.json();
          document.getElementById('user_id').value = j.id || '';
        }
      }catch(e){}
      // load jenis surat
      try{
        const r = await fetch('/api/jenis_surat.php');
        const list = await r.json();
        const sel = document.getElementById('jenis_surat_id');
        list.forEach(s => { const o = document.createElement('option'); o.value = s.id; o.textContent = s.nama; sel.appendChild(o); });
      }catch(e){ }
      // load penduduk as dropdown if available
      try{
        const p = await fetch('/api/penduduk.php');
        const pend = await p.json();
        const pd = document.createElement('select'); pd.id='penduduk_id'; pd.name='penduduk_id';
        pend.forEach(x=>{ const o=document.createElement('option'); o.value=x.id; o.textContent = x.nama_lengkap + ' ('+x.nik+')'; pd.appendChild(o); });
        const container = document.getElementById('penduduk_id');
        // replace input with select
        container.parentNode.replaceChild(pd, container);
      }catch(e){ }
      // show selected filename
      const file = document.querySelector('input[type=file]');
      const outFile = document.createElement('div'); outFile.id='fileName'; file.parentNode.appendChild(outFile);
      file.addEventListener('change', ()=>{ outFile.textContent = file.files.length ? file.files[0].name : ''; });
    })();

    form.addEventListener('submit', async e=>{
      e.preventDefault();
      const fd = new FormData(form);
      const res = await fetch('/modul-a-php/api/pengajuan.php',{
        method:'POST',
        credentials:'include',
        body: fd
      });
      const j = await res.json();
      out.textContent = JSON.stringify(j,null,2);
    });
  </script>
</body>
</html>
