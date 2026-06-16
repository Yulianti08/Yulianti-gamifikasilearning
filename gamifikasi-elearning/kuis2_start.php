<?php
require 'config.php';

if (!is_logged()) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Kuis Level 2</title>
<style>
body{
    margin:0;
    padding:0;
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #1a237e, #3949ab);
    height:100vh;
    color:white;
    display:flex;
    justify-content:center;
    align-items:center;
    text-align:center;
}

/* CARD */
.card {
    background: rgba(255,255,255,0.12);
    padding:50px;
    width:550px;
    border-radius:25px;
    backdrop-filter: blur(10px);
    box-shadow:0 10px 30px rgba(0,0,0,0.25);
    animation: fadeIn .7s ease;
}

@keyframes fadeIn {
    from { opacity:0; transform: translateY(20px); }
    to   { opacity:1; transform: translateY(0); }
}

.card h1{
    font-size:48px;
    font-weight:700;
    margin-bottom:18px;
}

.card p{
    font-size:19px;
    line-height:1.6;
}

/* BUTTON */
.btn-start{
    background:#ff2e9a;
    color:white;
    padding:15px 35px;
    margin-top:30px;
    border:none;
    border-radius:12px;
    cursor:pointer;
    font-size:20px;
    transition:0.3s;
}
.btn-start:hover{
    background:#ff0f7b;
    transform: scale(1.05);
}
</style>
</head>

<body>

<div class="card">
    <h1>Level 2</h1>

    <p>
    Selamat datang di Kuis Level 2! 📘 <br>
    Terdiri dari 5 soal dengan tingkat kesulitan meningkat. <br><br>
    Setiap jawaban benar bernilai <b>25 XP</b>.
    </p>

    <form action="kuis2.php" method="GET">
        <input type="hidden" name="no" value="1">
        <button class="btn-start">Mulai Kuis →</button>
    </form>
</div>

</body>
</html>
