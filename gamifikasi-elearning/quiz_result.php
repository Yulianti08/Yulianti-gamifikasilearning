<?php
session_start();
include 'config.php';

// Cegah akses tanpa mengirim jawaban
if (!isset($_POST['submit'])) {
    header("Location: quiz.php");
    exit();
}

// Ambil jawaban pengguna
$answers = $_POST['answer'];
$score = 0;

// Kunci jawaban
$correct = [
    1 => "b",
    2 => "a",
    3 => "c"
];

foreach ($correct as $q => $a) {
    if (isset($answers[$q]) && $answers[$q] == $a) {
        $score++;
    }
}

// Hitung poin & badge
$pointsEarned = $score * 10;
$badge = "";

if ($score == 3) {
    $badge = "Gold";
} elseif ($score == 2) {
    $badge = "Silver";
} elseif ($score == 1) {
    $badge = "Bronze";
} else {
    $badge = "Tidak Ada";
}

/* ======================================================
    UPDATE XP + LEVEL
   ====================================================== */

if (isset($_SESSION['user_id'])) {
    $userId = $_SESSION['user_id'];

    // Ambil xp & level dari database
    $stmt = $pdo->prepare("SELECT xp, level FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    $current_xp = $user['xp'];
    $current_level = $user['level'];

    // XP yang didapat dari quiz
    $xp_gained = $score * 20;  // bebas kamu mau atur
    $new_xp = $current_xp + $xp_gained;

    // XP yang dibutuhkan untuk level up
    $xp_needed = 100 * $current_level;

    // Cek level up
    if ($new_xp >= $xp_needed) {
        $current_level++;          // naik level
        $new_xp -= $xp_needed;     // sisa XP masuk level berikutnya
    }

    // Update database
    $update = $pdo->prepare("UPDATE users SET xp = ?, level = ? WHERE id = ?");
    $update->execute([$new_xp, $current_level, $userId]);

    // Update session biar dashboard langsung berubah
    $_SESSION['user']['xp'] = $new_xp;
    $_SESSION['user']['level'] = $current_level;
}

/* ======================================================
    UPDATE POINTS
   ====================================================== */

if (isset($_SESSION['user_id'])) {
    $userId = $_SESSION['user_id'];
    $updatePoints = "UPDATE users SET points = points + $pointsEarned WHERE id = '$userId'";
    mysqli_query($conn, $updatePoints);
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Hasil Quiz</title>

<style>
body {
    font-family: Arial, sans-serif;
    background: #f1f5f9;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}
.container {
    background: white;
    width: 400px;
    padding: 23px;
    text-align: center;
    border-radius: 12px;
    box-shadow: 0 0 10px #999;
}
.badge {
    padding: 8px 18px;
    border-radius: 14px;
    font-size: 18px;
    width: fit-content;
    margin: auto;
}

.gold { background: gold; color: #333; }
.silver { background: silver; color: #333; }
.bronze { background: #cd7f32; color: #fff; }

.btn {
    margin-top: 18px;
    padding: 9px 18px;
    background: #2196F3;
    color: white;
    border-radius: 8px;
    text-decoration: none;
    display: block;
}
.btn:hover {
    background: #0b7dda;
}
</style>
</head>
<body>

<div class="container">
    <h2>🎉 Hasil Quiz 🎉</h2>
    <p>Jawaban benar: <strong><?= $score ?></strong> dari 3</p>
    <p>Poin yang didapat: <strong><?= $pointsEarned ?></strong></p>
    <p>Badge:</p>

    <div class="badge <?= strtolower($badge) ?>">
        <?= $badge ?>
    </div>

    <a href="dashboard.php" class="btn">Kembali ke Dashboard</a>
</div>

</body>
</html>
