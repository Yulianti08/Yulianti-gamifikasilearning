<?php
require 'config.php';

if (!is_logged()) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user']['id'];

/* ==== AMBIL STATUS KUIS ==== */
$stmt = $pdo->prepare("SELECT kuis1_lulus, kuis2_lulus FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

$kuis1_lulus = $user['kuis1_lulus'] ?? 0;   
$kuis2_lulus = $user['kuis2_lulus'] ?? 0;   

/* ==== LOGIKA KUNCI MATERI ==== */
$materi1_locked = false;
$materi2_locked = ($kuis1_lulus == 0);
$materi3_locked = ($kuis2_lulus == 0);

/* ==== AMBIL JUDUL MATERI DARI ADMIN (MANAGE COURSES) ==== */
$set = $pdo->query("SELECT * FROM course_settings WHERE id = 1")->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Materi Pembelajaran</title>

<style>
    body {
        margin: 0;
        font-family: "Poppins", sans-serif;
        background: linear-gradient(135deg, #a9c9ff, #ffbbec);
        min-height: 100vh;
    }

    .topbar {
        background: linear-gradient(135deg, #7744ff, #d3b3ff);
        padding: 16px 22px;
        color: white;
        font-size: 20px;
        font-weight: 600;
        box-shadow: 0 4px 15px rgba(0,0,0,0.15);
    }

    .container {
        padding: 20px 30px;
        margin-top: 10px;
    }

    .card {
        background: white;
        padding: 22px;
        border-radius: 16px;
        margin-bottom: 20px;
        box-shadow: 0 8px 18px rgba(0,0,0,0.12);
        display: flex;
        align-items: center;
        justify-content: space-between;
        transition: 0.25s;
    }

    .card.locked {
        opacity: 0.55;
        filter: grayscale(60%);
    }

    .card-title {
        font-size: 18px;
        font-weight: 600;
        color: #4d00ff;
    }

    .btn {
        padding: 10px 18px;
        border-radius: 10px;
        text-decoration: none;
        font-size: 15px;
        font-weight: 600;
        display: inline-block;
        transition: 0.2s;
    }

    .btn.open {
        background: #7744ff;
        color: white;
        box-shadow: 0 4px 12px rgba(119, 68, 255, 0.4);
    }

    .btn.locked-btn {
        background: #999;
        color: white;
        cursor: not-allowed;
    }

    .btn.back {
        margin-top: 20px;
        background: #ffffffaa;
        backdrop-filter: blur(4px);
        color: #4d00ff;
        border: 2px solid #7744ff;
    }
</style>
</head>
<body>

<div class="topbar">📘 Daftar Materi</div>

<div class="container">

    <!-- Materi 1 -->
    <div class="card">
        <div class="card-title"><?= $set['materi1_judul'] ?></div>
        <a href="materi1.php" class="btn open">Buka</a>
    </div>

    <!-- Materi 2 -->
    <div class="card <?= $materi2_locked ? 'locked' : '' ?>">
        <div class="card-title"><?= $set['materi2_judul'] ?></div>

        <?php if ($materi2_locked): ?>
            <a class="btn locked-btn">🔒 Terkunci</a>
        <?php else: ?>
            <a href="materi2.php" class="btn open">Buka</a>
        <?php endif; ?>
    </div>

    <!-- Materi 3 -->
    <div class="card <?= $materi3_locked ? 'locked' : '' ?>">
        <div class="card-title"><?= $set['materi3_judul'] ?></div>

        <?php if ($materi3_locked): ?>
            <a class="btn locked-btn">🔒 Terkunci</a>
        <?php else: ?>
            <a href="materi3.php" class="btn open">Buka</a>
        <?php endif; ?>
    </div>

    <a href="dashboard.php" class="btn back">⬅ Kembali</a>

</div>

</body>
</html>
