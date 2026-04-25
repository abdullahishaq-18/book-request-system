<?php
include '../config/error.php';
session_start();
include '../config/db.php';

if (!isset($_SESSION['user_id'])) {
    die("Unauthorized");
}

$request_id = $_POST['request_id'];
$user_id = $_SESSION['user_id'];

try {
    // Only allow cancel if request belongs to user AND is pending
    $stmt = $pdo->prepare("
        DELETE FROM book_requests 
        WHERE id = ? AND user_id = ? AND status = 'pending'
    ");
    $stmt->execute([$request_id, $user_id]);
    
    header("Location: dashboard.php");
    exit();
} catch(Exception $e) {
    error_log($e->getMessage());
    echo "Error canceling request. Please try again.";
    exit();
}