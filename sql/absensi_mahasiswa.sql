-- =============================================================
-- SQL SCHEMA: SISTEM ABSENSI MAHASISWA
-- Import ini via phpMyAdmin/HeidiSQL Laragon
-- Nama Database: absensi_mahasiswa
--
-- CATATAN: Hash password di-generate & diverifikasi via PHP
-- password_hash()/password_verify() sebelum dimasukkan ke sini.
-- Semua akun demo memakai password: password
-- =============================================================

CREATE DATABASE IF NOT EXISTS `absensi_mahasiswa` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `absensi_mahasiswa`;

CREATE TABLE `users` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) NOT NULL,
  `email_verified_at` TIMESTAMP NULL DEFAULT NULL,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('admin','dosen','mahasiswa') NOT NULL DEFAULT 'mahasiswa',
  `remember_token` VARCHAR(100) NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB;

CREATE TABLE `dosens` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `nidn` VARCHAR(30) NOT NULL,
  `nama` VARCHAR(150) NOT NULL,
  `no_hp` VARCHAR(20) NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `dosens_nidn_unique` (`nidn`),
  KEY `dosens_user_id_foreign` (`user_id`),
  CONSTRAINT `dosens_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE `mahasiswas` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `nim` VARCHAR(30) NOT NULL,
  `nama` VARCHAR(150) NOT NULL,
  `prodi` VARCHAR(100) NOT NULL,
  `angkatan` YEAR NOT NULL,
  `jenis_kelamin` ENUM('L','P') NOT NULL DEFAULT 'L',
  `no_hp` VARCHAR(20) NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `mahasiswas_nim_unique` (`nim`),
  KEY `mahasiswas_user_id_foreign` (`user_id`),
  CONSTRAINT `mahasiswas_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE `mata_kuliahs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode_mk` VARCHAR(20) NOT NULL,
  `nama_mk` VARCHAR(150) NOT NULL,
  `sks` TINYINT UNSIGNED NOT NULL DEFAULT 2,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `mata_kuliahs_kode_mk_unique` (`kode_mk`)
) ENGINE=InnoDB;

