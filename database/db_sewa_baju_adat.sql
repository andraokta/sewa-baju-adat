-- Database: db_sewa_baju_adat
-- Sistem Informasi Penyewaan Baju Adat (Wastra) - Multi-Role + Gambar Katalog + DP + Pengiriman

CREATE DATABASE IF NOT EXISTS `db_sewa_baju_adat`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `db_sewa_baju_adat`;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `transaksi_sewa`;
DROP TABLE IF EXISTS `baju_adat`;
DROP TABLE IF EXISTS `users`;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE `users` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(50) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `nama_lengkap` VARCHAR(100) NOT NULL,
  `peran` ENUM('Admin','Customer') NOT NULL DEFAULT 'Customer',
  `no_hp` VARCHAR(25) NULL DEFAULT NULL,
  `no_identitas` VARCHAR(40) NULL DEFAULT NULL,
  `alamat` VARCHAR(255) NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_users_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `baju_adat` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `kode_baju` VARCHAR(30) NOT NULL,
  `nama_baju` VARCHAR(100) NOT NULL,
  `asal_daerah` VARCHAR(60) NOT NULL,
  `kategori` ENUM('Pria','Wanita','Anak','Pasangan') NOT NULL DEFAULT 'Wanita',
  `ukuran` VARCHAR(40) NOT NULL DEFAULT 'All Size',
  `stok_total` INT(11) NOT NULL DEFAULT 1,
  `stok_tersedia` INT(11) NOT NULL DEFAULT 1,
  `harga_sewa` INT(11) NOT NULL DEFAULT 0,
  `denda_per_hari` INT(11) NOT NULL DEFAULT 25000,
  `deskripsi` TEXT NULL,
  `gambar` VARCHAR(255) NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_baju_kode` (`kode_baju`),
  KEY `idx_baju_daerah` (`asal_daerah`),
  KEY `idx_baju_kategori` (`kategori`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `transaksi_sewa` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `kode_transaksi` VARCHAR(35) NOT NULL,
  `baju_id` INT(11) NOT NULL,
  `customer_id` INT(11) NULL DEFAULT NULL,
  `nama_penyewa` VARCHAR(100) NOT NULL,
  `no_hp` VARCHAR(25) NOT NULL,
  `no_identitas` VARCHAR(40) NOT NULL,
  `alamat_penyewa` VARCHAR(255) NULL,
  `metode_pengambilan` ENUM('Ambil di Tempat','Dikirim') NOT NULL DEFAULT 'Ambil di Tempat',
  `ukuran_dipilih` VARCHAR(30) NOT NULL DEFAULT 'All Size',
  `jumlah_sewa` INT(11) NOT NULL DEFAULT 1,
  `tgl_sewa` DATE NOT NULL,
  `tgl_rencana_kembali` DATE NOT NULL,
  `tgl_kembali_aktual` DATE NULL DEFAULT NULL,
  `lama_sewa` INT(11) NOT NULL DEFAULT 1,
  `harga_satuan` INT(11) NOT NULL DEFAULT 0,
  `denda_satuan` INT(11) NOT NULL DEFAULT 0,
  `ongkir` INT(11) NOT NULL DEFAULT 0,
  `total_biaya_sewa` INT(11) NOT NULL DEFAULT 0,
  `hari_terlambat` INT(11) NOT NULL DEFAULT 0,
  `total_denda` INT(11) NOT NULL DEFAULT 0,
  `nominal_dp` INT(11) NOT NULL DEFAULT 0,
  `sisa_bayar` INT(11) NOT NULL DEFAULT 0,
  `total_bayar` INT(11) NOT NULL DEFAULT 0,
  `status_pembayaran` ENUM('Belum Bayar','DP Dibayar','Menunggu Verifikasi Lunas','Lunas') NOT NULL DEFAULT 'DP Dibayar',
  `metode_dp` VARCHAR(40) NOT NULL DEFAULT 'Transfer BCA',
  `ref_dp` VARCHAR(60) NULL DEFAULT NULL,
  `metode_pelunasan` VARCHAR(40) NULL DEFAULT NULL,
  `ref_pelunasan` VARCHAR(60) NULL DEFAULT NULL,
  `status_pengiriman` ENUM('Menunggu','Siap Diambil','Dalam Pengiriman','Sudah Diterima','Pengajuan Kembali') NOT NULL DEFAULT 'Menunggu',
  `metode_pengembalian` VARCHAR(40) NULL DEFAULT NULL,
  `no_resi` VARCHAR(60) NULL DEFAULT NULL,
  `status` ENUM('Menunggu Konfirmasi','Disewa','Dikembalikan','Dibatalkan') NOT NULL DEFAULT 'Disewa',
  `catatan` VARCHAR(255) NULL,
  `created_by` INT(11) NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_transaksi_kode` (`kode_transaksi`),
  KEY `idx_transaksi_status` (`status`),
  KEY `idx_transaksi_tgl_sewa` (`tgl_sewa`),
  KEY `fk_transaksi_baju` (`baju_id`),
  KEY `fk_transaksi_customer` (`customer_id`),
  KEY `fk_transaksi_user` (`created_by`),
  CONSTRAINT `fk_transaksi_baju` FOREIGN KEY (`baju_id`) REFERENCES `baju_adat` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_transaksi_customer` FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_transaksi_user` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Akun bawaan:
