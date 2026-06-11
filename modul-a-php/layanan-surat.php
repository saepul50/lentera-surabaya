<?php
$pageTitle = 'Layanan Surat Kelurahan';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
require_once __DIR__ . '/config/database.php';

// Fetch statistics
$selesaiCount = 0;
$totalPengajuan = 0;
$jenisSuratList = [];

if ($pdo) {
    try {
        $selesaiCount = $pdo->query("SELECT COUNT(*) FROM pengajuan_surat WHERE status = 'selesai'")->fetchColumn();
        $totalPengajuan = $pdo->query("SELECT COUNT(*) FROM pengajuan_surat")->fetchColumn();
        $jenisSuratList = $pdo->query("SELECT * FROM jenis_surat WHERE is_active = 1")->fetchAll();
    } catch (Exception $e) {
        error_log("Failed to fetch data: " . $e->getMessage());
    }
}

// Fallback in case table is empty or connection fails
if (empty($jenisSuratList)) {
    $jenisSuratList = [
        [
            'kode' => 'SKD',
            'nama' => 'Surat Keterangan Domisili',
            'deskripsi' => 'Bukti tertulis kependudukan mengenai tempat tinggal warga saat ini di wilayah Kelurahan.',
            'persyaratan' => '["KTP Warga","Kartu Keluarga (KK)","Surat Pengantar RT/RW"]'
        ],
        [
            'kode' => 'SKTM',
            'nama' => 'Surat Keterangan Tidak Mampu',
            'deskripsi' => 'Surat pernyataan untuk mendapatkan beasiswa pendidikan, bantuan sosial, atau keringanan biaya medis.',
            'persyaratan' => '["KTP Orang Tua / Wali","Kartu Keluarga (KK)","Surat Keterangan Penghasilan RT/RW"]'
        ],
        [
            'kode' => 'SKK',
            'nama' => 'Surat Keterangan Kelahiran',
            'deskripsi' => 'Surat pengantar untuk pelaporan kelahiran anak ke Dinas Kependudukan dan Catatan Sipil.',
            'persyaratan' => '["Surat Kelahiran dari Bidan/RS","KTP Orang Tua (Ayah & Ibu)","Buku Nikah / Akta Perkawinan","Kartu Keluarga (KK)"]'
        ],
        [
            'kode' => 'SKM',
            'nama' => 'Surat Keterangan Kematian',
            'deskripsi' => 'Surat pernyataan kematian untuk pengurusan akta kematian, warisan, klaim asuransi, dsb.',
            'persyaratan' => '["Surat Kematian dari RS / RT","KTP Jenazah (jika ada)","KTP Pelapor / Ahli Waris","Kartu Keluarga (KK)"]'
        ]
    ];
}
?>

<!-- Hero Section -->
<header class="bg-gradient-primary text-white py-5 text-center shadow">
  <div class="container py-3">
    <h1 class="display-5 fw-bold mb-2 font-heading">Layanan Surat Kelurahan</h1>
    <p class="lead mb-0">Ajukan permohonan surat administrasi kependudukan Anda secara mandiri, aman, dan tanpa antre.</p>
  </div>
</header>

