<?php
// kuis3.php (game-style targets)
// Jangan panggil session_start() di sini — asumsi config.php sudah memanggilnya
require 'config.php';

if (!is_logged()) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user']['id'];

/* =========================
   SOAL KUIS 3
   ========================= */
$soal3 = [
    [
        "tanya" => "Apa itu Gamifikasi?",
        "opsi"  => ["Memberikan elemen game di non-game", "Membuat game baru", "Aplikasi bermain game", "Bukan apa-apa"],
        "benar" => "Memberikan elemen game di non-game"
    ],
    [
        "tanya" => "Elemen gamifikasi di bawah ini adalah...",
        "opsi"  => ["Level, XP, Reward", "Buku, Pensil, Tas", "Makanan Ringan", "Cuaca Cerah"],
        "benar" => "Level, XP, Reward"
    ],
    [
        "tanya" => "Manakah yang termasuk mekanik gamifikasi?",
        "opsi"  => ["Leaderboard", "Catatan pribadi", "Folder", "Printer"],
        "benar" => "Leaderboard"
    ],
    [
        "tanya" => "Fungsi XP pada sistem pembelajaran gamified?",
        "opsi"  => ["Menunjukkan progres/pencapaian", "Menambah ukuran font", "Menyimpan file", "Mengatur tema"],
        "benar" => "Menunjukkan progres/pencapaian"
    ],
    [
        "tanya" => "Apa itu 'badge' dalam gamifikasi?",
        "opsi"  => ["Sertifikat kecil/ikon penghargaan", "Poin mata uang", "Nama pengguna", "Password"],
        "benar" => "Sertifikat kecil/ikon penghargaan"
    ]
];

$total_soal = count($soal3);
$xp_per_soal = 15;   // lebih tinggi untuk level 3
$coin_per_soal = 15; // lebih tinggi untuk level 3

/* =========================
   INIT SESSION (1-based index)
   ========================= */
if (!isset($_SESSION['kuis3_no']) || !is_int($_SESSION['kuis3_no'])) {
    $_SESSION['kuis3_no']    = 1;
    $_SESSION['kuis3_benar'] = 0;
    $_SESSION['kuis3_xp']    = 0;
    $_SESSION['kuis3_skor']  = 0;
    unset($_SESSION['kuis3_popup']);
    // simpan total agar kuis3_selesai tahu total soal
    $_SESSION['kuis3_total'] = $total_soal;
}

$no = (int) $_SESSION['kuis3_no'];

if ($no > $total_soal) {
    header("Location: kuis3_selesai.php");
    exit;
}

/* =========================
   HANDLE SUBMIT (POST)
   - tidak mengupdate DB per soal — hanya session
   - DB akan diupdate di kuis3_selesai.php
   ========================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token_ok = isset($_POST['form_token']) && isset($_SESSION['kuis3_token']) && $_POST['form_token'] === $_SESSION['kuis3_token'];
    unset($_SESSION['kuis3_token']);

    if (!$token_ok) {
        header("Location: kuis3.php");
        exit;
    }

    $jawaban = trim($_POST['jawaban'] ?? '');
    $kunci = $soal3[$no - 1]['benar'] ?? null;

    $_SESSION['kuis3_popup'] = ($jawaban !== "" && $jawaban === $kunci) ? "benar" : "salah";

    if ($jawaban !== "" && $jawaban === $kunci) {
        $_SESSION['kuis3_benar']++;
        $_SESSION['kuis3_xp'] += $xp_per_soal;
        $_SESSION['kuis3_skor']++;
    }

    // next
    $_SESSION['kuis3_no']++;

    if ($_SESSION['kuis3_no'] > $total_soal) {
        header("Location: kuis3_selesai.php");
        exit;
    }

    header("Location: kuis3.php");
    exit;
}

/* =========================
   POPUP HTML
   ========================= */
$popup_html = "";
if (isset($_SESSION['kuis3_popup'])) {
    $isCorrect = $_SESSION['kuis3_popup'] === "benar";
    $popup_html = "
    <div id='popup' class='popup' role='dialog' aria-live='polite'>
        <div class='popup-box'>
            <div class='icon'>".($isCorrect ? "✓" : "✕")."</div>
            <h2>".($isCorrect ? "Benar! +{$xp_per_soal} XP +{$coin_per_soal} Koin!" : "Salah — lanjut ke soal berikutnya")."</h2>
            <button class='btn' id='continueBtn'>Lanjut →</button>
        </div>
    </div>";
    unset($_SESSION['kuis3_popup']);
}

/* token baru */
$form_token = bin2hex(random_bytes(12));
$_SESSION['kuis3_token'] = $form_token;

/* progress session untuk progress bar */
$session_xp = $_SESSION['kuis3_xp'] ?? 0;
$session_benar = $_SESSION['kuis3_benar'] ?? 0;

