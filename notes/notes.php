<?php
session_start();
include __DIR__ . '/../config/koneksi.php';

// ==========================
//  KONFIGURASI DASAR
// ==========================
define('AES_KEY', getenv('MASTER_KEY') ?: '32chars_random_demo_key123456'); // ganti di production
define('CIPHER', 'aes-256-gcm'); // mode enkripsi AES modern

// ==========================
//  FUNGSI BANTUAN
// ==========================

// --- XOR reversible ---
function xor_cipher(string $data, string $key): string {
    $out = '';
    $klen = strlen($key);
    for ($i = 0, $n = strlen($data); $i < $n; $i++) {
        $out .= $data[$i] ^ $key[$i % $klen];
    }
    return $out;
}

// --- derive kunci XOR unik per user ---
function derive_xor_key(int $user_id): string {
    $raw = AES_KEY . '|' . $user_id;
    return substr(hash('sha256', $raw, true), 0, 32); // 32 bytes binary
}

// --- Super Encryption: XOR → AES-GCM ---
function encrypt_note_super(string $plaintext, int $user_id): string {
    $xor_key = derive_xor_key($user_id);
    $xored = xor_cipher($plaintext, $xor_key);

    $iv_len = openssl_cipher_iv_length(CIPHER);
    $iv = random_bytes($iv_len);
    $tag = '';

    $ciphertext = openssl_encrypt($xored, CIPHER, AES_KEY, OPENSSL_RAW_DATA, $iv, $tag);
    if ($ciphertext === false) {
        throw new RuntimeException("Encrypt failed");
    }

    // simpan: iv||tag||ciphertext
    return base64_encode($iv . $tag . $ciphertext);
}

// --- Super Decryption: AES-GCM → XOR ---
function decrypt_note_super(string $b64payload, int $user_id): ?string {
    $data = base64_decode($b64payload, true);
    if ($data === false) return null;

    $iv_len = openssl_cipher_iv_length(CIPHER);
    $tag_len = 16;

    if (strlen($data) < ($iv_len + $tag_len)) return null;

    $iv = substr($data, 0, $iv_len);
    $tag = substr($data, $iv_len, $tag_len);
    $ciphertext = substr($data, $iv_len + $tag_len);

    $xored = openssl_decrypt($ciphertext, CIPHER, AES_KEY, OPENSSL_RAW_DATA, $iv, $tag);
    if ($xored === false) return null;

    $xor_key = derive_xor_key($user_id);
    return xor_cipher($xored, $xor_key);
}

// ==========================
//  LOGIC UTAMA
// ==========================

// --- Simpan note baru ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['title'], $_POST['content'])) {
    if (!isset($_SESSION['user_id'])) die("Harus login dulu!");

    $user_id = $_SESSION['user_id'];
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);

    // Enkripsi keduanya
    $encrypted_title = encrypt_note_super($title, $user_id);
    $encrypted_content = encrypt_note_super($content, $user_id);

    // Simpan ke database
    $stmt = $conn->prepare("INSERT INTO notes (user_id, title, encrypted_note) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $user_id, $encrypted_title, $encrypted_content);

    if ($stmt->execute()) {
        $success = "Note berhasil disimpan!";
    } else {
        $error = "Gagal menyimpan note.";
    }
}

// --- Ambil semua note milik user ---
$notes = [];
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $stmt = $conn->prepare("SELECT id, title, encrypted_note, created_at FROM notes WHERE user_id = ? ORDER BY created_at DESC");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $row['title'] = decrypt_note_super($row['title'], $user_id); // decrypt judul juga
        $row['content'] = decrypt_note_super($row['encrypted_note'], $user_id);
        $notes[] = $row;
    }
}
?>
