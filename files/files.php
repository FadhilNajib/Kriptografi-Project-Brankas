<?php
session_start();
include '../config/koneksi.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// ambil data file user
$stmt = $conn->prepare("SELECT * FROM files WHERE user_id = ? ORDER BY uploaded_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>File Saya | Brankas Aman</title>
    <link rel="stylesheet" href="../style/file.css">
</head>
<body>
    <div class="container">
        <?php include '../header.php'; ?>

        <section class="file-section">
            <h2>📁 File Saya</h2>

            <form action="upload_file.php" method="post" enctype="multipart/form-data" class="upload-form">
                <label for="file">Pilih File:</label>
                <input type="file" name="file" id="file" required>
                <button type="submit" class="btn">Upload & Enkripsi</button>
            </form>

            <div class="file-list">
                <h3>Daftar File</h3>
                <?php if ($result->num_rows > 0): ?>
                    <table class="file-table">
                        <tr>
                            <th>Nama File</th>
                            <th>Tipe</th>
                            <th>Tanggal Upload</th>
                            <th>Aksi</th>
                        </tr>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['file_name']) ?></td>
                                <td><?= htmlspecialchars($row['mime_type']) ?></td>
                                <td><?= $row['uploaded_at'] ?></td>
                                <td>
                                    <a href="download_file.php?id=<?= $row['id'] ?>" class="btn">🔓 Dekripsi</a>
                                </td>
                                <td>
                                    <form method="POST" style="display:inline" action="delete_file.php" onsubmit="return confirm('Yakin ingin menghapus note ini?');">
                                        <input type="hidden" name="file_id" value="<?= $row['id'] ?>">
                                        <button type="submit">Hapus</button>
                                    </form>

                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </table>
                <?php else: ?>
                    <p>Belum ada file yang diupload.</p>
                <?php endif; ?>
            </div>
        </section>
    </div>
</body>
</html>
