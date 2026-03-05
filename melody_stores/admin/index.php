<?php
require_once '../includes/db.php';

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'staff')) {
    header("Location: ../auth/login.php");
    exit();
}

$conn = getDBConnection();

// Metrics
$total_orders = $conn->query("SELECT COUNT(*) as count FROM orders")->fetch_assoc()['count'];
$total_revenue = $conn->query("SELECT SUM(total_amount) as sum FROM orders")->fetch_assoc()['sum'] ?? 0;
$total_users = $conn->query("SELECT COUNT(*) as count FROM users")->fetch_assoc()['count'];
$low_stock = $conn->query("SELECT COUNT(*) as count FROM products WHERE stock_quantity < 5 AND is_digital = FALSE")->fetch_assoc()['count'];

// Recent Orders
$recent_orders = $conn->query("SELECT o.*, u.first_name, u.last_name FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC LIMIT 5")->fetch_all(MYSQLI_ASSOC);

include '../includes/header.php';
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <h1>Admin Dashboard</h1>
    <div style="display: flex; gap: 1rem;">
        <a href="products.php" class="btn btn-outline">Manage Products</a>
        <a href="orders.php" class="btn btn-outline">Manage Orders</a>
        <a href="users.php" class="btn btn-outline">Manage Users</a>
        <a href="reviews.php" class="btn btn-outline">Manage Reviews</a>
    </div>
</div>

<!-- Stats Grid -->
<div class="grid grid-cols-4 mb-2">
    <div class="card" style="border-top: 4px solid var(--primary);">
        <p style="color: var(--text-muted); font-size: 0.9rem; text-transform: uppercase;">Total Orders</p>
        <h2 style="font-size: 2.5rem; margin: 0.5rem 0;"><?= $total_orders ?></h2>
    </div>
    <div class="card" style="border-top: 4px solid var(--success);">
        <p style="color: var(--text-muted); font-size: 0.9rem; text-transform: uppercase;">Total Revenue</p>
        <h2 style="font-size: 2.5rem; margin: 0.5rem 0; color: var(--success);">£<?= number_format($total_revenue, 2) ?></h2>
    </div>
    <div class="card" style="border-top: 4px solid #6366f1;">
        <p style="color: var(--text-muted); font-size: 0.9rem; text-transform: uppercase;">Total Users</p>
        <h2 style="font-size: 2.5rem; margin: 0.5rem 0; color: #818cf8;"><?= $total_users ?></h2>
    </div>
    <div class="card" style="border-top: 4px solid var(--danger);">
        <p style="color: var(--text-muted); font-size: 0.9rem; text-transform: uppercase;">Low Stock Alerts</p>
        <h2 style="font-size: 2.5rem; margin: 0.5rem 0; color: <?= $low_stock > 0 ? 'var(--danger)' : 'var(--text-muted)' ?>;"><?= $low_stock ?></h2>
        <?php if ($low_stock > 0): ?>
            <a href="products.php?filter=low_stock" style="font-size: 0.8rem; color: var(--danger);">View items →</a>
        <?php endif; ?>
    </div>
</div>

<div class="grid grid-cols-2">
    <!-- Recent Orders -->
    <div class="card">
        <h3>Recent Orders</h3>
        <table style="width: 100%; border-collapse: collapse; margin-top: 1rem;">
             <thead>
                <tr style="text-align: left; border-bottom: 1px solid rgba(255,255,255,0.1); color: var(--text-muted); font-size: 0.8rem;">
                    <th style="padding: 1rem 0;">Order</th>
                    <th>Customer</th>
                    <th>Status</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recent_orders as $ro): ?>
                    <tr style="border-bottom: 1px solid rgba(255,255,255,0.05); font-size: 0.9rem;">
                        <td style="padding: 0.75rem 0;">#<?= $ro['id'] ?></td>
                        <td><?= htmlspecialchars($ro['first_name'] . ' ' . $ro['last_name']) ?></td>
                        <td>
                             <span style="font-size: 0.7rem; padding: 0.1rem 0.4rem; background: rgba(255,255,255,0.1); border-radius: 4px;">
                                <?= strtoupper($ro['status']) ?>
                             </span>
                        </td>
                        <td>£<?= number_format($ro['total_amount'], 2) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <a href="orders.php" style="display: block; text-align: center; margin-top: 1rem; font-size: 0.9rem;">View All Orders</a>
    </div>

    <!-- Quick Actions / System Info -->
    <div class="card">
        <h3>System Operations</h3>
        <div style="margin-top: 1rem;">
             <div style="display: grid; gap: 1rem;">
                <div class="alert alert-success" style="padding: 0.75rem;">
                    <p style="font-size: 0.9rem;">✓ Database Connection Stable</p>
                </div>
                <div class="alert alert-success" style="padding: 0.75rem;">
                    <p style="font-size: 0.9rem;">✓ Session Management Active</p>
                </div>
             </div>
             <p style="margin-top: 1.5rem; font-size: 0.9rem; color: var(--text-muted);">
                 Logged in as: <strong><?= htmlspecialchars($_SESSION['first_name']) ?></strong> (<?= strtoupper($_SESSION['role']) ?>)<br>
                 Server Time: <?= date('Y-m-d H:i:s') ?>
             </p>
        </div>
    </div>
</div>

<?php 
closeDBConnection($conn);
include '../includes/footer.php'; 
?>
