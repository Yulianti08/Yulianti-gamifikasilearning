<?php
require 'config.php';

if (!is_logged()) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user']['id'];

/* ======================================================
   CEGAH AKSES LANGSUNG TANPA MENYELESAIKAN KUIS
   ====================================================== */
if (!isset($_SESSION['kuis1_benar']) || !isset($_SESSION['kuis1_xp'])) {
    header("Location: kuis1.php");
    exit;
}

/* ======================================================
   DATA HASIL — TOTAL SOAL UDAH DIUBAH JADI 5
   ====================================================== */
$total_soal = 5; // ★★★ SUDAH DIBENERIN ★★★

$benar      = $_SESSION['kuis1_benar'];
$xp_session = $_SESSION['kuis1_xp'];

$persen = ($total_soal > 0)
    ? round(($benar / $total_soal) * 100)
    : 0;

/* ======================================================
   UPDATE PROGRESS KUIS AMAN
   ====================================================== */

// pastikan row progress ada
$pdo->prepare("INSERT IGNORE INTO progress(user_id) VALUES(?)")
    ->execute([$user_id]);

$update = $pdo->prepare("
    UPDATE progress 
    SET quiz1_correct = ?, total_quiz1 = ?
    WHERE user_id = ?
");
$update->execute([$benar, $total_soal, $user_id]);

/* ======================================================
   XP SUDAH DITAMBAH DI KUIS — TIDAK DITAMBAH LAGI
   ====================================================== */

/* ======================================================
   UPDATE KELULUSAN
   ====================================================== */
if ($persen == 100) {
        // === NAIKKAN LEVEL KE 2 (FINAL) ===
    $pdo->prepare("
        UPDATE progress 
        SET level = 2
        WHERE user_id = ?
          AND (level IS NULL OR level < 2)
    ")->execute([$user_id]);


    // tandai kuis lulus
    $pdo->prepare("UPDATE users SET kuis1_lulus = 1 WHERE id = ?")
        ->execute([$user_id]);

    // pastikan baris progress_mapel dibuat
    $pdo->prepare("INSERT IGNORE INTO progress_mapel(user_id) VALUES(?)")
        ->execute([$user_id]);

    // buka BAB 2
    $pdo->prepare("
        UPDATE progress_mapel 
        SET bab1 = 1
        WHERE user_id = ?
    ")->execute([$user_id]);
}

/* ======================================================
   RESET SESSION
   ====================================================== */
unset($_SESSION['kuis1_no']);
unset($_SESSION['kuis1_benar']);
unset($_SESSION['kuis1_xp']);
unset($_SESSION['kuis1_token']);
unset($_SESSION['kuis1_popup']);

?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kuis 1 — Selesai</title>

<style>
body {
    font-family: 'Poppins', sans-serif;
    background: #eef1f8;
    padding: 40px;
    display: flex;
    justify-content: center;
}
.card {
    background: white;
    padding: 30px;
    border-radius: 16px;
    width: 480px;
    box-shadow: 0 12px 28px rgba(0,0,0,0.08);
    text-align: center;
}
h1 { margin: 0 0 20px; }
.result-box {
    font-size: 20px;
    font-weight: 600;
    color: #333;
    margin-bottom: 10px;
}
.btn {
    background: #5a3cff;
    color: white;
    padding: 12px 22px;
    border-radius: 8px;
    display: inline-block;
    text-decoration: none;
    margin-top: 18px;
}
.btn:hover { opacity: .8; }
</style>
</head>

<body>
<div class="card">
    <h1>Kuis 1 Selesai!</h1>
    

    <div class="result-box">Benar: <?= $benar ?> / <?= $total_soal ?></div>
    <div class="result-box">Skor: <?= $persen ?>%</div>
    <div class="result-box">XP didapat: <?= $xp_session ?> XP</div>

    <?php if ($persen == 100): ?>
        <div class="result-box" style="color:#28a745;">
            🎉 Sempurna! Materi berikutnya telah terbuka 🚀
        </div>
        <a href="loading_materi2.php" class="btn">Lanjut Materi</a>

    <?php else: ?>
        <div class="result-box" style="color:#d9534f;">
            ❌ Belum lulus. Ulangi untuk membuka Materi 2.
        </div>
        <a href="kuis1.php" class="btn">Ulangi Kuis</a>
    <?php endif; ?>

</div>
</body>
</html>
