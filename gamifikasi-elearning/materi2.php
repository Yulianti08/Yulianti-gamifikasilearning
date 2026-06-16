<?php
require 'config.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$id_user = $_SESSION['user']['id'];

$stmt = $pdo->prepare("SELECT kuis1_lulus FROM users WHERE id = ?");
$stmt->execute([$id_user]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

// Jika belum lulus
if ($data['kuis1_lulus'] != 1) {
    header("Location: materi1.php?lock=true");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Materi 2 – Dasar Web</title>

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

h3 {
    margin-top: 28px;
    font-size: 22px;
    font-weight: 700;
    color: #263447;
}

/* =======================
   TEXT CONTENT
======================= */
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
    🎉 Selamat! Kamu berhasil menyelesaikan Kuis Materi 1.
</div>

<div class="container">

    <span class="badge">Level 2 — Materi Web Dasar</span>

    <h2>Materi 2: Dasar Web</h2>

    <p>
        Pada materi kedua ini, kamu akan mempelajari dasar-dasar pembuatan website
        menggunakan tiga komponen utama: HTML, CSS, dan JavaScript. Materi ini
        menjadi fondasi penting sebelum kamu melangkah ke tahap pengembangan web
        yang lebih kompleks.
    </p>

    <h3>Pengenalan HTML</h3>
    <p>
        HTML (HyperText Markup Language) adalah bahasa markup yang digunakan untuk
        membuat struktur dan isi pada halaman web seperti teks, gambar, tombol,
        tabel, dan lainnya. Elemen HTML terdiri dari tag seperti
        <code>&lt;header&gt;</code>, <code>&lt;section&gt;</code>, <code>&lt;footer&gt;</code>, dan lainnya.
    </p>

    <h3>Pengenalan CSS</h3>
    <p>
        CSS (Cascading Style Sheets) berfungsi mengatur tampilan visual halaman web.
        CSS mengontrol warna, layout, ukuran teks, jarak antar elemen, sampai efek
        animasi. Dengan CSS, tampilan website jadi lebih menarik dan profesional.
    </p>

    <h3>Pengenalan JavaScript</h3>
    <p>
        JavaScript membuat halaman web menjadi interaktif — seperti tombol, animasi,
        efek klik, form validasi, popup, dan aplikasi web modern. JS adalah bagian
        penting dari front-end development.
    </p>

    <h3>Hubungan HTML, CSS, dan JavaScript</h3>
    <p>
        Ketiganya saling melengkapi:
        <br><b>HTML →</b> struktur halaman  
        <br><b>CSS →</b> tampilan visual  
        <br><b>JavaScript →</b> interaktivitas  
    </p>

    <h3>Struktur Dasar Halaman Web</h3>
    <ul>
        <li><b>Header</b>: bagian atas website</li>
        <li><b>Navbar</b>: menu navigasi</li>
        <li><b>Content</b>: isi utama</li>
        <li><b>Sidebar</b>: informasi tambahan</li>
        <li><b>Footer</b>: bagian bawah</li>
    </ul>

    <a href="kuis2_start.php" class="btn">⬆ Mulai Kuis Materi 2</a>
    <a href="course.php" class="btn">⬆ kembali</a>

</div>

</body>
</html>
