<?php
// kuis2.php — Game-style Clue Quiz (Materi 2 Final)

require 'config.php';

if (!is_logged()) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user']['id'];

/* ============================
   DATA SOAL
   ============================ */
$soal = [
    1 => [
        "tanya" => "🧩 Clue: Aku adalah tulang rangka website. Tanpaku, tidak ada teks, gambar, tombol, atau struktur halaman. Aku ditulis dengan tag seperti <header> dan <section>. Siapakah aku?",
        "opsi"  => ["HTML", "CSS", "JavaScript", "Python"],
        "benar" => "HTML"
    ],
    2 => [
        "tanya" => "🎨 Clue: Tugasku mempercantik tampilan. Aku mengatur warna, font, layout, jarak, sampai animasi. Tanpa aku website terlihat polos. Siapakah aku?",
        "opsi"  => ["CSS", "HTML", "JavaScript", "PHP"],
        "benar" => "CSS"
    ],
    3 => [
        "tanya" => "⚡ Clue: Aku memberi aksi pada website. Jika kamu klik dan muncul animasi, itu kerjaku. Popup, validasi form, dan interaksi lainnya. Siapakah aku?",
        "opsi"  => ["JavaScript", "HTML", "CSS", "Java"],
        "benar" => "JavaScript"
    ],
    4 => [
        "tanya" => "🔗 Clue: Ada 3 elemen utama web: aku sebagai struktur, temanku sebagai desain, dan satu lagi memberi interaksi. Aku adalah…",
        "opsi"  => ["HTML", "CSS", "JavaScript", "React"],
        "benar" => "HTML"
    ],
    5 => [
        "tanya" => "🖼️ Clue: Warna, ukuran teks, jarak antar elemen, layout, background—itu semua pekerjaanku. Tanpa aku, website terlihat kusam. Siapakah aku?",
        "opsi"  => ["CSS", "JavaScript", "HTML", "XML"],
        "benar" => "CSS"
    ],
    6 => [
        "tanya" => "🧠 Clue: Aku menjalankan logika seperti popup, animasi, tombol interaktif, dan menu dropdown. Aku disingkat JS. Siapakah aku?",
        "opsi"  => ["JavaScript", "CSS", "C#", "Node.js"],
        "benar" => "JavaScript"
    ],
    7 => [
        "tanya" => "📑 Clue: Aku berada di bagian paling atas halaman web. Biasanya berisi logo atau judul. Bagian website apakah aku?",
        "opsi"  => ["Header", "Footer", "Sidebar", "Content"],
        "benar" => "Header"
    ],
    8 => [
        "tanya" => "📌 Clue: Aku berada di samping website. Tempat menu tambahan atau widget diletakkan. Apakah aku?",
        "opsi"  => ["Sidebar", "Navbar", "Header", "Footer"],
        "benar" => "Sidebar"
    ],
    9 => [
        "tanya" => "📚 Clue: Aku adalah isi utama halaman web. Artikel, materi, video, gambar—semua ada di sini. Siapakah aku?",
        "opsi"  => ["Content", "Footer", "Navbar", "Sidebar"],
        "benar" => "Content"
    ],
    10 => [
        "tanya" => "🧩 Clue: Kami bertiga adalah paket lengkap front-end: satu untuk struktur, satu untuk tampilan, satu untuk interaksi. Kami adalah…",
        "opsi"  => ["HTML, CSS, JavaScript", "PHP, SQL, Python", "Chrome, Firefox, Edge", "UI, UX, API"],
        "benar" => "HTML, CSS, JavaScript"
    ],
];

$total_soal = count($soal);
$xp_per_soal = 10;
$coin_per_soal = 10;

/* ============================
   SESSION INIT
   ============================ */
if (!isset($_SESSION['kuis2_no']) || !is_int($_SESSION['kuis2_no'])) {
    $_SESSION['kuis2_no']    = 1;
    $_SESSION['kuis2_benar'] = 0;
    $_SESSION['kuis2_xp']    = 0;
    unset($_SESSION['kuis2_popup']);
}

$no = $_SESSION['kuis2_no'];

if ($no > $total_soal) {
    header("Location: kuis2_selesai.php");
    exit;
}

/* ============================
   HANDLE JAWABAN
   ============================ */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $tok = $_POST['form_token'] ?? "";
    $sess_tok = $_SESSION['kuis2_token'] ?? "";

    unset($_SESSION['kuis2_token']);

    if ($tok !== $sess_tok) {
        header("Location: kuis2.php");
        exit;
    }

    $jawaban = trim($_POST['jawaban']);
    $kunci   = $soal[$no]['benar'];

    $correct = ($jawaban === $kunci);
    $_SESSION['kuis2_popup'] = $correct ? "benar" : "salah";

    if ($correct) {
        $_SESSION['kuis2_benar']++;
        $_SESSION['kuis2_xp'] += $xp_per_soal;

        $pdo->prepare("UPDATE users SET xp = xp + ?, coins = coins + ? WHERE id = ?")
            ->execute([$xp_per_soal, $coin_per_soal, $user_id]);
    }

    $_SESSION['kuis2_no']++;

    if ($_SESSION['kuis2_no'] > $total_soal) {
        header("Location: kuis2_selesai.php");
        exit;
    }

    header("Location: kuis2.php");
    exit;
}

/* ============================
   POPUP
   ============================ */
