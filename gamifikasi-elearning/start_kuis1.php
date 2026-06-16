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
<meta charset="UTF-8">
<title>Round 1 - Mulai Kuis</title>

<style>
    body {
        margin: 0;
        padding: 0;
        font-family: "Poppins", sans-serif;
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        color: white;
        background: linear-gradient(135deg, #0a1e5e, #1a2d80);
        overflow: hidden;
    }

    /* Background hexagon pattern (mirip Elucidat) */
    .bg-pattern {
        position: absolute;
        width: 100%;
        height: 100%;
        background-image: url('https://i.ibb.co/9t6Tq6M/hexagon.png');
        background-size: cover;
        background-repeat: no-repeat;
        opacity: 0.15;
    }

    .box {
        position: relative;
        text-align: center;
        max-width: 600px;
        padding: 40px;
        z-index: 2;
        animation: fadeIn 0.6s ease-in-out;
    }

    h1 {
        font-size: 38px;
        font-weight: 700;
        margin: 20px 0 10px;
    }

    p {
        font-size: 18px;
        opacity: 0.9;
    }

    .start-btn {
        display: inline-block;
        margin-top: 25px;
        padding: 14px 32px;
        font-size: 18px;
        font-weight: 700;
        background: #ff0080;
        border-radius: 10px;
        color: white;
        text-decoration: none;
        transition: 0.3s ease;
    }

    .start-btn:hover {
        background: #d6006b;
        transform: translateY(-3px);
        box-shadow: 0 8px 18px rgba(0,0,0,0.3);
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
</head>

<body>

<div class="bg-pattern"></div>

<div class="box">
    <h1>Round 1</h1>
    <p>Welcome to Round 1. Each question is worth 10 points.</p>

    <a href="kuis1.php" class="start-btn">
        Start →
    </a>
</div>

</body>
</html>
