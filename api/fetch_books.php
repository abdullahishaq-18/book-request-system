<?php
session_start();
include '../config/db.php';
include '../config/error.php';
if (!isset($_SESSION['user_id'])) {
    echo json_encode(["error" => "Unauthorized"]);
    exit();
}

$user_id = $_SESSION['user_id'];

// ✅ 1. Check API usage in last 24 hours
$stmt = $pdo->prepare("
    SELECT COUNT(*) 
    FROM api_logs 
    WHERE user_id = ?
");
$stmt->execute([$user_id]);
$count = $stmt->fetchColumn();

if ($count >= 5) {
    echo json_encode(["error" => "API limit reached"]);
    exit();
}

// ✅ 2. Log this request
$stmt = $pdo->prepare("INSERT INTO api_logs (user_id) VALUES (?)");
$stmt->execute([$user_id]);

// ---------------- API CALL ----------------
if (!isset($_GET['category'])) {
    echo json_encode(["error" => "No category provided"]);
    exit();
}

$category = $_GET['category'];
$query = urlencode($category);
$url = "https://www.googleapis.com/books/v1/volumes?q=$query";

$response = file_get_contents($url);
$data = json_decode($response, true);

// Insert books (same as before)
if (isset($data['items'])) {
    foreach ($data['items'] as $book) {
        $title = $book['volumeInfo']['title'] ?? 'No Title';
        $author = $book['volumeInfo']['authors'][0] ?? 'Unknown';

        $check = $pdo->prepare("SELECT id FROM books WHERE title = ? AND author = ?");
        $check->execute([$title, $author]);

        if ($check->rowCount() == 0) {
            $stmt = $pdo->prepare("INSERT INTO books (title, author, category) VALUES (?, ?, ?)");
            $stmt->execute([$title, $author, $category]);
        }
    }
}

// Return books
$stmt = $pdo->prepare("SELECT * FROM books WHERE category = ?");
$stmt->execute([$category]);
$books = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($books);