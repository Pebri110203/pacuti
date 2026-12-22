-- ============================================================================
-- PACUTI (Sistem Pengajuan Cuti Pegawai - Pengadilan Tinggi Pontianak)
-- Database Dump Siap Import untuk MySQL / MariaDB (XAMPP / phpMyAdmin)
-- Skema Ternormalisasi Terbaru (12 Tabel Aplikasi + Tabel Migrations CI4)
-- Generated: 2026-12-15 16:30:13
-- ============================================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+07:00";
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- Hapus tabel lama jika ada agar import ulang selalu bersih
DROP TABLE IF EXISTS `audit_log`;
DROP TABLE IF EXISTS `mutasi_kuota_cuti`;
DROP TABLE IF EXISTS `pengajuan_cuti_persetujuan`;
DROP TABLE IF EXISTS `pengajuan_cuti_lampiran`;
DROP TABLE IF EXISTS `pengajuan_cuti_medis`;
DROP TABLE IF EXISTS `pengajuan_cuti_catatan`;
DROP TABLE IF EXISTS `pengajuan_cuti`;
DROP TABLE IF EXISTS `kuota_cuti_pegawai`;
DROP TABLE IF EXISTS `konfigurasi_verifikator`;
DROP TABLE IF EXISTS `hari_libur`;
DROP TABLE IF EXISTS `master_jenis_cuti`;
DROP TABLE IF EXISTS `pengaturan_cuti`;
DROP TABLE IF EXISTS `pegawai`;
DROP TABLE IF EXISTS `migrations`;

