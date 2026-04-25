<?php
include '../config/error.php';
include '../includes/auth.php';
include '../config/db.php';

$user_id = $_SESSION['user_id'];
$requests = [];

try {
    // Fetch user requests with book details
    $stmt = $pdo->prepare("
        SELECT br.id, b.title, br.category, br.status
        FROM book_requests br
        JOIN books b ON br.book_id = b.id
        WHERE br.user_id = ?
    ");
    $stmt->execute([$user_id]);
    $requests = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(Exception $e) {
    error_log($e->getMessage());
    echo "Error fetching requests. Please try again.";
    exit();
}
?>

<h2 class="mb-4">User Dashboard</h2>

<table class="table table-bordered table-striped shadow">
<thead class="table-dark">
<tr>
    <th>Book Title</th>
    <th>Category</th>
    <th>Status</th>
    <th>Action</th>
</tr>
</thead>

<tbody>
<?php foreach($requests as $req): ?>
<tr>
    <td><?= htmlspecialchars($req['title']) ?></td>
    <td><?= htmlspecialchars($req['category']) ?></td>
    <td>
        <span class="badge bg-<?=
            $req['status']=='pending' ? 'warning' :
            ($req['status']=='completed' ? 'success' : 'primary')
        ?>">
            <?= htmlspecialchars($req['status']) ?>
        </span>
    </td>
    <td>
        <?php if($req['status'] == 'pending'): ?>
            <form method="POST" action="cancel_request.php">
                <input type="hidden" name="request_id" value="<?= $req['id'] ?>">
                <button class="btn btn-danger btn-sm">Cancel</button>
            </form>
        <?php else: ?>
            <span class="text-muted">---</span>
        <?php endif; ?>
    </td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
<br>
<a href="logout.php">Logout</a>