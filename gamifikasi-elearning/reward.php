<?php
// reward.php
require "config.php";

if (!is_logged()) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user']['id'];

/* ===========================
   AMBIL DATA DARI PROGRESS
=========================== */

/* Ambil data user untuk name dan coins */
$stmt = $pdo->prepare("SELECT name, coins FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    header("Location: logout.php");
    exit;
}

$name  = htmlspecialchars($user['name']);
$coins = (int)$user['coins'];

/* Ambil LEVEL dari tabel progress (SAMA seperti dashboard) */
$stmt2 = $pdo->prepare("
    SELECT level 
    FROM progress 
    WHERE user_id = ?
");
$stmt2->execute([$user_id]);
$progress = $stmt2->fetch(PDO::FETCH_ASSOC);

/* Jika belum ada progress -> buat default */
if (!$progress) {
    $pdo->prepare("
        INSERT INTO progress (user_id, level, quiz1_correct, total_quiz1, quiz2_correct, total_quiz2)
        VALUES (?, 1, 0, 5, 0, 10)
    ")->execute([$user_id]);

    $level = 1;
} else {
    $level = (int)$progress['level'];
}

/* Sinkronkan ke session */
$_SESSION['user']['coins'] = $coins;
$_SESSION['user']['level'] = $level;
?>

<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Reward & Level</title>

<style>
:root{
  --bg1:#a9c9ff; --bg2:#ffbbec;
  --nav1:#7744ff; --nav2:#d3b3ff;
  --accent:#5a31ff;
}
html,body{height:100%;margin:0;font-family:Poppins, sans-serif;background:linear-gradient(135deg,var(--bg1),var(--bg2));}
.navbar{
  width:100%; background: linear-gradient(135deg,var(--nav1),var(--nav2));
  padding:14px 20px; color:#fff; font-weight:700; box-shadow:0 4px 12px rgba(0,0,0,0.12);
}
.container{max-width:980px;margin:40px auto 0; padding:20px; text-align:center;}
.card{
  background:rgba(255,255,255,0.95); width:520px;margin:40px auto;padding:28px;border-radius:18px;
  box-shadow:0 10px 30px rgba(0,0,0,0.12); position:relative; overflow:visible;
}

/* loading overlay */
#loadingOverlay{
  position:fixed;inset:0;background:rgba(255,255,255,0.95);display:flex;align-items:center;justify-content:center;z-index:60;
  transition:opacity .4s;
}
.loader{
  width:82px;height:82px;border-radius:50%;border:8px solid rgba(90,49,255,0.12);position:relative;
  display:flex;align-items:center;justify-content:center;
}
.loader::after{content:"";position:absolute;width:24px;height:24px;border-radius:50%;border:6px solid transparent;border-top-color:var(--accent);animation:spin 1s linear infinite}
@keyframes spin{to{transform:rotate(360deg)}}

/* gift animation */
.gift-wrap{margin-top:6px;}
.gift{
  width:180px;height:160px;margin:16px auto 8px;position:relative;perspective:800px;
}
.box{
  width:180px;height:100px;background:#ff6fb1;border-radius:10px;position:absolute;bottom:0;left:0;right:0;margin:auto;box-shadow:0 8px 18px rgba(0,0,0,0.12);
  transform-origin:center bottom;transition:transform .8s cubic-bezier(.2,.9,.2,1);
}
.lid{
  width:190px;height:48px;background:#ffd15c;border-radius:10px 10px 0 0;position:absolute;top:-20px;left:-5px;transform-origin:center right;
  transform:rotateX(0deg);box-shadow:0 8px 18px rgba(0,0,0,0.12);transition:transform .8s cubic-bezier(.2,.9,.2,1);
}
.ribbon{
  position:absolute;left:50%;top:10px;transform:translateX(-50%);width:12px;height:120px;background:#7b25ff;border-radius:8px;box-shadow:0 6px 10px rgba(0,0,0,0.08);
}
.bow{
  position:absolute;left:50%;top:-8px;transform:translateX(-50%);width:68px;height:44px;border-radius:20px;background:#7b25ff;display:flex;justify-content:center;align-items:center;color:#fff;font-weight:700;
  box-shadow:0 8px 20px rgba(0,0,0,0.12);opacity:0;transform:scale(.6);
  transition:opacity .4s, transform .5s;
}

/* sparkle */
.sparkle{position:absolute;pointer-events:none;}
.sparkle div{width:10px;height:10px;background:radial-gradient(circle,#fff,rgba(255,255,255,0.05));border-radius:50%;opacity:.95;box-shadow:0 6px 18px rgba(90,49,255,0.12)}

/* confetti canvas sits over box area */
#confetti{position:absolute;left:0;top:0;width:100%;height:100%;pointer-events:none;}

/* details */
h1{color:var(--accent);margin:6px 0 0 0}
.level{font-size:20px;margin:12px 0;color:#222;font-weight:700}
.coins{font-size:18px;color:#333;margin:8px 0}
.message{color:#444;margin-top:10px}
.btn{
  display:inline-block;padding:10px 18px;border-radius:10px;background:var(--accent);color:#fff;text-decoration:none;font-weight:600;margin-top:16px;
  box-shadow:0 8px 22px rgba(90,49,255,0.18);
}

/* reveal states */
.revealed .lid{transform: rotateX(-80deg) translateY(-10px) rotateZ(-8deg);}
.revealed .box{transform:scale(1.02) translateY(-6px)}
.revealed .bow{opacity:1;transform:scale(1)}
/* small responsive */
@media(max-width:560px){ .card{width:90%;} .gift{transform:scale(.85)} }
</style>
</head>
<body>

<div class="navbar">🎁 Reward Level</div>

<!-- full-screen loading overlay shown first -->
<div id="loadingOverlay" aria-hidden="false">
  <div style="text-align:center">
    <div class="loader" role="img" aria-label="loading"></div>
    <div style="margin-top:12px;color:#555;font-weight:600">Memuat reward... 🎉</div>
  </div>
</div>

<div class="container">
  <div class="card" id="card">
    <h1>Level Kamu</h1>
    <div class="gift-wrap">
      <div class="gift" id="giftBox">
        <div class="sparkle" id="sparkles" style="left:50%;top:-40px"></div>
        <div class="lid" id="lid"></div>
        <div class="box" id="box"></div>
        <div class="ribbon"></div>
        <div class="bow" id="bow">✨</div>
        <canvas id="confetti"></canvas>
      </div>
    </div>

    <div class="level">🔥 <strong id="levelText">Level <?= $level ?></strong></div>
    <div class="coins">💰 <strong id="coinsText"><?= $coins ?></strong> Koin</div>
    <div class="message" id="messageText">Selamat! Terus selesaikan materi & kuis untuk naik level berikutnya.</div>

    <a class="btn" id="btnBack" href="dashboard.php" style="display:none">Kembali ke Dashboard</a>
  </div>
</div>

<script>
/* reward.js inline
   - Loading overlay (2s) -> reveal gift animation
   - Play speech (energetic) via SpeechSynthesis (voice B style)
   - Play coin sound via WebAudio (sequence)
   - Confetti canvas
*/
const loading = document.getElementById('loadingOverlay');
const giftBox = document.getElementById('giftBox');
const lid = document.getElementById('lid');
const box = document.getElementById('box');
const bow = document.getElementById('bow');
const btnBack = document.getElementById('btnBack');
const levelText = document.getElementById('levelText');
const coinsText = document.getElementById('coinsText');
const messageText = document.getElementById('messageText');
const confettiCanvas = document.getElementById('confetti');
confettiCanvas.width = giftBox.clientWidth;
confettiCanvas.height = giftBox.clientHeight;

/* small sparkle elements */
function createSparkles(){
  const sparkles = document.getElementById('sparkles');
  sparkles.innerHTML = '';
  for(let i=0;i<8;i++){
    const d = document.createElement('div');
    d.style.position='absolute';
    d.style.left = (10 + Math.random()*160)+'px';
    d.style.top = (Math.random()*60)+'px';
    d.style.transform = `scale(${0.6+Math.random()*1})`;
    d.style.opacity = 0.9;
    d.style.filter = 'blur(0.3px)';
    sparkles.appendChild(d);
    (function(el){
      setInterval(()=> {
        el.style.transform = `translateY(${ -6 + Math.random()*12 }px) scale(${0.6+Math.random()*0.8})`;
        el.style.opacity = 0.5 + Math.random()*0.6;
      }, 450 + Math.random()*800);
    })(d);
  }
}

/* confetti simple implementation */
function launchConfetti(){
  const ctx = confettiCanvas.getContext('2d');
  const W = confettiCanvas.width;
  const H = confettiCanvas.height;
  const pieces = [];
  const colors = ['#ffdd57','#ff6fb1','#7b25ff','#5ad1ff','#ffd15c'];

  for(let i=0;i<80;i++){
    pieces.push({
      x: Math.random()*W,
      y: Math.random()*H - H,
      w: 6 + Math.random()*8,
      h: 6 + Math.random()*8,
      c: colors[Math.floor(Math.random()*colors.length)],
      vy: 1 + Math.random()*4,
      vx: -2 + Math.random()*4,
      r: Math.random()*360
    });
  }

  let anim;
  function frame(){
    ctx.clearRect(0,0,W,H);
    pieces.forEach(p=>{
      ctx.save();
      ctx.translate(p.x,p.y);
      ctx.rotate(p.r*Math.PI/180);
      ctx.fillStyle = p.c;
      ctx.fillRect(-p.w/2, -p.h/2, p.w, p.h);
      ctx.restore();
      p.x += p.vx; p.y += p.vy; p.r += 6;
      if(p.y > H + 20){ p.y = -20; p.x = Math.random()*W; }
    });
    anim = requestAnimationFrame(frame);
  }
  cancelAnimationFrame(anim);
  frame();

  // stop after 4s
  setTimeout(()=> cancelAnimationFrame(anim), 4000);
}

/* WebAudio coin 'plink' sequence */
function playCoinSequence(){
  try{
    const AudioCtx = window.AudioContext || window.webkitAudioContext;
    const ctx = new AudioCtx();
    const now = ctx.currentTime;
    const notes = [880, 988, 1175, 1318]; // rising plinks
    notes.forEach((freq,i)=>{
      const o = ctx.createOscillator();
      const g = ctx.createGain();
      o.type = 'sine';
      o.frequency.value = freq;
      g.gain.value = 0;
      o.connect(g); g.connect(ctx.destination);
      o.start(now + i*0.12);
      g.gain.setValueAtTime(0, now + i*0.12);
      g.gain.linearRampToValueAtTime(0.14, now + i*0.12 + 0.01);
      g.gain.exponentialRampToValueAtTime(0.0001, now + i*0.12 + 0.5);
      o.stop(now + i*0.12 + 0.55);
    });
  }catch(e){
    // not supported -> ignore
    console.log('audio err',e);
  }
}

/* use SpeechSynthesis for voice B (energetic) */
function speakEnergetic(text){
  if (!window.speechSynthesis) return;
  const utter = new SpeechSynthesisUtterance(text);
  // attempt to pick an energetic Indonesian voice if available
  utter.lang = 'id-ID';
  utter.rate = 1; // normal-fast
  utter.pitch = 1.2;
  // try to pick a voice with 'female' or 'Google' in name for energy
  const voices = window.speechSynthesis.getVoices();
  if (voices && voices.length){
    let pick = voices.find(v=>/google/i.test(v.name) && /id/i.test(v.lang));
    if(!pick) pick = voices.find(v=>/female|woman|anna|sara|maja/i.test(v.name.toLowerCase()));
    if(!pick) pick = voices[0];
    if(pick) utter.voice = pick;
  }
  window.speechSynthesis.cancel();
  window.speechSynthesis.speak(utter);
}

/* the main sequence */
function revealSequence(){
  // create sparkles
  createSparkles();

  // lid open + bow appear
  const card = document.getElementById('card');
  setTimeout(()=> {
    card.classList.add('revealed');
    // confetti & sounds
    setTimeout(()=> {
      // speech
      const speechText = "Horee! Kamu mendapatkan reward baru. Tetap semangat belajar ya!";
      speakEnergetic(speechText);
      // coin sound
      playCoinSequence();
      // show confetti
      launchConfetti();
      // show back button
      btnBack.style.display = 'inline-block';
      // small visual flourish on bow
      bow.style.transform = 'scale(1.06)';
      setTimeout(()=> bow.style.transform = 'scale(1)', 600);
    },450);
  }, 350);
}

/* show final after loading */
window.addEventListener('load', ()=> {
  // simulate loading duration (2s) then reveal
  setTimeout(()=>{
    loading.style.opacity = 0;
    loading.setAttribute('aria-hidden','true');
    setTimeout(()=> loading.style.display='none', 420);
    // reveal animation sequence
    revealSequence();
  }, 1200); // quick feel; you can increase to 1800-2200ms if you want
});

/* ensure confetti canvas matches gift area on resize */
window.addEventListener('resize', ()=> {
  confettiCanvas.width = giftBox.clientWidth;
  confettiCanvas.height = giftBox.clientHeight;
});
</script>
</body>
</html>
