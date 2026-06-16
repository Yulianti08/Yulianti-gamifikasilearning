<?php
require 'config.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Mulai Kuis 3</title>

<style>
    body {
        font-family: Poppins, sans-serif;
        background: linear-gradient(135deg,#141E30,#243B55);
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        color: white;
        margin: 0;
    }

    .box {
        text-align: center;
        background: rgba(255,255,255,0.1);
        padding: 30px 40px;
        border-radius: 15px;
        backdrop-filter: blur(10px);
    }

    a {
        background: #4e6ef2;
        color: white;
        padding: 12px 25px;
        border-radius: 10px;
        text-decoration: none;
        font-weight: 600;
        display: inline-block;
        margin-top: 20px;
    }

    a:hover { background: #6d84ff; }
</style>
</head>

<body>
<div class="box">
    <h2>Kuis 3 – Level Expert</h2>
    <p>Tekan tombol di bawah untuk memulai kuis.</p>
    <a href="kuis3.php">Mulai Kuis →</a>
</div>
</body>
</html>
