<?php
include_once __DIR__ . '/../config/error.php';

try {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (!isset($_SESSION['user_id'])) {
        header("Location: /book_request_system/user/login.php");
        exit();
    }
} catch(Exception $e) {
    error_log($e->getMessage());
    echo "Authentication error. Please try again.";
    exit();
}
?>