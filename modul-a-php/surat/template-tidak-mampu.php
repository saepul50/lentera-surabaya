<?php
/**
 * Template: Surat Keterangan Tidak Mampu (SKTM)
 * Variabel dari cetak-surat.php: $pengajuan, $penduduk, $user
 */
$noSurat = $noSurat ?? ('474.3/' . date('Y') . '/' . ($pengajuan['id'] ?? '000'));
$tglSurat = date('d F Y');
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<style>
  @page {
    size: A4 portrait;
    margin: 0;
  }

  * {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
  }

  body {
    font-family: "Times New Roman", Times, serif;
    font-size: 12pt;
    color: #000;
    background: #fff;
    line-height: 1.5;
  }

  .content-wrapper {
    margin-top: 15mm;
    margin-bottom: 15mm;
    margin-left: 25mm;
    margin-right: 20mm;
    width: 165mm;
  }

  /* JUDUL */
  .judul { 
    text-align: center; 
    margin: 15pt 0 10pt; 
  }
  .judul h3 { 
    font-size: 14pt; 
    font-weight: bold; 
    text-decoration: underline; 
    text-transform: uppercase; 
    letter-spacing: 0.5pt; 
  }
  .judul .nomor { 
    font-size: 12pt; 
    margin-top: 2pt; 
  }

  /* TUBUH */
  .pembuka { 
    margin: 10pt 0; 
    text-align: justify; 
  }

  table.data-diri {
    width: 100%;
    border-collapse: collapse;
    margin: 10pt 0;
  }
  table.data-diri td {
    padding: 4pt 0;
    vertical-align: top;
    font-size: 12pt;
  }
  table.data-diri td.label { width: 35%; }
  table.data-diri td.colon { width: 3%; text-align: center; }
  table.data-diri td.value { width: 62%; }

  .isi-surat { 
    margin: 10pt 0; 
  }
  .isi-surat p { 
    margin-bottom: 8pt; 
    text-align: justify; 
  }
</style>
</head>
<body>