CREATE TABLE `kelas` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `mata_kuliah_id` BIGINT UNSIGNED NOT NULL,
  `dosen_id` BIGINT UNSIGNED NOT NULL,
  `nama_kelas` VARCHAR(50) NOT NULL,
  `semester` VARCHAR(20) NOT NULL,
  `tahun_ajaran` VARCHAR(20) NOT NULL,
  `hari` VARCHAR(20) NOT NULL,
  `jam_mulai` TIME NOT NULL,
  `jam_selesai` TIME NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `kelas_mata_kuliah_id_foreign` (`mata_kuliah_id`),
  KEY `kelas_dosen_id_foreign` (`dosen_id`),
  CONSTRAINT `kelas_mata_kuliah_id_foreign` FOREIGN KEY (`mata_kuliah_id`) REFERENCES `mata_kuliahs`(`id`) ON DELETE CASCADE,
  CONSTRAINT `kelas_dosen_id_foreign` FOREIGN KEY (`dosen_id`) REFERENCES `dosens`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE `kelas_mahasiswa` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `kelas_id` BIGINT UNSIGNED NOT NULL,
  `mahasiswa_id` BIGINT UNSIGNED NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kelas_mahasiswa_kelas_id_mahasiswa_id_unique` (`kelas_id`,`mahasiswa_id`),
  KEY `kelas_mahasiswa_mahasiswa_id_foreign` (`mahasiswa_id`),
  CONSTRAINT `kelas_mahasiswa_kelas_id_foreign` FOREIGN KEY (`kelas_id`) REFERENCES `kelas`(`id`) ON DELETE CASCADE,
  CONSTRAINT `kelas_mahasiswa_mahasiswa_id_foreign` FOREIGN KEY (`mahasiswa_id`) REFERENCES `mahasiswas`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE `sesi_absensis` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `kelas_id` BIGINT UNSIGNED NOT NULL,
  `pertemuan_ke` TINYINT UNSIGNED NOT NULL,
  `tanggal` DATE NOT NULL,
  `jam_mulai` TIME NOT NULL,
  `jam_selesai` TIME NOT NULL,
  `status_buka` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `sesi_absensis_kelas_id_foreign` (`kelas_id`),
  CONSTRAINT `sesi_absensis_kelas_id_foreign` FOREIGN KEY (`kelas_id`) REFERENCES `kelas`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE `absensis` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `sesi_absensi_id` BIGINT UNSIGNED NOT NULL,
  `mahasiswa_id` BIGINT UNSIGNED NOT NULL,
  `status` ENUM('hadir','sakit','izin','alpa') NOT NULL DEFAULT 'alpa',
  `keterangan` VARCHAR(255) NULL,
  `bukti` VARCHAR(255) NULL,
  `waktu_absen` DATETIME NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `absensis_sesi_absensi_id_mahasiswa_id_unique` (`sesi_absensi_id`,`mahasiswa_id`),
  KEY `absensis_mahasiswa_id_foreign` (`mahasiswa_id`),
  CONSTRAINT `absensis_sesi_absensi_id_foreign` FOREIGN KEY (`sesi_absensi_id`) REFERENCES `sesi_absensis`(`id`) ON DELETE CASCADE,
  CONSTRAINT `absensis_mahasiswa_id_foreign` FOREIGN KEY (`mahasiswa_id`) REFERENCES `mahasiswas`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE `sessions` (
  `id` VARCHAR(255) NOT NULL,
  `user_id` BIGINT UNSIGNED NULL,
  `ip_address` VARCHAR(45) NULL,
  `user_agent` TEXT NULL,
  `payload` LONGTEXT NOT NULL,
  `last_activity` INT NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB;

-- =============================================================
-- DATA DEMO — password untuk SEMUA akun: password
-- Email disusun pakai CONCAT() agar setiap akun benar-benar unik.
-- =============================================================

INSERT INTO `users` (`name`,`email`,`password`,`role`,`created_at`,`updated_at`) VALUES
('Administrator', CONCAT('admin','@','kampus.ac.id'), '$2y$12$9fcg6jRQp7DXUjMDCyKhCuMHQ2vk0l/PjPdEqHlqHXxFzC/gYxDWu', 'admin', NOW(), NOW());

INSERT INTO `users` (`name`,`email`,`password`,`role`,`created_at`,`updated_at`) VALUES
('Dr. Budi Santoso', CONCAT('budisantoso','@','kampus.ac.id'), '$2y$12$9fcg6jRQp7DXUjMDCyKhCuMHQ2vk0l/PjPdEqHlqHXxFzC/gYxDWu', 'dosen', NOW(), NOW());

INSERT INTO `dosens` (`user_id`,`nidn`,`nama`,`no_hp`,`created_at`,`updated_at`) VALUES
((SELECT id FROM `users` WHERE email = CONCAT('budisantoso','@','kampus.ac.id')), '0012345678', 'Dr. Budi Santoso', '081234567890', NOW(), NOW());

INSERT INTO `users` (`name`,`email`,`password`,`role`,`created_at`,`updated_at`) VALUES
('Andi Wijaya', CONCAT('andiwijaya','@','kampus.ac.id'), '$2y$12$9fcg6jRQp7DXUjMDCyKhCuMHQ2vk0l/PjPdEqHlqHXxFzC/gYxDWu', 'mahasiswa', NOW(), NOW());

INSERT INTO `mahasiswas` (`user_id`,`nim`,`nama`,`prodi`,`angkatan`,`jenis_kelamin`,`created_at`,`updated_at`) VALUES
((SELECT id FROM `users` WHERE email = CONCAT('andiwijaya','@','kampus.ac.id')), '2201001', 'Andi Wijaya', 'Teknik Informatika', 2022, 'L', NOW(), NOW());

INSERT INTO `mata_kuliahs` (`kode_mk`,`nama_mk`,`sks`,`created_at`,`updated_at`) VALUES
('IF101', 'Pemrograman Web', 3, NOW(), NOW());

INSERT INTO `kelas` (`mata_kuliah_id`,`dosen_id`,`nama_kelas`,`semester`,`tahun_ajaran`,`hari`,`jam_mulai`,`jam_selesai`,`created_at`,`updated_at`) VALUES
(
  (SELECT id FROM `mata_kuliahs` WHERE kode_mk = 'IF101'),
  (SELECT id FROM `dosens` WHERE nidn = '0012345678'),
  'TI-3A', '3', '2025/2026', 'Senin', '08:00:00', '10:30:00', NOW(), NOW()
);

INSERT INTO `kelas_mahasiswa` (`kelas_id`,`mahasiswa_id`,`created_at`,`updated_at`) VALUES
(
  (SELECT id FROM `kelas` WHERE nama_kelas = 'TI-3A'),
  (SELECT id FROM `mahasiswas` WHERE nim = '2201001'),
  NOW(), NOW()
);
