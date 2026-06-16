<?php
// config.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$db_host = '127.0.0.1';
$db_user = 'root';
$db_pass = '';
$db_name = 'gamifikasi-elearning';

try {
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8mb4", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    die('Database connection error: ' . $e->getMessage());
}

function is_logged() { 
    return isset($_SESSION['user']); 
}

function is_admin() { 
    return is_logged() && $_SESSION['user']['role'] === 'admin'; 
}
?>
