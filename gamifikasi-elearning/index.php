<?php
require 'config.php';

// Jika user sudah login → langsung masuk dashboard
if (is_logged()) {
    if (is_admin()) {
        header('Location: admin/index.php');
    } else {
        header('Location: dashboard.php');
    }
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>E-Learning Gamifikasi</title>

<style>
body {
    margin: 0;
    font-family: "Poppins", sans-serif;
}

/* ===== NAVBAR ===== */
.navbar {
    width: 100%;
    background: #ffffff;
    padding: 14px 0;
    display: flex;
    justify-content: center;
    align-items: center;
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    position: fixed;
    top: 0;
    left: 0;
    z-index: 99;
}

.nav-container {
    width: 90%;
    max-width: 1300px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.logo {
    font-size: 24px;
    font-weight: 700;
    color: #5a00e0;
}

.nav-right a {
    margin-left: 18px;
    text-decoration: none;
    font-weight: 600;
    padding: 9px 20px;
    border-radius: 8px;
    transition: .3s;
}

/* LOGIN */
.login-btn {
    color: #5a00e0;
    border: 2px solid #5a00e0;
}

.login-btn:hover {
    background: #f2e6ff;
}

/* DAFTAR */
.daftar-btn {
    background: #5a00e0;
    color: white !important;
}

.daftar-btn:hover {
    background: #7f33ff;
}

/* ===== HERO SECTION ===== */
.hero {
    height: 100vh;
    background: linear-gradient(135deg, #5a00e0, #7744ff, #d3b3ff);
    color: white;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    padding: 150px 20px 0;
    text-align: center;
}

.hero h1 {
    font-size: 48px;
    font-weight: 800;
    margin-bottom: 14px;
}

.hero p {
    max-width: 650px;
    font-size: 18px;
    opacity: 0.95;
    margin-bottom: 32px;
}

.cta {
    background: white;
    color: #5a00e0;
    padding: 14px 30px;
    border-radius: 12px;
    text-decoration: none;
    font-size: 20px;
    font-weight: 700;
    transition: .3s;
}

.cta:hover {
    transform: translateY(-3px);
}

/* ===== FOOTER ===== */
footer {
    text-align: center;
    padding: 25px;
    background: #f7f7ff;
    color: #555;
    box-shadow: 0 -3px 10px rgba(0,0,0,0.05);
}
</style>

</head>
<body>

<!-- NAVBAR -->
<div class="navbar">
    <div class="nav-container">
        <div class="logo">E-Learning Gamifikasi</div>

        <div class="nav-right">
            <a href="login.php" class="login-btn">Login</a>
            <a href="register.php" class="daftar-btn">Daftar</a>
        </div>
    </div>
</div>

<!-- HERO SECTION -->
<section class="hero">
    <h1>Belajar Lebih Seru dengan Gamifikasi 🎮</h1>
    <p>
        Tingkatkan motivasi dan pengalaman belajar melalui sistem level, XP,
        badge, leaderboard, dan kuis interaktif. Mulai perjalanan belajarmu sekarang!
    </p>

    <a href="register.php" class="cta">Mulai Sekarang</a>
</section>

<footer>
    © 2025 E-Learning Gamifikasi — Platform Pembelajaran Interaktif
</footer>

</body>
</html>
