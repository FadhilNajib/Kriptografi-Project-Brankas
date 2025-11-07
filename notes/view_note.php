<?php
// session_start();
include __DIR__ . '/../config/koneksi.php';
include 'notes.php'; // berisi encrypt_note_super & decrypt_note_super
include '../header.php';

if (!isset($_SESSION['user_id'])) {
    die("Login dulu untuk melihat note!");
}

if (!isset($_GET['id'])) {
    die("ID note tidak diberikan");
}

$note_id = intval($_GET['id']);
$user_id = $_SESSION['user_id'];

// Ambil note dari database
$stmt = $conn->prepare("SELECT title, encrypted_note, created_at FROM notes WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $note_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Note tidak ditemukan atau bukan milik Anda!");
}

$note = $result->fetch_assoc();

// 🔐 Dekripsi judul dan isi note
$decrypted_title = decrypt_note_super($note['title'], $user_id);
$decrypted_content = decrypt_note_super($note['encrypted_note'], $user_id);

if ($decrypted_title === null || $decrypted_content === null) {
    die("Gagal mendekripsi data (mungkin rusak atau kunci salah).");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>View Note</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f8f9fa; }
        .note-container { background: #fff; border-radius: 8px; padding: 20px; box-shadow: 0 2px 6px rgba(0,0,0,0.1); max-width: 700px; margin: auto; }
        h2 { color: #333; }
        .meta { color: #777; font-size: 0.9em; margin-bottom: 10px; }
        .note-content { background: #f1f3f4; padding: 15px; border-radius: 6px; white-space: pre-wrap; }
        a { display: inline-block; margin-top: 15px; color: #007bff; text-decoration: none; }
        a:hover { text-decoration: underline; }
    </style>
    
    <link rel="stylesheet" href="../style/notes.css">
</head>
<body>

<div class="note-container">
    <h2><?= htmlspecialchars($decrypted_title) ?></h2>
    <p class="meta">🕓 Dibuat pada: <?= htmlspecialchars($note['created_at']) ?></p>
    <div class="note-content">
        <?= nl2br(htmlspecialchars($decrypted_content)) ?>
    </div>
    <a href="notes_view.php">← Kembali ke daftar catatan</a>
</div>

</body>
</html>
