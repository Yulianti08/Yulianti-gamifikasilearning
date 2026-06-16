<?php
require '../config.php';
if (!is_admin()) header('Location: ../login.php');
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Admin</title>

<style>
    body {
        margin: 0;
        font-family: "Poppins", sans-serif;
        background: linear-gradient(135deg, #f2e8ff, #e8ddff, #f3ecff);
        min-height: 100vh;
    }

    /* TOPBAR */
    .topbar {
        background: #6A00FF;
        padding: 16px 22px;
        color: white;
        display: flex;
        align-items: center;
        gap: 15px;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        z-index: 20;
        box-shadow: 0 3px 10px rgba(0,0,0,0.18);
    }
    .menu-btn { font-size: 26px; cursor: pointer; }
    .navbar-title { font-size: 20px; font-weight: 600; }

    /* SIDEBAR */
    .sidebar {
        position: fixed;
        top: 0;
        left: -280px;
        width: 260px;
        height: 100%;
        background: #ffffff;
        border-radius: 0 12px 12px 0;
        box-shadow: 3px 0 15px rgba(0,0,0,0.15);
        transition: 0.3s;
        z-index: 30;
        overflow-y: auto;
    }
    .sidebar-header {
        background: #6A00FF;
        padding: 30px 25px;
        color: white;
        border-radius: 0 12px 0 0;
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
    .menu-list a:hover { background: #f2e8ff; padding-left: 30px; }

    /* CONTENT */
    .container { margin-top: 120px; padding: 20px; text-align: center; }

    .card {
        width: 90%;
        max-width: 900px;
        background: white;
        margin: auto;
        padding: 35px;
        border-radius: 20px;
        box-shadow: 0 6px 20px rgba(0,0,0,0.12);
    }
    .card h3 { margin-bottom: 20px; color: #5a00e0; }

    .admin-link {
        display: inline-block;
        margin: 10px;
        padding: 14px 24px;
        background: #6A00FF;
        color: white;
        border-radius: 12px;
        text-decoration: none;
        font-weight: 600;
        transition: .25s;
        box-shadow: 0 4px 12px rgba(106,0,255,0.35);
    }
    .admin-link:hover { background: #5300cc; transform: translateY(-2px); }
</style>

<script>
function openSidebar() { document.getElementById("sidebar").style.left = "0"; }
function closeSidebar() { document.getElementById("sidebar").style.left = "-280px"; }
</script>

</head>
<body>

<div class="topbar">
    <div class="menu-btn" onclick="openSidebar()">☰</div>
    <span class="navbar-title">Admin Panel</span>
</div>

<div class="sidebar" id="sidebar">
    <a style="position:absolute; right:15px; top:15px; font-size:25px; cursor:pointer;" onclick="closeSidebar()">✕</a>
    <div class="sidebar-header">
        <h3>Administrator</h3>
        <p>Kelola sistem dengan mudah!</p>
    </div>

    <div class="menu-list">
        <a href="index.php">🏠 Dashboard</a>
        <a href="manage_users.php">👤 Kelola Users</a>
        <a href="manage_courses.php">📘 Kelola Courses</a>
        <a href="manage_quizzes.php">❓ Kelola Quizzes</a>
        <a href="manage_badges.php">🏅 Kelola Badges</a>
        <a href="../leaderboard.php">📊 Leaderboard</a>
        <a href="../logout.php" style="color:#d60000;">⇦ Logout</a>
    </div>
</div>

<div class="container">
    <div class="card">
        <h3>Selamat Datang di Dashboard Admin</h3>

        <div style="margin-top:5px; margin-bottom:18px;">
            Atur seluruh sistem melalui menu di bawah ini.
        </div>

        <a class="admin-link" href="manage_users.php">Kelola Users</a>
        <a class="admin-link" href="manage_courses.php">Kelola Courses</a>
        <a class="admin-link" href="manage_rewards.php">Kelola Reward</a>
        <a class="admin-link" href="manage_leaderboard.php">Leaderboard</a>
    </div>
</div>

</body>
</html>
