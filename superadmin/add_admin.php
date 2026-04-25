<?php
include '../config/error.php';
include '../includes/auth.php';
include '../config/db.php';

if ($_SESSION['role'] != 'superadmin') {
    die("Access denied");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    try {
        $stmt = $pdo->prepare("
            INSERT INTO users (username, email, password, role)
            VALUES (?, ?, ?, 'admin')
        ");
        $stmt->execute([$username, $email, $password]);

        echo "Admin added!";
    } catch(Exception $e) {
        error_log($e->getMessage());
        echo "Error adding admin. Email may already exist.";
    }
}
?>

<form method="POST">
    <input name="username" placeholder="Username" required>
    <input name="email" placeholder="Email" required>
    <input name="password" type="password" placeholder="Password" required>
    <button>Add Admin</button>
</form>