<?php
include '../config/error.php';
include '../includes/auth.php';
include '../config/db.php';

if ($_SESSION['role'] != 'superadmin') {
    die("Access denied");
}

$id = $_GET['id'];

try {
    $stmt = $pdo->prepare("DELETE FROM users WHERE id=?");
    $stmt->execute([$id]);
    
    header("Location: dashboard.php");
} catch(Exception $e) {
    error_log($e->getMessage());
    echo "Error deleting user. Please try again.";
}