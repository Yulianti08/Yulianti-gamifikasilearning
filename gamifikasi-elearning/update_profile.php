<?php
require 'config.php';
if (!is_logged()) header("Location: login.php");

$user_id = $_SESSION['user']['id'];

$name  = trim($_POST['name']);
$email = trim($_POST['email']);

$stmt = $pdo->prepare("UPDATE users SET name = ?, email = ? WHERE id = ?");
$stmt->execute([$name, $email, $user_id]);

$_SESSION['user']['name']  = $name;
$_SESSION['user']['email'] = $email;

header("Location: profile.php?success=1");
exit;
