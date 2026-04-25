<?php
include '../config/error.php';
session_start();
include '../config/db.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["error" => "Unauthorized"]);
    exit();
}

$user_id = $_SESSION['user_id'];
$book_id = $_POST['book_id'];

try {
    // Get category from books table
    $stmt = $pdo->prepare("SELECT category FROM books WHERE id = ?");
    $stmt->execute([$book_id]);
    $book = $stmt->fetch();

    if (!$book) {
        echo json_encode(["error" => "Invalid book!"]);
        exit();
    }

    $category = $book['category'];

    // Insert request
    $stmt = $pdo->prepare("
        INSERT INTO book_requests (user_id, book_id, category, status)
        VALUES (?, ?, ?, 'pending')
    ");
    $stmt->execute([$user_id, $book_id, $category]);

    echo json_encode(["success" => "Request submitted!"]);
} catch(Exception $e) {
    error_log($e->getMessage());
    echo json_encode(["error" => "Error submitting request"]);
}
?>