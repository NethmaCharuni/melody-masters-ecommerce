<?php
require_once '../includes/db.php';

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'staff')) {
    header("Location: ../auth/login.php");
    exit();
}

$conn = getDBConnection();

// Handle deletion
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM reviews WHERE id = $id");
    header("Location: reviews.php?msg=deleted");
    exit();
}

$reviews = $conn->query("
    SELECT r.*, u.first_name, u.last_name, p.name as product_name 
    FROM reviews r 
    JOIN users u ON r.user_id = u.id 
    JOIN products p ON r.product_id = p.id 
    ORDER BY r.created_at DESC
")->fetch_all(MYSQLI_ASSOC);

include '../includes/header.php';
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <h1>Manage Customer Reviews</h1>
    <a href="index.php" class="btn btn-outline">Back to Dashboard</a>
</div>

<?php if (isset($_GET['msg']) && $_GET['msg'] === 'deleted'): ?>
    <div class="alert alert-success mb-2">Review deleted successfully.</div>
<?php endif; ?>

<div class="card">
    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="text-align: left; border-bottom: 1px solid rgba(255,255,255,0.1); color: var(--text-muted);">
                <th style="padding: 1rem;">User</th>
                <th>Product</th>
                <th>Rating</th>
                <th>Comment</th>
                <th>Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($reviews as $rev): ?>
            <tr style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                <td style="padding: 1rem;">
                    <strong><?= htmlspecialchars($rev['first_name'] . ' ' . $rev['last_name']) ?></strong>
                </td>
                <td><?= htmlspecialchars($rev['product_name']) ?></td>
                <td>
                    <span style="color: var(--primary);">
                        <?= str_repeat('★', $rev['rating']) ?><?= str_repeat('☆', 5 - $rev['rating']) ?>
                    </span>
                </td>
                <td style="max-width: 300px; color: var(--text-muted); font-size: 0.9rem;">
                    <?= htmlspecialchars(substr($rev['comment'], 0, 100)) ?><?= strlen($rev['comment']) > 100 ? '...' : '' ?>
                </td>
                <td style="font-size: 0.8rem; color: var(--text-muted);"><?= date('M d, Y', strtotime($rev['created_at'])) ?></td>
                <td>
                    <a href="reviews.php?delete=<?= $rev['id'] ?>" onclick="return confirm('Delete this review?')" style="color: var(--danger); font-size: 0.9rem;">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($reviews)): ?>
                <tr>
                    <td colspan="6" style="text-align: center; padding: 2rem; color: var(--text-muted);">No reviews found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php 
closeDBConnection($conn);
include '../includes/footer.php'; 
?>
