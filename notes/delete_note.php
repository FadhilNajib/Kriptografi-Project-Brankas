<?php
session_start();
include __DIR__ . '/../config/koneksi.php';

if (!isset($_SESSION['user_id'])) {
    die("Login dulu!");
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['note_id'])) {
    die("Permintaan tidak valid");
}

$note_id = intval($_POST['note_id']);
$user_id = $_SESSION['user_id'];

// Hapus note dari DB (hanya note milik user)
$stmt = $conn->prepare("DELETE FROM notes WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $note_id, $user_id);
if ($stmt->execute()) {
    header("Location: notes_view.php?msg=deleted");
    exit;
} else {
    die("Gagal menghapus note");
}
