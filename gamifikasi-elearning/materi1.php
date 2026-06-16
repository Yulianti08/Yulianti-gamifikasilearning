<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<title>Materi 1 – Pengantar E-Learning</title>

<style>
/* ======================= GLOBAL ======================= */
body {
    margin: 0;
    padding: 0;
    font-family: "Poppins", sans-serif;
    background: linear-gradient(135deg, #a9c9ff, #ffbbec);
    animation: fadeIn 0.6s ease;
}

@keyframes fadeIn {
    from {opacity: 0; transform: translateY(10px);}
    to {opacity: 1; transform: translateY(0);}
}

/* ======================= TOP NOTIFICATION ======================= */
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

/* ======================= WRAPPER CARD ======================= */
.container {
    max-width: 900px;
    margin: 40px auto;
    background: #ffffffd9;
    padding: 45px;
    border-radius: 25px;
    box-shadow: 0 18px 40px rgba(0,0,0,0.12);
    backdrop-filter: blur(6px);
}

/* ======================= BADGE LEVEL ======================= */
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

/* ======================= TITLES ======================= */
h2 {
    text-align: center;
    color: #1c2638;
    font-size: 34px;
    font-weight: 800;
    margin-bottom: 10px;
}

h3 {
    margin-top: 28px;
    font-size: 22px;
    font-weight: 700;
    color: #263447;
}

/* ======================= TEXT CONTENT ======================= */
p {
    color: #354152;
    font-size: 17px;
    line-height: 1.7;
    margin-top: 10px;
}

ul li {
    margin-bottom: 10px;
    color: #354152;
    font-size: 17px;
}

/* ======================= HIGHLIGHT BOX ======================= */
.highlight-box {
    background: #e2eaff;
    padding: 18px;
    border-left: 5px solid #4b3df9;
    border-radius: 10px;
    margin-top: 15px;
    line-height: 1.7;
}

/* ======================= BUTTON ======================= */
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

/* ======================= BUTTON KEMBALI ======================= */
.btn-back {
    display: inline-block;
    margin-top: 18px;
    padding: 12px 23px;
    font-size: 17px;
    font-weight: 600;
    text-decoration: none;
    color: #4b3df9;
    background: white;
    border: 2px solid #4b3df9;
    border-radius: 12px;
    transition: 0.25s ease;
}
.btn-back:hover {
    background: #4b3df9;
    color: white;
}
</style>

</head>
<body>

<div class="notif">📘 Selamat Datang di Materi 1 – Pengenalan E-Learning</div>

<div class="container">

    <span class="badge">Level 1 — Materi Dasar</span>

    <h2>Materi 1: Pengantar E-Learning</h2>

    <p>
        E-learning adalah metode belajar yang memanfaatkan teknologi digital untuk menyampaikan materi,
        memfasilitasi kegiatan belajar, dan meningkatkan efektivitas pembelajaran. E-learning memungkinkan
        siswa belajar <b>kapan saja</b> dan <b>di mana saja</b> tanpa batasan ruang dan waktu.
    </p>

    <div class="highlight-box">
        <b>E-Learning ≠ Sekadar Belajar Online</b><br>
        E-learning mencakup sistem, evaluasi, interaksi, multimedia, gamifikasi, serta manajemen pembelajaran.
    </div>

    <h3>1. Manfaat E-Learning</h3>
    <ul>
        <li>Akses materi yang mudah</li>
        <li>Fleksibel dari segi waktu dan tempat</li>
        <li>Meningkatkan kemandirian belajar</li>
        <li>Materi dapat diulang kapan saja</li>
        <li>Interaktif melalui video, kuis, dan forum diskusi</li>
    </ul>

    <h3>2. Komponen Utama E-Learning</h3>
    <ul>
        <li><b>Learning Content</b> → materi digital (teks, video, gambar)</li>
        <li><b>Learning Management System (LMS)</b> → platform belajar</li>
        <li><b>Learning Activities</b> → tugas, kuis, latihan interaktif</li>
        <li><b>Assessment</b> → penilaian otomatis atau manual</li>
    </ul>

    <h3>3. Bentuk E-Learning</h3>
    <ul>
        <li>Video pembelajaran</li>
        <li>Kuis otomatis</li>
        <li>Live meeting / webinar</li>
        <li>Forum diskusi online</li>
        <li>Game edukasi</li>
    </ul>

    <h3>4. Contoh Platform E-Learning Populer</h3>
    <ul>
        <li>Google Classroom</li>
        <li>Moodle</li>
        <li>Ruang Guru</li>
        <li>Udemy</li>
        <li>Coursera</li>
    </ul>

    <a href="start_kuis1.php" class="btn">🎯 Mulai Kuis Materi 1</a>
    <br>
    <a href="course.php" class="btn-back">⬅ Kembali </a>

</div>

</body>
</html>
