<?php
require "../config.php";
if (!is_admin()) {
    header("Location: ../login.php");
    exit;
}

/* Ambil semua user */
$users = $pdo->query("SELECT id, name, coins FROM users ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);

/* Saat admin update */
if (isset($_POST['update'])) {
    $uid   = $_POST['user_id'];
    $coins = $_POST['coins'];
    $level = $_POST['level'];

    // Update coins di tabel users
    $pdo->prepare("UPDATE users SET coins = ? WHERE id = ?")->execute([$coins, $uid]);

    // Update / insert level di tabel progress
    $check = $pdo->prepare("SELECT id FROM progress WHERE user_id = ?");
    $check->execute([$uid]);
    if ($check->rowCount() > 0) {
        $pdo->prepare("UPDATE progress SET level = ? WHERE user_id = ?")->execute([$level, $uid]);
    } else {
        $pdo->prepare("INSERT INTO progress (user_id, level) VALUES (?, ?)")->execute([$uid, $level]);
    }

    $_SESSION['success'] = "Reward berhasil diperbarui!";
    header("Location: manage_rewards.php");
    exit;
}

/* Ambil level user */
function getLevel($pdo, $uid) {
    $stmt = $pdo->prepare("SELECT level FROM progress WHERE user_id = ?");
    $stmt->execute([$uid]);
    $d = $stmt->fetch(PDO::FETCH_ASSOC);
    return $d ? $d['level'] : 1;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kelola Reward Pengguna</title>
<style>
body{font-family:Poppins;background:#eef2ff;margin:0;padding:0}
.container{max-width:900px;margin:40px auto;background:#fff;padding:25px;border-radius:14px;box-shadow:0 8px 22px rgba(0,0,0,0.12)}
h2{margin-top:0;color:#4b35ff}
table{width:100%;border-collapse:collapse;margin-top:20px}
table th,table td{padding:10px;border:1px solid #ddd;text-align:center}
table th{background:#4b35ff;color:#fff}
input[type="number"]{width:85px;padding:5px;border-radius:6px;border:1px solid #aaa;text-align:center}
.btn{background:#4b35ff;color:#fff;border:none;padding:7px 12px;border-radius:8px;font-weight:600;cursor:pointer}
.alert{background:#c3ffc6;border-left:6px solid #1aaf47;padding:10px;margin-bottom:12px;color:#185e21;font-size:15px;border-radius:8px}
</style>
</head>
<body>
<div class="container">
<h2>🎁 Kelola Reward Pengguna</h2>

<?php if (!empty($_SESSION['success'])): ?>
<div class="alert"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
<?php endif; ?>

<table>
<tr>
    <th>Nama</th>
    <th>Koin</th>
    <th>Level</th>
    <th>Aksi</th>
</tr>
<?php foreach($users as $u): ?>
<tr>
    <form method="POST">
        <td><?= htmlspecialchars($u['name']); ?></td>
        <td><input type="number" name="coins" value="<?= $u['coins']; ?>" min="0"></td>
        <td><input type="number" name="level" value="<?= getLevel($pdo, $u['id']); ?>" min="1"></td>
        <td>
            <input type="hidden" name="user_id" value="<?= $u['id']; ?>">
            <button class="btn" type="submit" name="update">Simpan</button>
        </td>
    </form>
</tr>
<?php endforeach; ?>
</table>

<a href="index.php" class="btn" style="margin-top:18px;display:inline-block;">⬅ Kembali</a>
</div>
</body>
</html>
