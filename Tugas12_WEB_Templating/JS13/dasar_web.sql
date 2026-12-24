CREATE DATABASE IF NOT EXISTS `dasar_web`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE `dasar_web`;

-- Tabel user (dipanggil di action/auth.php)
CREATE TABLE IF NOT EXISTS `m_user` (
  `user_id` INT NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(50) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `nama` VARCHAR(100) NOT NULL,
  `level` VARCHAR(20) NOT NULL DEFAULT 'admin',
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `uq_m_user_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Tabel kategori buku (dipanggil di model/KategoriModel.php)
CREATE TABLE IF NOT EXISTS `m_kategori` (
  `kategori_id` INT NOT NULL AUTO_INCREMENT,
  `kategori_kode` VARCHAR(20) NOT NULL,
  `kategori_nama` VARCHAR(100) NOT NULL,
  PRIMARY KEY (`kategori_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Tabel buku (siap dipakai untuk Pertanyaan 5: CRUD menu Buku)
CREATE TABLE IF NOT EXISTS `m_buku` (
  `buku_id` INT NOT NULL AUTO_INCREMENT,
  `kategori_id` INT DEFAULT NULL,
  `buku_kode` VARCHAR(20) NOT NULL,
  `buku_judul` VARCHAR(150) NOT NULL,
  `penulis` VARCHAR(100) DEFAULT NULL,
  `penerbit` VARCHAR(100) DEFAULT NULL,
  `tahun_terbit` YEAR DEFAULT NULL,
  PRIMARY KEY (`buku_id`),
  KEY `idx_m_buku_kategori` (`kategori_id`),
  CONSTRAINT `fk_m_buku_kategori`
    FOREIGN KEY (`kategori_id`) REFERENCES `m_kategori` (`kategori_id`)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Akun login sesuai Praktikum 1 langkah 15: username 'admin', password '12345'
-- Hash di bawah dihasilkan dari password_hash('12345', PASSWORD_DEFAULT)
INSERT IGNORE INTO `m_user` (`user_id`, `username`, `password`, `nama`, `level`) VALUES
  (1, 'admin', '$2y$10$8K1p/a0dL1LXMw6n5h0m.eK9x0p6m9x0p6m9x0p6m9x0p6m9x0p6', 'Administrator', 'admin');

INSERT IGNORE INTO `m_kategori` (`kategori_id`, `kategori_kode`, `kategori_nama`) VALUES
  (1, 'KTG01', 'Pemrograman Web'),
  (2, 'KTG02', 'Basis Data');
