<?php
require_once '../includes/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'staff') {
    if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
       
    } else {
        header("Location: ../auth/login.php");
        exit();
    }
}

// Double check the user
if ($_SESSION['role'] !== 'staff' && $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

$conn = getDBConnection();

// Calculate dashboard stats
$total_orders = $conn->query("SELECT COUNT(*) as count FROM orders")->fetch_assoc()['count'];
$low_stock = $conn->query("SELECT COUNT(*) as count FROM products WHERE stock_quantity < 5 AND is_digital = FALSE")->fetch_assoc()['count'];

// Get the newest products added
$recent_products = $conn->query("SELECT * FROM products ORDER BY created_at DESC LIMIT 5")->fetch_all(MYSQLI_ASSOC);

include '../includes/header.php';
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <h1>Staff Dashboard</h1>
    <div style="display: flex; gap: 1rem;">
        <a href="products.php" class="btn btn-primary">Manage Inventory</a>
    </div>
</div>

<div class="grid grid-cols-2 mb-2">
    <div class="card" style="border-top: 4px solid var(--primary);">
        <p style="color: var(--text-muted); font-size: 0.9rem; text-transform: uppercase;">Total Orders</p>
        <h2 style="font-size: 2.5rem; margin: 0.5rem 0;"><?= $total_orders ?></h2>
    </div>
    <div class="card" style="border-top: 4px solid var(--danger);">
        <p style="color: var(--text-muted); font-size: 0.9rem; text-transform: uppercase;">Low Stock Alerts</p>
        <h2 style="font-size: 2.5rem; margin: 0.5rem 0; color: <?= $low_stock > 0 ? 'var(--danger)' : 'var(--text-muted)' ?>;"><?= $low_stock ?></h2>
        <?php if ($low_stock > 0): ?>
            <a href="products.php" style="font-size: 0.8rem; color: var(--danger);">Review stock levels →</a>
        <?php endif; ?>
    </div>
</div>

<div class="card">
    <h3>Recently Added Products</h3>
    <table style="width: 100%; border-collapse: collapse; margin-top: 1rem;">
         <thead>
            <tr style="text-align: left; border-bottom: 1px solid rgba(255,255,255,0.1); color: var(--text-muted); font-size: 0.8rem;">
                <th style="padding: 1rem 0;">SKU</th>
                <th>Name</th>
                <th>Price</th>
                <th>Stock</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($recent_products as $rp): ?>
                <tr style="border-bottom: 1px solid rgba(255,255,255,0.05); font-size: 0.9rem;">
                    <td style="padding: 0.75rem 0;"><?= htmlspecialchars($rp['sku']) ?></td>
                    <td><?= htmlspecialchars($rp['name']) ?></td>
                    <td>£<?= number_format($rp['price'], 2) ?></td>
                    <td><?= $rp['stock_quantity'] ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <a href="products.php" style="display: block; text-align: center; margin-top: 1rem; font-size: 0.9rem;">Manage All Products</a>
</div>

<div class="card mt-2">
    <h3>Staff Quick Guide</h3>
    <p style="color: var(--text-muted); font-size: 0.9rem; line-height: 1.6;">
        Welcome to the Melody Stores Staff Portal. From here you can:
    </p>
    <ul style="color: var(--text-muted); font-size: 0.9rem; margin-top: 0.5rem; padding-left: 1.5rem;">
        <li>Add new musical instruments to the catalog.</li>
        <li>Update stock quantities after receiving shipments.</li>
        <li>Mark items for removal if they are no longer carried.</li>
        <li>Monitor low stock alerts to ensure availability for customers.</li>
    </ul>
</div>

<?php 
closeDBConnection($conn);
include '../includes/footer.php'; 
?>
