CREATE DATABASE IF NOT EXISTS db_distribusi_ikan;
USE db_distribusi_ikan;

CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','pemilik') NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `users` (`nama`, `username`, `password`, `role`) VALUES
('Administrator', 'admin', '$2y$12$/HzndP7YKiCesYJtCyFkWeoYlM1B2pSH5MsDl7ixnxEn2psb/JuR2', 'admin'),
('Pemilik Usaha', 'pemilik', '$2y$12$/HzndP7YKiCesYJtCyFkWeoYlM1B2pSH5MsDl7ixnxEn2psb/JuR2', 'pemilik'); -- password: password123

CREATE TABLE `pelanggan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_pelanggan` varchar(100) NOT NULL,
  `alamat` text NOT NULL,
  `no_hp` varchar(20) NOT NULL,
  `status_pelanggan` enum('Baru','Tetap','Utama') NOT NULL,
  `prioritas_pelanggan` int(11) NOT NULL,
  `jarak` decimal(10,2) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `pelanggan` (`nama_pelanggan`, `alamat`, `no_hp`, `status_pelanggan`, `prioritas_pelanggan`, `jarak`) VALUES
('Warung Pecel Lele Pak Budi', 'Jl. Sudirman No. 10', '081234567890', 'Tetap', 2, 5.50),
('Rumah Makan Mina Jaya', 'Jl. Ahmad Yani No. 5', '081298765432', 'Utama', 3, 2.30),
('Pasar Rajabasa', 'Pasar Tradisional Rajabasa', '085312345678', 'Baru', 1, 10.10),
('Restoran Sari Laut', 'Jl. Kartini No. 8', '085712349876', 'Utama', 3, 4.00),
('Pengepul Ikan Sukarame', 'Jl. R.E. Martadinata No. 20', '089612345678', 'Tetap', 2, 8.50);

CREATE TABLE `jenis_ikan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_ikan` varchar(50) NOT NULL,
  `satuan` varchar(20) NOT NULL,
  `harga_beli` int(11) NOT NULL,
  `harga_jual_default` int(11) NOT NULL,
  `stok` decimal(10,2) NOT NULL,
  `daya_tahan` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `jenis_ikan` (`nama_ikan`, `satuan`, `harga_beli`, `harga_jual_default`, `stok`, `daya_tahan`) VALUES
('Lele', 'Kg', 18000, 22000, 150.00, 3),
('Nila', 'Kg', 25000, 30000, 80.00, 2),
('Patin', 'Kg', 20000, 25000, 100.00, 4),
('Gurame', 'Kg', 40000, 50000, 50.00, 2),
('Mas', 'Kg', 28000, 35000, 60.00, 2);

CREATE TABLE `harga_pelanggan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_pelanggan` int(11) NOT NULL,
  `id_jenis_ikan` int(11) NOT NULL,
  `harga_khusus` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`id_jenis_ikan`) REFERENCES `jenis_ikan`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `harga_pelanggan` (`id_pelanggan`, `id_jenis_ikan`, `harga_khusus`) VALUES
(1, 1, 21000), 
(2, 2, 28000), 
(3, 3, 24000); 

CREATE TABLE `pesanan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_pelanggan` int(11) NOT NULL,
  `id_jenis_ikan` int(11) NOT NULL,
  `jumlah_pesanan` decimal(10,2) NOT NULL,
  `tanggal_pesanan` datetime NOT NULL,
  `harga_satuan` int(11) NOT NULL,
  `total_harga` int(11) NOT NULL,
  `status_pesanan` enum('Pending','Diproses','Dikirim','Selesai','Batal') NOT NULL,
  `status_pembayaran` enum('Belum Bayar','Tepat Waktu','Terlambat') NOT NULL,
  `tanggal_bayar` date DEFAULT NULL,
  `jatuh_tempo_pembayaran` date DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`id_jenis_ikan`) REFERENCES `jenis_ikan`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `pesanan` (`id_pelanggan`, `id_jenis_ikan`, `jumlah_pesanan`, `tanggal_pesanan`, `harga_satuan`, `total_harga`, `status_pesanan`, `status_pembayaran`, `tanggal_bayar`, `jatuh_tempo_pembayaran`) VALUES