$popup_html = "";
if (isset($_SESSION['kuis2_popup'])) {

    $is_correct = $_SESSION['kuis2_popup'] === "benar";

    $popup_html = "
    <div class='popup'>
        <div class='popup-box ".($is_correct ? "correct" : "wrong")."'>
            <div class='popup-icon'>".($is_correct ? "✓" : "✕")."</div>
            <h2>".($is_correct ? "Jawaban Benar!" : "Salah!")."</h2>
            <p>".($is_correct ? "Keren! Kamu dapat +$xp_per_soal XP +$coin_per_soal Koin!" : "Tetap semangat, kamu pasti bisa!")."</p>
            <button id='nextBtn' class='popup-btn'>Lanjut</button>
        </div>
    </div>";

    unset($_SESSION['kuis2_popup']);
}

/* TOKEN */
$form_token = bin2hex(random_bytes(12));
$_SESSION['kuis2_token'] = $form_token;

$current = $soal[$no];
$session_xp = $_SESSION['kuis2_xp'];

?>
<!doctype html>
<html lang="id">

<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Kuis 2 — Clue Quiz</title>

<style>
:root {
    --accent1:#6a5aff;
    --accent2:#4ec5ff;
    --good:#2ecc71;
    --bad:#ff5c5c;
    --text:#1b1b1b;
    --text2:#60677a;
}

/* GLOBAL */
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    min-height:100vh;
    background:linear-gradient(135deg,#a9c9ff, #ffbbec);
    color:var(--text);
    padding-bottom:40px;
}

/* CONTAINER */
.container{
    max-width:900px;
    margin:40px auto;
    padding:20px;
}

.topbar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}

.brand{
    font-size:24px;
    font-weight:900;
    color:var(--accent1);
}

.session-info{
    color:var(--text2);
    font-weight:700;
}

/* CARD */
.game-card{
    background:#f8f9ff;
    padding:24px;
    border-radius:20px;
    box-shadow:0 8px 30px rgba(0,0,0,.08);
    border:1px solid #ececff;
}

.question{
    padding:18px;
    background:#fff;
    border-left:4px solid var(--accent1);
    border-radius:12px;
    font-size:20px;
    font-weight:800;
    color:#222;
}

.clue{
    margin-top:10px;
    color:var(--text2);
    font-size:15px;
}

/* OPTIONS */
.options{
    margin-top:22px;
    display:grid;
    gap:14px;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
}

.option{
    padding:16px;
    border-radius:14px;
    background:white;
    cursor:pointer;
    border:2px solid #e0e4ff;
    transition:.2s;
    font-weight:600;
}

.option:hover{
    transform:translateY(-5px);
    border-color:var(--accent1);
}

.option.selected{
    background:#f0f2ff;
    border-color:var(--accent1);
}

/* SEND BUTTON */
.actions{
    margin-top:20px;
    display:flex;
    justify-content:flex-end;
}

.btn{
    padding:12px 20px;
    border-radius:12px;
    background:linear-gradient(90deg,var(--accent1),var(--accent2));
    color:white;
    font-weight:800;
    border:none;
    cursor:pointer;
}

/* POPUP OVERLAY */
.popup{
    position:fixed;
    inset:0;
    display:flex;
    align-items:center;
    justify-content:center;
    background:rgba(0,0,0,.5);
    backdrop-filter:blur(4px);
    z-index:999;
}

/* POPUP BOX */
.popup-box{
    width:420px;
    padding:28px;
    border-radius:20px;
    text-align:center;
    animation:pop .3s ease;
    color:#fff;
}

.popup-box.correct{ background:#2ecc71e6; }
.popup-box.wrong{ background:#ff5c5ce6; }

.popup-icon{
    font-size:50px;
    margin-bottom:10px;
}

.popup-btn{
    margin-top:18px;
    padding:12px 20px;
    border-radius:12px;
    border:none;
    background:white;
    color:#111;
    font-weight:800;
    cursor:pointer;
}

@keyframes pop{
    from{transform:scale(.5);opacity:0;}
    to{transform:scale(1);opacity:1;}
}
</style>
</head>

<body>

<div class="container">

    <div class="topbar">
        <div class="brand">E-Learning — Kuis 2</div>
        <div class="session-info">
            Soal <?= $no ?>/<?= $total_soal ?> • XP: <strong><?= $session_xp ?></strong>
        </div>
    </div>

    <div class="game-card">
        <div class="question"><?= $current['tanya'] ?></div>
        <div class="clue">💡 Clue: Baca cluenya baik-baik!</div>

        <form id="quizForm" method="POST">
            <input type="hidden" name="jawaban" id="jawabanInput">
            <input type="hidden" name="form_token" value="<?= $form_token ?>">

            <div class="options">
                <?php foreach ($current['opsi'] as $ops): ?>
                <div class="option" data-value="<?= htmlspecialchars($ops) ?>">
                    <?= htmlspecialchars($ops) ?>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="actions">
                <button type="button" id="submitBtn" class="btn">Kirim Jawaban</button>
            </div>
        </form>
    </div>
</div>

<?= $popup_html ?>

<script>
let selected = null;

document.querySelectorAll(".option").forEach(opt=>{
    opt.onclick = ()=>{
        document.querySelectorAll(".option").forEach(o=>o.classList.remove("selected"));
        opt.classList.add("selected");
        selected = opt.dataset.value;
    };
});

document.getElementById("submitBtn").onclick = ()=>{
    if(!selected) return alert("Pilih jawaban dulu!");
    document.getElementById("jawabanInput").value = selected;
    document.getElementById("quizForm").submit();
};

if(document.getElementById("nextBtn")){
    document.getElementById("nextBtn").onclick = ()=> window.location.href="kuis2.php";
}
</script>

</body>
</html>
