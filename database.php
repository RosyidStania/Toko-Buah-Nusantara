<?php
// Konfigurasi Database
define('DB_HOST', 'localhost'); // Host database, biasanya 'localhost'
define('DB_USER', 'root');      // Username database Anda (default XAMPP: 'root')
define('DB_PASS', '');          // Password database Anda (default XAMPP: kosong)
define('DB_NAME', 'toko_buah'); // Nama database yang dibuat di langkah 1

// Membuat koneksi menggunakan MySQLi
$mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Cek koneksi
if ($mysqli->connect_error) {
    die("Koneksi ke database gagal: " . $mysqli->connect_error);
}
?>