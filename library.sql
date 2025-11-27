CREATE DATABASE IF NOT EXISTS library;
USE library;

-- Tabel 1: Kategori (Master Data Tambahan agar pas 4 tabel)
CREATE TABLE IF NOT EXISTS `kategori` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_kategori` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel 2: Buku 
CREATE TABLE IF NOT EXISTS `buku` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `judul` varchar(200) NOT NULL,
  `penulis` varchar(100) NOT NULL,
  `penerbit` varchar(100) NOT NULL,
  `id_kategori` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_kategori` (`id_kategori`),
  CONSTRAINT `fk_kategori` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel 3: Anggota 
CREATE TABLE IF NOT EXISTS `anggota` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_anggota` varchar(100) NOT NULL,
  `nomor_telepon` varchar(20) NOT NULL,
  `alamat` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel 4: Peminjaman 
CREATE TABLE IF NOT EXISTS `peminjaman` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_anggota` int(11) NOT NULL,
  `id_buku` int(11) NOT NULL,
  `tanggal_pinjam` date NOT NULL,
  `tanggal_kembali` date DEFAULT NULL,
  `status` ENUM('Dipinjam', 'Kembali') NOT NULL DEFAULT 'Dipinjam',
  PRIMARY KEY (`id`),
  KEY `fk_anggota` (`id_anggota`),
  KEY `fk_buku` (`id_buku`),
  CONSTRAINT `fk_anggota` FOREIGN KEY (`id_anggota`) REFERENCES `anggota` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_buku` FOREIGN KEY (`id_buku`) REFERENCES `buku` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Dummy Data
INSERT INTO `kategori` (`nama_kategori`) VALUES ('Fiksi'), ('Sains'), ('Sejarah');
INSERT INTO `anggota` (`nama_anggota`, `nomor_telepon`, `alamat`) VALUES ('Ahmad Dani', '08123456789', 'Jl. Merdeka No 1');
INSERT INTO `buku` (`judul`, `penulis`, `penerbit`, `id_kategori`) VALUES ('Laskar Pelangi', 'Andrea Hirata', 'Bentang', 1), ('Fisika Dasar', 'Halliday', 'Erlangga', 2);
