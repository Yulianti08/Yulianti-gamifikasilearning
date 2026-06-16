<?php
require 'config.php';

if (!is_logged()) {
    echo json_encode(['status' => 'error', 'msg' => 'Not logged']);
    exit;
}

$user_id = $_SESSION['user']['id'];
$xp = intval($_POST['xp'] ?? 0);

if ($xp <= 0) {
    echo json_encode(['status' => 'error', 'msg' => 'Invalid XP']);
    exit;
}

// Update XP & Level
$stmt = $pdo->prepare("UPDATE users SET score = score + ?, level = FLOOR((score + ?)/100)+1 WHERE id = ?");
$stmt->execute([$xp, $xp, $user_id]);

// Refresh session user
$q = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$q->execute([$user_id]);
$_SESSION['user'] = $q->fetch(PDO::FETCH_ASSOC);

echo json_encode(['status' => 'success']);
