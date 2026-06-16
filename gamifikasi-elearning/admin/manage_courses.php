<?php
require '../config.php';
if (!is_admin()) header("Location: ../login.php");

$stmt = $pdo->query("SELECT * FROM course_settings WHERE id = 1");
$set = $stmt->fetch(PDO::FETCH_ASSOC);

if (isset($_POST['save'])) {
    $pdo->prepare("UPDATE course_settings SET 
        materi1_judul=?, materi2_judul=?, materi3_judul=?
        WHERE id=1
    ")->execute([
        $_POST['m1'] ?? "",
        $_POST['m2'] ?? "",
        $_POST['m3'] ?? ""
    ]);
    header("Location: manage_courses.php?updated=1");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Manage Courses</title>
<style>
body { font-family:Poppins; background:#eef; padding:30px }
.box { background:white; padding:25px; border-radius:10px; width:500px; margin:auto }
input { width:100%; padding:12px; margin-bottom:15px; border-radius:6px; border:1px solid #ccc }
button { padding:12px; background:#5b31ff; color:white; border:none; width:100%; border-radius:8px; cursor:pointer }
a { display:block; margin-top:20px; text-align:center }
</style>
</head>
<body>
<div class="box">
<h2>Manage Courses</h2>

<?php if (isset($_GET['updated'])) echo "<p style='color:green'>Berhasil disimpan!</p>"; ?>

<form method="POST">
    <label>Judul Materi 1</label>
    <input type="text" name="m1" value="<?= $set['materi1_judul'] ?>">

    <label>Judul Materi 2</label>
    <input type="text" name="m2" value="<?= $set['materi2_judul'] ?>">

    <label>Judul Materi 3</label>
    <input type="text" name="m3" value="<?= $set['materi3_judul'] ?>">

    <button type="submit" name="save">Simpan Perubahan</button>
</form>

<a href="index.php">⬅ Kembali ke Dashboard Admin</a>
</div>
</body>
</html>
