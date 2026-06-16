<?php 
require 'config.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user']['id'];

$query = $pdo->query("SELECT id, name, coins FROM users ORDER BY coins DESC");
$users = $query->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Leaderboard</title>

<style>
:root{
  --bg1:#a9c9ff; 
  --bg2:#ffbbec;
  --nav1:#7744ff; 
  --nav2:#d3b3ff;
  --accent:#6a35ff;
}

body{
    font-family:"Poppins",sans-serif;
    margin:0;
    padding:0;
    background:linear-gradient(135deg,var(--bg1),var(--bg2));
}

.navbar{
    width:100%;
    padding:16px 22px;
    background:linear-gradient(135deg,var(--nav1),var(--nav2));
    color:#fff;
    font-size:22px;
    font-weight:700;
}

.container{
    max-width:900px;
    margin:50px auto;
    padding:20px;
}

.card{
    background:rgba(255,255,255,0.95);
    padding:30px 28px;
    border-radius:20px;
    box-shadow:0 10px 28px rgba(0,0,0,0.15);
    text-align:center;
}

.title{
    font-size:32px;
    font-weight:700;
    background:linear-gradient(90deg,#5a31ff,#9a5bff);
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
    margin-bottom:10px;
}

.search-box{
    width:100%;
    padding:12px;
    font-size:16px;
    border-radius:12px;
    border:2px solid #d3b3ff;
    outline:none;
    margin-bottom:20px;
}

table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#7744ff;
    color:#fff;
    padding:14px;
    font-size:17px;
}

td{
    padding:14px;
    background:rgba(255,255,255,0.7);
    border-bottom:1px solid rgba(0,0,0,0.05);
}

.highlight td{
    background:linear-gradient(135deg,#b98bff,#d7c2ff) !important;
    font-weight:700;
}

.back-btn{
    margin-top:25px;
    display:inline-block;
    padding:12px 20px;
    border-radius:10px;
    color:#fff;
    text-decoration:none;
    background:var(--accent);
    font-weight:600;
}
</style>
</head>

<body>

<div class="navbar">🏆 Leaderboard</div>

<div class="container">
<div class="card">

    <div class="title">Peringkat Pemain</div>
    <p style="opacity:.8;">Lihat siapa yang paling banyak mengumpulkan koin ✨</p>

    <input type="text" id="search" class="search-box" placeholder="🔍 Cari nama…">

    <table>
        <tr>
            <th>Nama</th>
            <th>Koin</th>
        </tr>

        <?php foreach ($users as $u): ?>
        <tr class="row-user <?= ($u['id']==$user_id?'highlight':'') ?>">
            <td><?= htmlspecialchars($u['name']) ?></td>
            <td><?= $u['coins'] ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <a href="dashboard.php" class="back-btn">⬅ Kembali</a>

</div>
</div>

<script>
// SEARCH FILTER
document.getElementById("search").addEventListener("keyup", function () {
    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll(".row-user");

    rows.forEach(r => {
        let nama = r.children[0].innerText.toLowerCase();
        r.style.display = nama.includes(filter) ? "" : "none";
    });
});

// =====================
// 🔊 SUARA (FINAL)
// =====================
window.addEventListener("load", () => {
    speak("Berikut nama nama pemain beserta jumlah koinnya. Tetap semangat!");
});

function speak(text){
    const msg = new SpeechSynthesisUtterance(text);
    msg.lang = "id-ID";
    msg.rate = 1;
    msg.pitch = 1.1;
    msg.volume = 1;

    speechSynthesis.cancel();
    speechSynthesis.speak(msg);
}
</script>

</body>
</html>
