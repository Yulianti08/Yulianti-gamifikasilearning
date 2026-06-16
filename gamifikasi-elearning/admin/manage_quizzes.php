<?php
require '../config.php';
if (!is_admin()) header('Location: ../login.php');


if (isset($_POST['add'])) {
$pdo->prepare("INSERT INTO quizzes(course_id, question, option_a, option_b, option_c, option_d, correct, points)
VALUES (?, ?, ?, ?, ?, ?, ?, ?)")
->execute([$_POST['course'], $_POST['question'], $_POST['a'], $_POST['b'], $_POST['c'], $_POST['d'], $_POST['correct'], $_POST['points']]);
}


$courses = $pdo->query("SELECT * FROM courses")->fetchAll(PDO::FETCH_ASSOC);
$quizzes = $pdo->query("SELECT quizzes.*, courses.title FROM quizzes JOIN courses ON quizzes.course_id=courses.id")
->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head><title>Kelola Quizzes</title><link rel="stylesheet" href="../assets/styles.css"></head>
<body>
<h2>Kelola Quizzes</h2>
<form method="POST">
<select name="course">
<?php foreach ($courses as $c): ?>
<option value="<?= $c['id'] ?>"><?= $c['title'] ?></option>
<?php endforeach; ?>
</select><br>
<textarea name="question" placeholder="Pertanyaan" required></textarea><br>
<input name="a" placeholder="Jawaban A"><br>
<input name="b" placeholder="Jawaban B"><br>
<input name="c" placeholder="Jawaban C"><br>
<input name="d" placeholder="Jawaban D"><br>
<input name="correct" placeholder="Huruf Benar (A/B/C/D)" required><br>
<input type="number" name="points" value="5"><br>
<button name="add">Tambah Soal</button>
</form>
<hr>
<table border="1" width="90%">
<tr><th>Kursus</th><th>Pertanyaan</th><th>Benar</th><th>Poin</th></tr>
<?php foreach ($quizzes as $q): ?>
<tr><td><?= $q['title'] ?></td><td><?= $q['question'] ?></td><td><?= $q['correct'] ?></td><td><?= $q['points'] ?></td></tr>
<?php endforeach; ?>
</table>
<br><a href="index.php">⬅ Kembali</a>
</body>
</html>