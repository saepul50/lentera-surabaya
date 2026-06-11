-- Lentera Surabaya: Database setup script
-- Run with: mysql -u root -p < setup.sql

DROP DATABASE IF EXISTS lentera_db;
CREATE DATABASE lentera_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE lentera_db;

-- Tabel users
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nik VARCHAR(16) UNIQUE NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    no_hp VARCHAR(15),
    role ENUM('warga','petugas','admin','rt','rw') DEFAULT 'warga',
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Tabel penduduk
CREATE TABLE penduduk (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nik VARCHAR(16) UNIQUE NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    tempat_lahir VARCHAR(50),
    tanggal_lahir DATE,
    jenis_kelamin ENUM('L','P'),
    agama VARCHAR(20),
    status_perkawinan ENUM('Belum Kawin','Kawin','Cerai Hidup','Cerai Mati'),
    pekerjaan VARCHAR(50),
    alamat TEXT,
    rt VARCHAR(3),
    rw VARCHAR(3),
    kelurahan VARCHAR(50),
    kecamatan VARCHAR(50),
    kota VARCHAR(50),
    user_id INT,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Tabel jenis_surat
CREATE TABLE jenis_surat (
    id INT PRIMARY KEY AUTO_INCREMENT,
    kode VARCHAR(10) UNIQUE NOT NULL,
    nama VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    persyaratan JSON,
    is_active BOOLEAN DEFAULT TRUE
) ENGINE=InnoDB;

-- Tabel pengajuan_surat
CREATE TABLE pengajuan_surat (
    id INT PRIMARY KEY AUTO_INCREMENT,
    no_pengajuan VARCHAR(20) UNIQUE NOT NULL,
    user_id INT NOT NULL,
    penduduk_id INT NOT NULL,
    jenis_surat_id INT NOT NULL,
    keperluan TEXT,
    berkas_pendukung JSON,
    status ENUM('menunggu_rt','menunggu_rw','menunggu','diproses','selesai','ditolak') DEFAULT 'menunggu_rt',
    
    -- RT Approval
    rt_id INT,
    status_rt ENUM('menunggu','disetujui','ditolak') DEFAULT 'menunggu',
    catatan_rt TEXT,
    tanggal_diproses_rt TIMESTAMP NULL,
    
    -- RW Approval
    rw_id INT,
    status_rw ENUM('menunggu','disetujui','ditolak') DEFAULT 'menunggu',
    catatan_rw TEXT,
    tanggal_diproses_rw TIMESTAMP NULL,
    
    -- Petugas Processing
    catatan_petugas TEXT,
    petugas_id INT,
    
    tanggal_pengajuan TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    tanggal_diproses TIMESTAMP NULL,
    tanggal_selesai TIMESTAMP NULL,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (penduduk_id) REFERENCES penduduk(id) ON DELETE CASCADE,
    FOREIGN KEY (jenis_surat_id) REFERENCES jenis_surat(id) ON DELETE CASCADE,
    FOREIGN KEY (rt_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (rw_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (petugas_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Tabel pengaduan
CREATE TABLE pengaduan (
    id INT PRIMARY KEY AUTO_INCREMENT,
    no_pengaduan VARCHAR(20) UNIQUE NOT NULL,
    user_id INT,
    nama_pelapor VARCHAR(100) NOT NULL,
    no_hp VARCHAR(15) NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    subjek VARCHAR(100) NOT NULL,
    lokasi TEXT NOT NULL,
    detail TEXT NOT NULL,
    foto_bukti LONGTEXT, -- base64 encoding
    status ENUM('baru','diproses','selesai') DEFAULT 'baru',
    catatan_petugas TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Tabel berita
CREATE TABLE berita (
    id INT PRIMARY KEY AUTO_INCREMENT,
    judul VARCHAR(255) NOT NULL,
    ringkasan TEXT NOT NULL,
    isi TEXT NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    ikon VARCHAR(50) DEFAULT 'bi-newspaper',
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    is_published BOOLEAN DEFAULT TRUE,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Sample Users (admin123 untuk admin, petugas untuk yang lain)
INSERT INTO users (id, nik, nama_lengkap, email, password, no_hp, role) VALUES
(1, '0000000000000001', 'Admin Demo', 'admin@lentera.test', '$2y$10$mEnVmvKVQ6PcdPnB/b31Tuz0bllh.VWfDYza/JoqhsiW.lgOvFDZy', '081234567890', 'admin'),
(2, '3200000000000002', 'Petugas Demo', 'petugas@lentera.test', '$2y$10$rnqBwhW.o1pglg1Xdj2RNOgbeC7Sf/i.BrbrSpW0RsaNmqChd7zna', '081234567891', 'petugas'),
(3, '3200000000000003', 'Petugas Budi', 'petugas2@lentera.test', '$2y$10$rnqBwhW.o1pglg1Xdj2RNOgbeC7Sf/i.BrbrSpW0RsaNmqChd7zna', '081234567892', 'petugas'),
(4, '3200000000000004', 'Petugas Ani', 'petugas3@lentera.test', '$2y$10$rnqBwhW.o1pglg1Xdj2RNOgbeC7Sf/i.BrbrSpW0RsaNmqChd7zna', '081234567893', 'petugas'),
(5, '3578010101700001', 'Budi Santoso (Ketua RT 001)', 'rt1@lentera.test', '$2y$10$rnqBwhW.o1pglg1Xdj2RNOgbeC7Sf/i.BrbrSpW0RsaNmqChd7zna', '085600000001', 'rt'),
(6, '3578010101700002', 'Siti Aminah (Ketua RT 002)', 'rt2@lentera.test', '$2y$10$rnqBwhW.o1pglg1Xdj2RNOgbeC7Sf/i.BrbrSpW0RsaNmqChd7zna', '085600000002', 'rt'),
(7, '3578010101700003', 'Agus Raharjo (Ketua RT 003)', 'rt3@lentera.test', '$2y$10$rnqBwhW.o1pglg1Xdj2RNOgbeC7Sf/i.BrbrSpW0RsaNmqChd7zna', '085600000003', 'rt'),
(8, '3578010101700004', 'Dewi Lestari (Ketua RT 004)', 'rt4@lentera.test', '$2y$10$rnqBwhW.o1pglg1Xdj2RNOgbeC7Sf/i.BrbrSpW0RsaNmqChd7zna', '085600000004', 'rt'),
(9, '3578010101600001', 'Hadi Wijaya (Ketua RW 001)', 'rw1@lentera.test', '$2y$10$rnqBwhW.o1pglg1Xdj2RNOgbeC7Sf/i.BrbrSpW0RsaNmqChd7zna', '085700000001', 'rw'),
(10, '3578010101600002', 'Rinawati (Ketua RW 002)', 'rw2@lentera.test', '$2y$10$rnqBwhW.o1pglg1Xdj2RNOgbeC7Sf/i.BrbrSpW0RsaNmqChd7zna', '085700000002', 'rw'),
(11, '3578020202800001', 'Joko Prasetyo', 'warga1@lentera.test', '$2y$10$87QvYJZ7v45/ndgHAWJ9.O.tD7.Gx/8omK6mRhoyN7ZIpPW0UacwK', '087800000001', 'warga'),
(12, '3578020202800002', 'Sri Wahyuni', 'warga2@lentera.test', '$2y$10$87QvYJZ7v45/ndgHAWJ9.O.tD7.Gx/8omK6mRhoyN7ZIpPW0UacwK', '087800000002', 'warga'),
(13, '3578020202800003', 'Eko Susilo', 'warga3@lentera.test', '$2y$10$87QvYJZ7v45/ndgHAWJ9.O.tD7.Gx/8omK6mRhoyN7ZIpPW0UacwK', '087800000003', 'warga'),
(14, '3578020202800004', 'Mega Utami', 'warga4@lentera.test', '$2y$10$87QvYJZ7v45/ndgHAWJ9.O.tD7.Gx/8omK6mRhoyN7ZIpPW0UacwK', '087800000004', 'warga'),
(15, '3578020202800005', 'Rudi Hermawan', 'warga5@lentera.test', '$2y$10$87QvYJZ7v45/ndgHAWJ9.O.tD7.Gx/8omK6mRhoyN7ZIpPW0UacwK', '087800000005', 'warga'),
(16, '3578020202800006', 'Ani Suryani', 'warga6@lentera.test', '$2y$10$87QvYJZ7v45/ndgHAWJ9.O.tD7.Gx/8omK6mRhoyN7ZIpPW0UacwK', '087800000006', 'warga'),
(17, '3578020202800007', 'Fajar Hidayat', 'warga7@lentera.test', '$2y$10$87QvYJZ7v45/ndgHAWJ9.O.tD7.Gx/8omK6mRhoyN7ZIpPW0UacwK', '087800000007', 'warga'),
(18, '3578020202800008', 'Sari Indah', 'warga8@lentera.test', '$2y$10$87QvYJZ7v45/ndgHAWJ9.O.tD7.Gx/8omK6mRhoyN7ZIpPW0UacwK', '087800000008', 'warga');

-- 28 Data Penduduk (Termasuk RT, RW, dan Warga di atas, serta warga tanpa akun)
INSERT INTO penduduk (id, nik, nama_lengkap, tempat_lahir, tanggal_lahir, jenis_kelamin, agama, status_perkawinan, pekerjaan, alamat, rt, rw, kelurahan, kecamatan, kota, user_id) VALUES
-- RT (4 orang)
(1, '3578010101700001', 'Budi Santoso (Ketua RT 001)', 'Surabaya', '1970-05-12', 'L', 'Islam', 'Kawin', 'PNS', 'Jl. Dharmahusada No. 12', '001', '001', 'Mojo', 'Gubeng', 'Surabaya', 5),
(2, '3578010101700002', 'Siti Aminah (Ketua RT 002)', 'Surabaya', '1975-08-22', 'P', 'Islam', 'Kawin', 'Wiraswasta', 'Jl. Dharmahusada Indah VII/4', '002', '001', 'Mojo', 'Gubeng', 'Surabaya', 6),
(3, '3578010101700003', 'Agus Raharjo (Ketua RT 003)', 'Gresik', '1968-11-30', 'L', 'Islam', 'Kawin', 'Karyawan Swasta', 'Jl. Karang Menur II No. 15', '003', '001', 'Mojo', 'Gubeng', 'Surabaya', 7),
(4, '3578010101700004', 'Dewi Lestari (Ketua RT 004)', 'Sidoarjo', '1980-04-15', 'P', 'Kristen', 'Kawin', 'Guru', 'Jl. Karang Menjangan No. 45', '004', '001', 'Mojo', 'Gubeng', 'Surabaya', 8),
-- RW (2 orang)
(5, '3578010101600001', 'Hadi Wijaya (Ketua RW 001)', 'Surabaya', '1965-01-20', 'L', 'Islam', 'Kawin', 'Pensiunan', 'Jl. Dharmahusada No. 1', '001', '001', 'Mojo', 'Gubeng', 'Surabaya', 9),
(6, '3578010101600002', 'Rinawati (Ketua RW 002)', 'Surabaya', '1972-09-14', 'P', 'Islam', 'Kawin', 'Wiraswasta', 'Jl. Mojo Kidul No. 23', '001', '002', 'Mojo', 'Gubeng', 'Surabaya', 10),
-- Warga dengan Akun (8 orang)
(7, '3578020202800001', 'Joko Prasetyo', 'Surabaya', '1985-06-18', 'L', 'Islam', 'Kawin', 'Karyawan Swasta', 'Jl. Dharmahusada No. 14A', '001', '001', 'Mojo', 'Gubeng', 'Surabaya', 11),
(8, '3578020202800002', 'Sri Wahyuni', 'Surabaya', '1988-02-25', 'P', 'Islam', 'Kawin', 'Ibu Rumah Tangga', 'Jl. Dharmahusada No. 14B', '001', '001', 'Mojo', 'Gubeng', 'Surabaya', 12),
(9, '3578020202800003', 'Eko Susilo', 'Malang', '1990-10-05', 'L', 'Islam', 'Kawin', 'Wiraswasta', 'Jl. Dharmahusada Indah VII/6', '002', '001', 'Mojo', 'Gubeng', 'Surabaya', 13),
(10, '3578020202800004', 'Mega Utami', 'Surabaya', '1993-12-12', 'P', 'Islam', 'Belum Kawin', 'Karyawan Swasta', 'Jl. Dharmahusada Indah VII/8', '002', '001', 'Mojo', 'Gubeng', 'Surabaya', 14),
(11, '3578020202800005', 'Rudi Hermawan', 'Surabaya', '1982-07-21', 'L', 'Islam', 'Kawin', 'Karyawan Swasta', 'Jl. Karang Menur II No. 17', '003', '001', 'Mojo', 'Gubeng', 'Surabaya', 15),
(12, '3578020202800006', 'Ani Suryani', 'Surabaya', '1986-03-09', 'P', 'Islam', 'Kawin', 'Ibu Rumah Tangga', 'Jl. Karang Menur II No. 19', '003', '001', 'Mojo', 'Gubeng', 'Surabaya', 16),
(13, '3578020202800007', 'Fajar Hidayat', 'Surabaya', '1995-11-28', 'L', 'Islam', 'Belum Kawin', 'Wiraswasta', 'Jl. Karang Menjangan No. 47', '004', '001', 'Mojo', 'Gubeng', 'Surabaya', 17),
(14, '3578020202800008', 'Sari Indah', 'Surabaya', '1997-08-16', 'P', 'Islam', 'Belum Kawin', 'Mahasiswa', 'Jl. Karang Menjangan No. 49', '004', '001', 'Mojo', 'Gubeng', 'Surabaya', 18),
-- Warga tanpa Akun (14 orang)
(15, '3578030303900001', 'Bambang Tri', 'Kediri', '1958-03-24', 'L', 'Islam', 'Kawin', 'Pensiunan', 'Jl. Dharmahusada No. 18', '001', '001', 'Mojo', 'Gubeng', 'Surabaya', NULL),
(16, '3578030303900002', 'Endang Sri', 'Surabaya', '1962-09-02', 'P', 'Islam', 'Kawin', 'Wiraswasta', 'Jl. Dharmahusada No. 18', '001', '001', 'Mojo', 'Gubeng', 'Surabaya', NULL),
(17, '3578030303900003', 'Sugeng Riyadi', 'Surabaya', '1977-11-11', 'L', 'Islam', 'Kawin', 'Buruh', 'Jl. Dharmahusada Indah VII/10', '002', '001', 'Mojo', 'Gubeng', 'Surabaya', NULL),
(18, '3578030303900004', 'Kartika Sari', 'Surabaya', '1981-05-05', 'P', 'Islam', 'Kawin', 'Ibu Rumah Tangga', 'Jl. Dharmahusada Indah VII/10', '002', '001', 'Mojo', 'Gubeng', 'Surabaya', NULL),
(19, '3578030303900005', 'Wawan Setiawan', 'Surabaya', '1998-02-14', 'L', 'Islam', 'Belum Kawin', 'Karyawan Swasta', 'Jl. Karang Menur II No. 21', '003', '001', 'Mojo', 'Gubeng', 'Surabaya', NULL),
(20, '3578030303900006', 'Tri Wahyudi', 'Surabaya', '2001-07-07', 'L', 'Islam', 'Belum Kawin', 'Mahasiswa', 'Jl. Karang Menur II No. 23', '003', '001', 'Mojo', 'Gubeng', 'Surabaya', NULL),
(21, '3578030303900007', 'Yulianti', 'Surabaya', '1989-07-29', 'P', 'Kristen', 'Cerai Hidup', 'Karyawan Swasta', 'Jl. Karang Menjangan No. 51', '004', '001', 'Mojo', 'Gubeng', 'Surabaya', NULL),
(22, '3578030303900008', 'Denny Cahyono', 'Surabaya', '1992-04-04', 'L', 'Islam', 'Belum Kawin', 'Driver Ojek Online', 'Jl. Karang Menjangan No. 53', '004', '001', 'Mojo', 'Gubeng', 'Surabaya', NULL),
(23, '3578030303900009', 'Lilik Hartono', 'Surabaya', '1969-08-08', 'L', 'Islam', 'Kawin', 'Wiraswasta', 'Jl. Mojo Kidul No. 25', '001', '002', 'Mojo', 'Gubeng', 'Surabaya', NULL),
(24, '3578030303900010', 'Supardi', 'Surabaya', '1971-10-10', 'L', 'Islam', 'Kawin', 'Buruh', 'Jl. Mojo Kidul No. 27', '001', '002', 'Mojo', 'Gubeng', 'Surabaya', NULL),
(25, '3578030303900011', 'Nanang Qosim', 'Surabaya', '1980-03-03', 'L', 'Islam', 'Kawin', 'Karyawan Swasta', 'Jl. Mojo Kidul No. 29', '002', '002', 'Mojo', 'Gubeng', 'Surabaya', NULL),
(26, '3578030303900012', 'Dwi Lestari II', 'Surabaya', '1983-09-09', 'P', 'Islam', 'Kawin', 'Karyawan Swasta', 'Jl. Mojo Kidul No. 29', '002', '002', 'Mojo', 'Gubeng', 'Surabaya', NULL),
(27, '3578030303900013', 'Edy Sucipto', 'Bojonegoro', '1974-06-06', 'L', 'Islam', 'Kawin', 'Wiraswasta', 'Jl. Mojo Kidul No. 31', '003', '002', 'Mojo', 'Gubeng', 'Surabaya', NULL),
(28, '3578030303900014', 'Rahmat Hidayat', 'Surabaya', '2003-12-25', 'L', 'Islam', 'Belum Kawin', 'Pelajar/Mahasiswa', 'Jl. Mojo Kidul No. 33', '003', '002', 'Mojo', 'Gubeng', 'Surabaya', NULL);

-- Jenis Surat
INSERT INTO jenis_surat (kode, nama, deskripsi, persyaratan) VALUES
('SKD', 'Surat Keterangan Domisili', 'Surat yang menyatakan domisili atau tempat tinggal resmi warga di wilayah kelurahan Mojo.', JSON_ARRAY('KTP', 'Kartu Keluarga (KK)', 'Surat Pengantar RT/RW')),
('SKTM', 'Surat Keterangan Tidak Mampu', 'Surat pernyataan untuk warga kurang mampu guna pengurusan keringanan biaya sekolah atau kesehatan.', JSON_ARRAY('KTP', 'Kartu Keluarga (KK)', 'Pernyataan Penghasilan')),
('SKU', 'Surat Keterangan Usaha', 'Surat untuk legalitas usaha mikro/kecil warga yang beroperasi di wilayah kelurahan Mojo.', JSON_ARRAY('KTP', 'Foto Lokasi Usaha', 'Surat Pengantar RT/RW')),
('SPP', 'Surat Pengantar Pindah', 'Surat rekomendasi pindah domisili dari kelurahan asal ke kelurahan tujuan.', JSON_ARRAY('KTP', 'Kartu Keluarga (KK)', 'Pas Foto 3x4'));

-- Sample Berita
INSERT INTO berita (judul, ringkasan, isi, kategori, ikon, created_by, is_published) VALUES
('Kerja Bakti Massal Menyambut Musim Hujan', 'Seluruh warga kelurahan Mojo diimbau mengikuti kerja bakti serentak pada hari Minggu esok.', '<p>Mengantisipasi tibanya musim hujan dan genangan air, pihak Kelurahan Mojo bersama seluruh ketua RW dan RT sepakat mengadakan <strong>Kerja Bakti Massal</strong> pada:</p><p>Hari/Tanggal: Minggu, 14 Juni 2026<br>Pukul: 06.00 WIB s/d Selesai<br>Titik Kumpul: Balai RT masing-masing</p><p>Fokus utama kerja bakti ini adalah membersihkan saluran air (selokan) dari tumpukan sampah, melakukan pemangkasan dahan pohon yang rawan tumbang, serta membasmi jentik nyamuk untuk mencegah demam berdarah. Diharapkan seluruh warga dapat berpartisipasi aktif dengan membawa peralatan kebersihan sendiri dari rumah.</p>', 'Kegiatan Warga', 'bi-people-fill', 2, 1),
('Penyuluhan Imunisasi Balita Posyandu Dahlia', 'Jadwal bulanan Posyandu Dahlia untuk imunisasi rutin dan pemeriksaan kesehatan tumbuh kembang balita.', '<p>Posyandu Dahlia Kelurahan Mojo mengumumkan jadwal pelayanan imunisasi rutin bulanan untuk Balita usia 0-5 tahun pada:</p><p>Hari/Tanggal: Rabu, 17 Juni 2026<br>Pukul: 08.00 - 11.00 WIB<br>Tempat: Balai RW 001 Kelurahan Mojo</p><p>Adapun jenis layanan yang disediakan meliputi penimbangan berat badan, pengukuran tinggi badan, pemberian vitamin A, imunisasi rutin (BCG, DPT, Polio, IPV, Campak), serta konsultasi gizi balita gratis. Mohon membawa buku KIA/KMS masing-masing anak.</p>', 'Info Kesehatan', 'bi-heart-pulse-fill', 3, 1),
('Pembangunan Saluran Drainase Baru di RT 003', 'Proyek perbaikan drainase sepanjang jalan Karang Menur II mulai dilaksanakan minggu ini.', '<p>Pemerintah Kota Surabaya melalui Kelurahan Mojo memulai pengerjaan <strong>pembangunan saluran drainase baru</strong> tipe box culvert di wilayah RT 003 RW 001. Proyek ini bertujuan memperlebar kapasitas tampung air di kawasan Karang Menur yang kerap mengalami genangan saat hujan deras.</p><p>Estimasi waktu pengerjaan proyek adalah 30 hari kalender. Selama proses pengerjaan, akan ada pengalihan arus lalu lintas di sekitar lokasi. Kami memohon maaf atas ketidaknyamanan yang ditimbulkan bagi para pengendara yang melintas.</p>', 'Pembangunan', 'bi-tools', 2, 1),
('Program Beasiswa Pendidikan Warga Kelurahan', 'Pendaftaran program beasiswa Pemkot Surabaya untuk siswa SMA/SMK dan Mahasiswa berprestasi kembali dibuka.', '<p>Kabar gembira bagi warga Kelurahan Mojo! Pemerintah Kota Surabaya kembali membuka pendaftaran program Beasiswa Pemuda Tangguh Surabaya bagi pelajar jenjang SMA/SMK/MA sederajat dan Mahasiswa D3/D4/S1 aktif.</p><p>Persyaratan Utama:<br>1. Memiliki KTP Surabaya (atau KIA untuk yang belum 17 tahun)<br>2. Terdaftar dalam Data Terpadu Kesejahteraan Sosial (DTKS)<br>3. Memiliki prestasi akademik (IPK min 3.00) atau non-akademik</p><p>Pendaftaran dibuka secara online mulai tanggal 10 hingga 25 Juni 2026 melalui portal resmi Dispendik Surabaya. Bantuan administrasi berkas dapat dilakukan di loket pelayanan kelurahan pada jam kerja.</p>', 'Pengumuman', 'bi-award-fill', 1, 1),
('Lomba Kebersihan Lingkungan Antar RT 2026', 'Dalam rangka memeriahkan HUT Kota Surabaya, diadakan lomba kebersihan dengan total hadiah jutaan rupiah.', '<p>Menyambut peringatan Hari Jadi Kota Surabaya, Kelurahan Mojo menyelenggarakan <strong>Lomba Kebersihan dan Keindahan Lingkungan Antar RT</strong> se-Kelurahan Mojo. Kriteria penilaian meliputi pengelolaan sampah mandiri, penghijauan pekarangan, kebersihan saluran air, serta inovasi pemanfaatan barang bekas.</p><p>Penilaian lapangan akan dilaksanakan oleh tim juri independen pada tanggal 22-25 Juni 2026. Pemenang lomba akan mendapatkan piala penghargaan dan uang pembinaan senilai total Rp 10.000.000,- yang akan diserahkan pada malam puncak pentas seni kelurahan.</p>', 'Kegiatan Warga', 'bi-trophy-fill', 4, 1);

-- End of script
