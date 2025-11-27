CREATE DATABASE IF NOT EXISTS kitchen;
USE kitchen;

CREATE TABLE IF NOT EXISTS `menu` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_menu` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `pelanggan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_pelanggan` varchar(100) NOT NULL,
  `kontak` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `pesanan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_menu` int(11) NOT NULL,
  `id_pelanggan` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_menu` (`id_menu`),
  KEY `fk_pelanggan` (`id_pelanggan`),
  CONSTRAINT `fk_menu` FOREIGN KEY (`id_menu`) REFERENCES `menu` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_pelanggan` FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `menu` (`id`, `nama_menu`) VALUES
(1, 'Nasi Goreng Spesial'),
(2, 'Ayam Bakar Madu'),
(3, 'Es Teh Manis'),
(4, 'Jus Alpukat');

INSERT INTO `pelanggan` (`id`, `nama_pelanggan`, `kontak`) VALUES
(1, 'Budi Santoso', '081234567890'),
(2, 'Siti Aminah', '089876543210'),
(3, 'Rudi Hermawan', '085555555555');

INSERT INTO `pesanan` (`id`, `id_menu`, `id_pelanggan`, `jumlah`) VALUES
(1, 1, 1, 2),
(2, 3, 1, 2),
(3, 2, 2, 1),
(4, 4, 3, 1);
