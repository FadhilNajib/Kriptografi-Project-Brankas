<?php
session_start();
include '../config/koneksi.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

if (!isset($_GET['id'])) {
    die("File tidak ditemukan.");
}

$id = intval($_GET['id']);
$user_id = $_SESSION['user_id'];

// ambil file dari DB
$stmt = $conn->prepare("SELECT * FROM files WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $id, $user_id);
$stmt->execute();
$result = $stmt->get_result();
$file = $result->fetch_assoc();

if (!$file) {
    die("Akses ditolak atau file tidak ada.");
}

// 🔓 Dekripsi Camellia
$key = 'my_secret_key_32char_1234567890abcd';
$data = base64_decode($file['encrypted_data']);
$iv_len = openssl_cipher_iv_length('camellia-256-cbc');
$iv = substr($data, 0, $iv_len);
$encrypted = substr($data, $iv_len);
$decrypted = openssl_decrypt($encrypted, 'camellia-256-cbc', $key, OPENSSL_RAW_DATA, $iv);

// kirim file ke browser
header('Content-Type: ' . $file['mime_type']);
header('Content-Disposition: attachment; filename="' . $file['file_name'] . '"');
echo $decrypted;
exit;
