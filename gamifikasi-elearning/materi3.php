<?php
require 'config.php';

if (!is_logged()) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Materi 3 – Layouting Lanjut</title>

<style>
/* =======================
   GLOBAL
======================= */
body {
    margin: 0;
    padding: 0;
    font-family: "Poppins", sans-serif;
    background: linear-gradient(135deg, #a9c9ff, #ffbbec);
    animation: fadeIn 0.6s ease;
}

@keyframes fadeIn {
    from {opacity: 0; transform: translateY(10px);}
    to   {opacity: 1; transform: translateY(0);}
}

/* =======================
   TOP NOTIFICATION
======================= */
.notif {
    background: white;
    padding: 16px 25px;
    font-size: 18px;
    font-weight: 600;
    text-align: center;
    color: #4b3df9;
    border-bottom: 3px solid #4b3df9;
    box-shadow: 0 5px 20px rgba(0,0,0,0.12);
}

/* =======================
   WRAPPER CARD
======================= */
.container {
    max-width: 900px;
    margin: 40px auto;
    background: #ffffffd9;
    padding: 45px;
    border-radius: 25px;
    box-shadow: 0 18px 40px rgba(0,0,0,0.12);
    backdrop-filter: blur(6px);
}

/* =======================
   BADGE LEVEL
======================= */
.badge {
    display: inline-block;
    background: #ffce45;
    color: #5e3c00;
    padding: 8px 20px;
    font-weight: 700;
    border-radius: 30px;
    font-size: 15px;
    box-shadow: 0 6px 15px rgba(0,0,0,0.18);
    margin-bottom: 15px;
}

/* =======================
   TITLES
======================= */
h2 {
    text-align: center;
    color: #1c2638;
    font-size: 34px;
    font-weight: 800;
    margin-bottom: 10px;
}

.subjudul {
    margin-top: 28px;
    font-size: 22px;
    font-weight: 700;
    color: #263447;
}

/* =======================
   TEXT CONTENT
======================= */
p, ul li {
    color: #354152;
    font-size: 17px;
    line-height: 1.7;
}

ul li {
    margin-bottom: 10px;
}

/* =======================
   CODE BLOCK
======================= */
code {
    padding: 14px 18px;
    display: block;
    margin-top: 12px;
    background: #e9ecff;
    border-radius: 12px;
    border-left: 4px solid #4456ff;
    font-size: 15px;
    white-space: pre-line;
}

/* =======================
   INFO BOX
======================= */
.info {
    margin-top: 20px;
    background: linear-gradient(135deg, #dbffe8, #eafff3);
    border-left: 7px solid #00c45a;
    padding: 18px 20px;
    border-radius: 14px;
    font-size: 17px;
    color: #00692d;
    font-weight: 600;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
}

/* =======================
   BUTTON
======================= */
.btn {
    display: inline-block;
    margin-top: 35px;
    padding: 15px 28px;
    font-size: 19px;
    font-weight: 600;
    text-decoration: none;
    color: white;
    background: linear-gradient(135deg, #6a5bff, #4739e6);
    border-radius: 14px;
    box-shadow: 0 8px 22px rgba(0,0,0,0.18);
    transition: 0.28s ease;
}

.btn:hover {
    transform: translateY(-3px);
    background: linear-gradient(135deg, #584aff, #3425d8);
    box-shadow: 0 12px 28px rgba(0,0,0,0.25);
}
</style>

</head>

<body>

<div class="notif">
    🎉 Selamat! Kamu sudah menyelesaikan Kuis Materi 2.
</div>

<div class="container">

    <span class="badge">Level 3 — Materi Layouting Lanjut</span>

    <h2>Materi 3: Layouting & Positioning Lanjutan</h2>

    <div class="info">
        🚀 Keren! Kamu naik ke materi berikutnya. Pelajari teknik layout modern & responsive!
    </div>

    <div class="subjudul">1. Apa Itu Layouting Lanjut?</div>
    <p>
        Layouting lanjutan membahas teknik kompleks dalam mengatur struktur halaman
        seperti grid, positioning modern, z-index, serta strategi responsive layout.
    </p>

    <div class="subjudul">2. CSS Grid – Layout Modern</div>
    <p>Contoh dasar Grid:</p>

<code>
.grid-container {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 15px;
}
</code>

    <div class="subjudul">3. Position Lanjutan</div>
    <ul>
        <li><b>fixed</b> – elemen menempel di layar</li>
        <li><b>sticky</b> – berubah jadi fixed saat discroll</li>
        <li><b>z-index</b> – menentukan lapisan elemen</li>
    </ul>

    <div class="subjudul">4. Responsive Layout</div>
    <ul>
        <li>media query</li>
        <li>flex-wrap</li>
        <li>persentase & unit fleksibel</li>
    </ul>

    <div class="subjudul">5. Transform & Animasi</div>
    <p>
        Efek seperti scale(), rotate(), translate(), dan transition membuat UI lebih modern.
    </p>

    <a href="start_kuis3.php" class="btn">🚀 Mulai Kuis 3</a>
    <a href="course.php" class="btn">⬆ kembali</a>
</div>

</body>
</html>
