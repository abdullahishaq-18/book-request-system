<?php
include '../config/error.php';
include '../includes/auth.php';
include '../config/db.php';

if ($_SESSION['role'] != 'superadmin') {
    die("Access denied");
}

$requests = [];
$users = [];

try {
    // Fetch all requests
    $stmt = $pdo->prepare("
        SELECT br.id, u.username, b.title, br.status
        FROM book_requests br
        JOIN users u ON br.user_id = u.id
        JOIN books b ON br.book_id = b.id
    ");
    $stmt->execute();
    $requests = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Fetch users
    $stmt = $pdo->prepare("SELECT id, username, email, role FROM users");
    $stmt->execute();
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(Exception $e) {
    error_log($e->getMessage());
    echo "Error loading dashboard. Please try again.";
    exit();
}
?>

<h2>Super Admin Panel</h2>

<h3>Manage Requests</h3>
<table border="1">
<tr>
    <th>User</th>
    <th>Book</th>
    <th>Status</th>
    <th>Actions</th>
</tr>

<?php foreach($requests as $r): ?>
<tr>
    <td><?= htmlspecialchars($r['username']) ?></td>
    <td><?= htmlspecialchars($r['title']) ?></td>
    <td><?= htmlspecialchars($r['status']) ?></td>
    <td>
        <a href="update_status.php?id=<?= htmlspecialchars($r['id']) ?>&status=in_progress">In Progress</a> |
        <a href="update_status.php?id=<?= htmlspecialchars($r['id']) ?>&status=completed">Completed</a> |
        <a href="delete_request.php?id=<?= htmlspecialchars($r['id']) ?>">Delete</a>
    </td>
</tr>
<?php endforeach; ?>
</table>

<h3>Manage Users</h3>
<table border="1">
<tr>
    <th>Username</th>
    <th>Email</th>
    <th>Role</th>
    <th>Actions</th>
</tr>

<?php foreach($users as $u): ?>
<tr>
    <td><?= htmlspecialchars($u['username']) ?></td>
    <td><?= htmlspecialchars($u['email']) ?></td>
    <td><?= htmlspecialchars($u['role']) ?></td>
    <td>
        <a href="delete_user.php?id=<?= htmlspecialchars($u['id']) ?>">Delete</a> |
        <a href="reset_password.php?id=<?= htmlspecialchars($u['id']) ?>">Reset Password</a>
    </td>
</tr>
<?php endforeach; ?>
</table>