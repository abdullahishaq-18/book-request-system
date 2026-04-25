<?php
include '../config/error.php';
include '../includes/auth.php';
include '../config/db.php';

if ($_SESSION['role'] != 'admin') {
    die("Access denied");
}

$total_users = 0;
$total_requests = 0;
$in_progress = 0;
$completed = 0;
$requests = [];

try {
    // Stats
    $stmt = $pdo->prepare("SELECT COUNT(DISTINCT user_id) FROM book_requests");
    $stmt->execute();
    $total_users = $stmt->fetchColumn();
    
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM book_requests");
    $stmt->execute();
    $total_requests = $stmt->fetchColumn();
    
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM book_requests WHERE status=?");
    $stmt->execute(['in_progress']);
    $in_progress = $stmt->fetchColumn();
    
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM book_requests WHERE status=?");
    $stmt->execute(['completed']);
    $completed = $stmt->fetchColumn();

    // All requests (view only)
    $stmt = $pdo->prepare("
        SELECT br.id, u.username, b.title, br.status
        FROM book_requests br
        JOIN users u ON br.user_id = u.id
        JOIN books b ON br.book_id = b.id
    ");
    $stmt->execute();
    $requests = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(Exception $e) {
    error_log($e->getMessage());
    echo "Error loading dashboard. Please try again.";
    exit();
}
?>

<h2>Admin Dashboard (View Only)</h2>

<p>Total Users: <?= htmlspecialchars($total_users) ?></p>
<p>Total Requests: <?= htmlspecialchars($total_requests) ?></p>
<p>In Progress: <?= htmlspecialchars($in_progress) ?></p>
<p>Completed: <?= htmlspecialchars($completed) ?></p>

<table border="1">
<tr>
    <th>User</th>
    <th>Book</th>
    <th>Status</th>
</tr>

<?php foreach($requests as $r): ?>
<tr>
    <td><?= htmlspecialchars($r['username']) ?></td>
    <td><?= htmlspecialchars($r['title']) ?></td>
    <td><?= htmlspecialchars($r['status']) ?></td>
</tr>
<?php endforeach; ?>

</table>