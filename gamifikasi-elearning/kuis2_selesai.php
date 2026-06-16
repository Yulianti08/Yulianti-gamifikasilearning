<?php
require 'config.php';

if (!is_logged()) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user']['id'];

/* --------------------------
   BLOK AKSES LANGSUNG
--------------------------- */
if (!isset($_SESSION['kuis2_skor'])) {
    header("Location: kuis2.php");
    exit;
}

/* --------------------------
   DATA NILAI
--------------------------- */
$total_soal = 10; // ⬅ DIGANTI JADI 10 SOAL

$benar      = $_SESSION['kuis2_benar'] ?? 0;
$xp_session = $_SESSION['kuis2_xp'] ?? 0;
$skor       = $_SESSION['kuis2_skor'] ?? 0;

$persen = ($total_soal > 0)
    ? round(($benar / $total_soal) * 100)
    : 0;

/* --------------------------
   UPDATE PROGRESS KUIS
--------------------------- */
$update = $pdo->prepare("
    UPDATE progress 
    SET quiz2_correct = ?, total_quiz2 = ?
    WHERE user_id = ?
");
$update->execute([$benar, $total_soal, $user_id]);

/* --------------------------
   100% = BUKA MATERI 3
--------------------------- */
if ($persen == 100) {

    $pdo->prepare("UPDATE users SET kuis2_lulus = 1 WHERE id = ?")
        ->execute([$user_id]);

    $pdo->prepare("UPDATE progress_mapel SET bab2 = 1 WHERE user_id = ?")
        ->execute([$user_id]);
}

/* --------------------------
   UPDATE XP & POIN
--------------------------- */
$pdo->prepare("UPDATE users SET xp = xp + ? WHERE id = ?")
    ->execute([$xp_session, $user_id]);

$pdo->prepare("UPDATE users SET points = points + ? WHERE id = ?")
    ->execute([$benar * 10, $user_id]);

/* --------------------------
   CLEAR SESSION KUIS
--------------------------- */
unset($_SESSION['kuis2_no'], $_SESSION['kuis2_benar'], $_SESSION['kuis2_xp'],
      $_SESSION['kuis2_skor'], $_SESSION['kuis2_token'], $_SESSION['kuis2_popup']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kuis 2 Selesai</title>

<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap');

body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #1f005c, #5f2cff, #22d1ee);
    background-size: 300% 300%;
    animation: gradientMove 12s ease infinite;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
}

@keyframes gradientMove {
    0% {background-position: 0% 50%;}
    50% {background-position: 100% 50%;}
    100% {background-position: 0% 50%;}
}

.card {
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(12px);
    padding: 35px;
    width: 450px;
    border-radius: 22px;
    text-align: center;
    color: #fff;
    box-shadow: 0 12px 40px rgba(0,0,0,0.25);
    animation: fadeUp 0.8s ease;
}

@keyframes fadeUp {
    from {transform: translateY(40px); opacity: 0;}
    to {transform: translateY(0); opacity: 1;}
}

h1 {
    font-size: 32px;
    font-weight: 700;
    margin-bottom: 12px;
}

.result-box {
    margin: 14px 0;
    font-size: 20px;
    font-weight: 600;
}

.xp-anim {
    font-size: 26px;
    font-weight: 700;
    color: #ffea00;
    text-shadow: 0 0 12px #ffd000;
    animation: xpGlow 1s infinite alternate;
}

@keyframes xpGlow {
    from {transform: scale(1); opacity: 0.7;}
    to {transform: scale(1.2); opacity: 1;}
}

.btn, .retry-btn {
    background: #00eaff;
    color: #000;
    padding: 12px 26px;
    border-radius: 10px;
    display: inline-block;
    text-decoration: none;
    font-weight: 700;
    margin-top: 20px;
    transition: 0.2s;
    animation: pop 0.4s ease forwards;
}

.retry-btn {
    background: #ff4b4b;
    color: #fff;
}

.btn:hover, .retry-btn:hover {
    transform: scale(1.08);
}

@keyframes pop {
    from {transform: scale(0.5); opacity: 0;}
    to {transform: scale(1); opacity: 1;}
}

/* Confetti */
.confetti {
    position: fixed;
    top: 0;
    left: 50%;
    width: 10px;
    height: 10px;
    background: yellow;
    opacity: 0.9;
    animation: fall 3s linear infinite;
}

@keyframes fall {
    0% {transform: translateY(0) rotate(0deg);}
    100% {transform: translateY(110vh) rotate(360deg);}
}
</style>
</head>

<body>

<?php if ($persen == 100): ?>
<script>
// confetti
for (let i = 0; i < 40; i++) {
    let c = document.createElement("div");
    c.classList.add("confetti");
    c.style.left = Math.random() * 100 + "vw";
    c.style.background = "hsl(" + Math.random()*360 + ",100%,50%)";
    c.style.animationDuration = (2 + Math.random() * 3) + "s";
    c.style.width = c.style.height = (6 + Math.random()*8) + "px";
    document.body.appendChild(c);
}
</script>
<?php endif; ?>

<div class="card">
    <h1>Kuis 2 Selesai!</h1>

    <div class="result-box">Benar: <?= $benar ?> / <?= $total_soal ?></div>
    <div class="result-box">Skor: <?= $persen ?>%</div>

    <div class="result-box xp-anim">+<?= $xp_session ?> XP</div>

    <?php if ($persen == 100): ?>
        <div class="result-box" style="color:#00ff9d; text-shadow:0 0 10px #00ff9d;">
            🎉 Perfect Score! Materi 3 Telah Terbuka! 🚀
        </div>

        <a class="btn" href="loading_materi3.php">Lanjut ke Materi 3</a>

    <?php else: ?>
        <div class="result-box" style="color:#ffdede;">
            ❌ Belum sempurna. Ulangi agar Materi 3 terbuka.
        </div>

        <a class="retry-btn" href="kuis2.php">Ulangi Kuis</a>
    <?php endif; ?>
</div>

</body>
</html>
