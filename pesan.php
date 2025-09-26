<?php
session_start();
require_once 'Form.php';

// Daftar produk dari website Anda
$produk_buah = [
    "Jeruk" => "Jeruk", "Apel" => "Apel", "Pir" => "Pir", "Alpukat" => "Alpukat",
    "Mangga" => "Mangga", "Stroberi" => "Stroberi", "Pisang" => "Pisang", "Anggur" => "Anggur",
    "Kiwi" => "Kiwi", "Semangka" => "Semangka", "Nanas" => "Nanas", "Lemon" => "Lemon"
];

// Inisialisasi form
$form = new Form('proses_pesanan.php', 'POST');

// Menambahkan field ke form sesuai permintaan tugas
$form->addTextField('nama_pelanggan', 'Nama Lengkap Anda', true);
$form->addTextField('nomor_telepon', 'Nomor Telepon (WhatsApp)', true);
$form->addTextarea('alamat_pengiriman', 'Alamat Lengkap Pengiriman', 4, true);
$form->addDropdown('produk', 'Pilih Produk Buah', $produk_buah, true);
$form->addRadioGroup('metode_pembayaran', 'Metode Pembayaran', [
    'COD' => 'Cash on Delivery (COD)',
    'Transfer' => 'Transfer Bank',
], true);
$form->addCheckbox('setuju_syarat', 'Saya menyetujui syarat dan ketentuan.', 'ya', true);
$form->addTextarea('catatan', 'Catatan Tambahan (Opsional)');
$form->addSubmitButton('Kirim Pesanan');

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Buah - Toko Buah Nusantara</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Tambahan style khusus untuk halaman form */
        #form-section {
            padding-top: 120px;
            padding-bottom: 5rem;
            background-color: #f9f9f9;
        }
        .order-form {
            max-width: 600px;
            margin: 0 auto;
            background: #fff;
            padding: 2.5rem;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
        }
        .form-group { margin-bottom: 1.5rem; }
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #555;
        }
        .form-group input[type="text"],
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid var(--border-color);
            border-radius: 5px;
            font-family: var(--font-family);
            font-size: 1rem;
        }
        .radio-group .radio-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 400;
        }
        .checkbox-group {
            display: flex;
            align-items: center;
        }
        .checkbox-group input { margin-right: 0.75rem; width: 18px; height: 18px;}
        .checkbox-group label { margin-bottom: 0; font-weight: 400;}
        .btn-submit {
            width: 100%;
            padding: 0.8rem;
            background-color: var(--primary-color);
            color: var(--light-text-color);
            border: none;
            border-radius: var(--border-radius);
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        .btn-submit:hover { background-color: #588142; }
        .message {
            text-align: center;
            padding: 1rem;
            margin-bottom: 2rem;
            border-radius: 5px;
            max-width: 600px;
            margin: 0 auto 2rem auto;
        }
        .message.success { background-color: #d4edda; color: #155724; }
        .message.error { background-color: #f8d7da; color: #721c24; }
    </style>
</head>
<body>
    <header id="main-header" class="scrolled">
        <nav class="container">
            <a href="index.php" class="logo">
                <img src="images/Logo.png" alt="Logo Toko Buah Nusantara">
            </a>
            <ul>
                <li><a href="index.php#hero">Home</a></li>
                <li><a href="index.php#why-us">About Us</a></li>
                <li><a href="index.php#products">Products</a></li>
                <li><a href="index.php#contact">Contact Us</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <section id="form-section">
            <div class="container">
                <h2>Form Pemesanan Buah</h2>
                <?php
                // Tampilkan pesan notifikasi jika ada dari proses_pesanan.php
                if (isset($_SESSION['message'])) {
                    $message_type = $_SESSION['message_type'] ?? 'success';
                    echo "<div class='message {$message_type}'>{$_SESSION['message']}</div>";
                    unset($_SESSION['message']);
                    unset($_SESSION['message_type']);
                }
                
                // Render form yang sudah dibuat dengan Class Form
                $form->render();
                ?>
            </div>
        </section>
    </main>

    <footer>
        <p>© 2025 Toko Buah Nusantara.</p>
    </footer>
</body>
</html>