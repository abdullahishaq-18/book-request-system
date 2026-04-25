<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'superadmin') {
    die("Access denied");
}
include '../includes/auth.php';
include '../config/db.php';
include '../config/error.php';

$id = $_GET['id'];
$newPass = password_hash('new123', PASSWORD_DEFAULT);

$stmt = $pdo->prepare("UPDATE users SET password=? WHERE id=?");
$stmt->execute([$newPass, $id]);

header("Location: dashboard.php");