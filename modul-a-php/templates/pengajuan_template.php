<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Pengajuan <?php echo htmlspecialchars($pengajuan['no_pengajuan']); ?></title>
  <style>
    body{font-family:DejaVu Sans, Arial, Helvetica, sans-serif; font-size:12px}
    .header{text-align:center;margin-bottom:16px}
    table{width:100%;border-collapse:collapse}
    td,th{padding:6px;border:1px solid #ddd}
    .no-border td{border:none}
  </style>
</head>
<body>
  <div class="header">
    <h2>Lentera Surabaya</h2>
    <div>Surat Pengajuan: <?php echo htmlspecialchars($pengajuan['no_pengajuan']); ?></div>
  </div>
  <table>
    <tr><th>Field</th><th>Value</th></tr>
    <tr><td>No Pengajuan</td><td><?php echo htmlspecialchars($pengajuan['no_pengajuan']); ?></td></tr>
    <tr><td>Penduduk</td><td><?php echo htmlspecialchars($pengajuan['penduduk_nama'] . ' (' . $pengajuan['penduduk_nik'] . ')'); ?></td></tr>
    <tr><td>Jenis Surat</td><td><?php echo htmlspecialchars($pengajuan['jenis_nama']); ?></td></tr>
    <tr><td>Keperluan</td><td><?php echo nl2br(htmlspecialchars($pengajuan['keperluan'])); ?></td></tr>
    <tr><td>Status</td><td><?php echo htmlspecialchars($pengajuan['status']); ?></td></tr>
    <tr><td>Tanggal Pengajuan</td><td><?php echo htmlspecialchars($pengajuan['tanggal_pengajuan']); ?></td></tr>
  </table>
</body>
</html>