-- 1) Admin: username "admin", password "admin123"
-- 2) Customer demo: username "nadia", password "customer123"
INSERT INTO `users` (`username`, `password_hash`, `nama_lengkap`, `peran`, `no_hp`, `no_identitas`, `alamat`) VALUES
('admin', '$2y$12$H25bU1djd5Sb8QmVDSLE6OL0F.w9AfaRT/NZANHn4GPqabV3xNIdS', 'Andra Dwi Okta Ramadhan', 'Admin', '081200000001', '231011402927', 'Pamulang, Tangerang Selatan'),
('nadia', '$2y$12$HPvkU/24A2JLCz.R6KKaker/8idJLFkqRIryCXSz6KSKr7uyoxmKe', 'Nadia Kusuma', 'Customer', '081377654321', '3674025506010002', 'Ciputat, Tangerang Selatan');

-- Data awal katalog baju adat Nusantara beserta foto katalog
INSERT INTO `baju_adat` (`kode_baju`, `nama_baju`, `asal_daerah`, `kategori`, `ukuran`, `stok_total`, `stok_tersedia`, `harga_sewa`, `denda_per_hari`, `deskripsi`, `gambar`) VALUES
('JT-KK-01', 'Kebaya Kutubaru Solo', 'Jawa Tengah', 'Wanita', 'S / M / L / XL', 6, 5, 175000, 35000, 'Kebaya kutubaru beludru hitam dengan kain jarik batik sogan dan selendang.', 'assets/uploads/baju/kebaya-solo.jpg'),
('JT-BJ-02', 'Beskap Jawa Tengah Lengkap', 'Jawa Tengah', 'Pria', 'M / L / XL', 5, 5, 185000, 35000, 'Beskap landung lengkap dengan blangkon Solo, jarik wiru, dan keris aksesoris.', 'assets/uploads/baju/beskap-jawa.jpg'),
('SS-BB-03', 'Baju Bodo Makassar', 'Sulawesi Selatan', 'Wanita', 'All Size', 5, 4, 160000, 30000, 'Baju bodo sutera merah marun lengkap dengan sarung sutra dan aksesori kepala.', 'assets/uploads/baju/baju-bodo.jpg'),
('BL-PA-04', 'Payas Agung Bali', 'Bali', 'Pasangan', 'S / M / L', 3, 3, 350000, 60000, 'Set busana adat Payas Agung pasangan dengan kain songket dan hiasan gelungan.', 'assets/uploads/baju/payas-agung.jpg'),
('SB-BK-05', 'Bundo Kanduang Minangkabau', 'Sumatera Barat', 'Wanita', 'S / M / L', 4, 3, 210000, 40000, 'Baju kurung basiba merah keemasan lengkap dengan tingkuluak tanduk dan songket.', 'assets/uploads/baju/bundo-kanduang.jpg'),
('SU-UB-06', 'Set Ulos & Busana Batak Toba', 'Sumatera Utara', 'Pasangan', 'M / L / XL', 4, 4, 290000, 50000, 'Busana adat Batak Toba pasangan dilengkapi kain ulos ragidup dan sortali.', 'assets/uploads/baju/ulos-batak.jpg'),
('DK-KE-07', 'Kebaya Encim & Pangsi Betawi', 'DKI Jakarta', 'Pasangan', 'S / M / L / XL', 6, 6, 220000, 40000, 'Kebaya encim bordir bunga dengan kain tumpal serta pangsi dan peci Betawi.', 'assets/uploads/baju/betawi-encim.jpg'),
('RI-KM-08', 'Baju Kurung Teluk Belanga Anak', 'Riau', 'Anak', 'S / M / L', 8, 8, 110000, 20000, 'Set baju kurung Melayu anak bahan satin lembut dengan kain samping songket.', 'assets/uploads/baju/kurung-riau.jpg');

