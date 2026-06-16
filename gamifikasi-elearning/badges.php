<?php
require 'config.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];
$points = $user['points'] ?? 0;

$badges = [
    ["Pemula", "Didapat saat mencapai 10 poin", 10],
    ["Semangat Belajar", "Didapat saat mencapai 30 poin", 30],
    ["Jawara Quiz", "Didapat saat mencapai 50 poin", 50]
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Badge Saya</title>

<style>
    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #0072FF, #4A90E2);
        display: flex;
        justify-content: center;
        padding: 50px;
        margin: 0;
    }

    .badge-card {
        width: 550px;
        background: #fff;
        border-radius: 18px;
        padding: 30px 25px;
        box-shadow: 0px 10px 30px rgba(0,0,0,0.15);
        text-align: center;
        animation: fadeIn .6s ease-in-out;
    }

    h2 {
        color: #004a99;
        margin-bottom: 10px;
    }

    .badge-list {
        margin-top: 20px;
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    .badge-item {
        background: #f7faff;
        padding: 15px;
        border-radius: 12px;
        font-size: 16px;
        font-weight: 500;
        border-left: 6px solid #0072ff;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .locked {
        opacity: 0.4;
        border-left-color: #999;
    }

    .back-btn {
        margin-top: 20px;
        text-decoration: none;
        background: #ff3838;
        color: white;
        padding: 10px 18px;
        border-radius: 10px;
        display: inline-block;
        transition: .3s;
    }

    .back-btn:hover {
        background: #c60b0b;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

</head>
<body>

<div class="badge-card">
    <h2>🎖️ Badge Saya</h2>
    <p><b>Poin Saat Ini:</b> <?= $points ?> </p>

    <div class="badge-list">
        <?php foreach ($badges as $badge): ?>
            <div class="badge-item <?= ($points >= $badge[2]) ? '' : 'locked' ?>">
                <?= $badge[0] ?>
                <small><?= $badge[1] ?></small>
            </div>
        <?php endforeach; ?>
    </div>

    <a class="back-btn" href="dashboard.php">⬅ Kembali</a>
</div>

</body>
</html>
