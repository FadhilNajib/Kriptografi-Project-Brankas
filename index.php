<?php
session_start();
include 'config/koneksi.php';

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT username, email FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Brankas Aman</title>
    <link rel="stylesheet" href="style/dash.css">
</head>
<body>
    <div class="container">
        <nav class="navbar">
            <h2 class="logo">🔐 Brankas Aman</h2>
            <ul class="nav-links">
                <li><a href="index.php" class="active">Dashboard</a></li>
                <li><a href="notes/notes_view.php">Catatan</a></li>
                <li><a href="files/files.php">File</a></li>
                <li><a href="stegano/stegano.php">Stegano</a></li>
                <li><a href="logout.php" class="logout-btn">Keluar</a></li>
            </ul>
</nav>
        <section class="dashboard">
            <div class="welcome-card">
                <h3>Selamat datang, <span class="username"><?= htmlspecialchars($user['username']); ?></span>!</h3>
                <p>Email terdaftar: <strong><?= htmlspecialchars($user['email']); ?></strong></p>
            </div>

            <div class="feature-grid">
                <div class="feature-card">
                    <h4>📘 Catatan</h4>
                    <p>Simpan catatan dan password penting, terenkripsi aman.</p>
                    <a href="notes/notes_view.php" class="btn">Buka</a>
                </div>

                <div class="feature-card">
                    <h4>📁 File Penting</h4>
                    <p>Upload dokumen pribadi dan enkripsi dengan Camellia.</p>
                    <a href="files/files.php" class="btn">Kelola</a>
                </div>

                <div class="feature-card">
                    <h4>🖼️ Steganografi</h4>
                    <p>Sembunyikan pesan rahasia di dalam gambar.</p>
                    <a href="stegano/stegano.php" class="btn">Gunakan</a>
                </div>
            </div>
        </section>
    </div>
</body>
</html>
