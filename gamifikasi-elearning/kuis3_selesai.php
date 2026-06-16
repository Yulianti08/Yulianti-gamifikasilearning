<?php
// kuis3_selesai.php
require 'config.php';

if (!is_logged()) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user']['id'];

/* BLOCK AKSES LANGSUNG */
if (!isset($_SESSION['kuis3_skor']) && !isset($_SESSION['kuis3_benar'])) {
    header("Location: kuis3.php");
    exit;
}

/* AMBIL DATA DARI SESSION */
$total_soal = $_SESSION['kuis3_total'] ?? 5;
$benar      = $_SESSION['kuis3_benar'] ?? 0;
$xp_session = $_SESSION['kuis3_xp'] ?? 0;
$skor       = $_SESSION['kuis3_skor'] ?? 0;

$persen = ($total_soal > 0) ? round(($benar / $total_soal) * 100) : 0;

/* =========================
   UPDATE PROGRESS (TRY/CATCH jika kolom tidak ada)
   ========================= */
try {
    $update = $pdo->prepare("
        UPDATE progress
        SET quiz3_correct = ?, total_quiz3 = ?
        WHERE user_id = ?
    ");
    $update->execute([$benar, $total_soal, $user_id]);
} catch (PDOException $e) {
    // jika kolom tidak ada, coba buat fallback: update level saja atau abaikan
    // (log error jika perlu)
}

/* Jika 100% -> tandai lulus & buka materi */
if ($persen == 100) {
    try {
        $stmt = $pdo->prepare("UPDATE users SET kuis3_lulus = 1 WHERE id = ?");
        $stmt->execute([$user_id]);

        $pdo->prepare("UPDATE progress_mapel SET bab3 = 1 WHERE user_id = ?")
            ->execute([$user_id]);
    } catch (PDOException $e) {
        // ignore if columns/table missing
    }
}

/* Tambah XP dan points (satu kali) */
try {
    $xp_update = $pdo->prepare("UPDATE users SET xp = xp + ?, coins = coins + ? WHERE id = ?");
    $xp_update->execute([$xp_session, $benar * 15, $user_id]); // coins per benar = 15 sesuai kuis3
} catch (PDOException $e) {
    // ignore
}

/* Tambah POINTS leaderboard — 1 soal = 10 points (jika ada kolom points) */
$points_to_add = $benar * 10;
try {
    $point_update = $pdo->prepare("UPDATE users SET points = points + ? WHERE id = ?");
    $point_update->execute([$points_to_add, $user_id]);
} catch (PDOException $e) {
    // ignore
}

/* BERSIHKAN SESSION KUIS 3 */
unset($_SESSION['kuis3_no']);
unset($_SESSION['kuis3_benar']);
unset($_SESSION['kuis3_xp']);
unset($_SESSION['kuis3_skor']);
unset($_SESSION['kuis3_token']);
unset($_SESSION['kuis3_popup']);
unset($_SESSION['kuis3_total']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kuis 3 — Selesai</title>
<style>
body { font-family: Poppins, sans-serif; background: linear-gradient(135deg,#eef1ff,#f7e7ff); padding:40px; display:flex; justify-content:center; }
.card{ background:#fff; padding:28px; border-radius:14px; width:540px; box-shadow:0 12px 30px rgba(0,0,0,0.08); text-align:center; }
h1{ margin:0 0 14px }
.result-box{ font-size:18px; font-weight:700; margin:12px 0 }
.btn{ display:inline-block; padding:10px 18px; background:#5a3cff; color:#fff; border-radius:10px; text-decoration:none; margin-top:16px }
.note{ color:#666; margin-top:10px }
</style>
</head>
<body>
<div class="card">
    <h1>🎉 Kuis 3 Selesai!</h1>

    <div class="result-box">Benar: <?= htmlspecialchars($benar) ?> / <?= htmlspecialchars($total_soal) ?></div>
    <div class="result-box">Skor: <?= htmlspecialchars($persen) ?>%</div>
    <div class="result-box">XP didapat (session): <?= htmlspecialchars($xp_session) ?> XP</div>
    <div class="note">
        <?php if ($persen == 100): ?>
            🎉 Mantap! Kamu menjawab semua benar — Materi berikutnya telah terbuka.
        <?php else: ?>
            ❗ Belum 100% — coba lagi untuk membuka materi berikutnya.
        <?php endif; ?>
    </div>

    <a class="btn" href="dashboard.php">Kembali ke Dashboard</a>
</div>
</body>
</html>
