-- Membuat database kedai_kopi_db beserta empat tabel dan data awal

CREATE DATABASE IF NOT EXISTS `kedai_kopi_db`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `kedai_kopi_db`;

-- Tabel kategori menu
CREATE TABLE IF NOT EXISTS `kategori` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `nama_kategori` VARCHAR(100) NOT NULL,
  `deskripsi` VARCHAR(200) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel daftar menu yang terhubung ke tabel kategori
CREATE TABLE IF NOT EXISTS `menu` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `id_kategori` INT(11) NOT NULL,
  `nama_menu` VARCHAR(100) NOT NULL,
  `harga` INT(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_menu_kategori` (`id_kategori`),
  CONSTRAINT `fk_menu_kategori`
    FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id`)
    ON DELETE CASCADE
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel data pelanggan kedai kopi
CREATE TABLE IF NOT EXISTS `pelanggan` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `nama_pelanggan` VARCHAR(100) NOT NULL,
  `no_hp` VARCHAR(30) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel pesanan yang terhubung ke tabel menu dan pelanggan
CREATE TABLE IF NOT EXISTS `pesanan` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `id_menu` INT(11) NOT NULL,
  `id_pelanggan` INT(11) NOT NULL,
  `jumlah` INT(11) NOT NULL,
  `tanggal_pesan` DATE NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_pesanan_menu` (`id_menu`),
  KEY `fk_pesanan_pelanggan` (`id_pelanggan`),
  CONSTRAINT `fk_pesanan_menu`
    FOREIGN KEY (`id_menu`) REFERENCES `menu` (`id`)
    ON DELETE CASCADE
    ON UPDATE CASCADE,
  CONSTRAINT `fk_pesanan_pelanggan`
    FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id`)
    ON DELETE CASCADE
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Data awal untuk tabel kategori
INSERT INTO `kategori` (`id`, `nama_kategori`, `deskripsi`) VALUES
(1, 'Espresso Based', 'Minuman kopi berbasis espresso'),
(2, 'Manual Brew', 'Seduhan kopi manual dengan metode pour over'),
(3, 'Non-Kopi', 'Minuman teh, cokelat, dan matcha'),
(4, 'Pastry', 'Roti dan kue pendamping kopi');

-- Data awal untuk tabel menu
INSERT INTO `menu` (`id`, `id_kategori`, `nama_menu`, `harga`) VALUES
(1, 1, 'Caffe Latte', 28000),
(2, 1, 'Americano', 22000),
(3, 2, 'V60 Arabika Gayo', 30000),
(4, 3, 'Matcha Latte', 29000),
(5, 4, 'Butter Croissant', 24000);

-- Data awal untuk tabel pelanggan
INSERT INTO `pelanggan` (`id`, `nama_pelanggan`, `no_hp`) VALUES
(1, 'Raka Pratama', '081234567890'),
(2, 'Nadia Putri', '085612345678'),
(3, 'Dimas Saputra', '087898765432');

-- Data awal untuk tabel pesanan
INSERT INTO `pesanan` (`id`, `id_menu`, `id_pelanggan`, `jumlah`, `tanggal_pesan`) VALUES
(1, 1, 1, 2, '2026-12-01'),
(2, 3, 2, 1, '2026-12-02'),
(3, 5, 1, 3, '2026-12-03'),
(4, 4, 3, 2, '2026-12-04');
