<?php
require '../config.php';

if (!is_admin()) {
    header("Location: dashboard.php");
    exit;
}

if (isset($_POST['submit'])) {
    $title = $_POST['title'];
    $locked_by = $_POST['locked_by'];
    $description = $_POST['description'];

    $stmt = $pdo->prepare("INSERT INTO courses (title, description, locked_by) VALUES (?, ?, ?)");
    $stmt->execute([$title, $description, $locked_by]);

    header("Location: manage_courses.php?success=1");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Materi</title>

<style>
    body { font-family: "Poppins", sans-serif; background:#f7f5ff; margin:0; }
    .topbar { background:#6A00FF; padding:18px; color:white; font-size:22px; font-weight:600; }
    .container { padding:25px; max-width:600px; margin:auto; }
    input, select, textarea {
        width: 100%; padding:12px; margin:8px 0 18px;
        border-radius:10px; border:1px solid #bbb; font-size:15px;
    }
    .btn {
        padding:10px 18px; border-radius:10px; text-decoration:none;
        font-size:15px; font-weight:600;
    }
    .save-btn { background:#6A00FF; color:white; }
</style>
</head>
<body>

<div class="topbar">➕ Tambah Materi</div>

<div class="container">
    <form method="POST">

        <label>Judul Materi</label>
        <input type="text" name="title" required>

        <label>Deskripsi Materi</label>
        <textarea name="description" rows="4" required></textarea>

        <label>Dibuka Setelah Kuis?</label>
        <select name="locked_by" required>
            <option value="0">Tidak Terkunci</option>
            <option value="1">Kuis 1</option>
            <option value="2">Kuis 2</option>
            <option value="3">Kuis 3</option>
        </select>

        <button type="submit" name="submit" class="btn save-btn">Simpan Materi</button>
    </form>

    <a href="manage_courses.php" class="btn">⬅ Kembali</a>
</div>

</body>
</html>
