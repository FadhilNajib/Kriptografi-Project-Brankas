<?php
session_start();
include '../config/koneksi.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// cek file ada
if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
    $file_name = $_FILES['file']['name'];
    $mime_type = $_FILES['file']['type'];
    $file_data = file_get_contents($_FILES['file']['tmp_name']);

    // 🔐 Enkripsi pakai Camellia
    $key = 'my_secret_key_32char_1234567890abcd'; // panjang 32 byte
    $iv = random_bytes(openssl_cipher_iv_length('camellia-256-cbc'));
    $encrypted_data = openssl_encrypt($file_data, 'camellia-256-cbc', $key, OPENSSL_RAW_DATA, $iv);
    $final_data = base64_encode($iv . $encrypted_data);

    // simpan ke db
    $stmt = $conn->prepare("INSERT INTO files (user_id, file_name, mime_type, encrypted_data) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $user_id, $file_name, $mime_type, $final_data);
    $stmt->execute();

    header("Location: files.php");
    exit;
} else {
    echo "Gagal upload file.";
}
