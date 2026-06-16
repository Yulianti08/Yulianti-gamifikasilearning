<?php
require 'config.php';

if (!isset($_SESSION['user']['id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user']['id'];

$stmt = $pdo->prepare("SELECT name, coins FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

$name  = $user['name'];
$coins = $user['coins'];

$stmt2 = $pdo->prepare("
    SELECT 
        level,
        quiz1_correct, total_quiz1,
        quiz2_correct, total_quiz2
    FROM progress 
    WHERE user_id = ?
");
$stmt2->execute([$user_id]);
$progress = $stmt2->fetch(PDO::FETCH_ASSOC);
$level = (int)($progress['level'] ?? 1);


if (!$progress) {
    $pdo->prepare("
        INSERT INTO progress 
        (user_id, level, quiz1_correct, total_quiz1, quiz2_correct, total_quiz2) 
        VALUES (?, 1, 0, 5, 0, 10)
    ")->execute([$user_id]);

    $progress = [
        "level" => 1,
        "quiz1_correct" => 0,
        "total_quiz1" => 5,
        "quiz2_correct" => 0,
        "total_quiz2" => 10
    ];
}

$level = $progress['level'];

if ($progress['quiz1_correct'] == $progress['total_quiz1'] && $level < 2) {
    $pdo->prepare("UPDATE progress SET level = 2 WHERE user_id = ?")
        ->execute([$user_id]);
    $level = 2;
}

if ($progress['quiz2_correct'] == $progress['total_quiz2'] && $level < 3) {
    $pdo->prepare("UPDATE progress SET level = 3 WHERE user_id = ?")
        ->execute([$user_id]);
    $level = 3;
}

?>
<!DOCTYPE html>
<html lang="id">

<head>
<meta charset="UTF-8">
<title>Dashboard</title>

<style>
/* =============================
   BACKGROUND (PERMINTAAN)
============================= */
body {
    margin: 0;
    font-family: "Poppins", sans-serif;
    background: linear-gradient(135deg, #a9c9ff, #ffbbec);
    min-height: 100vh;
}

/* =============================
   NAVBAR GRADIENT UNGU (PERMINTAAN)
============================= */
.topbar {
    width: 100%;
    background: linear-gradient(135deg, #7744ff, #d3b3ff);
    padding: 14px 0;
    display: flex;
    align-items: center;
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    position: fixed;
    top: 0;
    left: 0;
    z-index: 99;
}

.nav-inner {
    width: 90%;
    max-width: 1300px;
    margin: auto;
    display: flex;
    align-items: center;
    gap: 15px;
}

.menu-btn {
    font-size: 26px;
    color: white;
    cursor: pointer;
}

.navbar-title {
    font-size: 20px;
    font-weight: 700;
    color: white;
}

/* =============================
   SIDEBAR
============================= */
.sidebar {
    position: fixed;
    top: 0;
    left: -280px;
    width: 260px;
    height: 100%;
    background: #ffffff;
    border-radius: 0 12px 12px 0;
    box-shadow: 3px 0 15px rgba(0,0,0,0.2);
    transition: 0.3s;
    z-index: 999;
}

.sidebar-header {
    background: #7744ff;
    background: linear-gradient(135deg, #7744ff, #d3b3ff);
    padding: 28px 22px;
    color: white;
}

.menu-list a {
    display: block;
    padding: 16px 22px;
    text-decoration: none;
    color: #333;
    border-bottom: 1px solid #eee;
    font-size: 16px;
    transition: 0.25s;
}

.menu-list a:hover {
    background: #f2e8ff;
    padding-left: 30px;
}

/* =============================
   CONTENT
============================= */
.container {
    margin-top: 140px;
    padding: 20px;
    text-align: center;
}

.card {
    width: 90%;
    max-width: 900px;
    background: white;
    padding: 35px;
    border-radius: 20px;
    margin: auto;
    box-shadow: 0 6px 20px rgba(0,0,0,0.15);
}

/* BUTTON */
.start-btn {
    display: inline-block;
    margin-top: 18px;
    padding: 14px 32px;
    background: #5a00e0;
    color: white;
    font-size: 18px;
    font-weight: 600;
    border-radius: 12px;
    text-decoration: none;
    transition: 0.3s;
}

.start-btn:hover {
    background: #7f33ff;
    transform: translateY(-2px);
}
</style>

<script>
function openSidebar() { document.getElementById("sidebar").style.left = "0"; }
function closeSidebar() { document.getElementById("sidebar").style.left = "-280px"; }
</script>

</head>

<body>

<!-- NAVBAR -->
<div class="topbar">
    <div class="nav-inner">
        <div class="menu-btn" onclick="openSidebar()">☰</div>
        <span class="navbar-title">E-Learning Gamifikasi</span>
    </div>
</div>

<!-- SIDEBAR -->
<div class="sidebar" id="sidebar">
    <a style="position:absolute; right:15px; top:15px; font-size:25px; cursor:pointer;" onclick="closeSidebar()">✕</a>

    <div class="sidebar-header">
        <h3><?= $name ?></h3>
        <p>Semangat belajar hari ini! 💪</p>
    </div>

    <div class="menu-list">
        <a href="dashboard.php">🏠 Beranda</a>
        <a href="course.php">📘 Materi</a>
        <a href="leaderboard.php">📊 Papan Skor</a>
        <a href="reward.php">🎁 Reward</a>
        <a href="settings.php">⚙️ Pengaturan</a>
        <a href="logout.php" style="color:#d60000;">⇦ Keluar</a>
    </div>
</div>

<!-- CONTENT -->
<div class="container">
    <h2 style="color:white; text-shadow: 0px 2px 5px rgba(0,0,0,0.2);">
        Halo, <?= $name ?> 👋
    </h2>

    <div class="card">
        <h3 style="color:#5a00e0; font-size:22px;">Level <?= $level ?></h3>

        <p style="font-size:22px; margin-top:18px; color:#4a2eff;">
            🪙 <b><?= $coins ?></b> Koin
        </p>

        <p style="margin-top:25px; font-size:18px; font-weight:600; color:#4a2eff;">
            Ayo mulai belajar dan kerjakan kuis!
        </p>

        <a href="loading.php" class="start-btn">▶️ Mulai</a>
    </div>
</div>

</body>
</html>
