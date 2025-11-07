<?php
session_start();
include 'stegano_function.php'; // pastikan GD & fungsi AES + LSB sudah ada

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

$key = "stego_secret_key123";

if (isset($_POST['encode'])) {
    $message = $_POST['message'];
    $image = $_FILES['image'];

    if ($image['error'] === UPLOAD_ERR_OK) {
        $tmp = $image['tmp_name'];
        $image_name = basename($image['name']); // nama asli file
        $encoded_img = tempnam(sys_get_temp_dir(), 'stego_'); // file sementara

        // Encode pesan ke gambar (menggunakan LSB + AES)
        lsbEncode($tmp, $encoded_img, $message, $key);

        // Kirim header untuk download langsung
        header('Content-Description: File Transfer');
        header('Content-Type: image/png');
        header('Content-Disposition: attachment; filename="' . $image_name . '"');
        header('Content-Length: ' . filesize($encoded_img));

        // Baca file dan kirim ke browser
        readfile($encoded_img);

        // Hapus file sementara
        unlink($encoded_img);
        exit;
    } else {
        die("❌ Gagal membaca file gambar.");
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Encode Steganografi</title>
    <link rel="stylesheet" href="../style/stegano.css">
</head>
<body>
<div class="container">
    <?php include '../header.php'; ?>

    <section class="stegano-section">
        <h2>🖼️ Steganografi - Encode</h2>
        <div class="stegano-card">
            <form method="POST" enctype="multipart/form-data">
                <label>Gambar (PNG):</label>
                <input type="file" name="image" accept=".png" required>

                <label>Pesan Rahasia:</label>
                <textarea name="message" rows="4" placeholder="Tulis pesan rahasia..." required></textarea>

                <button type="submit" name="encode" class="btn">Encode & Download</button>
            </form>
        </div>
    </section>
</div>
</body>
</html>