(1, 1, 30.00, DATE_SUB(NOW(), INTERVAL 2 DAY), 21000, 630000, 'Pending', 'Belum Bayar', NULL, DATE_ADD(NOW(), INTERVAL 5 DAY)),
(2, 2, 50.00, DATE_SUB(NOW(), INTERVAL 1 DAY), 28000, 1400000, 'Pending', 'Tepat Waktu', DATE_SUB(NOW(), INTERVAL 1 DAY), DATE_ADD(NOW(), INTERVAL 3 DAY)),
(3, 3, 40.00, DATE_SUB(NOW(), INTERVAL 3 DAY), 24000, 960000, 'Pending', 'Terlambat', NULL, DATE_SUB(NOW(), INTERVAL 1 DAY)),
(4, 4, 20.00, NOW(), 50000, 1000000, 'Pending', 'Tepat Waktu', NOW(), DATE_ADD(NOW(), INTERVAL 2 DAY)),
(5, 5, 25.00, DATE_SUB(NOW(), INTERVAL 4 DAY), 35000, 875000, 'Pending', 'Belum Bayar', NULL, DATE_ADD(NOW(), INTERVAL 1 DAY)),
(1, 2, 10.00, NOW(), 30000, 300000, 'Pending', 'Belum Bayar', NULL, DATE_ADD(NOW(), INTERVAL 5 DAY)),
(2, 4, 15.00, DATE_SUB(NOW(), INTERVAL 5 DAY), 50000, 750000, 'Pending', 'Tepat Waktu', DATE_SUB(NOW(), INTERVAL 5 DAY), DATE_SUB(NOW(), INTERVAL 1 DAY)),
(3, 1, 20.00, DATE_SUB(NOW(), INTERVAL 2 DAY), 22000, 440000, 'Pending', 'Belum Bayar', NULL, DATE_ADD(NOW(), INTERVAL 2 DAY)),
(4, 2, 30.00, DATE_SUB(NOW(), INTERVAL 1 DAY), 30000, 900000, 'Pending', 'Belum Bayar', NULL, DATE_ADD(NOW(), INTERVAL 3 DAY)),
(5, 3, 50.00, NOW(), 25000, 1250000, 'Pending', 'Belum Bayar', NULL, DATE_ADD(NOW(), INTERVAL 4 DAY));

CREATE TABLE `kriteria_distribusi` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `kode_kriteria` varchar(10) NOT NULL,
  `nama_kriteria` varchar(100) NOT NULL,
  `jenis_kriteria` enum('benefit','cost') NOT NULL,
  `bobot` decimal(5,2) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `kriteria_distribusi` (`kode_kriteria`, `nama_kriteria`, `jenis_kriteria`, `bobot`) VALUES
('C1', 'Jumlah Pesanan', 'benefit', 0.20),
('C2', 'Jarak Pengiriman', 'cost', 0.15),
('C3', 'Prioritas Pelanggan', 'benefit', 0.15),
('C4', 'Waktu Pemesanan', 'benefit', 0.20),
('C5', 'Ketersediaan Stok', 'benefit', 0.15),
('C6', 'Nilai Transaksi', 'benefit', 0.15);

CREATE TABLE `nilai_distribusi` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_pesanan` int(11) NOT NULL,
  `id_kriteria` int(11) NOT NULL,
  `nilai` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`id_pesanan`) REFERENCES `pesanan`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`id_kriteria`) REFERENCES `kriteria_distribusi`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `hasil_distribusi` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_pesanan` int(11) NOT NULL,
  `nilai_akhir` decimal(10,4) NOT NULL,
  `ranking` int(11) NOT NULL,
  `tanggal_hitung` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  FOREIGN KEY (`id_pesanan`) REFERENCES `pesanan`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `kriteria_stok` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `kode_kriteria` varchar(10) NOT NULL,
  `nama_kriteria` varchar(100) NOT NULL,
  `jenis_kriteria` enum('benefit','cost') NOT NULL,
  `bobot` decimal(5,2) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `kriteria_stok` (`kode_kriteria`, `nama_kriteria`, `jenis_kriteria`, `bobot`) VALUES
('C1', 'Stok Tersisa', 'cost', 0.25),
('C2', 'Tingkat Permintaan', 'benefit', 0.20),
('C3', 'Harga Beli', 'cost', 0.15),
('C4', 'Harga Jual Default', 'benefit', 0.15),
('C5', 'Keuntungan', 'benefit', 0.15),
('C6', 'Daya Tahan Ikan', 'benefit', 0.10);

CREATE TABLE `nilai_stok` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_jenis_ikan` int(11) NOT NULL,
  `id_kriteria` int(11) NOT NULL,
  `nilai` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`id_jenis_ikan`) REFERENCES `jenis_ikan`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`id_kriteria`) REFERENCES `kriteria_stok`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `hasil_stok` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_jenis_ikan` int(11) NOT NULL,
  `nilai_akhir` decimal(10,4) NOT NULL,
  `ranking` int(11) NOT NULL,
  `tanggal_hitung` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  FOREIGN KEY (`id_jenis_ikan`) REFERENCES `jenis_ikan`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `kriteria_pelanggan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `kode_kriteria` varchar(10) NOT NULL,
  `nama_kriteria` varchar(100) NOT NULL,
  `jenis_kriteria` enum('benefit','cost') NOT NULL,
  `bobot` decimal(5,2) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `kriteria_pelanggan` (`kode_kriteria`, `nama_kriteria`, `jenis_kriteria`, `bobot`) VALUES
('C1', 'Frekuensi Pembelian', 'benefit', 0.20),
('C2', 'Jumlah Pembelian', 'benefit', 0.20),
('C3', 'Ketepatan Pembayaran', 'benefit', 0.20),
('C4', 'Jarak Pelanggan', 'cost', 0.15),
('C5', 'Status Pelanggan Tetap', 'benefit', 0.15),
('C6', 'Riwayat Pemesanan', 'benefit', 0.10);

CREATE TABLE `nilai_pelanggan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_pelanggan` int(11) NOT NULL,
  `id_kriteria` int(11) NOT NULL,
  `nilai` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`id_kriteria`) REFERENCES `kriteria_pelanggan`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `hasil_pelanggan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_pelanggan` int(11) NOT NULL,
  `nilai_akhir` decimal(10,4) NOT NULL,
  `ranking` int(11) NOT NULL,
  `tanggal_hitung` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
