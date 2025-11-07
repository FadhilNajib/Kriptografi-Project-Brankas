<?php 
include 'notes.php';
include '../header.php'
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Notes</title>
    <link rel="stylesheet" href="../style/notes.css">
</head>
<body>
<h2>Tambah Note</h2>
<?php if(isset($success)) echo "<p style='color:green'>$success</p>"; ?>
<?php if(isset($error)) echo "<p style='color:red'>$error</p>"; ?>
<form method="post" action="">
    <input type="text" name="title" placeholder="Judul" required><br><br>
    <textarea name="content" placeholder="Isi note" required rows="5" cols="50"></textarea><br><br>
    <button type="submit">Simpan Note</button>
</form>

<h2>Daftar Notes</h2>
<?php foreach($notes as $note): ?>
<div class="note">
    <strong><?=htmlspecialchars($note['title'])?></strong> (<?= $note['created_at'] ?>)<br>
    <!-- <p><?= nl2br(htmlspecialchars($note['content'])) ?></p> -->
    <a href="view_note.php?id=<?= $note['id'] ?>">Lihat Note</a>
    <!-- Tombol Hapus -->
    <form method="post" style="display:inline" action="delete_note.php" onsubmit="return confirm('Yakin ingin menghapus note ini?');">
        <input type="hidden" name="note_id" value="<?= $note['id'] ?>">
        <button type="submit">Hapus</button>
    </form>
</div>
<?php endforeach; ?>
</body>
</html>
