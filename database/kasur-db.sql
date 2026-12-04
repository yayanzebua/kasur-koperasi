-- ============================================================
-- KASUR (Koperasi Aman Simpanan Untuk Rakyat)
-- Schema Database Bersih untuk Deployment / Hosting
-- ============================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+07:00";
SET NAMES utf8mb4;

-- 1. Tabel users (Admin & Anggota)
CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `no_anggota` varchar(20) DEFAULT NULL,
  `nik` varchar(16) NOT NULL,
  `pin` varchar(255) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `saldo_pokok` decimal(15,2) DEFAULT 0.00,
  `role` enum('admin','anggota') DEFAULT 'anggota',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `nik` (`nik`),
  UNIQUE KEY `no_anggota` (`no_anggota`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 2. Tabel simpanan (Wajib & Sukarela)
CREATE TABLE IF NOT EXISTS `simpanan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `jenis` enum('wajib','sukarela') NOT NULL,
  `jumlah` decimal(15,2) NOT NULL,
  `tanggal` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `simpanan_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 3. Tabel pinjaman
CREATE TABLE IF NOT EXISTS `pinjaman` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `total_pinjaman` decimal(15,2) NOT NULL,
  `sisa_pinjaman` decimal(15,2) NOT NULL,
  `status` enum('menunggu_persetujuan','belum_lunas','lunas','ditolak') DEFAULT 'menunggu_persetujuan',
  `tanggal` timestamp NOT NULL DEFAULT current_timestamp(),
  `tenor_bulan` int(3) DEFAULT 12,
  `bunga_persen` decimal(5,2) DEFAULT 2.00,
  `tanggal_jatuh_tempo` date DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `pinjaman_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 4. Tabel angsuran
CREATE TABLE IF NOT EXISTS `angsuran` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `pinjaman_id` int(11) NOT NULL,
  `jumlah_bayar` decimal(15,2) NOT NULL,
  `tanggal` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `pinjaman_id` (`pinjaman_id`),
  CONSTRAINT `angsuran_ibfk_1` FOREIGN KEY (`pinjaman_id`) REFERENCES `pinjaman` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 5. Tabel mutasi (Arus Kas Masuk & Keluar)
CREATE TABLE IF NOT EXISTS `mutasi` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `tipe` enum('masuk','keluar') NOT NULL,
  `jumlah` decimal(15,2) NOT NULL,
  `keterangan` varchar(255) NOT NULL,
  `tanggal` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `mutasi_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 6. Tabel notifikasi
CREATE TABLE IF NOT EXISTS `notifikasi` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `pesan` text NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `tanggal` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_notif_user` (`user_id`),
  CONSTRAINT `notifikasi_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 7. Tabel pengaturan koperasi
CREATE TABLE IF NOT EXISTS `pengaturan` (
  `kunci` varchar(50) NOT NULL,
  `nilai` varchar(255) NOT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`kunci`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 8. Tabel audit_logs (Audit Trail Admin)
CREATE TABLE IF NOT EXISTS `audit_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `aksi` varchar(100) NOT NULL,
  `deskripsi` text NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_user_id` (`user_id`),
  KEY `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Seed awal pengaturan koperasi
INSERT IGNORE INTO `pengaturan` (`kunci`, `nilai`, `keterangan`) VALUES
('simpanan_pokok', '100000', 'Nominal Simpanan Pokok sesuai AD/ART (Rp)'),
('bunga_pinjaman_persen', '1.5', 'Jasa/bunga pinjaman flat per bulan (%)'),
('max_pinjaman', '25000000', 'Batas maksimal pengajuan pinjaman (Rp)');

-- Seed akun admin awal (Segera ubah password melalui menu Profil Admin setelah login pertama!)
-- Default login Demo Admin: Username = kasuradmin2026 | Password = kasur2026
INSERT IGNORE INTO `users` (`no_anggota`, `nik`, `pin`, `nama`, `saldo_pokok`, `role`) VALUES
(NULL, 'kasuradmin2026', '$2y$10$fATtrvGCnzNFNR9ywwx9u.2z6XyGg.3rzpEww9FX4V9qvFvCCf1Ra', 'Administrator', 0.00, 'admin');

-- Seed akun demo anggota untuk pengujian / preview
-- Default login Demo Anggota: No. Anggota = 20261204001 (atau NIK 3201000000000001) | PIN = 123456
INSERT IGNORE INTO `users` (`no_anggota`, `nik`, `pin`, `nama`, `saldo_pokok`, `role`) VALUES
('20261204001', '3201000000000001', '$2y$10$bTTxLb6dXjr1xBXifqfSEupBr4RznnXurUgiiYBpb/iS9VoE/5Oc2', 'BUDI SANTOSO', 100000.00, 'anggota');

-- Data awal simpanan & mutasi contoh untuk akun demo anggota (hanya jika belum ada data)
INSERT INTO `simpanan` (`user_id`, `jenis`, `jumlah`)
SELECT u.id, 'wajib', 150000.00 FROM `users` u
WHERE u.no_anggota = '20261204001'
  AND NOT EXISTS (SELECT 1 FROM `simpanan` s WHERE s.user_id = u.id);

INSERT INTO `simpanan` (`user_id`, `jenis`, `jumlah`)
SELECT u.id, 'sukarela', 500000.00 FROM `users` u
WHERE u.no_anggota = '20261204001'
  AND (SELECT COUNT(*) FROM `simpanan` s WHERE s.user_id = u.id) = 1;

INSERT INTO `mutasi` (`user_id`, `tipe`, `jumlah`, `keterangan`)
SELECT u.id, 'masuk', 150000.00, 'Setor Tunai Simpanan Wajib' FROM `users` u
WHERE u.no_anggota = '20261204001'
  AND NOT EXISTS (SELECT 1 FROM `mutasi` m WHERE m.user_id = u.id);

INSERT INTO `mutasi` (`user_id`, `tipe`, `jumlah`, `keterangan`)
SELECT u.id, 'masuk', 500000.00, 'Setor Tunai Simpanan Sukarela' FROM `users` u
WHERE u.no_anggota = '20261204001'
  AND (SELECT COUNT(*) FROM `mutasi` m WHERE m.user_id = u.id) = 1;

INSERT INTO `notifikasi` (`user_id`, `pesan`, `is_read`)
SELECT u.id, 'Selamat datang! Akun demo keanggotaan Koperasi KASUR Anda telah aktif.', 0 FROM `users` u
WHERE u.no_anggota = '20261204001'
  AND NOT EXISTS (SELECT 1 FROM `notifikasi` n WHERE n.user_id = u.id);
