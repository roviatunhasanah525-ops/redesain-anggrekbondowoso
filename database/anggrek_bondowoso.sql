-- Database Anggrek Bondowoso
-- Import lewat phpMyAdmin (tab Import) atau jalankan langsung di tab SQL


-- ------------------------------------------------------------
-- Tabel admin (login memakai email, sesuai desain halaman Login)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `admin` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Email: admin@anggrekbondowoso.com | Password: admin123
INSERT INTO `admin` (`nama`, `email`, `password`) VALUES
('Administrator', 'admin@anggrekbondowoso.com', '$2y$10$HWMIipH/Opw5aWMiXM32d.WxDBluBqrup2Qjz8oGWeKEWSox18lGS');

-- ------------------------------------------------------------
-- Tabel produk
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `produk` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `deskripsi` text NOT NULL,
  `harga` decimal(12,2) NOT NULL DEFAULT '0.00',
  `status` enum('tersedia','tidak_tersedia') NOT NULL DEFAULT 'tersedia',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- Tabel media produk (satu produk bisa punya banyak gambar/video)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `produk_media` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `produk_id` int(11) NOT NULL,
  `file` varchar(255) NOT NULL,
  `tipe` enum('image','video') NOT NULL DEFAULT 'image',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `produk_id` (`produk_id`),
  CONSTRAINT `fk_media_produk` FOREIGN KEY (`produk_id`)
    REFERENCES `produk` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- Data contoh (tanpa gambar, gambar ditambah lewat dashboard admin)
-- ------------------------------------------------------------
INSERT INTO `produk` (`nama`, `deskripsi`, `harga`, `status`) VALUES
('Airy Peach', 'ID Anggrek: Airy Peach\nTinggi Plant: ± 30–50 cm\nJenis: Anggrek\nDiameter Pot: -\nJumlah Plant: 3 batang\nSpike: -', 10000000, 'tersedia'),
('Purple Dream', 'ID Anggrek: Purple Dream\nTinggi Plant: ± 30–50 cm\nJenis: Anggrek\nDiameter Pot: -\nJumlah Plant: 2 batang\nSpike: -', 8500000, 'tersedia'),
('Pink Blossom', 'ID Anggrek: Pink Blossom\nTinggi Plant: ± 30–50 cm\nJenis: Anggrek\nDiameter Pot: -\nJumlah Plant: 3 batang\nSpike: -', 9000000, 'tersedia'),
('White Pearl', 'ID Anggrek: White Pearl\nTinggi Plant: ± 30–50 cm\nJenis: Anggrek\nDiameter Pot: -\nJumlah Plant: 1 batang\nSpike: -', 7500000, 'tidak_tersedia');
