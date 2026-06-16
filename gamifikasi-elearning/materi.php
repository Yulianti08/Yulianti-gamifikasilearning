<?php
require 'config.php';

// Cek login
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];

// Jika user menyelesaikan materi — tambah XP
if (isset($_POST['selesai'])) {

    $tambah_xp = 20; // XP per materi
    $newXP = $user['xp'] + $tambah_xp;
    $levelUp = floor($newXP / 100); 

    // Update database
    $update = $pdo->prepare("UPDATE users SET xp = ?, level = ? WHERE id = ?");
    $update->execute([$newXP, $levelUp + 1, $user['id']]);

    // Update data session
    $_SESSION['user']['xp'] = $newXP;
    $_SESSION['user']['level'] = $levelUp + 1;

    echo "<script>alert('XP bertambah +$tambah_xp !'); window.location='materi.php';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Materi Belajar</title>

<style>
    body {
        background: linear-gradient(135deg, #4A90E2, #0072FF);
        font-family: "Poppins", sans-serif;
        margin: 0;
        display: flex;
        justify-content: center;
        padding: 50px;
    }

    .materi-card {
        width: 700px;
        background: #fff;
        border-radius: 15px;
        padding: 25px 30px;
        box-shadow: 0px 10px 25px rgba(0,0,0,0.15);
        animation: fadeIn .5s;
    }

    h2 {
        color: #0056C1;
        margin-bottom: 15px;
    }

    p {
        text-align: justify;
        line-height: 1.6;
    }

    button {
        margin-top: 20px;
        background: #0072FF;
        padding: 12px 20px;
        color: white;
        border: none;
        border-radius: 10px;
        font-size: 16px;
        cursor: pointer;
        transition: .3s;
    }

    button:hover {
        background: #0056c1;
    }

    a {
        display: inline-block;
        margin-top: 15px;
        color: red;
        text-decoration: none;
    }

    a:hover {
        text-decoration: underline;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

</head>
<body>

<div class="materi-card">
    <h2>Materi: Pengenalan Gamifikasi</h2>

    <p>
        Gamifikasi adalah penerapan elemen-elemen permainan seperti poin, level,
        dan hadiah ke dalam konteks non-permainan seperti pembelajaran.
        Tujuannya agar proses belajar lebih menarik dan meningkatkan motivasi siswa.
    </p>

    <p>
        Dalam E-Learning, gamifikasi dapat digunakan untuk mendorong siswa menyelesaikan tugas,
        menjelajahi materi lebih dalam, dan berpartisipasi aktif dalam proses belajar.
    </p>

    <form method="POST">
        <button type="submit" name="selesai">Selesai Belajar + XP</button>
    </form>

    <a href="index.php">Kembali ke Dashboard</a>
</div>

</body>
</html>
