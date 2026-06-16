<?php
require 'config.php';
if (!is_logged()) header("Location: login.php");

$user = $_SESSION['user'];
$foto = (!empty($user['profile_pic']) && file_exists("uploads/profile/" . $user['profile_pic']))
        ? "uploads/profile/" . $user['profile_pic']
        : "uploads/profile/default.png";
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Pengaturan Akun</title>

<style>
    body {
        margin: 0;
        font-family: "Poppins", sans-serif;
        background: linear-gradient(135deg, #6936ff, #9d6bff);
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: flex-start;
        padding: 40px 0;
    }
    .container {
        width: 95%;
        max-width: 900px;
        background: #ffffff;
        padding: 40px;
        border-radius: 18px;
        box-shadow: 0 12px 30px rgba(0,0,0,0.15);
        animation: fadeIn .5s ease;
    }
    h2 {
        margin-top: 0;
        text-align: center;
        color: #651fff;
        font-size: 28px;
        font-weight: 700;
    }

    /* FOTO PROFIL */
    .profile-wrap {
        text-align: center;
        margin-bottom: 20px;
    }
    .profile-img {
        width: 140px;
        height: 140px;
        border-radius: 50%;
        object-fit: cover;
        border: 5px solid #651fff;
        box-shadow: 0 6px 18px rgba(0,0,0,0.15);
    }
    .upload-btn {
        margin-top: 12px;
        background: #651fff;
        color: white;
        padding: 9px 16px;
        border-radius: 10px;
        font-weight: 600;
        cursor: pointer;
        border: none;
    }
    .upload-btn:hover { background: #4f1bcf; }

    /* SECTION */
    .section {
        background: #f2f3ff;
        padding: 20px;
        margin-top: 25px;
        border-radius: 14px;
        border: 2px solid #ecebff;
    }
    .toggle {
        cursor: pointer;
        background: #651fff;
        color: white;
        padding: 10px 18px;
        font-weight: 600;
        border-radius: 10px;
        display: inline-block;
        margin-bottom: 10px;
        transition: .2s;
    }
    .toggle:hover { background: #4f1bcf; }
    label { font-size: 14px; font-weight: 600; }
    input {
        width: 100%;
        padding: 12px;
        border-radius: 10px;
        border: 1px solid #ccc;
        margin-top: 5px;
        margin-bottom: 15px;
        font-size: 15px;
    }

    .btn {
        padding: 12px 15px;
        width: 100%;
        border-radius: 10px;
        color: white;
        border: none;
        font-size: 15px;
        cursor: pointer;
        font-weight: 600;
        transition: .2s;
    }
    .save-btn { background: #4f1bcf; }
    .save-btn:hover { background:  #651fff; }
    .pass-btn { background: #651fff; }
    .pass-btn:hover { background: #4f1bcf; }
    .back-btn {
        background: #444;
        display: block;
        text-align: center;
        text-decoration: none;
        margin-top: 35px;
    }
    .hidden { display: none; }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to   { opacity: 1; transform: translateY(0); }
    }
</style>
</head>

<body>

<div class="container">
    <h2>Pengaturan Akun</h2>

    <!-- FOTO PROFIL -->
    <div class="profile-wrap">
        <img src="<?= $foto ?>" class="profile-img">
        <form action="update_profile_pic.php" method="POST" enctype="multipart/form-data">
            <input type="file" name="profile_pic" accept="image/*" required>
            <button class="upload-btn" type="submit">📸 Ganti Foto Profil</button>
        </form>
    </div>

    <!-- EDIT PROFIL -->
    <div class="section">
        <div class="toggle" onclick="toggle('editProfile')">✏ Edit Profil</div>
        <form id="editProfile" class="hidden" action="update_profile.php" method="POST">
            <label>Nama</label>
            <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>">

            <label>Email</label>
            <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>">

            <button class="btn save-btn" type="submit">Simpan Perubahan</button>
        </form>
    </div>

    <!-- GANTI PASSWORD -->
    <div class="section">
        <div class="toggle" onclick="toggle('changePass')">🔐 Ganti Password</div>
        <form id="changePass" class="hidden" action="update_password.php" method="POST">
            <label>Password Lama</label>
            <input type="password" name="old_pass" required>

            <label>Password Baru</label>
            <input type="password" name="new_pass" required>

            <label>Konfirmasi Password Baru</label>
            <input type="password" name="confirm_pass" required>

            <button class="btn pass-btn" type="submit">Ubah Password</button>
        </form>
    </div>

    <a href="dashboard.php" class="btn back-btn">⬅ Kembali</a>
</div>

<script>
function toggle(id) {
    document.getElementById(id).classList.toggle("hidden");
}
</script>

</body>
</html>
