-- Database aplikasi Bengkel (import lewat phpMyAdmin)
CREATE DATABASE IF NOT EXISTS bengkel CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bengkel;

DROP TABLE IF EXISTS servis;
DROP TABLE IF EXISTS kendaraan;
DROP TABLE IF EXISTS pelanggan;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  username VARCHAR(30) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE pelanggan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  no_hp VARCHAR(20) NOT NULL,
  alamat TEXT NOT NULL
) ENGINE=InnoDB;

CREATE TABLE kendaraan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  pelanggan_id INT NOT NULL,
  plat_nomor VARCHAR(15) NOT NULL UNIQUE,
  merk VARCHAR(50) NOT NULL,
  tipe VARCHAR(50) NOT NULL,
  tahun SMALLINT NOT NULL,
  foto VARCHAR(100) DEFAULT NULL,
  CONSTRAINT fk_kendaraan_pelanggan FOREIGN KEY (pelanggan_id)
    REFERENCES pelanggan(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE servis (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kendaraan_id INT NOT NULL,
  tanggal_servis DATE NOT NULL,
  keluhan TEXT NOT NULL,
  biaya INT UNSIGNED NOT NULL DEFAULT 0,
  status ENUM('Menunggu','Dikerjakan','Selesai') NOT NULL DEFAULT 'Menunggu',
  CONSTRAINT fk_servis_kendaraan FOREIGN KEY (kendaraan_id)
    REFERENCES kendaraan(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Data contoh (user admin dibuat lewat setup.php supaya password ter-hash)
INSERT INTO pelanggan (nama, no_hp, alamat) VALUES
('Budi Santoso', '081234567801', 'Jl. Merdeka No. 12, Pamulang'),
('Siti Rahayu', '081234567802', 'Jl. Cempaka No. 5, Ciputat'),
('Andi Wijaya', '081234567803', 'Perumahan Griya Asri Blok C3, Serpong'),
('Dewi Lestari', '081234567804', 'Jl. Melati No. 21, Pondok Aren'),
('Rudi Hartono', '081234567805', 'Jl. Kenanga No. 8, Pamulang');

INSERT INTO kendaraan (pelanggan_id, plat_nomor, merk, tipe, tahun) VALUES
(1, 'B 3456 KLM', 'Honda', 'Beat', 2020),
(2, 'B 6721 TQ', 'Yamaha', 'NMAX', 2021),
(3, 'B 1987 UXA', 'Honda', 'Vario 150', 2019),
(4, 'B 4412 RDF', 'Suzuki', 'Satria F150', 2018),
(5, 'B 8890 SKN', 'Yamaha', 'Mio M3', 2022),
(1, 'B 2201 PLO', 'Honda', 'Scoopy', 2023);

INSERT INTO servis (kendaraan_id, tanggal_servis, keluhan, biaya, status) VALUES
(1, '2026-11-03', 'Ganti oli mesin dan cek rem', 85000, 'Selesai'),
(2, '2026-11-10', 'Ganti kampas rem depan dan belakang', 180000, 'Selesai'),
(3, '2026-11-18', 'Mesin brebet saat digas', 250000, 'Selesai'),
(4, '2026-11-25', 'Ganti rantai dan gir', 320000, 'Selesai'),
(5, '2026-12-01', 'Servis rutin dan ganti busi', 110000, 'Selesai'),
(6, '2026-12-03', 'Lampu depan mati', 60000, 'Dikerjakan'),
(2, '2026-12-05', 'Ganti ban belakang', 275000, 'Dikerjakan'),
(1, '2026-12-06', 'Rem blong', 0, 'Menunggu');
