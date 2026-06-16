<?php
session_start();

// Cegah akses langsung tanpa login
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Memuat Materi...</title>

<style>
body {
    margin: 0;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background: #ebe7ff;
    font-family: "Poppins", sans-serif;
    flex-direction: column;
}

/* Animasi loader */
.loader {
    width: 75px;
    height: 75px;
    border-radius: 50%;
    border: 8px solid #c9c2ff;
    border-top-color: #6a00ff;
    animation: spin 1s linear infinite;
    margin-bottom: 25px;
}

@keyframes spin {
    to { transform: rotate(360deg); }
}

.text {
    font-size: 22px;
    color: #4a00c8;
    font-weight: 600;
    animation: fade 1.5s infinite alternate;
}

@keyframes fade {
    from { opacity: 0.4; }
    to { opacity: 1; }
}
</style>

<script>
// Auto redirect ke materi 2 setelah 2.5 detik
setTimeout(function(){
    window.location.href = "materi3.php";
}, 2500);
</script>

</head>
<body>

<div class="loader"></div>
<div class="text">Memulai materi selanjutnya...</div>

</body>
</html>
