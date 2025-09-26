<?php
session_start();
require_once 'database.php';

// Hanya proses jika request method adalah POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit();
}

// Ambil data dari form
$nama_pelanggan = $_POST['nama_pelanggan'] ?? '';
$nomor_telepon = $_POST['nomor_telepon'] ?? '';
$alamat_pengiriman = $_POST['alamat_pengiriman'] ?? '';
$produk = $_POST['produk'] ?? '';
$metode_pembayaran = $_POST['metode_pembayaran'] ?? '';
$setuju_syarat = isset($_POST['setuju_syarat']) ? 'ya' : 'tidak';
$catatan = $_POST['catatan'] ?? '';

// Validasi sederhana
if (empty($nama_pelanggan) || empty($nomor_telepon) || empty($alamat_pengiriman) || empty($produk) || empty($metode_pembayaran)) {
    $_SESSION['message'] = "Semua field wajib (selain catatan) harus diisi!";
    $_SESSION['message_type'] = "error";
    header("Location: pesan.php");
    exit();
}

if ($setuju_syarat !== 'ya') {
    $_SESSION['message'] = "Anda harus menyetujui syarat dan ketentuan untuk melanjutkan.";
    $_SESSION['message_type'] = "error";
    header("Location: pesan.php");
    exit();
}

// Gunakan Prepared Statements untuk mencegah SQL Injection
$sql = "INSERT INTO pesanan (nama_pelanggan, nomor_telepon, alamat_pengiriman, produk, metode_pembayaran, setuju_syarat, catatan) VALUES (?, ?, ?, ?, ?, ?, ?)";
$stmt = $mysqli->prepare($sql);

if ($stmt === false) {
    die("Error preparing statement: " . $mysqli->error);
}

// Bind parameter ke statement
// s = string
$stmt->bind_param("sssssss", $nama_pelanggan, $nomor_telepon, $alamat_pengiriman, $produk, $metode_pembayaran, $setuju_syarat, $catatan);

// Eksekusi statement dan cek hasilnya
if ($stmt->execute()) {
    $_SESSION['message'] = "Pesanan Anda berhasil dikirim! Kami akan segera menghubungi Anda.";
    $_SESSION['message_type'] = "success";
} else {
    $_SESSION['message'] = "Terjadi kesalahan saat menyimpan pesanan: " . $stmt->error;
    $_SESSION['message_type'] = "error";
}

// Tutup statement dan koneksi
$stmt->close();
$mysqli->close();

// Redirect kembali ke halaman form dengan pesan notifikasi
header("Location: pesan.php");
exit();
?>