-- ----------------------------------------------------------------------------
-- 1. Tabel migrations (Tracking Migration CodeIgniter 4)
-- ----------------------------------------------------------------------------
CREATE TABLE `migrations` (
  `id` BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `version` VARCHAR(255) NOT NULL,
  `class` VARCHAR(255) NOT NULL,
  `group` VARCHAR(255) NOT NULL,
  `namespace` VARCHAR(255) NOT NULL,
  `time` INT(11) NOT NULL,
  `batch` INT(11) UNSIGNED NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES
(1, '2026-09-29-000001', 'App\\Database\\Migrations\\CreatePegawaiTable', 'default', 'App', 1797327013, 1),
(2, '2026-09-29-000002', 'App\\Database\\Migrations\\CreatePengajuanCutiTable', 'default', 'App', 1797327013, 1),
(3, '2026-10-22-104143', 'App\\Database\\Migrations\\AddPasswordToPegawaiTable', 'default', 'App', 1797327013, 1),
(4, '2026-12-04-000001', 'App\\Database\\Migrations\\UpdateWorkflowAddAdminAndNomorSurat', 'default', 'App', 1797327013, 1),
(5, '2026-12-04-000002', 'App\\Database\\Migrations\\SetSingleAtasanLangsungStNinaMaulia', 'default', 'App', 1797327013, 1),
(6, '2026-12-10-000001', 'App\\Database\\Migrations\\AddLeaveRulesAttachmentsAndTracking', 'default', 'App', 1797327013, 1),
(7, '2026-12-12-000001', 'App\\Database\\Migrations\\NormalizePengajuanCutiAndQuotaTables', 'default', 'App', 1797327013, 1),
(8, '2026-12-12-000002', 'App\\Database\\Migrations\\CreateHariLiburTableAndSeedPejabat', 'default', 'App', 1797327013, 1),
(9, '2026-12-12-000003', 'App\\Database\\Migrations\\AddPegawaiStatusAndAuditLog', 'default', 'App', 1797327013, 1);

-- ----------------------------------------------------------------------------
-- 2. Tabel pegawai
-- ----------------------------------------------------------------------------
CREATE TABLE `pegawai` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `nip` VARCHAR(30) NOT NULL,
  `nama` VARCHAR(150) NOT NULL,
  `jabatan` VARCHAR(150) NOT NULL,
  `golongan_ruang` VARCHAR(50) NOT NULL,
  `unit_kerja` VARCHAR(150) NOT NULL,
  `masa_kerja` VARCHAR(50) NOT NULL,
  `tanggal_mulai_kerja` DATE DEFAULT NULL,
  `role` ENUM('Pegawai','Atasan Langsung','Pejabat Berwenang','Admin') NOT NULL DEFAULT 'Pegawai',
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `password` VARCHAR(255) DEFAULT NULL,
  `nomor_telepon` VARCHAR(30) DEFAULT NULL,
  `alamat` TEXT DEFAULT NULL,
  `created_at` DATETIME DEFAULT NULL,
  `updated_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nip` (`nip`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `pegawai` (`id`, `nip`, `nama`, `jabatan`, `golongan_ruang`, `unit_kerja`, `masa_kerja`, `tanggal_mulai_kerja`, `role`, `is_active`, `password`, `nomor_telepon`, `alamat`, `created_at`, `updated_at`) VALUES
(1, '196003101985121001', 'Dr. Pontas Efendi, S.H., M.H.', 'Ketua', 'Pembina Utama (IV/e)', 'Pengadilan Tinggi Pontianak', '41 Tahun 0 Bulan', '1985-12-01', 'Pejabat Berwenang', 1, '$2y$10$ktJ1nUBpQwLIi0G/Nafemeg1zvKKKG6TSp.9BrBrL5q7gsRCdLQe.', NULL, NULL, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(2, '196201071992121001', 'Erwin Djong, S.H., M.H.', 'Wakil Ketua', 'Pembina Utama (IV/e)', 'Pengadilan Tinggi Pontianak', '34 Tahun 0 Bulan', '1992-12-01', 'Pejabat Berwenang', 1, '$2y$10$ktJ1nUBpQwLIi0G/Nafemeg1zvKKKG6TSp.9BrBrL5q7gsRCdLQe.', NULL, NULL, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(3, '196305231992121001', 'Boko, S.H., M.H.', 'Hakim Tinggi', 'Pembina Utama (IV/e)', 'Pengadilan Tinggi Pontianak', '34 Tahun 0 Bulan', '1992-12-01', 'Pegawai', 1, '$2y$10$ktJ1nUBpQwLIi0G/Nafemeg1zvKKKG6TSp.9BrBrL5q7gsRCdLQe.', NULL, NULL, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(4, '196204301989032003', 'Tri Andita Juristiawati, S.H., M.Hum.', 'Hakim Tinggi', 'Pembina Utama (IV/e)', 'Pengadilan Tinggi Pontianak', '37 Tahun 9 Bulan', '1989-03-01', 'Pegawai', 1, '$2y$10$ktJ1nUBpQwLIi0G/Nafemeg1zvKKKG6TSp.9BrBrL5q7gsRCdLQe.', NULL, NULL, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(5, '196508121992031004', 'Bambang Nurcahyono, S.H., M.Hum.', 'Hakim Tinggi', 'Pembina Utama (IV/e)', 'Pengadilan Tinggi Pontianak', '34 Tahun 9 Bulan', '1992-03-01', 'Pegawai', 1, '$2y$10$ktJ1nUBpQwLIi0G/Nafemeg1zvKKKG6TSp.9BrBrL5q7gsRCdLQe.', NULL, NULL, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(6, '196307021992121001', 'Asep Sumirat Danaatmaja, S.H., M.H.', 'Hakim Tinggi', 'Pembina Utama (IV/e)', 'Pengadilan Tinggi Pontianak', '34 Tahun 0 Bulan', '1992-12-01', 'Pegawai', 1, '$2y$10$ktJ1nUBpQwLIi0G/Nafemeg1zvKKKG6TSp.9BrBrL5q7gsRCdLQe.', NULL, NULL, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(7, '196408141992121001', 'Sudira, S.H., M.H.', 'Hakim Tinggi', 'Pembina Utama (IV/e)', 'Pengadilan Tinggi Pontianak', '34 Tahun 0 Bulan', '1992-12-01', 'Pegawai', 1, '$2y$10$ktJ1nUBpQwLIi0G/Nafemeg1zvKKKG6TSp.9BrBrL5q7gsRCdLQe.', NULL, NULL, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(8, '196401141991031001', 'Imam Supriyadi, S.H., M.H.', 'Hakim Tinggi', 'Pembina Utama (IV/e)', 'Pengadilan Tinggi Pontianak', '35 Tahun 9 Bulan', '1991-03-01', 'Pegawai', 1, '$2y$10$ktJ1nUBpQwLIi0G/Nafemeg1zvKKKG6TSp.9BrBrL5q7gsRCdLQe.', NULL, NULL, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(9, '196601141992121001', 'Teguh Sarosa, S.H., M.H.', 'Hakim Tinggi', 'Pembina Utama (IV/e)', 'Pengadilan Tinggi Pontianak', '34 Tahun 0 Bulan', '1992-12-01', 'Pegawai', 1, '$2y$10$ktJ1nUBpQwLIi0G/Nafemeg1zvKKKG6TSp.9BrBrL5q7gsRCdLQe.', NULL, NULL, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(10, '196703301990031004', 'Kadarisman Al Riskandar, S.H., M.H.', 'Hakim Tinggi', 'Pembina Utama (IV/e)', 'Pengadilan Tinggi Pontianak', '36 Tahun 9 Bulan', '1990-03-01', 'Pegawai', 1, '$2y$10$ktJ1nUBpQwLIi0G/Nafemeg1zvKKKG6TSp.9BrBrL5q7gsRCdLQe.', NULL, NULL, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(11, '196902021994031003', 'Febry Widjajanto, S.H.,M.H.', 'Hakim Tinggi', 'Pembina Utama (IV/e)', 'Pengadilan Tinggi Pontianak', '32 Tahun 9 Bulan', '1994-03-01', 'Pegawai', 1, '$2y$10$ktJ1nUBpQwLIi0G/Nafemeg1zvKKKG6TSp.9BrBrL5q7gsRCdLQe.', NULL, NULL, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(12, '197105021996032001', 'Tuty Budhi Utami, S.H., M.H.', 'Hakim Tinggi', 'Pembina Utama Madya (IV/d)', 'Pengadilan Tinggi Pontianak', '30 Tahun 9 Bulan', '1996-03-01', 'Pegawai', 1, '$2y$10$ktJ1nUBpQwLIi0G/Nafemeg1zvKKKG6TSp.9BrBrL5q7gsRCdLQe.', NULL, NULL, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(13, '196805101990031003', 'Gatot Sarwadi, S.H.,M.H.', 'Hakim Tinggi', 'Pembina Utama Madya (IV/d)', 'Pengadilan Tinggi Pontianak', '36 Tahun 9 Bulan', '1990-03-01', 'Pegawai', 1, '$2y$10$ktJ1nUBpQwLIi0G/Nafemeg1zvKKKG6TSp.9BrBrL5q7gsRCdLQe.', NULL, NULL, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(14, '197011261996031002', 'Darius Naftali, S.H., M.H.', 'Hakim Tinggi', 'Pembina Utama Madya (IV/d)', 'Pengadilan Tinggi Pontianak', '30 Tahun 9 Bulan', '1996-03-01', 'Pegawai', 1, '$2y$10$ktJ1nUBpQwLIi0G/Nafemeg1zvKKKG6TSp.9BrBrL5q7gsRCdLQe.', NULL, NULL, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(15, '196510081996032003', 'Emmy Evelina Marpaung, S.H.,M.H.', 'Hakim Tinggi', 'Pembina Utama Madya (IV/d)', 'Pengadilan Tinggi Pontianak', '30 Tahun 9 Bulan', '1996-03-01', 'Pegawai', 1, '$2y$10$ktJ1nUBpQwLIi0G/Nafemeg1zvKKKG6TSp.9BrBrL5q7gsRCdLQe.', NULL, NULL, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(16, '3401025305700001', 'Intan Widiastuti, S.H., MKn.', 'Hakim Ad Hoc Tipikor', '-', 'Pengadilan Tinggi Pontianak', '-', NULL, 'Pegawai', 1, '$2y$10$ktJ1nUBpQwLIi0G/Nafemeg1zvKKKG6TSp.9BrBrL5q7gsRCdLQe.', NULL, NULL, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(17, '198405152007042001', 'Diah Purwadani, S.H.,M.H', 'Hakim Ad Hoc Tipikor', '-', 'Pengadilan Tinggi Pontianak', '19 Tahun 8 Bulan', '2007-04-01', 'Pegawai', 1, '$2y$10$ktJ1nUBpQwLIi0G/Nafemeg1zvKKKG6TSp.9BrBrL5q7gsRCdLQe.', NULL, NULL, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(18, '197205142006042001', 'Meidyawati, S.E., M.E.', 'Sekretaris', 'Pembina Utama Muda (IV/c)', 'Pengadilan Tinggi Pontianak', '20 Tahun 8 Bulan', '2006-04-01', 'Pejabat Berwenang', 1, '$2y$10$ktJ1nUBpQwLIi0G/Nafemeg1zvKKKG6TSp.9BrBrL5q7gsRCdLQe.', NULL, NULL, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(19, '196505081992031006', 'Jon Makmur Saragih, S.H., M.H.', 'Panitera', 'Pembina Tk.I (IV/b)', 'Pengadilan Tinggi Pontianak', '34 Tahun 9 Bulan', '1992-03-01', 'Pejabat Berwenang', 1, '$2y$10$ktJ1nUBpQwLIi0G/Nafemeg1zvKKKG6TSp.9BrBrL5q7gsRCdLQe.', NULL, NULL, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(20, '197202201994031002', 'Subari, S.H.', 'Kepala Bagian Perencanaan dan Kepegawaian', 'Pembina Tk.I (IV/b)', 'Pengadilan Tinggi Pontianak', '32 Tahun 9 Bulan', '1994-03-01', 'Pegawai', 1, '$2y$10$ktJ1nUBpQwLIi0G/Nafemeg1zvKKKG6TSp.9BrBrL5q7gsRCdLQe.', NULL, NULL, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(21, '197007151989032001', 'Nurpiah, S.Sos.', 'Kepala Bagian Umum dan Keuangan', 'Pembina Tk.I (IV/b)', 'Pengadilan Tinggi Pontianak', '37 Tahun 9 Bulan', '1989-03-01', 'Pegawai', 1, '$2y$10$ktJ1nUBpQwLIi0G/Nafemeg1zvKKKG6TSp.9BrBrL5q7gsRCdLQe.', NULL, NULL, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(22, '196908041990031005', 'Ali Rahman, S.H., M.H.', 'Panitera Muda Pidana', 'Pembina (IV/a)', 'Pengadilan Tinggi Pontianak', '36 Tahun 9 Bulan', '1990-03-01', 'Pegawai', 1, '$2y$10$ktJ1nUBpQwLIi0G/Nafemeg1zvKKKG6TSp.9BrBrL5q7gsRCdLQe.', NULL, NULL, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(23, '196502061992031005', 'Sawardi, S.H., M.H.', 'Panitera Muda Perdata', 'Pembina (IV/a)', 'Pengadilan Tinggi Pontianak', '34 Tahun 9 Bulan', '1992-03-01', 'Pegawai', 1, '$2y$10$ktJ1nUBpQwLIi0G/Nafemeg1zvKKKG6TSp.9BrBrL5q7gsRCdLQe.', NULL, NULL, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(24, '198411192008051001', 'Fendensius Helmi, S.H., M.H.', 'Panitera Muda Hukum', 'Pembina (IV/a)', 'Pengadilan Tinggi Pontianak', '18 Tahun 7 Bulan', '2008-05-01', 'Pegawai', 1, '$2y$10$ktJ1nUBpQwLIi0G/Nafemeg1zvKKKG6TSp.9BrBrL5q7gsRCdLQe.', NULL, NULL, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(25, '196704181988031003', 'M Isya, S.H.', 'Panitera Muda Khusus Tindak Pidana Korupsi', 'Penata Tk.I (III/d)', 'Pengadilan Tinggi Pontianak', '38 Tahun 9 Bulan', '1988-03-01', 'Pegawai', 1, '$2y$10$ktJ1nUBpQwLIi0G/Nafemeg1zvKKKG6TSp.9BrBrL5q7gsRCdLQe.', NULL, NULL, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(26, '197809072008051001', 'Irsandi Susila Adjie, S.H., M.H.', 'Panitera Pengganti', 'Pembina (IV/a)', 'Pengadilan Tinggi Pontianak', '18 Tahun 7 Bulan', '2008-05-01', 'Pegawai', 1, '$2y$10$ktJ1nUBpQwLIi0G/Nafemeg1zvKKKG6TSp.9BrBrL5q7gsRCdLQe.', NULL, NULL, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(27, '197512292001121001', 'Sab`Al Anwar, S.H.', 'Panitera Pengganti', 'Penata Tk.I (III/d)', 'Pengadilan Tinggi Pontianak', '25 Tahun 0 Bulan', '2001-12-01', 'Pegawai', 1, '$2y$10$ktJ1nUBpQwLIi0G/Nafemeg1zvKKKG6TSp.9BrBrL5q7gsRCdLQe.', NULL, NULL, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(28, '196506211993031006', 'Irwan Junaidi, S.H.', 'Panitera Pengganti', 'Penata Tk.I (III/d)', 'Pengadilan Tinggi Pontianak', '33 Tahun 9 Bulan', '1993-03-01', 'Pegawai', 1, '$2y$10$ktJ1nUBpQwLIi0G/Nafemeg1zvKKKG6TSp.9BrBrL5q7gsRCdLQe.', NULL, NULL, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(29, '197104031990032002', 'Aprianti, S.H.', 'Panitera Pengganti', 'Penata Tk.I (III/d)', 'Pengadilan Tinggi Pontianak', '36 Tahun 9 Bulan', '1990-03-01', 'Pegawai', 1, '$2y$10$ktJ1nUBpQwLIi0G/Nafemeg1zvKKKG6TSp.9BrBrL5q7gsRCdLQe.', NULL, NULL, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(30, '196612211988031001', 'Tulus Suwarso, S.H.', 'Panitera Pengganti', 'Penata Tk.I (III/d)', 'Pengadilan Tinggi Pontianak', '38 Tahun 9 Bulan', '1988-03-01', 'Pegawai', 1, '$2y$10$ktJ1nUBpQwLIi0G/Nafemeg1zvKKKG6TSp.9BrBrL5q7gsRCdLQe.', NULL, NULL, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(31, '196808171993032001', 'Mulyana, S.H.', 'Panitera Pengganti', 'Penata Tk.I (III/d)', 'Pengadilan Tinggi Pontianak', '33 Tahun 9 Bulan', '1993-03-01', 'Pegawai', 1, '$2y$10$ktJ1nUBpQwLIi0G/Nafemeg1zvKKKG6TSp.9BrBrL5q7gsRCdLQe.', NULL, NULL, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(32, '196512271992031002', 'Syuaidi, S.H.', 'Panitera Pengganti', 'Penata Tk.I (III/d)', 'Pengadilan Tinggi Pontianak', '34 Tahun 9 Bulan', '1992-03-01', 'Pegawai', 1, '$2y$10$ktJ1nUBpQwLIi0G/Nafemeg1zvKKKG6TSp.9BrBrL5q7gsRCdLQe.', NULL, NULL, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(33, '197007171993031002', 'Edy Swadesi, S.H.', 'Panitera Pengganti', 'Penata Tk.I (III/d)', 'Pengadilan Tinggi Pontianak', '33 Tahun 9 Bulan', '1993-03-01', 'Pegawai', 1, '$2y$10$ktJ1nUBpQwLIi0G/Nafemeg1zvKKKG6TSp.9BrBrL5q7gsRCdLQe.', NULL, NULL, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(34, '197306231994031004', 'Hery Zuhairi, S.H.', 'Panitera Pengganti', 'Penata Tk.I (III/d)', 'Pengadilan Tinggi Pontianak', '32 Tahun 9 Bulan', '1994-03-01', 'Pegawai', 1, '$2y$10$ktJ1nUBpQwLIi0G/Nafemeg1zvKKKG6TSp.9BrBrL5q7gsRCdLQe.', NULL, NULL, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(35, '197501292005021001', 'Samza Januardi, S.T., M.A.P', 'Kepala Subbagian Tata Usaha dan Rumah Tangga', 'Pembina (IV/a)', 'Pengadilan Tinggi Pontianak', '21 Tahun 10 Bulan', '2005-02-01', 'Pegawai', 1, '$2y$10$ktJ1nUBpQwLIi0G/Nafemeg1zvKKKG6TSp.9BrBrL5q7gsRCdLQe.', NULL, NULL, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(36, '198308232006042003', 'Zulnida, S.T.', 'Kepala Subbagian Rencana Program dan Anggaran', 'Penata Tk.I (III/d)', 'Pengadilan Tinggi Pontianak', '20 Tahun 8 Bulan', '2006-04-01', 'Pegawai', 1, '$2y$10$ktJ1nUBpQwLIi0G/Nafemeg1zvKKKG6TSp.9BrBrL5q7gsRCdLQe.', NULL, NULL, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(37, '198611192009122005', 'St Nina Maulia, S.T.', 'Kepala Subbagian Kepegawaian dan Teknologi Informasi', 'Penata Tk.I (III/d)', 'Pengadilan Tinggi Pontianak', '17 Tahun 0 Bulan', '2009-12-01', 'Atasan Langsung', 1, '$2y$10$ktJ1nUBpQwLIi0G/Nafemeg1zvKKKG6TSp.9BrBrL5q7gsRCdLQe.', NULL, NULL, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(38, '197803192009042003', 'Rahania, S.Kom.', 'Kepala Subbagian Keuangan dan Pelaporan', 'Penata Tk.I (III/d)', 'Pengadilan Tinggi Pontianak', '17 Tahun 8 Bulan', '2009-04-01', 'Pegawai', 1, '$2y$10$ktJ1nUBpQwLIi0G/Nafemeg1zvKKKG6TSp.9BrBrL5q7gsRCdLQe.', NULL, NULL, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(39, '198606012009042007', 'Haifa, S.E., S.H.', 'Analis Sumber Daya Manusia Aparatur Ahli Muda', 'Penata Tk.I (III/d)', 'Pengadilan Tinggi Pontianak', '17 Tahun 8 Bulan', '2009-04-01', 'Pegawai', 1, '$2y$10$ktJ1nUBpQwLIi0G/Nafemeg1zvKKKG6TSp.9BrBrL5q7gsRCdLQe.', NULL, NULL, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(40, '198607182009042009', 'Indri Dwi Pratiwi, S.E.', 'Klerek - Analis Perkara Peradilan', 'Penata Tk.I (III/d)', 'Pengadilan Tinggi Pontianak', '17 Tahun 8 Bulan', '2009-04-01', 'Pegawai', 1, '$2y$10$ktJ1nUBpQwLIi0G/Nafemeg1zvKKKG6TSp.9BrBrL5q7gsRCdLQe.', NULL, NULL, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(41, '198309032008052001', 'Maysaroh, S.H.', 'Klerek - Analis Perkara Peradilan', 'Penata Tk.I (III/d)', 'Pengadilan Tinggi Pontianak', '18 Tahun 7 Bulan', '2008-05-01', 'Pegawai', 1, '$2y$10$ktJ1nUBpQwLIi0G/Nafemeg1zvKKKG6TSp.9BrBrL5q7gsRCdLQe.', NULL, NULL, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(42, '198801092011011007', 'Teofilus Heri Saswari, S.E.,S.H. M.Ak.', 'Analis Perkara Peradilan', 'Penata Tk.I (III/d)', 'Pengadilan Tinggi Pontianak', '15 Tahun 11 Bulan', '2011-01-01', 'Pegawai', 1, '$2y$10$ktJ1nUBpQwLIi0G/Nafemeg1zvKKKG6TSp.9BrBrL5q7gsRCdLQe.', NULL, NULL, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(43, '198705302012121001', 'Alex Sanjaya, S.H.', 'Pengelola Pengadaan Barang/Jasa Ahli Muda', 'Penata Tk.I (III/d)', 'Pengadilan Tinggi Pontianak', '14 Tahun 0 Bulan', '2012-12-01', 'Pegawai', 1, '$2y$10$ktJ1nUBpQwLIi0G/Nafemeg1zvKKKG6TSp.9BrBrL5q7gsRCdLQe.', NULL, NULL, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(44, '198204202006042005', 'Tuti Wulandari, S.E.', 'Penelaah Teknis Kebijakan', 'Penata Tk.I (III/d)', 'Pengadilan Tinggi Pontianak', '20 Tahun 8 Bulan', '2006-04-01', 'Pegawai', 1, '$2y$10$ktJ1nUBpQwLIi0G/Nafemeg1zvKKKG6TSp.9BrBrL5q7gsRCdLQe.', NULL, NULL, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(45, '197910292009041004', 'Ilham Setyadi, S.Sos.', 'Penata Layanan Operasional', 'Penata Tk.I (III/d)', 'Pengadilan Tinggi Pontianak', '17 Tahun 8 Bulan', '2009-04-01', 'Pegawai', 1, '$2y$10$ktJ1nUBpQwLIi0G/Nafemeg1zvKKKG6TSp.9BrBrL5q7gsRCdLQe.', NULL, NULL, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(46, '198703272011012019', 'Weni Kurniasari, S.IP., M.M.', 'Penata Layanan Operasional', 'Penata Tk.I (III/d)', 'Pengadilan Tinggi Pontianak', '15 Tahun 11 Bulan', '2011-01-01', 'Pegawai', 1, '$2y$10$ktJ1nUBpQwLIi0G/Nafemeg1zvKKKG6TSp.9BrBrL5q7gsRCdLQe.', NULL, NULL, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(47, '198307262009122003', 'Fadiyah, S.E.', 'Analis Pengelolaan Keuangan APBN Ahli Muda', 'Penata Tk.I (III/d)', 'Pengadilan Tinggi Pontianak', '17 Tahun 0 Bulan', '2009-12-01', 'Pegawai', 1, '$2y$10$ktJ1nUBpQwLIi0G/Nafemeg1zvKKKG6TSp.9BrBrL5q7gsRCdLQe.', NULL, NULL, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(48, '198612292009122004', 'Eka Fitriyani, S.E.', 'Analis Pengelolaan Keuangan APBN Ahli Muda', 'Penata Tk.I (III/d)', 'Pengadilan Tinggi Pontianak', '17 Tahun 0 Bulan', '2009-12-01', 'Pegawai', 1, '$2y$10$ktJ1nUBpQwLIi0G/Nafemeg1zvKKKG6TSp.9BrBrL5q7gsRCdLQe.', NULL, NULL, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(49, '197912052006042005', 'Siska, S.E.', 'Penata Keprotokolan', 'Penata Tk.I (III/d)', 'Pengadilan Tinggi Pontianak', '20 Tahun 8 Bulan', '2006-04-01', 'Pegawai', 1, '$2y$10$ktJ1nUBpQwLIi0G/Nafemeg1zvKKKG6TSp.9BrBrL5q7gsRCdLQe.', NULL, NULL, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(50, '198507052011011006', 'Dwi Wahyu Prasetyo, S.Kom.', 'Pranata Komputer Ahli Muda', 'Penata (III/c)', 'Pengadilan Tinggi Pontianak', '15 Tahun 11 Bulan', '2011-01-01', 'Pegawai', 1, '$2y$10$ktJ1nUBpQwLIi0G/Nafemeg1zvKKKG6TSp.9BrBrL5q7gsRCdLQe.', NULL, NULL, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(51, '198609052009122003', 'Eni Iariati, A.Md.', 'Arsiparis Penyelia', 'Penata (III/c)', 'Pengadilan Tinggi Pontianak', '17 Tahun 0 Bulan', '2009-12-01', 'Pegawai', 1, '$2y$10$ktJ1nUBpQwLIi0G/Nafemeg1zvKKKG6TSp.9BrBrL5q7gsRCdLQe.', NULL, NULL, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(52, '198909292011012010', 'Rika Putri Andriani, A.Md S.H.', 'Arsiparis Penyelia', 'Penata (III/c)', 'Pengadilan Tinggi Pontianak', '15 Tahun 11 Bulan', '2011-01-01', 'Pegawai', 1, '$2y$10$ktJ1nUBpQwLIi0G/Nafemeg1zvKKKG6TSp.9BrBrL5q7gsRCdLQe.', NULL, NULL, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(53, '197702022009122001', 'Desi Herawati, S.H.,M.H.', 'Pustakawan Ahli Muda', 'Penata (III/c)', 'Pengadilan Tinggi Pontianak', '17 Tahun 0 Bulan', '2009-12-01', 'Pegawai', 1, '$2y$10$ktJ1nUBpQwLIi0G/Nafemeg1zvKKKG6TSp.9BrBrL5q7gsRCdLQe.', NULL, NULL, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(54, '199907092022032008', 'A.Estelita. J Hutagalung, S.I.P.', 'Penata Layanan Operasional', 'Penata (III/c)', 'Pengadilan Tinggi Pontianak', '4 Tahun 9 Bulan', '2022-03-01', 'Pegawai', 1, '$2y$10$ktJ1nUBpQwLIi0G/Nafemeg1zvKKKG6TSp.9BrBrL5q7gsRCdLQe.', NULL, NULL, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(55, '196906241993031004', 'Darma Hadi Sunarno', 'Pengadministrasi Perkantoran', 'Penata Muda Tk.I (III/b)', 'Pengadilan Tinggi Pontianak', '33 Tahun 9 Bulan', '1993-03-01', 'Pegawai', 1, '$2y$10$ktJ1nUBpQwLIi0G/Nafemeg1zvKKKG6TSp.9BrBrL5q7gsRCdLQe.', NULL, NULL, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(56, '200104272024051002', 'Haerudin Soyan Pratama, S.H.', 'Klerek - Analis Perkara Peradilan', 'Penata Muda (III/a)', 'Pengadilan Tinggi Pontianak', '2 Tahun 7 Bulan', '2024-05-01', 'Pegawai', 1, '$2y$10$ktJ1nUBpQwLIi0G/Nafemeg1zvKKKG6TSp.9BrBrL5q7gsRCdLQe.', NULL, NULL, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(57, '198605062009042007', 'Nita Mardiana, S.H.', 'Pranata Keuangan APBN Pelaksana/Terampil', 'Penata Muda (III/a)', 'Pengadilan Tinggi Pontianak', '17 Tahun 8 Bulan', '2009-04-01', 'Pegawai', 1, '$2y$10$ktJ1nUBpQwLIi0G/Nafemeg1zvKKKG6TSp.9BrBrL5q7gsRCdLQe.', NULL, NULL, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(58, '199812182025061002', 'Chritian Giovani Simbolon, S.T.', 'Penata Kelola Sistem dan Teknologi Informasi', 'Penata Muda (III/a)', 'Pengadilan Tinggi Pontianak', '1 Tahun 6 Bulan', '2025-06-01', 'Pegawai', 1, '$2y$10$ktJ1nUBpQwLIi0G/Nafemeg1zvKKKG6TSp.9BrBrL5q7gsRCdLQe.', NULL, NULL, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(59, '199911172025062017', 'Rizki Dwi Novita, S.T.', 'Teknisi Sarana dan Prasarana', 'Penata Muda (III/a)', 'Pengadilan Tinggi Pontianak', '1 Tahun 6 Bulan', '2025-06-01', 'Pegawai', 1, '$2y$10$ktJ1nUBpQwLIi0G/Nafemeg1zvKKKG6TSp.9BrBrL5q7gsRCdLQe.', NULL, NULL, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(60, '199006072022032008', 'Devia Ayu Wardani, A.Md', 'Pengelola Penanganan Perkara', 'Pengatur Tk.I (II/d)', 'Pengadilan Tinggi Pontianak', '4 Tahun 9 Bulan', '2022-03-01', 'Pegawai', 1, '$2y$10$ktJ1nUBpQwLIi0G/Nafemeg1zvKKKG6TSp.9BrBrL5q7gsRCdLQe.', NULL, NULL, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(61, '197103102014081002', 'Saparudin', 'Pengadministrasi Perkantoran', 'Pengatur Tk.I (II/d)', 'Pengadilan Tinggi Pontianak', '12 Tahun 4 Bulan', '2014-08-01', 'Pegawai', 1, '$2y$10$ktJ1nUBpQwLIi0G/Nafemeg1zvKKKG6TSp.9BrBrL5q7gsRCdLQe.', NULL, NULL, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(62, '199703302025061002', 'Mardhiyana Nur Eko Prasetyo, A.Md.', 'Dokumentalis Hukum', 'Pengatur (II/c)', 'Pengadilan Tinggi Pontianak', '1 Tahun 6 Bulan', '2025-06-01', 'Pegawai', 1, '$2y$10$ktJ1nUBpQwLIi0G/Nafemeg1zvKKKG6TSp.9BrBrL5q7gsRCdLQe.', NULL, NULL, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(63, '199105012023211031', 'Andri Mahbub, S.M.', 'Perencana Ahli Pertama', 'IX', 'Pengadilan Tinggi Pontianak', '3 Tahun', NULL, 'Pegawai', 1, '$2y$10$ktJ1nUBpQwLIi0G/Nafemeg1zvKKKG6TSp.9BrBrL5q7gsRCdLQe.', NULL, NULL, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(64, '199207192023212035', 'Radita Dwi Stitaningrum, S.I.Pust.', 'Arsiparis Ahli Pertama', 'IX', 'Pengadilan Tinggi Pontianak', '3 Tahun', NULL, 'Pegawai', 1, '$2y$10$ktJ1nUBpQwLIi0G/Nafemeg1zvKKKG6TSp.9BrBrL5q7gsRCdLQe.', NULL, NULL, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(65, '198707012025212057', 'Elyda Diana Lubis, S.H.', 'Penata Layanan Operasional', 'IX', 'Pengadilan Tinggi Pontianak', '1 Tahun', NULL, 'Pegawai', 1, '$2y$10$ktJ1nUBpQwLIi0G/Nafemeg1zvKKKG6TSp.9BrBrL5q7gsRCdLQe.', NULL, NULL, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(66, '199907052025212016', 'Normah, S.H.', 'Penata Layanan Operasional', 'IX', 'Pengadilan Tinggi Pontianak', '1 Tahun', NULL, 'Pegawai', 1, '$2y$10$ktJ1nUBpQwLIi0G/Nafemeg1zvKKKG6TSp.9BrBrL5q7gsRCdLQe.', NULL, NULL, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(67, '200107272025211003', 'Sayid Waliyuddin', 'Operator Layanan Operasional', 'V', 'Pengadilan Tinggi Pontianak', '1 Tahun', NULL, 'Pegawai', 1, '$2y$10$ktJ1nUBpQwLIi0G/Nafemeg1zvKKKG6TSp.9BrBrL5q7gsRCdLQe.', NULL, NULL, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(68, '197608102025211028', 'Rudi Rusbandi', 'Operator Layanan Operasional', 'V', 'Pengadilan Tinggi Pontianak', '1 Tahun', NULL, 'Pegawai', 1, '$2y$10$ktJ1nUBpQwLIi0G/Nafemeg1zvKKKG6TSp.9BrBrL5q7gsRCdLQe.', NULL, NULL, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(69, '197804102025211037', 'Wandi Suriadi', 'Operator Layanan Operasional', 'V', 'Pengadilan Tinggi Pontianak', '1 Tahun', NULL, 'Pegawai', 1, '$2y$10$ktJ1nUBpQwLIi0G/Nafemeg1zvKKKG6TSp.9BrBrL5q7gsRCdLQe.', NULL, NULL, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(70, '198603072025211042', 'Rahmad Berliansyah', 'Operator Layanan Operasional', 'V', 'Pengadilan Tinggi Pontianak', '1 Tahun', NULL, 'Pegawai', 1, '$2y$10$ktJ1nUBpQwLIi0G/Nafemeg1zvKKKG6TSp.9BrBrL5q7gsRCdLQe.', NULL, NULL, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(71, '198510172025211037', 'Seluki', 'Pengelola Umum Operasional', 'I', 'Pengadilan Tinggi Pontianak', '1 Tahun', NULL, 'Pegawai', 1, '$2y$10$ktJ1nUBpQwLIi0G/Nafemeg1zvKKKG6TSp.9BrBrL5q7gsRCdLQe.', NULL, NULL, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(72, '197507012025211033', 'Lungkangk', 'Pengelola Umum Operasional', 'I', 'Pengadilan Tinggi Pontianak', '1 Tahun', NULL, 'Pegawai', 1, '$2y$10$ktJ1nUBpQwLIi0G/Nafemeg1zvKKKG6TSp.9BrBrL5q7gsRCdLQe.', NULL, NULL, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(73, '197602222025211012', 'Dedi Supardi', 'Pengelola Umum Operasional', 'I', 'Pengadilan Tinggi Pontianak', '1 Tahun', NULL, 'Pegawai', 1, '$2y$10$ktJ1nUBpQwLIi0G/Nafemeg1zvKKKG6TSp.9BrBrL5q7gsRCdLQe.', NULL, NULL, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(74, 'admin', 'Administrator Sistem', 'Administrator', '-', 'Pengadilan Tinggi Pontianak', '-', NULL, 'Admin', 1, '$2y$10$svTuBBw7kxpgdOz2r9n3ZeZVbO61oNc4ojdydrDqOfkNGuW65sgIa', NULL, NULL, '2026-12-15 16:30:13', '2026-12-15 16:30:13');

-- ----------------------------------------------------------------------------
-- 3. Tabel master_jenis_cuti
-- ----------------------------------------------------------------------------
CREATE TABLE `master_jenis_cuti` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode_cuti` VARCHAR(30) NOT NULL,
  `nama_jenis_cuti` VARCHAR(100) NOT NULL,
  `satuan_default` VARCHAR(20) NOT NULL DEFAULT 'Hari',
  `min_masa_kerja_bulan` INT(11) UNSIGNED NOT NULL DEFAULT 0,
  `max_durasi` INT(11) UNSIGNED DEFAULT NULL,
  `satuan_max_durasi` VARCHAR(20) DEFAULT NULL,
  `memotong_cuti_tahunan` TINYINT(1) NOT NULL DEFAULT 0,
  `batas_hari_tanpa_lampiran` INT(11) UNSIGNED DEFAULT NULL,
  `butuh_keterangan_medis` TINYINT(1) NOT NULL DEFAULT 0,
  `butuh_persetujuan_pejabat` TINYINT(1) NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME DEFAULT NULL,
  `updated_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kode_cuti` (`kode_cuti`),
  UNIQUE KEY `nama_jenis_cuti` (`nama_jenis_cuti`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `master_jenis_cuti` (`id`, `kode_cuti`, `nama_jenis_cuti`, `satuan_default`, `min_masa_kerja_bulan`, `max_durasi`, `satuan_max_durasi`, `memotong_cuti_tahunan`, `batas_hari_tanpa_lampiran`, `butuh_keterangan_medis`, `butuh_persetujuan_pejabat`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'TAHUNAN', 'Cuti Tahunan', 'Hari', 12, 12, 'Hari', 1, NULL, 0, 0, 1, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(2, 'BESAR', 'Cuti Besar', 'Bulan', 60, 3, 'Bulan', 0, NULL, 0, 0, 1, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(3, 'SAKIT', 'Cuti Sakit', 'Hari', 0, NULL, NULL, 0, 1, 1, 0, 1, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(4, 'MELAHIRKAN', 'Cuti Melahirkan', 'Bulan', 0, 3, 'Bulan', 0, NULL, 0, 0, 1, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(5, 'ALASAN_PENTING', 'Cuti Karena Alasan Penting', 'Hari', 0, 1, 'Bulan', 0, NULL, 0, 0, 1, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(6, 'BERSAMA', 'Cuti Bersama', 'Hari', 0, NULL, NULL, 0, NULL, 0, 0, 1, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(7, 'CLTN', 'Cuti Di Luar Tanggungan Negara', 'Bulan', 60, 36, 'Bulan', 0, NULL, 0, 0, 1, '2026-12-15 16:30:13', '2026-12-15 16:30:13');

-- ----------------------------------------------------------------------------
-- 4. Tabel konfigurasi_verifikator
-- ----------------------------------------------------------------------------
CREATE TABLE `konfigurasi_verifikator` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `jenis_peran` VARCHAR(50) NOT NULL,
  `urutan_tahap` TINYINT(3) UNSIGNED NOT NULL DEFAULT 1,
  `id_pegawai` INT(11) UNSIGNED NOT NULL,
  `berlaku_mulai` DATE NOT NULL,
  `berlaku_selesai` DATE DEFAULT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME DEFAULT NULL,
  `updated_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `jenis_peran_is_active` (`jenis_peran`, `is_active`),
  CONSTRAINT `konfigurasi_verifikator_id_pegawai_foreign` FOREIGN KEY (`id_pegawai`) REFERENCES `pegawai` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `konfigurasi_verifikator` (`id`, `jenis_peran`, `urutan_tahap`, `id_pegawai`, `berlaku_mulai`, `berlaku_selesai`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Atasan Langsung', 1, 37, '2026-12-15', NULL, 1, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(2, 'Pejabat Berwenang', 2, 1, '2026-12-15', NULL, 1, '2026-12-15 16:30:13', '2026-12-15 16:30:13');

-- ----------------------------------------------------------------------------
-- 5. Tabel kuota_cuti_pegawai
-- ----------------------------------------------------------------------------
CREATE TABLE `kuota_cuti_pegawai` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_pegawai` INT(11) UNSIGNED NOT NULL,
  `tahun` SMALLINT(5) UNSIGNED NOT NULL,
  `kuota_awal` INT(11) NOT NULL DEFAULT 12,
  `kuota_terpakai` INT(11) NOT NULL DEFAULT 0,
  `kuota_hangus` INT(11) NOT NULL DEFAULT 0,
  `sisa_kuota` INT(11) NOT NULL DEFAULT 12,
  `created_at` DATETIME DEFAULT NULL,
  `updated_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `id_pegawai_tahun` (`id_pegawai`, `tahun`),
  CONSTRAINT `kuota_cuti_pegawai_id_pegawai_foreign` FOREIGN KEY (`id_pegawai`) REFERENCES `pegawai` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `kuota_cuti_pegawai` (`id_pegawai`, `tahun`, `kuota_awal`, `kuota_terpakai`, `kuota_hangus`, `sisa_kuota`, `created_at`, `updated_at`) VALUES
(1, 2026, 12, 0, 0, 12, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(2, 2026, 12, 0, 0, 12, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(3, 2026, 12, 0, 0, 12, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(4, 2026, 12, 0, 0, 12, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(5, 2026, 12, 0, 0, 12, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(6, 2026, 12, 0, 0, 12, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(7, 2026, 12, 0, 0, 12, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(8, 2026, 12, 0, 0, 12, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(9, 2026, 12, 0, 0, 12, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(10, 2026, 12, 0, 0, 12, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(11, 2026, 12, 0, 0, 12, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(12, 2026, 12, 0, 0, 12, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(13, 2026, 12, 0, 0, 12, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(14, 2026, 12, 0, 0, 12, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(15, 2026, 12, 0, 0, 12, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(16, 2026, 12, 0, 0, 12, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(17, 2026, 12, 0, 0, 12, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(18, 2026, 12, 0, 0, 12, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(19, 2026, 12, 0, 0, 12, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(20, 2026, 12, 0, 0, 12, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(21, 2026, 12, 0, 0, 12, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(22, 2026, 12, 0, 0, 12, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(23, 2026, 12, 0, 0, 12, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(24, 2026, 12, 0, 0, 12, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(25, 2026, 12, 0, 0, 12, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(26, 2026, 12, 0, 0, 12, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(27, 2026, 12, 0, 0, 12, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(28, 2026, 12, 0, 0, 12, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(29, 2026, 12, 0, 0, 12, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(30, 2026, 12, 0, 0, 12, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(31, 2026, 12, 0, 0, 12, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(32, 2026, 12, 0, 0, 12, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(33, 2026, 12, 0, 0, 12, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(34, 2026, 12, 0, 0, 12, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(35, 2026, 12, 0, 0, 12, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(36, 2026, 12, 0, 0, 12, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(37, 2026, 12, 0, 0, 12, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(38, 2026, 12, 0, 0, 12, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(39, 2026, 12, 0, 0, 12, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(40, 2026, 12, 0, 0, 12, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(41, 2026, 12, 0, 0, 12, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(42, 2026, 12, 0, 0, 12, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(43, 2026, 12, 0, 0, 12, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(44, 2026, 12, 0, 0, 12, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(45, 2026, 12, 0, 0, 12, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(46, 2026, 12, 0, 0, 12, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(47, 2026, 12, 0, 0, 12, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(48, 2026, 12, 0, 0, 12, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(49, 2026, 12, 0, 0, 12, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(50, 2026, 12, 0, 0, 12, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(51, 2026, 12, 0, 0, 12, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(52, 2026, 12, 0, 0, 12, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(53, 2026, 12, 0, 0, 12, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(54, 2026, 12, 0, 0, 12, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(55, 2026, 12, 0, 0, 12, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(56, 2026, 12, 0, 0, 12, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(57, 2026, 12, 0, 0, 12, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(58, 2026, 12, 0, 0, 12, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(59, 2026, 12, 0, 0, 12, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(60, 2026, 12, 0, 0, 12, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(61, 2026, 12, 0, 0, 12, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(62, 2026, 12, 0, 0, 12, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(63, 2026, 12, 0, 0, 12, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(64, 2026, 12, 0, 0, 12, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(65, 2026, 12, 0, 0, 12, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(66, 2026, 12, 0, 0, 12, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(67, 2026, 12, 0, 0, 12, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(68, 2026, 12, 0, 0, 12, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(69, 2026, 12, 0, 0, 12, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(70, 2026, 12, 0, 0, 12, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(71, 2026, 12, 0, 0, 12, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(72, 2026, 12, 0, 0, 12, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(73, 2026, 12, 0, 0, 12, '2026-12-15 16:30:13', '2026-12-15 16:30:13'),
(74, 2026, 12, 0, 0, 12, '2026-12-15 16:30:13', '2026-12-15 16:30:13');

-- ----------------------------------------------------------------------------
-- 6. Tabel hari_libur
-- ----------------------------------------------------------------------------
CREATE TABLE `hari_libur` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `tanggal` DATE NOT NULL,
  `keterangan` VARCHAR(150) NOT NULL,
  `is_cuti_bersama` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` DATETIME DEFAULT NULL,
  `updated_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `tanggal` (`tanggal`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ----------------------------------------------------------------------------
-- 7. Tabel pengajuan_cuti
-- ----------------------------------------------------------------------------
CREATE TABLE `pengajuan_cuti` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode_registrasi` VARCHAR(40) NOT NULL,
  `id_pegawai` INT(11) UNSIGNED NOT NULL,
  `nomor_surat` VARCHAR(100) DEFAULT NULL,
  `id_jenis_cuti` INT(11) UNSIGNED NOT NULL,
  `alasan_cuti` TEXT NOT NULL,
  `lama_cuti` INT(11) UNSIGNED NOT NULL,
  `satuan_lama_cuti` VARCHAR(20) NOT NULL DEFAULT 'Hari',
  `tanggal_mulai` DATE NOT NULL,
  `tanggal_selesai` DATE NOT NULL,
  `alamat_selama_cuti` TEXT NOT NULL,
  `nomor_telepon` VARCHAR(30) NOT NULL,
  `status_akhir` VARCHAR(30) NOT NULL DEFAULT 'Diajukan',
  `tanggal_pengajuan` DATETIME DEFAULT NULL,
  `created_at` DATETIME DEFAULT NULL,
  `updated_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kode_registrasi` (`kode_registrasi`),
  KEY `id_pegawai_status_akhir` (`id_pegawai`, `status_akhir`),
  CONSTRAINT `pengajuan_cuti_id_pegawai_foreign` FOREIGN KEY (`id_pegawai`) REFERENCES `pegawai` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `pengajuan_cuti_id_jenis_cuti_foreign` FOREIGN KEY (`id_jenis_cuti`) REFERENCES `master_jenis_cuti` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ----------------------------------------------------------------------------
-- 8. Tabel pengajuan_cuti_catatan
-- ----------------------------------------------------------------------------
CREATE TABLE `pengajuan_cuti_catatan` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_pengajuan_cuti` INT(11) UNSIGNED NOT NULL,
  `tahun_n` SMALLINT(5) UNSIGNED NOT NULL,
  `snapshot_sisa_n_2` INT(11) NOT NULL DEFAULT 0,
  `snapshot_sisa_n_1` INT(11) NOT NULL DEFAULT 0,
  `snapshot_sisa_n` INT(11) NOT NULL DEFAULT 0,
  `snapshot_total_sisa` INT(11) NOT NULL DEFAULT 0,
  `kebijakan_cuti_bersama_potong` TINYINT(1) DEFAULT NULL,
  `keterangan_cuti_lainnya` TEXT DEFAULT NULL,
  `id_petugas_cuti` INT(11) UNSIGNED DEFAULT NULL,
  `tanggal_paraf_petugas` DATETIME DEFAULT NULL,
  `created_at` DATETIME DEFAULT NULL,
  `updated_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `id_pengajuan_cuti` (`id_pengajuan_cuti`),
  CONSTRAINT `pengajuan_cuti_catatan_id_pengajuan_cuti_foreign` FOREIGN KEY (`id_pengajuan_cuti`) REFERENCES `pengajuan_cuti` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `pengajuan_cuti_catatan_id_petugas_cuti_foreign` FOREIGN KEY (`id_petugas_cuti`) REFERENCES `pegawai` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ----------------------------------------------------------------------------
-- 9. Tabel pengajuan_cuti_medis
-- ----------------------------------------------------------------------------
CREATE TABLE `pengajuan_cuti_medis` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_pengajuan_cuti` INT(11) UNSIGNED NOT NULL,
  `keterangan_medis` TEXT DEFAULT NULL,
  `nama_faskes_dokter` VARCHAR(150) DEFAULT NULL,
  `tanggal_surat_dokter` DATE DEFAULT NULL,
  `created_at` DATETIME DEFAULT NULL,
  `updated_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `id_pengajuan_cuti` (`id_pengajuan_cuti`),
  CONSTRAINT `pengajuan_cuti_medis_id_pengajuan_cuti_foreign` FOREIGN KEY (`id_pengajuan_cuti`) REFERENCES `pengajuan_cuti` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ----------------------------------------------------------------------------
-- 10. Tabel pengajuan_cuti_lampiran
-- ----------------------------------------------------------------------------
CREATE TABLE `pengajuan_cuti_lampiran` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_pengajuan_cuti` INT(11) UNSIGNED NOT NULL,
  `jenis_lampiran` VARCHAR(50) NOT NULL DEFAULT 'SURAT_DOKTER',
  `nama_file_asli` VARCHAR(255) NOT NULL,
  `nama_file_simpan` VARCHAR(255) NOT NULL,
  `mime_type` VARCHAR(100) DEFAULT NULL,
  `ukuran_byte` INT(11) UNSIGNED DEFAULT NULL,
  `diunggah_oleh` INT(11) UNSIGNED DEFAULT NULL,
  `created_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `id_pengajuan_cuti` (`id_pengajuan_cuti`),
  CONSTRAINT `pengajuan_cuti_lampiran_id_pengajuan_cuti_foreign` FOREIGN KEY (`id_pengajuan_cuti`) REFERENCES `pengajuan_cuti` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `pengajuan_cuti_lampiran_diunggah_oleh_foreign` FOREIGN KEY (`diunggah_oleh`) REFERENCES `pegawai` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ----------------------------------------------------------------------------
-- 11. Tabel pengajuan_cuti_persetujuan
-- ----------------------------------------------------------------------------
CREATE TABLE `pengajuan_cuti_persetujuan` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_pengajuan_cuti` INT(11) UNSIGNED NOT NULL,
  `urutan_tahap` TINYINT(3) UNSIGNED NOT NULL DEFAULT 1,
  `peran_verifikator` VARCHAR(50) NOT NULL,
  `id_verifikator` INT(11) UNSIGNED DEFAULT NULL,
  `status_keputusan` VARCHAR(30) NOT NULL DEFAULT 'Menunggu',
  `catatan` TEXT DEFAULT NULL,
  `tanggal_keputusan` DATETIME DEFAULT NULL,
  `is_aktif` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME DEFAULT NULL,
  `updated_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `id_pengajuan_cuti_is_aktif_urutan_tahap` (`id_pengajuan_cuti`, `is_aktif`, `urutan_tahap`),
  KEY `id_verifikator_status_keputusan` (`id_verifikator`, `status_keputusan`),
  CONSTRAINT `pengajuan_cuti_persetujuan_id_pengajuan_cuti_foreign` FOREIGN KEY (`id_pengajuan_cuti`) REFERENCES `pengajuan_cuti` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `pengajuan_cuti_persetujuan_id_verifikator_foreign` FOREIGN KEY (`id_verifikator`) REFERENCES `pegawai` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ----------------------------------------------------------------------------
-- 12. Tabel mutasi_kuota_cuti
-- ----------------------------------------------------------------------------
CREATE TABLE `mutasi_kuota_cuti` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_kuota_cuti` INT(11) UNSIGNED NOT NULL,
  `id_pengajuan_cuti` INT(11) UNSIGNED DEFAULT NULL,
  `jenis_mutasi` VARCHAR(30) NOT NULL,
  `jumlah_hari` INT(11) NOT NULL,
  `saldo_sebelum` INT(11) NOT NULL,
  `saldo_sesudah` INT(11) NOT NULL,
  `keterangan` VARCHAR(255) DEFAULT NULL,
  `dibuat_oleh` INT(11) UNSIGNED DEFAULT NULL,
  `created_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `id_kuota_cuti` (`id_kuota_cuti`),
  KEY `id_pengajuan_cuti` (`id_pengajuan_cuti`),
  CONSTRAINT `mutasi_kuota_cuti_id_kuota_cuti_foreign` FOREIGN KEY (`id_kuota_cuti`) REFERENCES `kuota_cuti_pegawai` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `mutasi_kuota_cuti_id_pengajuan_cuti_foreign` FOREIGN KEY (`id_pengajuan_cuti`) REFERENCES `pengajuan_cuti` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `mutasi_kuota_cuti_dibuat_oleh_foreign` FOREIGN KEY (`dibuat_oleh`) REFERENCES `pegawai` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ----------------------------------------------------------------------------
-- 13. Tabel audit_log
-- ----------------------------------------------------------------------------
CREATE TABLE `audit_log` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_aktor` INT(11) UNSIGNED DEFAULT NULL,
  `aksi` VARCHAR(60) NOT NULL,
  `entitas` VARCHAR(60) NOT NULL,
  `id_entitas` INT(11) UNSIGNED DEFAULT NULL,
  `ringkasan` VARCHAR(255) NOT NULL,
  `ip_address` VARCHAR(45) DEFAULT NULL,
  `created_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `entitas_id_entitas` (`entitas`, `id_entitas`),
  KEY `created_at` (`created_at`),
  CONSTRAINT `audit_log_id_aktor_foreign` FOREIGN KEY (`id_aktor`) REFERENCES `pegawai` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

SET FOREIGN_KEY_CHECKS = 1;
