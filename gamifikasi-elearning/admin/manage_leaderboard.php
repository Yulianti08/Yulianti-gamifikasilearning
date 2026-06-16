<?php
require '../config.php';
if (!is_admin()) {
    header("Location: ../login.php");
    exit;
}

/* === UPDATE COINS USER === */
if (isset($_POST['update_coin'])) {
    $pdo->prepare("UPDATE users SET coins=? WHERE id=?")
        ->execute([$_POST['coins'], $_POST['user_id']]);
    header("Location: manage_leaderboard.php?updated=1");
    exit;
}

/* === RESET 1 USER === */
if (isset($_GET['reset_one'])) {
    $pdo->prepare("UPDATE users SET coins=0 WHERE id=?")
        ->execute([$_GET['reset_one']]);
    header("Location: manage_leaderboard.php?updated=1");
    exit;
}

/* === RESET SEMUA === */
if (isset($_GET['reset_all'])) {
    $pdo->query("UPDATE users SET coins=0");
    header("Location: manage_leaderboard.php?updated=1");
    exit;
}

/* === AMBIL DATA LEADERBOARD === */
$users = $pdo->query("SELECT id, name, coins FROM users ORDER BY coins DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
<title>Kelola Leaderboard</title>
<style>
body{font-family:Poppins; background:#eef; padding:35px;}
.box{background:white; padding:25px; border-radius:12px; max-width:900px; margin:auto;}
table{width:100%; border-collapse:collapse;}
th,td{padding:12px; border-bottom:1px solid #ccc;}
th{background:#5b31ff; color:white;}
input{padding:8px; width:80px;}
button, a.btn{padding:8px 15px; border-radius:8px; border:none; cursor:pointer; text-decoration:none;}
.btnSave{background:#2E8BFF; color:white;}
.btnResetOne{background:#FF5252; color:white;}
.btnResetAll{background:#C00000; color:white; float:right;}
.back{margin-top:20px; background:#777; color:white; display:block; text-align:center;}
</style>
</head>
<body>

<div class="box">
<h2>Kelola Leaderboard</h2>

<?php if(isset($_GET['updated'])) echo "<p style='color:green'>✔ Data berhasil diperbarui</p>"; ?>

<a href="?reset_all=1" class="btnResetAll" onclick="return confirm('Reset semua coin?')">🔁 Reset Semua Coin</a>
<br><br>

<table>
    <tr>
        <th>Nama</th>
        <th>Coin</th>
        <th>Aksi</th>
    </tr>

    <?php foreach($users as $u): ?>
    <tr>
        <td><?= htmlspecialchars($u['name']) ?></td>
        <td>
            <!-- Form Edit Coin -->
            <form method="POST" style="display:flex; gap:8px;">
                <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                <input type="number" name="coins" value="<?= $u['coins'] ?>">
                <button type="submit" name="update_coin" class="btnSave">Simpan</button>
            </form>
        </td>
        <td>
            <a href="?reset_one=<?= $u['id'] ?>" class="btnResetOne" onclick="return confirm('Reset coin user ini?')">Reset</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

<a href="index.php" class="back">⬅ Kembali ke Dashboard Admin</a>
</div>

</body>
</html>
