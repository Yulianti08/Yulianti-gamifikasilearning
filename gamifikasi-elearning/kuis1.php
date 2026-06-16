<?php
require 'config.php';

if (!is_logged()) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user']['id'];

/* =========================
   SOAL SESUAI MATERI 1
   ========================= */
$soal = [
    1 => "elearning",
    2 => "fleksibel",
    3 => "lms",
    4 => "assessment",
    5 => "webinar"
];

$total_soal = count($soal);
$xp = 10;
$coin = 10;

/* =========================
   INIT SESSION
   ========================= */
if (!isset($_SESSION['kuis1_no'])) {
    $_SESSION['kuis1_no'] = 1;
    $_SESSION['kuis1_xp'] = 0;
    $_SESSION['kuis1_benar'] = 0;
}
$no = $_SESSION['kuis1_no'];

if ($no > $total_soal) {
    header("Location: kuis1_selesai.php");
    exit;
}

$jawaban_benar = $soal[$no];

/* =========================
   SCRAMBLE KATA
   ========================= */
function shuffleWord($word) {
    $arr = preg_split('//u', $word, -1, PREG_SPLIT_NO_EMPTY);
    shuffle($arr);
    return implode("", $arr);
}
$acak = strtoupper(shuffleWord($jawaban_benar));

/* =========================
   BUAT 4 PILIHAN GANDA
   ========================= */
$opsi = [$jawaban_benar];

/* pilih palsu khusus materi e-learning */
$fake_pool = [
    "elearn", "platform", "digital", "konten", "fleksibelitas", "learning",
    "lsm", "msl", "assesment", "webner", "forum", "kelas", "module"
];

shuffle($fake_pool);

foreach ($fake_pool as $fake) {
    if (count($opsi) >= 4) break;
    if (strtolower($fake) !== strtolower($jawaban_benar)) {
        $opsi[] = strtolower($fake);
    }
}

shuffle($opsi);

/* =========================
   HANDLE SUBMIT
   ========================= */
if (isset($_POST['jawaban'])) {
    $jawab = strtolower($_POST['jawaban']);

    if ($jawab === strtolower($jawaban_benar)) {
        $_SESSION['kuis1_benar']++;
        $_SESSION['kuis1_xp'] += $xp;

        $pdo->prepare("UPDATE users SET xp = xp + ?, coins = coins + ? WHERE id = ?")
            ->execute([$xp, $coin, $user_id]);

        $_SESSION['popup'] = "benar";
    } else {
        $_SESSION['popup'] = "salah";
    }

    $_SESSION['kuis1_no']++;
    header("Location: kuis1.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kuis – Tebak Kata</title>

<style>
    body {
        font-family: Poppins;
        background: linear-gradient(135deg,#a9c9ff, #ffbbec);
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        margin: 0;
    }
    .card {
        width: 430px;
        background: #fff;
        padding: 30px;
        border-radius: 18px;
        text-align: center;
        box-shadow: 0 12px 30px rgba(0,0,0,.15);
        animation: fadeIn .5s ease;
    }
    .scramble {
        background: #f3f0ff;
        padding: 15px;
        border-radius: 12px;
        font-size: 32px;
        font-weight: 700;
        letter-spacing: 5px;
        margin: 20px 0;
        color: #4420aa;
    }
    .option {
        background: #f6f3ff;
        padding: 12px;
        margin: 10px 0;
        border-radius: 12px;
        cursor: pointer;
        border: 2px solid transparent;
        transition: .2s;
        font-weight: 600;
    }
    .option:hover {
        background: #efe7ff;
        border-color: #5a00e0;
    }
    .popup {
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,.55);
        display: flex;
        justify-content: center;
        align-items: center;
        animation: fadeIn .3s;
    }
    .popup-box {
        background: #fff;
        width: 300px;
        padding: 25px;
        text-align: center;
        border-radius: 16px;
        animation: scaleIn .3s;
    }
    button {
        margin-top: 12px;
        padding: 10px;
        width: 100%;
        border: none;
        border-radius: 12px;
        background: #5a00e0;
        font-size: 15px;
        color: white;
        cursor: pointer;
        transition: .2s;
        font-weight: 600;
    }
    button:hover { background: #7d3cff; }
    @keyframes scaleIn { from {transform:scale(.7)} to {transform:scale(1)} }
    @keyframes fadeIn { from {opacity:0} to {opacity:1} }
</style>

</head>
<body>

<div class="card">
    <h2>Kuis Tebak Kata</h2>
    <p>Soal <?= $no ?> / <?= $total_soal ?></p>

    <div class="scramble"><?= $acak ?></div>

    <?php foreach ($opsi as $o): ?>
        <form method="POST">
            <input type="hidden" name="jawaban" value="<?= $o ?>">
            <div class="option" onclick="this.parentNode.submit();">
                <?= ucfirst($o) ?>
            </div>
        </form>
    <?php endforeach; ?>
</div>

<?php if (isset($_SESSION['popup'])): ?>
<div class="popup">
    <div class="popup-box">
        <h3><?= $_SESSION['popup'] === 'benar' ? 'Benar!' : 'Salah!' ?></h3>
        <button onclick="location.href='kuis1.php'">Lanjut</button>
    </div>
</div>
<?php unset($_SESSION['popup']); endif; ?>

</body>
</html>