<div class="content-wrapper">
  <!-- KOP SURAT (Table-based for reliable alignment) -->
  <table style="width: 100%; border-collapse: collapse; border-bottom: 3px double #000; padding-bottom: 6px; margin-bottom: 10px;">
    <tr>
      <!-- Logo Surabaya (Pure HTML/CSS to prevent DOMPDF SVG issues) -->
      <td style="width: 70pt; vertical-align: middle; padding-bottom: 6px;">
        <div style="width: 52pt; height: 52pt; border: 2.5pt solid #1a5276; border-radius: 50%; text-align: center; margin: 0 auto;">
          <div style="font-family: 'Times New Roman', Times, serif; font-size: 8pt; font-weight: bold; color: #1a5276; margin-top: 11pt; line-height: 1;">KOTA</div>
          <div style="font-family: 'Times New Roman', Times, serif; font-size: 6.5pt; color: #1a5276; margin-top: 2pt; line-height: 1; letter-spacing: 0.5pt;">SURABAYA</div>
        </div>
      </td>
      
      <!-- Kop Text -->
      <td style="text-align: center; vertical-align: middle; padding-bottom: 6px;">
        <h1 style="font-size: 13pt; font-weight: bold; text-transform: uppercase; margin: 0; line-height: 1.2; font-family: 'Times New Roman', Times, serif;">Pemerintah Kota Surabaya</h1>
        <h2 style="font-size: 14pt; font-weight: bold; text-transform: uppercase; margin: 2px 0 0; line-height: 1.2; font-family: 'Times New Roman', Times, serif;">Kecamatan <?= htmlspecialchars($penduduk['kecamatan'] ?? 'Sukolilo') ?></h2>
        <h2 style="font-size: 14pt; font-weight: bold; text-transform: uppercase; margin: 2px 0 0; line-height: 1.2; font-family: 'Times New Roman', Times, serif;">Kelurahan <?= htmlspecialchars($penduduk['kelurahan'] ?? 'Klampis Ngasem') ?></h2>
        <p style="font-size: 9.5pt; margin: 4px 0 0; line-height: 1.2; font-family: 'Times New Roman', Times, serif;">Jl. <?= htmlspecialchars($penduduk['kelurahan'] ?? 'Kelurahan') ?> No. 1, Surabaya &mdash; Kode Pos 60112</p>
        <p style="font-size: 9.5pt; margin: 2px 0 0; line-height: 1.2; font-family: 'Times New Roman', Times, serif;">Telepon: (031) 5947100 &mdash; Email: kel.mojo@surabaya.go.id</p>
      </td>
      
      <!-- Symmetrical spacer to center the text perfectly -->
      <td style="width: 70pt; padding-bottom: 6px;"></td>
    </tr>
  </table>

  <!-- JUDUL -->
  <div class="judul">
    <h3>Surat Keterangan Tidak Mampu</h3>
    <div class="nomor">Nomor: <?= htmlspecialchars($noSurat) ?></div>
  </div>

  <!-- PEMBUKA -->
  <div class="pembuka">
    <p>Yang bertanda tangan di bawah ini, Lurah <?= htmlspecialchars($penduduk['kelurahan'] ?? 'Klampis Ngasem') ?>, Kecamatan <?= htmlspecialchars($penduduk['kecamatan'] ?? 'Sukolilo') ?>, Kota Surabaya, menerangkan dengan sesungguhnya bahwa:</p>
  </div>

  <!-- DATA DIRI -->
  <table class="data-diri">
    <tr>
      <td class="label">Nama Lengkap</td>
      <td class="colon">:</td>
      <td class="value"><strong><?= htmlspecialchars($penduduk['nama_lengkap'] ?? '-') ?></strong></td>
    </tr>
    <tr>
      <td class="label">NIK</td>
      <td class="colon">:</td>
      <td class="value"><?= htmlspecialchars($penduduk['nik'] ?? '-') ?></td>
    </tr>
    <tr>
      <td class="label">Tempat, Tgl. Lahir</td>
      <td class="colon">:</td>
      <td class="value"><?= htmlspecialchars($penduduk['tempat_lahir'] ?? '-') ?>, <?= $penduduk['tanggal_lahir'] ? date('d F Y', strtotime($penduduk['tanggal_lahir'])) : '-' ?></td>
    </tr>
    <tr>
      <td class="label">Jenis Kelamin</td>
      <td class="colon">:</td>
      <td class="value"><?= ($penduduk['jenis_kelamin'] ?? '') === 'L' ? 'Laki-laki' : (($penduduk['jenis_kelamin'] ?? '') === 'P' ? 'Perempuan' : '-') ?></td>
    </tr>
    <tr>
      <td class="label">Agama</td>
      <td class="colon">:</td>
      <td class="value"><?= htmlspecialchars($penduduk['agama'] ?? '-') ?></td>
    </tr>
    <tr>
      <td class="label">Pekerjaan</td>
      <td class="colon">:</td>
      <td class="value"><?= htmlspecialchars($penduduk['pekerjaan'] ?? 'Tidak Bekerja / Tidak Tetap') ?></td>
    </tr>
    <tr>
      <td class="label">Alamat</td>
      <td class="colon">:</td>
      <td class="value"><?= htmlspecialchars($penduduk['alamat'] ?? '-') ?>, RT <?= htmlspecialchars($penduduk['rt'] ?? '-') ?>/RW <?= htmlspecialchars($penduduk['rw'] ?? '-') ?>, Kel. <?= htmlspecialchars($penduduk['kelurahan'] ?? '-') ?>, Kec. <?= htmlspecialchars($penduduk['kecamatan'] ?? '-') ?>, Kota Surabaya</td>
    </tr>
  </table>

  <!-- ISI SURAT -->
  <div class="isi-surat">
    <p>Berdasarkan data kependudukan dan keterangan yang ada, bahwa yang bersangkutan tersebut di atas adalah <strong>benar-benar warga yang kurang mampu secara ekonomi</strong> dan merupakan warga yang terdaftar di Kelurahan <?= htmlspecialchars($penduduk['kelurahan'] ?? 'Klampis Ngasem') ?>.</p>
    <p>Surat keterangan ini dibuat untuk keperluan: <strong><?= htmlspecialchars($pengajuan['keperluan'] ?? 'keperluan administrasi') ?></strong>.</p>
    <p>Demikian surat keterangan tidak mampu ini dibuat dengan sebenarnya dan dapat digunakan sebagaimana mestinya. Apabila di kemudian hari terdapat kekeliruan dalam penetapan ini, maka akan diperbaiki sebagaimana mestinya.</p>
  </div>

  <!-- TTD (Table-based for precise alignment and Materai box) -->
  <table style="width: 100%; margin-top: 10pt; border-collapse: collapse;">
    <tr>
      <td style="width: 55%;"></td>
      <td style="width: 45%; text-align: center; font-size: 12pt;">
        <div>Surabaya, <?= $tglSurat ?></div>
        <div style="font-weight: bold; margin-top: 2px;">Lurah <?= htmlspecialchars($penduduk['kelurahan'] ?? 'Klampis Ngasem') ?></div>
        <div style="margin-top: 6px;">
          <div style="display: inline-block; border: 1px dashed #333; padding: 4px 10px; font-size: 9pt; color: #555; text-align: center; line-height: 1.2;">Materai<br>Rp 10.000</div>
        </div>
        <div style="height: 40pt;"></div>
        <div style="font-weight: bold; text-decoration: underline;">( _________________________ )</div>
        <div style="font-size: 10pt; margin-top: 2px;">NIP. ______________________</div>
      </td>
    </tr>
  </table>
</div>

</body>
</html>
