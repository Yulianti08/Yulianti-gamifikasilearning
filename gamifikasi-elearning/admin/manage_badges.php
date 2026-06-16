<?php
// admin/manage_badges.php
require '../config.php';
if (!is_admin()) header('Location: ../login.php');

// tambah badge
if (isset($_POST['add_badge'])) {
    $title = $_POST['title'] ?? '';
    $desc  = $_POST['desc'] ?? '';
    $pts   = (int)($_POST['points'] ?? 0);
    $stmt = $pdo->prepare("INSERT INTO badges (title, description, points) VALUES (?, ?, ?)");
    $stmt->execute([$title, $desc, $pts]);
    header("Location: manage_badges.php");
    exit;
}

// assign badge to user
if (isset($_POST['assign_badge'])) {
    $badge_id = (int)$_POST['badge_id'];
    $user_id  = (int)$_POST['user_id'];
    // avoid duplicate
    $check = $pdo->prepare("SELECT id FROM user_badges WHERE user_id=? AND badge_id=?");
    $check->execute([$user_id,$badge_id]);
    if (!$check->fetch()) {
        $pdo->prepare("INSERT INTO user_badges (user_id, badge_id, awarded_at) VALUES (?, ?, NOW())")->execute([$user_id, $badge_id]);
    }
    header("Location: manage_badges.php");
    exit;
}

// hapus badge
if (isset($_GET['delete_badge'])) {
    $id = (int)$_GET['delete_badge'];
    $pdo->prepare("DELETE FROM user_badges WHERE badge_id = ?")->execute([$id]);
    $pdo->prepare("DELETE FROM badges WHERE id = ?")->execute([$id]);
    header("Location: manage_badges.php");
    exit;
}

// data
$badges = $pdo->query("SELECT * FROM badges ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
$students = $pdo->query("SELECT id, name, email FROM users WHERE role='student' ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
$usersWithBadges = $pdo->query("SELECT ub.id, ub.awarded_at, u.name AS user_name, b.title AS badge_title FROM user_badges ub JOIN users u ON ub.user_id=u.id JOIN badges b ON ub.badge_id=b.id ORDER BY ub.awarded_at DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Manage Badges - Admin</title>
<link rel="stylesheet" href="../assets/styles.css">
<style>
.container{max-width:1000px;margin:30px auto;padding:20px}
.card{background:#fff;padding:18px;border-radius:12px;box-shadow:0 8px 24px rgba(0,0,0,0.08)}
.form-row{display:flex;gap:12px;flex-wrap:wrap}
.form-row input, .form-row textarea, .form-row select{padding:10px;border-radius:8px;border:1px solid #ddd;}
.btn{background:#6A00FF;color:white;padding:10px 14px;border-radius:8px;text-decoration:none}
.table{width:100%;border-collapse:collapse;margin-top:14px}
.table th, .table td{padding:8px;border-bottom:1px solid #eee;text-align:left}
.small{font-size:13px;color:#666}
</style>
</head>
<body>
<?php include 'nav_admin_top.php' ?? ''; /* optional */ ?>

<div class="container">
  <div class="card">
    <h2>Kelola Badges</h2>

    <h3>Tambah Badge Baru</h3>
    <form method="POST" style="margin-bottom:14px">
      <div class="form-row">
        <input name="title" placeholder="Judul badge" required>
        <input name="points" type="number" value="0" min="0" style="width:120px">
        <textarea name="desc" placeholder="Deskripsi (opsional)"></textarea>
        <button class="btn" name="add_badge">Tambah</button>
      </div>
    </form>

    <h3>Daftar Badges</h3>
    <table class="table">
      <tr><th>ID</th><th>Judul</th><th>Deskripsi</th><th>Points</th><th>Aksi</th></tr>
      <?php foreach($badges as $b): ?>
      <tr>
        <td><?= $b['id'] ?></td>
        <td><?= htmlspecialchars($b['title']) ?></td>
        <td><?= htmlspecialchars($b['description']) ?></td>
        <td><?= (int)$b['points'] ?></td>
        <td>
          <a href="?delete_badge=<?= $b['id'] ?>" onclick="return confirm('Hapus badge?')" class="small">Hapus</a>
        </td>
      </tr>
      <?php endforeach; ?>
    </table>

    <hr>

    <h3>Assign Badge ke User</h3>
    <form method="POST">
      <div class="form-row" style="align-items:center">
        <select name="badge_id" required>
          <option value="">-- Pilih badge --</option>
          <?php foreach($badges as $b): ?>
            <option value="<?= $b['id'] ?>"><?= htmlspecialchars($b['title']) ?> (<?= (int)$b['points'] ?> pts)</option>
          <?php endforeach; ?>
        </select>

        <select name="user_id" required>
          <option value="">-- Pilih user --</option>
          <?php foreach($students as $s): ?>
            <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['name']) ?> — <?= htmlspecialchars($s['email']) ?></option>
          <?php endforeach; ?>
        </select>

        <button class="btn" name="assign_badge">Assign</button>
      </div>
    </form>

    <h3 style="margin-top:18px">User yang sudah dapat Badge</h3>
    <table class="table small">
      <tr><th>User</th><th>Badge</th><th>Waktu</th></tr>
      <?php foreach($usersWithBadges as $ub): ?>
      <tr>
        <td><?= htmlspecialchars($ub['user_name']) ?></td>
        <td><?= htmlspecialchars($ub['badge_title']) ?></td>
        <td><?= htmlspecialchars($ub['awarded_at']) ?></td>
      </tr>
      <?php endforeach; ?>
    </table>

  </div>
</div>
</body>
</html>
