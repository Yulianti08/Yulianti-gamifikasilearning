<?php
require '../config.php';
if (!is_admin()) header('Location: ../login.php');

// Ambil data user
$stmt = $pdo->prepare("SELECT id, name, email, role, coins FROM users ORDER BY id ASC");
$stmt->execute();
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kelola Users</title>

<style>
    body {
        margin: 0;
        font-family: "Poppins", sans-serif;
        background: #f9f5ff;
        min-height: 100vh;
    }

    /* TOPBAR */
    .topbar {
        background: #7A33FF;
        padding: 16px 22px;
        color: white;
        display: flex;
        align-items: center;
        gap: 15px;
        position: fixed;
        top: 0;
        width: 100%;
        z-index: 20;
        box-shadow: 0 3px 12px rgba(0,0,0,0.15);
    }
    .menu-btn {
        font-size: 26px;
        cursor: pointer;
    }
    .navbar-title {
        font-size: 20px;
        font-weight: 600;
    }

    /* SIDEBAR */
    .sidebar {
        position: fixed;
        top: 0;
        left: -260px;
        width: 250px;
        height: 100%;
        background: white;
        border-radius: 0 15px 15px 0;
        box-shadow: 4px 0 15px rgba(0,0,0,0.15);
        transition: .3s;
        z-index: 30;
    }

    .sidebar-header {
        background: #7A33FF;
        padding: 30px 22px;
        color: white;
        border-radius: 0 15px 0 0;
    }

    .menu-list a {
        display: block;
        padding: 15px 22px;
        text-decoration: none;
        color: #333;
        border-bottom: 1px solid #eee;
        font-size: 16px;
        transition: .25s;
    }

    .menu-list a:hover {
        background: #efe7ff;
        padding-left: 28px;
    }

    /* CONTENT */
    .container {
        margin-top: 120px;
        padding: 20px;
        text-align: center;
    }

    .card {
        width: 95%;
        max-width: 1100px;
        background: white;
        margin: auto;
        padding: 35px;
        border-radius: 22px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.12);
    }

    .card h3 {
        color: #5b18e8;
        margin-bottom: 25px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
    }

    th {
        background: #7A33FF;
        color: white;
        padding: 12px;
        border-radius: 10px 10px 0 0;
    }

    td {
        padding: 12px;
        background: #f9f7ff;
        border-bottom: 2px solid #eee;
        font-size: 15px;
    }

    tr:hover td {
        background: #efe7ff;
    }

    .back-btn {
        margin-top: 30px;
        padding: 10px 16px;
        background: #7A33FF;
        color: white;
        text-decoration: none;
        border-radius: 12px;
        font-weight: 600;
        transition: .25s;
        display: inline-block;
    }

    .back-btn:hover {
        background: #5a0fcf;
        transform: translateY(-2px);
    }
</style>

<script>
function openSidebar() {
    document.getElementById("sidebar").style.left = "0";
}
function closeSidebar() {
    document.getElementById("sidebar").style.left = "-260px";
}
</script>

</head>
<body>

<!-- TOPBAR -->
<div class="topbar">
    <div class="menu-btn" onclick="openSidebar()">☰</div>
    <span class="navbar-title">Kelola Users</span>
</div>

<!-- SIDEBAR -->
<div class="sidebar" id="sidebar">
    <a style="position:absolute; right:15px; top:15px; font-size:26px; cursor:pointer;" onclick="closeSidebar()">✕</a>

    <div class="sidebar-header">
        <h3>Administrator</h3>
        <p>Panel Kontrol</p>
    </div>

    <div class="menu-list">
        <a href="index.php">🏠 Dashboard</a>
        <a href="manage_users.php">👤 Kelola Users</a>
        <a href="manage_courses.php">📘 Kelola Courses</a>
        <a href="manage_quizzes.php">❓ Kelola Quizzes</a>
        <a href="manage_badges.php">🏅 Kelola Badges</a>
        <a href="../leaderboard.php">📊 Leaderboard</a>
        <a href="../logout.php" style="color:#d30000;">⇦ Logout</a>
    </div>
</div>

<!-- CONTENT -->
<div class="container">
    <div class="card">
        <h3>Daftar Users</h3>

        <table>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Role</th>
                <th>Poin</th>
            </tr>

            <?php foreach ($users as $u): ?>
            <tr>
                <td><?= $u['id'] ?></td>
                <td><?= $u['name'] ?></td>
                <td><?= $u['email'] ?></td>
                <td><?= ucfirst($u['role']) ?></td>
                <td><?= $u['coins'] ?></td>
            </tr>
            <?php endforeach; ?>
        </table>

        <a href="index.php" class="back-btn">⬅ Kembali</a>
    </div>
</div>

</body>
</html>
