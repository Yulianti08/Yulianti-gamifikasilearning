<?php
require 'config.php';
if (!is_logged()) header("Location: login.php");

$user_id = $_SESSION['user']['id'];

$folder = "uploads/";
if (!is_dir($folder)) mkdir($folder);

$filename = time() . "_" . basename($_FILES["profile_pic"]["name"]);
$target = $folder . $filename;

move_uploaded_file($_FILES["profile_pic"]["tmp_name"], $target);

$stmt = $pdo->prepare("UPDATE users SET profile_pic = ? WHERE id = ?");
$stmt->execute([$filename, $user_id]);

$_SESSION['user']['profile_pic'] = $filename;

header("Location: profile.php?success=1");
exit;
