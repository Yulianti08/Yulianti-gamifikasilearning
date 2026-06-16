<?php
require 'config.php';
if (!is_logged()) header('Location: login.php');
$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil Pengguna</title>

    <style>
        body {
            margin: 0;
            font-family: "Poppins", sans-serif;
            background: linear-gradient(135deg, #6a8dff, #90b8ff);
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            color: #333;
        }
        .profile-card {
            background: #ffffff;
            width: 430px;
            padding: 30px;
            border-radius: 18px;
            box-shadow: 0 8px 18px rgba(0,0,0,0.15);
            text-align: center;
        }
        h2 { margin-bottom: 5px; font-size: 26px; font-weight: 600; }
        .info-box p { margin: 8px 0; font-size: 16px; }

        .btn {
            padding: 10px 15px;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            font-weight: 500;
            transition: 0.25s;
        }
        .edit-btn { background: #5374ff; color: white; margin-top: 15px; }
        .edit-btn:hover { background: #3e5fff; }
        .back-btn { background: #bbbbbb; color: white; margin-top: 10px; text-decoration: none; display: inline-block; }
        .back-btn:hover { background: #9e9e9e; }
        .save-btn { background: #55bb55; color: white; }
        .save-btn:hover { background: #3ca63c; }

        .edit-form { display: none; margin-top: 20px; text-align: left; }
        .edit-form input { width: 100%; padding: 10px; margin-top: 6px; margin-bottom: 15px; border-radius: 8px; border: 1px solid #ccc; }

        .profile-img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #5374ff;
            margin-bottom: 10px;
        }
    </style>
</head>

<body>

<div class="profile-card">

    <?php if (isset($_GET['success'])): ?>
        <p style="color: green; font-weight: bold;">Profil berhasil diperbarui!</p>
    <?php endif; ?>

    <h2>Profil Kamu</h2>

    <img class="profile-img" src="uploads/<?= $user['profile_pic'] ?>" 
         onerror="this.src='uploads/default.png';">

    <!-- INFO NORMAL -->
    <div id="displayInfo" class="info-box">
        <p><strong>Nama:</strong> <?= htmlspecialchars($user['name']) ?></p>
        <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
        <p><strong>Poin:</strong> <?= htmlspecialchars($user['points']) ?></p>
        <p><strong>Level:</strong> <?= htmlspecialchars($user['level']) ?></p>
    </div>

    <button class="btn edit-btn" onclick="toggleEdit()">✏ Edit Profil</button>

    <!-- EDIT FORM -->
    <form id="editForm" class="edit-form" action="update_profile.php" method="POST">
        <label>Nama</label>
        <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" required>

        <label>Email</label>
        <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>

        <button class="btn save-btn" type="submit">💾 Simpan Perubahan</button>
    </form>

    <!-- UPDATE FOTO -->
    <form action="update_profile_pic.php" method="POST" enctype="multipart/form-data" style="margin-top:15px;">
        <input type="file" name="profile_pic" required>
        <button class="btn edit-btn" type="submit">📸 Ubah Foto Profil</button>
    </form>

    <a class="btn back-btn" href="dashboard.php">⬅ Kembali</a>
</div>

<script>
    function toggleEdit() {
        const info = document.getElementById('displayInfo');
        const form = document.getElementById('editForm');

        form.style.display = form.style.display === "block" ? "none" : "block";
        info.style.display = info.style.display === "none" ? "block" : "none";
    }
</script>

</body>
</html>