<div class="container py-5">
  <!-- Statistics & Flow -->
  <div class="row g-4 mb-5">
    <div class="col-md-4">
      <div class="card p-4 text-center border-0 bg-white shadow-sm h-100 card-hover">
        <div class="text-primary mb-3">
          <i class="fa-solid fa-folder-open display-6"></i>
        </div>
        <h3 class="fw-bold mb-1 font-heading text-dark"><?= number_format($totalPengajuan, 0, ',', '.') ?></h3>
        <p class="text-muted mb-0 small">Total Pengajuan Surat Diproses</p>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card p-4 text-center border-0 bg-white shadow-sm h-100 card-hover">
        <div class="text-success mb-3">
          <i class="fa-solid fa-file-circle-check display-6"></i>
        </div>
        <h3 class="fw-bold mb-1 font-heading text-success"><?= number_format($selesaiCount, 0, ',', '.') ?></h3>
        <p class="text-muted mb-0 small">Surat Selesai & Siap Diambil</p>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card p-4 text-center border-0 bg-white shadow-sm h-100 card-hover">
        <div class="text-warning mb-3">
          <i class="fa-solid fa-bolt display-6"></i>
        </div>
        <h3 class="fw-bold mb-1 font-heading text-dark">24 Jam</h3>
        <p class="text-muted mb-0 small">Rata-rata Waktu Verifikasi Berkas</p>
      </div>
    </div>
  </div>

  <!-- Main Area -->
  <div class="row g-4">
    <!-- Letters List (Unified Large Card) -->
    <div class="col-lg-8">
      <div class="card border-0 bg-white shadow-sm p-4.5 rounded-4 mb-4" style="border-radius: 16px;">
        <div class="d-flex align-items-center mb-4">
          <div class="rounded-3 bg-primary-subtle text-primary p-3 me-3" style="border-radius: 12px; background-color: rgba(27, 79, 114, 0.1);">
            <i class="fa-solid fa-file-invoice fs-3"></i>
          </div>
          <div>
            <h4 class="fw-bold text-dark mb-1 font-heading">Pengajuan Surat Online Terpadu</h4>
            <p class="text-muted small mb-0">Ajukan berbagai keperluan surat resmi kelurahan secara digital dalam satu pintu.</p>
          </div>
        </div>

        <p class="text-muted mb-4">
          Kelurahan Lentera Surabaya menyediakan layanan mandiri online bagi warga untuk pengurusan surat administrasi. Anda tidak perlu mengantre secara fisik; cukup isi data keperluan, unggah dokumen persyaratan, dan petugas kami akan memverifikasi permohonan Anda. Status dan hasil cetak PDF dapat diunduh langsung dari dasbor warga setelah disetujui.
        </p>

        <h5 class="fw-bold text-dark mb-3 font-heading"><i class="fa-solid fa-folder-open text-warning me-2"></i> Surat Keterangan Resmi yang Tersedia:</h5>
        
        <div class="row g-3 mb-4">
          <?php foreach ($jenisSuratList as $js): 
              $reqs = is_string($js['persyaratan']) ? json_decode($js['persyaratan'], true) : $js['persyaratan'];
              if (!is_array($reqs)) $reqs = [];
          ?>
            <div class="col-md-6">
              <div class="card border border-light-subtle h-100 p-3 rounded-3" style="background-color: #fafbfc;">
                <div class="d-flex align-items-center mb-2">
                  <span class="badge bg-primary-subtle text-primary fw-bold me-2" style="font-size: 0.75rem; background-color: rgba(27, 79, 114, 0.1);"><?= htmlspecialchars($js['kode']) ?></span>
                  <h6 class="fw-bold text-dark mb-0 font-heading" style="font-size: 0.95rem;"><?= htmlspecialchars($js['nama']) ?></h6>
                </div>
                <p class="text-muted small mb-3" style="line-height: 1.45; font-size: 0.8rem;"><?= htmlspecialchars($js['deskripsi']) ?></p>
                
                <div class="mt-auto pt-2 border-top" style="border-color: #f1f3f5 !important;">
                  <span class="text-dark fw-bold small" style="font-size: 0.75rem;"><i class="fa-solid fa-list-check text-warning me-1"></i> Persyaratan Dokumen:</span>
                  <ul class="list-unstyled mb-0 mt-1 small text-muted" style="font-size: 0.75rem;">
                    <?php if (!empty($reqs)): ?>
                      <?php foreach (array_slice($reqs, 0, 3) as $req): ?>
                        <li class="mb-1 text-truncate"><i class="fa-solid fa-circle-check text-success me-1"></i> <?= htmlspecialchars($req) ?></li>
                      <?php endforeach; ?>
                    <?php else: ?>
                      <li><i class="fa-solid fa-circle-info text-secondary me-1"></i> KTP dan Kartu Keluarga (KK)</li>
                    <?php endif; ?>
                  </ul>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

        <div class="p-3 rounded-3 bg-light d-flex flex-column flex-md-row align-items-center justify-content-between border border-light-subtle">
          <div class="text-start mb-3 mb-md-0">
            <span class="fw-bold text-dark d-block">Mulai Pengajuan Surat Anda</span>
            <span class="text-muted small">Harap pastikan NIK Anda sudah terdaftar di profil kelurahan.</span>
          </div>
          <a href="<?= baseUrl('warga/ajukan-surat.php') ?>" class="btn btn-primary px-4 py-2.5 fw-semibold d-flex align-items-center" style="border-radius: 8px;">
            <i class="fa-solid fa-file-pen me-2"></i> Ajukan Surat Sekarang <i class="fa-solid fa-arrow-right ms-2"></i>
          </a>
        </div>
      </div>
    </div>

    <!-- Instructions / Sidebar -->
    <div class="col-lg-4">
      <div class="card shadow-sm border-0 p-4 bg-white mb-4" style="border-radius: 16px;">
        <h5 class="fw-bold text-dark mb-4 font-heading"><i class="fa-solid fa-circle-info text-primary me-2"></i> Alur Pengajuan Online</h5>
        
        <div class="d-flex align-items-start mb-4 position-relative">
          <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold me-3" style="width: 32px; height: 32px; flex-shrink: 0; line-height: 32px;">1</div>
          <div>
            <h6 class="fw-bold mb-1 text-dark">Daftar / Masuk Akun</h6>
            <p class="text-muted small mb-0">Pastikan NIK Anda terdaftar di database kelurahan.</p>
          </div>
        </div>
        
        <div class="d-flex align-items-start mb-4">
          <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold me-3" style="width: 32px; height: 32px; flex-shrink: 0; line-height: 32px;">2</div>
          <div>
            <h6 class="fw-bold mb-1 text-dark">Pilih Surat & Lengkapi Data</h6>
            <p class="text-muted small mb-0">Pilih jenis surat, isi detail keperluan, dan lampirkan berkas persyaratan.</p>
          </div>
        </div>

        <div class="d-flex align-items-start mb-4">
          <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold me-3" style="width: 32px; height: 32px; flex-shrink: 0; line-height: 32px;">3</div>
          <div>
            <h6 class="fw-bold mb-1 text-dark">Verifikasi Petugas</h6>
            <p class="text-muted small mb-0">Petugas kelurahan memvalidasi berkas secara berkala.</p>
          </div>
        </div>

        <div class="d-flex align-items-start">
          <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold me-3" style="width: 32px; height: 32px; flex-shrink: 0; line-height: 32px;">4</div>
          <div>
            <h6 class="fw-bold mb-1 text-dark">Selesai & Cetak PDF</h6>
            <p class="text-muted small mb-0">Jika disetujui, surat siap diambil di kantor atau diunduh berformat PDF.</p>
          </div>
        </div>
      </div>

      <div class="card shadow-sm border-0 p-4 bg-gradient-primary text-white" style="border-radius: 16px;">
        <h5 class="fw-bold mb-3 font-heading"><i class="fa-solid fa-comments text-warning me-2"></i> Mengalami Kendala?</h5>
        <p class="small mb-4 text-white-50">Silakan tanyakan langsung ke petugas kami melalui media chat interaktif kelurahan.</p>
        <a href="<?= baseUrl('tanya-desa.php') ?>" class="btn btn-warning text-white fw-bold py-2 w-100" style="border-radius: 8px;">
          <i class="fa-solid fa-headset me-2"></i> Bantuan Tanya Desa
        </a>
      </div>
    </div>
  </div>
</div>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
