<?php
session_start();
include '../config/koneksi.php';
include 'stegano_function.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

$key = "stego_secret_key123";
$message = "";

if (isset($_POST['decode'])) {
    $image = $_FILES['image'];

    if ($image['error'] === UPLOAD_ERR_OK) {
        $tmp = $image['tmp_name'];
        $message = lsbDecode($tmp, $key);
        if ($message === false) $message = "❌ Gagal decode pesan!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Decode Steganografi</title>
    <link rel="stylesheet" href="../style/stegano.css">
</head>
<body>
<div class="container">
    <?php include '../header.php'; ?>

    <section class="stegano">
        <h2>🖼️ Steganografi - Decode</h2>
        <div class="card">
            <form method="POST" enctype="multipart/form-data">
                <label>Gambar (PNG):</label>
                <input type="file" name="image" accept=".png" required>

                <button type="submit" name="decode" class="btn">Decode Pesan</button>
            </form>
            <?php if ($message) echo "<p class='result'>Pesan Rahasia: <strong>$message</strong></p>"; ?>
        </div>
    </section>
</div>
</body>
</html>