-- Data awal transaksi sewa (mencakup DP, Lunas, Ambil di Tempat, Dikirim, & tracking pengiriman)
INSERT INTO `transaksi_sewa` (
  `kode_transaksi`, `baju_id`, `customer_id`, `nama_penyewa`, `no_hp`, `no_identitas`, `alamat_penyewa`, `metode_pengambilan`,
  `ukuran_dipilih`, `jumlah_sewa`, `tgl_sewa`, `tgl_rencana_kembali`, `tgl_kembali_aktual`,
  `lama_sewa`, `harga_satuan`, `denda_satuan`, `ongkir`, `total_biaya_sewa`,
  `hari_terlambat`, `total_denda`, `nominal_dp`, `sisa_bayar`, `total_bayar`, `status_pembayaran`, `metode_dp`, `ref_dp`, `status_pengiriman`, `no_resi`, `status`, `catatan`, `created_by`
) VALUES
(
  'SW-20261201-001', 2, NULL, 'Raka Pratama', '081288901122', '3674011203990004', 'Pamulang, Tangerang Selatan', 'Ambil di Tempat',
  'L', 1, '2026-12-01', '2026-12-03', '2026-12-03',
  2, 185000, 35000, 0, 370000,
  0, 0, 370000, 0, 370000, 'Lunas', 'Tunai di Studio', 'LNS-20261201-001', 'Sudah Diterima', NULL, 'Dikembalikan', 'Untuk acara wisuda, kembali lengkap dan bersih.', 1
),
(
  'SW-20261204-002', 1, 2, 'Nadia Kusuma', '081377654321', '3674025506010002', 'Ciputat, Tangerang Selatan', 'Dikirim',
  'M', 1, '2026-12-04', '2026-12-06', NULL,
  2, 175000, 35000, 25000, 350000,
  0, 0, 187500, 187500, 375000, 'DP Dibayar', 'Transfer BCA', 'DP-20261204-002', 'Sudah Diterima', 'KRR-20261204-002', 'Disewa', 'Acara lamaran keluarga, dikirim via kurir studio.', 1
),
(
  'SW-20261206-003', 3, NULL, 'Dewi Kartika', '085699123456', '3174094408000007', 'Serpong, Tangerang Selatan', 'Ambil di Tempat',
  'All Size', 1, '2026-12-06', '2026-12-09', NULL,
  3, 160000, 30000, 0, 480000,
  0, 0, 240000, 240000, 480000, 'DP Dibayar', 'QRIS', 'DP-20261206-003', 'Siap Diambil', NULL, 'Disewa', 'Pentas budaya kampus.', 1
),
(
  'SW-20261207-004', 5, 2, 'Nadia Kusuma', '081377654321', '3674025506010002', 'Ciputat, Tangerang Selatan', 'Dikirim',
  'M', 1, '2026-12-10', '2026-12-12', NULL,
  2, 210000, 40000, 25000, 420000,
  0, 0, 222500, 222500, 445000, 'DP Dibayar', 'Transfer BCA', 'DP-20261207-004', 'Menunggu', NULL, 'Menunggu Konfirmasi', 'Pemesanan online untuk acara resepsi.', 2
);
