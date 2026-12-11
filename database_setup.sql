-- ============================================================
-- Database Setup untuk COD Sampah DLH Pekalongan
-- ============================================================

-- Buat database (optional, bisa dibuat manual)
-- CREATE DATABASE cod_sampah DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
-- USE cod_sampah;

-- Jalankan migration CI4 dengan perintah:
-- php spark migrate

-- Jalankan seeder CI4 dengan perintah:
-- php spark db:seed DatabaseSeeder

-- ============================================================
-- Manual Database Setup (Alternatif jika tidak mau pakai migration)
-- ============================================================

-- Table: users
CREATE TABLE IF NOT EXISTS `users` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(50) UNIQUE NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    `nama_lengkap` VARCHAR(100) NOT NULL,
    `email` VARCHAR(100) UNIQUE NOT NULL,
    `role` ENUM('staf', 'ksm', 'kabid') NOT NULL DEFAULT 'ksm',
    `status_aktif` BOOLEAN DEFAULT TRUE,
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_username` (`username`),
    INDEX `idx_role` (`role`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: ksm_profiles
CREATE TABLE IF NOT EXISTS `ksm_profiles` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT UNSIGNED NOT NULL,
    `nama_ksm` VARCHAR(100) NOT NULL,
    `penanggung_jawab` VARCHAR(100) NOT NULL,
    `kontak` VARCHAR(15) NOT NULL,
    `kelurahan` VARCHAR(50) NOT NULL,
    `kecamatan` VARCHAR(50) NOT NULL,
    `alamat_lengkap` TEXT,
    `latitude` DECIMAL(10, 7),
    `longitude` DECIMAL(10, 7),
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    INDEX `idx_user_id` (`user_id`),
    INDEX `idx_kecamatan` (`kecamatan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: drivers
CREATE TABLE IF NOT EXISTS `drivers` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `nama_driver` VARCHAR(100) NOT NULL,
    `no_telepon` VARCHAR(15) NOT NULL,
    `jenis_armada` VARCHAR(50) NOT NULL,
    `no_polisi` VARCHAR(20) NOT NULL UNIQUE,
    `kapasitas_kubikasi` DECIMAL(5, 2) DEFAULT 0,
    `status_aktif` BOOLEAN DEFAULT TRUE,
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_status` (`status_aktif`),
    INDEX `idx_jenis` (`jenis_armada`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: pesanan_cod
CREATE TABLE IF NOT EXISTS `pesanan_cod` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `kode_booking` VARCHAR(50) UNIQUE NOT NULL,
    `ksm_id` INT UNSIGNED NOT NULL,
    `driver_id` INT UNSIGNED,
    `tanggal_layanan` DATE NOT NULL,
    `slot_waktu` VARCHAR(20) NOT NULL,
    `jenis_sampah` JSON NOT NULL,
    `estimasi_volume_m3` DECIMAL(5, 2) NOT NULL,
    `catatan_lokasi` TEXT,
    `nominal_retribusi` INT NOT NULL,
    `status_penjemputan` ENUM('menunggu', 'terjadwal', 'armada_bergerak', 'selesai', 'dibatalkan') DEFAULT 'menunggu',
    `status_bayar` ENUM('pending', 'disetor', 'lunas') DEFAULT 'pending',
    `foto_bukti_timbang` VARCHAR(255),
    `foto_kuitansi` VARCHAR(255),
    `waktu_pesan` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`ksm_id`) REFERENCES `ksm_profiles`(`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (`driver_id`) REFERENCES `drivers`(`id`) ON DELETE SET NULL ON UPDATE CASCADE,
    INDEX `idx_tanggal` (`tanggal_layanan`),
    INDEX `idx_status_penjemputan` (`status_penjemputan`),
    INDEX `idx_status_bayar` (`status_bayar`),
    INDEX `idx_ksm` (`ksm_id`),
    INDEX `idx_driver` (`driver_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: activity_logs
CREATE TABLE IF NOT EXISTS `activity_logs` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT UNSIGNED NOT NULL,
    `aksi` VARCHAR(100) NOT NULL,
    `detail` TEXT,
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    INDEX `idx_user` (`user_id`),
    INDEX `idx_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: tarif
CREATE TABLE IF NOT EXISTS `tarif` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `nama_tarif` VARCHAR(100) NOT NULL,
    `jenis_armada` VARCHAR(50) NOT NULL,
    `nominal` INT NOT NULL,
    `satuan` VARCHAR(20) NOT NULL,
    `status_aktif` BOOLEAN DEFAULT TRUE,
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_jenis` (`jenis_armada`),
    INDEX `idx_status` (`status_aktif`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Data Seeder (Demo Data)
-- ============================================================

-- Insert Users
INSERT INTO `users` (`username`, `password`, `nama_lengkap`, `email`, `role`, `status_aktif`) VALUES
('staf', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Ahmad Fauzi', 'staf@dlh.pekalongan.go.id', 'staf', 1),
('kabid', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Ir. Hendra Wijaya', 'kabid@dlh.pekalongan.go.id', 'kabid', 1),
('ksm1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Siti Rahayu', 'ksm1@gmail.com', 'ksm', 1),
('ksm2', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Budi Santoso', 'ksm2@gmail.com', 'ksm', 1);

-- Password untuk semua user: password

-- Insert KSM Profiles
INSERT INTO `ksm_profiles` (`user_id`, `nama_ksm`, `penanggung_jawab`, `kontak`, `kelurahan`, `kecamatan`, `alamat_lengkap`, `latitude`, `longitude`) VALUES
(3, 'KSM Tirta Bersih', 'Siti Rahayu', '081234567890', 'Bendan Kergon', 'Pekalongan Barat', 'Jl. Yos Sudarso No. 15, RT 02/RW 03', '-6.888619', '109.675926'),
(4, 'KSM Maju Bersama', 'Budi Santoso', '082345678901', 'Panjang Wetan', 'Pekalongan Utara', 'Jl. Dr. Sutomo No. 42, RT 01/RW 02', '-6.878234', '109.656789');

-- Insert Drivers
INSERT INTO `drivers` (`nama_driver`, `no_telepon`, `jenis_armada`, `no_polisi`, `kapasitas_kubikasi`, `status_aktif`) VALUES
('Joko Susilo', '081222333444', 'Roda Tiga (Tossa)', 'G 1234 AB', 1.50, 1),
('Agus Prasetyo', '082333444555', 'Dump Truck', 'G 5678 CD', 6.00, 1),
('Rudi Hartono', '083444555666', 'Armroll', 'G 9012 EF', 10.00, 1),
('Wahyu Prasetyo', '084555666777', 'Roda Tiga (Tossa)', 'G 3456 GH', 1.50, 1);

-- Insert Tarif
INSERT INTO `tarif` (`nama_tarif`, `jenis_armada`, `nominal`, `satuan`, `status_aktif`) VALUES
('Tarif Sampah Rumah Tangga - Roda Tiga', 'Roda Tiga (Tossa)', 50000, 'ritase', 1),
('Tarif Sampah Komersial - Dump Truck', 'Dump Truck', 150000, 'ritase', 1),
('Tarif Sampah Volume Besar - Armroll', 'Armroll', 300000, 'ritase', 1);