/* current question */
$current = $soal3[$no - 1];
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Kuis 3 — Game Target</title>
<style>
:root{--accent:#5a3cff;--accent2:#4e5bff;--bg-a:#a9c9ff;--bg-b:#ffbbec}
*{box-sizing:border-box;margin:0;padding:0}
html,body{height:100%;font-family:Poppins, sans-serif;background:linear-gradient(135deg,var(--bg-a),var(--bg-b));}
.container{max-width:980px;margin:36px auto;padding:20px}
.card{background:rgba(255,255,255,0.95);max-width:880px;margin:10px auto;padding:26px;border-radius:18px;box-shadow:0 12px 30px rgba(0,0,0,0.12)}
.meta{display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;gap:10px}
.progress-outer{flex:1;background:#eef1ff;border-radius:12px;padding:8px;margin-right:14px}
.progress-bar{height:14px;background:linear-gradient(90deg,var(--accent),var(--accent2));width:0%;border-radius:10px;transition:width .6s}
.xp{min-width:140px;text-align:right;font-weight:700;color:#333}
.question{font-size:22px;font-weight:800;color:#3a2bff;text-align:center;margin:12px 0}

/* arena & targets */
.arena{position:relative;height:320px;background:linear-gradient(180deg,#fff,#f0f4ff);border-radius:12px;overflow:hidden;border:2px solid rgba(90,49,255,0.06)}
.target{
  position:absolute;left:50%;transform:translateX(-50%);
  width:160px;padding:12px 10px;border-radius:12px;background:linear-gradient(180deg,#fff,#f8f9ff);
  box-shadow:0 8px 20px rgba(40,40,80,0.08);text-align:center;font-weight:700;cursor:pointer;border:3px solid transparent;
  transition:transform .12s,box-shadow .12s;
}
.target:hover{transform:scale(1.03);box-shadow:0 18px 40px rgba(70,80,200,0.08)}
/* different sizes */
.t1{width:160px}
.t2{width:140px}
.t3{width:120px}
.t4{width:100px}

/* animation - move up from bottom to top with varying speeds & horizontal drift */
@keyframes moveUp1 { 0%{bottom:-80px; left:10%} 100%{bottom:360px; left:5%} }
@keyframes moveUp2 { 0%{bottom:-100px; left:70%} 100%{bottom:360px; left:80%} }
@keyframes moveUp3 { 0%{bottom:-60px; left:30%} 100%{bottom:360px; left:25%} }
@keyframes moveUp4 { 0%{bottom:-90px; left:50%} 100%{bottom:360px; left:55%} }

.controls{display:flex;justify-content:space-between;align-items:center;margin-top:12px}
.ring{width:52px;height:52px;border-radius:50%;display:flex;align-items:center;justify-content:center;background:linear-gradient(180deg,#fff,#f3f6ff);box-shadow:0 8px 20px rgba(30,40,90,0.06);font-weight:800;color:var(--accent)}
.btn-submit{background:linear-gradient(90deg,var(--accent),var(--accent2));color:#fff;border:none;padding:12px 20px;border-radius:12px;cursor:pointer;font-weight:800}

/* popup */
.popup{position:fixed;inset:0;display:none;align-items:center;justify-content:center;background:rgba(0,0,0,0.45);z-index:80}
.popup.show{display:flex}
.popup-box{background:#fff;padding:26px;border-radius:14px;text-align:center;box-shadow:0 20px 50px rgba(0,0,0,0.12);max-width:420px;width:90%}
.icon{font-size:40px;margin-bottom:8px;color:var(--accent)}
.small{color:#666;margin-top:8px;font-size:14px}
.hint{font-size:13px;color:#555;margin-top:10px}
</style>
</head>
<body>
<div class="container">
  <div class="card" role="main" aria-labelledby="kuis-title">
    <div class="meta">
      <div class="progress-outer" aria-hidden="true">
        <div id="progressBar" class="progress-bar" style="width:<?= min(100, ($session_xp / max(1, $total_soal*$xp_per_soal))*100) ?>%"></div>
      </div>
      <div class="xp">Session XP: <span id="xpNow"><?= $session_xp ?></span></div>
    </div>

    <h1 id="kuis-title" class="question"><?= $no ?>. <?= htmlspecialchars($current['tanya']) ?></h1>

    <div class="arena" id="arena" aria-live="polite" aria-label="Arena target">
        <!-- targets will be injected by JS for nicer random positions & animations -->
    </div>

    <form id="quizForm" method="POST" style="display:none">
      <input type="hidden" name="jawaban" id="jawabanInput" value="">
      <input type="hidden" name="form_token" value="<?= htmlspecialchars($form_token) ?>">
    </form>

    <div class="controls">
      <div class="hint">XP tiap benar: <strong><?= $xp_per_soal ?></strong> · Koin tiap benar: <strong><?= $coin_per_soal ?></strong></div>
      <div>
        <span class="ring" id="timerRing">25</span>
        <button type="button" id="skipBtn" class="btn-submit">Lewati</button>
      </div>
    </div>

    <p class="small">Klik jawaban yang benar di target — target bergerak. Semakin cepat, semakin tegang!</p>
  </div>
</div>

<?= $popup_html ?>

<!-- Audio elements (will be played after user interaction) -->
<audio id="sfxClick" preload="auto">
  <source src="assets/click.mp3" type="audio/mpeg">
</audio>
<audio id="sfxCorrect" preload="auto">
  <source src="assets/correct.mp3" type="audio/mpeg">
</audio>
<audio id="sfxWrong" preload="auto">
  <source src="assets/wrong.mp3" type="audio/mpeg">
</audio>

<script>
// JS: generate moving targets, handle clicks, timer, audio unlock
const arena = document.getElementById('arena');
const question = <?= json_encode($current['tanya']) ?>;
const options = <?= json_encode($current['opsi']) ?>;
const correct = <?= json_encode($current['benar']) ?>;
const jawabanInput = document.getElementById('jawabanInput');
const quizForm = document.getElementById('quizForm');
const skipBtn = document.getElementById('skipBtn');
const timerRing = document.getElementById('timerRing');

let audioUnlocked = false;
const sfxClick = document.getElementById('sfxClick');
const sfxCorrect = document.getElementById('sfxCorrect');
const sfxWrong = document.getElementById('sfxWrong');

function unlockAudioOnFirstInteraction(){
  if (audioUnlocked) return;
  audioUnlocked = true;
  // try to play & immediately pause to unlock WebAudio/autoplay restrictions
  [sfxClick, sfxCorrect, sfxWrong].forEach(a => {
    a.volume = 0.9;
    a.play().catch(()=>{}); // some may fail silently
    a.pause();
    a.currentTime = 0;
  });
  // remove event listeners
  document.removeEventListener('click', unlockAudioOnFirstInteraction);
  document.removeEventListener('keydown', unlockAudioOnFirstInteraction);
}

// attach unlock handlers
document.addEventListener('click', unlockAudioOnFirstInteraction);
document.addEventListener('keydown', unlockAudioOnFirstInteraction);

// utility to create moving target elements
function createTargets(){
  arena.innerHTML = '';
  // shuffle options to randomize
  const shuffled = [...options].sort(()=>Math.random()-0.5);
  shuffled.forEach((opt, idx) => {
    const el = document.createElement('div');
    el.className = 'target t' + ((idx%4)+1);
    el.innerHTML = `<div>${opt}</div>`;
    // randomize starting left and animation speed
    const left = Math.random()*80; // percent
    el.style.left = (10 + left) + '%';
    // set bottom initially off-screen
    el.style.bottom = '-120px';

    // animation assignment
    const anim = ['moveUp1','moveUp2','moveUp3','moveUp4'][idx % 4];
    const dur = 8 + Math.random()*4; // 8-12s
    el.style.animation = `${anim} ${dur}s linear forwards`;
    el.style.animationDelay = (Math.random()*0.6) + 's';

    // click handler
    el.addEventListener('click', (e) => {
      if (!audioUnlocked) unlockAudioOnFirstInteraction();
      sfxClick.currentTime = 0; sfxClick.play().catch(()=>{});
      // register answer and submit
      jawabanInput.value = opt;
      // visual feedback
      if (opt === correct) {
        sfxCorrect.currentTime = 0; sfxCorrect.play().catch(()=>{});
        el.style.borderColor = '#2ecc71';
        el.style.transform = 'scale(1.08)';
      } else {
        sfxWrong.currentTime = 0; sfxWrong.play().catch(()=>{});
        el.style.borderColor = '#ff4d4d';
        el.classList.add('shake');
      }
      // small delay so user sees feedback
      setTimeout(()=> {
        quizForm.submit();
      }, 550);
    });

    arena.appendChild(el);
  });
}

// start targets
createTargets();

// Skip button (submit as blank/timeup)
skipBtn.addEventListener('click', ()=>{
  jawabanInput.value = "__SKIP__";
  quizForm.submit();
});

// Timer (25s)
let timeLeft = 25;
timerRing.textContent = timeLeft;
const timer = setInterval(()=>{
  timeLeft--;
  timerRing.textContent = timeLeft;
  if (timeLeft <= 6) timerRing.style.color = '#ff4d4d';
  if (timeLeft <= 0){
    clearInterval(timer);
    // submit timeup
    jawabanInput.value = "__TIMEUP__";
    quizForm.submit();
  }
}, 1000);

// popup handling (server-injected)
document.addEventListener('DOMContentLoaded', ()=>{
  const popup = document.getElementById('popup');
  if (popup){
    setTimeout(()=> popup.classList.add('show'), 100);
    const cont = document.getElementById('continueBtn');
    cont.addEventListener('click', ()=> {
      popup.classList.remove('show');
      window.location.href = 'kuis3.php';
    });
  }
});
</script>
</body>
</html>
