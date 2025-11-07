<?php
session_start();
include '../config/koneksi.php';

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Steganografi | Brankas Aman</title>
    <link rel="stylesheet" href="../style/stegano.css">
</head>
<body>
    <div class="container">
        <?php include '../header.php'; ?>

        <section class="stegano-section">
            <h2>🖼️ Fitur Steganografi</h2>
            <p class="desc">
                Sembunyikan pesan rahasia di dalam gambar atau baca pesan tersembunyi dari gambar.
            </p>

            <div class="stegano-grid">
                <div class="stegano-card">
                    <h3>🔏 Sisipkan Pesan</h3>
                    <p>Masukkan pesan dan gambar. Sistem akan menyisipkan pesan ke dalam gambar menggunakan metode LSB dan enkripsi AES.</p>
                    <a href="stegano_encode.php" class="btn">Mulai Encode</a>
                </div>

                <div class="stegano-card">
                    <h3>🔍 Baca Pesan</h3>
                    <p>Unggah gambar yang telah berisi pesan tersembunyi untuk menampilkan isi pesannya.</p>
                    <a href="stegano_decode.php" class="btn">Mulai Decode</a>
                </div>
            </div>
        </section>
    </div>
</body>
</html>
