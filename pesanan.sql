-- Perintah SQL untuk membuat database jika belum ada
CREATE DATABASE IF NOT EXISTS toko_buah;

-- Menggunakan database toko_buah
USE toko_buah;

-- Perintah SQL untuk membuat tabel 'pesanan'
CREATE TABLE `pesanan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_pelanggan` varchar(255) NOT NULL,
  `nomor_telepon` varchar(20) NOT NULL,
  `alamat_pengiriman` text NOT NULL,
  `produk` varchar(100) NOT NULL,
  `metode_pembayaran` varchar(50) NOT NULL,
  `setuju_syarat` varchar(5) NOT NULL,
  `catatan` text DEFAULT NULL,
  `tanggal_pesanan` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;