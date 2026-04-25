<?php
include '../config/error.php';
include '../includes/auth.php';
include '../config/db.php';

if ($_SESSION['role'] != 'superadmin') {
    die("Access denied");
}

$id = $_GET['id'];
$status = $_GET['status'];

try {
    $stmt = $pdo->prepare("UPDATE book_requests SET status=? WHERE id=?");
    $stmt->execute([$status, $id]);
    
    header("Location: dashboard.php");
} catch(Exception $e) {
    error_log($e->getMessage());
    echo "Error updating status. Please try again.";
}