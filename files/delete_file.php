<?php
session_start();
include __DIR__ . '/../config/koneksi.php';

if (!isset($_SESSION['user_id'])) {
    die("Login dulu!");
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['file_id'])) {
    die("Permintaan tidak valid");
}

$file_id = intval($_POST['file_id']);
$user_id = $_SESSION['user_id'];

// Hapus file dari DB (hanya note milik user)
$stmt = $conn->prepare("DELETE FROM files WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $file_id, $user_id);
if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        header("Location: files.php?msg=deleted");
        exit;
    } else {
        die("Tidak ada data yang dihapus. (Cek user_id/file_id) $user_id, $file_id");
    }
} else {
    die("Gagal menghapus file: " . $stmt->error);
}
