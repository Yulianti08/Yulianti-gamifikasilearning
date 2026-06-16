<?php
require 'config.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

// Ambil soal
$stmt = $pdo->query("SELECT * FROM quizzes ORDER BY id ASC");
$questions = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Jika user submit quiz
if (isset($_POST['submit'])) {
    $score = 0;
    foreach ($questions as $q) {
        $qid = $q['id'];
        if (isset($_POST["q$qid"]) && $_POST["q$qid"] == $q['answer']) {
            $score += 10; // 10 XP per jawaban benar
        }
    }

    // Update XP ke database
    $newXP = $_SESSION['user']['xp'] + $score;
    $level = floor($newXP / 100) + 1;

    $update = $pdo->prepare("UPDATE users SET xp=?, level=? WHERE id=?");
    $update->execute([$newXP, $level, $_SESSION['user']['id']]);

    $_SESSION['user']['xp'] = $newXP;
    $_SESSION['user']['level'] = $level;

    echo "<script>alert('Quiz selesai! Kamu dapat $score XP'); window.location='dashboard.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Quiz</title>

<style>
    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #0072FF, #4A90E2);
        margin: 0;
        padding: 40px 20px;
        display: flex;
        justify-content: center;
    }
    .card {
        background: #fff;
        width: 600px;
        border-radius: 18px;
        padding: 30px 25px;
        text-align: left;
        box-shadow: 0px 10px 30px rgba(0,0,0,0.15);
    }
    h2 {
        text-align: center;
        color: #004a99;
        margin-bottom: 20px;
    }
    .question {
        background: #eef4ff;
        padding: 15px;
        border-radius: 10px;
        margin-bottom: 15px;
    }
    button {
        width: 100%;
        background: #0072FF;
        color: white;
        padding: 12px;
        font-size: 16px;
        border-radius: 12px;
        margin-top: 20px;
        cursor: pointer;
    }
    button:hover {
        background: #0056C1;
    }
    .back-btn {
        display: block;
        text-align: center;
        background: red;
        color: white;
        padding: 10px;
        border-radius: 10px;
        text-decoration: none;
        margin-top: 20px;
    }
</style>

</head>
<body>

<div class="card">
    <h2>Quiz 🎯</h2>
    <form method="POST">

        <?php foreach ($questions as $index => $q): ?>
        <div class="question">
            <strong><?= ($index+1) ?>. <?= $q['question'] ?></strong><br>

            <label><input type="radio" name="q<?= $q['id'] ?>" value="A"> <?= $q['option_a'] ?></label><br>
            <label><input type="radio" name="q<?= $q['id'] ?>" value="B"> <?= $q['option_b'] ?></label><br>
            <label><input type="radio" name="q<?= $q['id'] ?>" value="C"> <?= $q['option_c'] ?></label><br>
            <label><input type="radio" name="q<?= $q['id'] ?>" value="D"> <?= $q['option_d'] ?></label>
        </div>
        <?php endforeach; ?>

        <button type="submit" name="submit">Selesai</button>
    </form>

    <a href="dashboard.php" class="back-btn">Kembali</a>
</div>

</body>
</html>
