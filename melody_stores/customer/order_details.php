<?php
require_once '../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$conn = getDBConnection();
$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$user_id = $_SESSION['user_id'];
$is_admin = ($_SESSION['role'] === 'admin' || $_SESSION['role'] === 'staff');

// Fetch order info
$stmt = $conn->prepare("SELECT o.*, u.first_name, u.last_name, u.email FROM orders o JOIN users u ON o.user_id = u.id WHERE o.id = ?");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

// Must be own order or admin
if (!$order || (!$is_admin && $order['user_id'] != $user_id)) {
    echo "<div class='text-center' style='padding: 4rem;'><h2>Order Not Found</h2><a href='dashboard.php'>Back to Dashboard</a></div>";
    include '../includes/footer.php';
    exit();
}

// Fetch order items
$item_stmt = $conn->prepare("SELECT oi.*, p.name, p.image_url, p.is_digital FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
$item_stmt->bind_param("i", $order_id);
$item_stmt->execute();
$items = $item_stmt->get_result()->fetch_all(MYSQLI_ASSOC);

include '../includes/header.php';
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <h1>Order #<?= $order['id'] ?> Details</h1>
    <a href="<?= $is_admin ? '../admin/orders.php' : 'dashboard.php' ?>" class="btn btn-outline">Back to List</a>
</div>

<div style="display: grid; grid-template-columns: 1fr 350px; gap: 2rem;">
    <!-- Items -->
    <div class="card">
        <h3>Items Information</h3>
        <table style="width: 100%; border-collapse: collapse; margin-top: 1.5rem;">
            <thead>
                <tr style="text-align: left; border-bottom: 1px solid rgba(255,255,255,0.1); color: var(--text-muted); font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1px;">
                    <th style="padding: 1rem 0;">Product</th>
                    <th style="padding: 1rem; text-align: center;">Price</th>
                    <th style="padding: 1rem; text-align: center;">Qty</th>
                    <th style="padding: 1rem; text-align: right;">Total</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                    <tr style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                        <td style="padding: 1.5rem 0;">
                            <div style="display: flex; align-items: center; gap: 1.5rem;">
                                <div style="width: 60px; height: 60px; background: #0F172A; border-radius: 12px; overflow: hidden; border: 1px solid rgba(255,255,255,0.05);">
                                    <?php 
                                        $img = $item['image_url'] ? '../' . $item['image_url'] : '../assets/images/placeholder.jpg';
                                    ?>
                                    <img src="<?= htmlspecialchars($img) ?>" style="width: 100%; height: 100%; object-fit: cover;" alt="<?= htmlspecialchars($item['name']) ?>">
                                </div>
                                <div>
                                    <div style="font-weight: 600; color: white; font-size: 1.05rem;"><?= htmlspecialchars($item['name']) ?></div>
                                    <?php if ($item['is_digital'] && $order['status'] === 'completed'): ?>
                                        <a href="download.php?id=<?= $item['product_id'] ?>" style="color: var(--primary); font-size: 0.85rem; text-decoration: none; display: inline-flex; align-items: center; gap: 0.5rem; margin-top: 0.5rem; transition: opacity 0.3s;" onmouseover="this.style.opacity='0.8'" onmouseout="this.style.opacity='1'">
                                            <i class="fas fa-download"></i> Download Ready
                                        </a>
                                    <?php elseif ($item['is_digital']): ?>
                                        <span style="font-size: 0.8rem; color: var(--text-muted); display: block; margin-top: 0.5rem; background: rgba(255,255,255,0.03); padding: 0.25rem 0.6rem; border-radius: 6px; display: inline-block;">
                                            <i class="fas fa-lock" style="font-size: 0.7rem;"></i> Digital Access Pending
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </td>
                        <td style="padding: 1rem; text-align: center; color: var(--text-muted);">£<?= number_format($item['price_at_purchase'], 2) ?></td>
                        <td style="padding: 1rem; text-align: center;"><?= $item['quantity'] ?></td>
                        <td style="padding: 1rem; text-align: right; font-weight: 600; color: white;">£<?= number_format($item['price_at_purchase'] * $item['quantity'], 2) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Order Summary & Shipping -->
    <aside>
        <div class="card mb-2">
            <h3>Order Status</h3>
            <div style="margin: 1rem 0; padding: 1rem; border-radius: 8px; background: rgba(255,255,255,0.05); text-align: center;">
                <span style="font-size: 1.2rem; font-weight: bold; color: var(--primary); text-transform: uppercase;"><?= $order['status'] ?></span>
            </div>
            <p style="font-size: 0.9rem; color: var(--text-muted);">Placed on: <?= date('M d, Y H:i', strtotime($order['created_at'])) ?></p>
        </div>

        <div class="card">
            <h3>Shipping Details</h3>
            <div style="margin-top: 1rem; font-size: 0.9rem; line-height: 1.8;">
                <p><strong>Customer:</strong> <?= htmlspecialchars($order['first_name'] . ' ' . $order['last_name']) ?></p>
                <p><strong>Email:</strong> <?= htmlspecialchars($order['email']) ?></p>
                <hr style="border: 0; border-top: 1px solid rgba(255,255,255,0.1); margin: 1rem 0;">
                <p><strong>Address:</strong><br><?= nl2br(htmlspecialchars($order['shipping_address'])) ?></p>
                <p><strong>City:</strong> <?= htmlspecialchars($order['shipping_city']) ?></p>
                <p><strong>Postal Code:</strong> <?= htmlspecialchars($order['shipping_postal_code']) ?></p>
                <hr style="border: 0; border-top: 1px solid rgba(255,255,255,0.1); margin: 1rem 0;">
                <div style="display: flex; justify-content: space-between;">
                    <span>Shipping Cost:</span>
                    <span>£<?= number_format($order['shipping_cost'], 2) ?></span>
                </div>
                <div style="display: flex; justify-content: space-between; font-weight: bold; font-size: 1.1rem; margin-top: 0.5rem; color: var(--primary);">
                    <span>Order Total:</span>
                    <span>£<?= number_format($order['total_amount'], 2) ?></span>
                </div>
            </div>
        </div>
    </aside>
</div>

<?php 
closeDBConnection($conn);
include '../includes/footer.php'; 
?>
