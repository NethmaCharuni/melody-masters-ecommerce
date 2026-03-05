<?php
require_once 'includes/db.php';

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $product_id = (int)$_POST['product_id'];
    $action = $_POST['action'];

    if ($action === 'add') {
        $qty = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id] += $qty;
        } else {
            $_SESSION['cart'][$product_id] = $qty;
        }
    } elseif ($action === 'update') {
        $qty = (int)$_POST['quantity'];
        if ($qty <= 0) {
            unset($_SESSION['cart'][$product_id]);
        } else {
            $_SESSION['cart'][$product_id] = $qty;
        }
    } elseif ($action === 'remove') {
        unset($_SESSION['cart'][$product_id]);
    }
    
    header("Location: cart.php");
    exit();
}

include 'includes/header.php';

$cart_items = [];
$subtotal = 0;

if (!empty($_SESSION['cart'])) {
    $conn = getDBConnection();
    $ids = implode(',', array_keys($_SESSION['cart']));
    $res = $conn->query("SELECT * FROM products WHERE id IN ($ids)");
    while ($row = $res->fetch_assoc()) {
        $qty = $_SESSION['cart'][$row['id']];
        $row['quantity'] = $qty;
        $row['item_total'] = $row['price'] * $qty;
        $subtotal += $row['item_total'];
        $cart_items[] = $row;
    }
    closeDBConnection($conn);
}

$shipping = ($subtotal > 100 || $subtotal == 0) ? 0 : 15.00;
$total = $subtotal + $shipping;
?>

<h1 class="mb-2">Your Shopping Cart</h1>

<?php if (empty($cart_items)): ?>
    <div class="card text-center" style="padding: 4rem;">
        <h3 style="color: var(--text-muted);">Your cart is empty.</h3>
        <p>Go find some amazing instruments!</p>
        <a href="shop.php" class="btn mt-2">Start Shopping</a>
    </div>
<?php else: ?>
    <div style="display: grid; grid-template-columns: 1fr 350px; gap: 2rem;">
        <!-- Items List -->
        <div>
            <?php foreach ($cart_items as $item): ?>
                <div class="card" style="display: flex; gap: 1.5rem; align-items: center; margin-bottom: 1rem;">
                    <div style="width: 100px; height: 100px; background: #0F172A; border-radius: 8px; overflow: hidden;">
                         <img src="<?= htmlspecialchars($item['image_url'] ?: 'assets/images/placeholder.jpg') ?>" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <div style="flex: 1;">
                        <h4><?= htmlspecialchars($item['name']) ?></h4>
                        <p style="color: var(--primary); font-weight: bold;">£<?= number_format($item['price'], 2) ?></p>
                    </div>
                    <div style="display: flex; align-items: center; gap: 1rem;">
                        <form action="cart.php" method="POST" style="display: flex; align-items: center; gap: 0.5rem;">
                            <input type="hidden" name="product_id" value="<?= $item['id'] ?>">
                            <input type="hidden" name="action" value="update">
                            <input type="number" name="quantity" value="<?= $item['quantity'] ?>" min="1" class="form-control" style="width: 70px;" onchange="this.form.submit()">
                        </form>
                        <p style="font-weight: bold; width: 80px; text-align: right;">£<?= number_format($item['item_total'], 2) ?></p>
                        <form action="cart.php" method="POST">
                            <input type="hidden" name="product_id" value="<?= $item['id'] ?>">
                            <input type="hidden" name="action" value="remove">
                            <button type="submit" style="background: transparent; border: none; color: var(--danger); cursor: pointer; font-size: 1.2rem;">✕</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Summary -->
        <aside>
            <div class="card" style="position: sticky; top: 100px;">
                <h3>Order Summary</h3>
                <div style="display: flex; justify-content: space-between; margin: 1rem 0;">
                    <span>Subtotal</span>
                    <span>£<?= number_format($subtotal, 2) ?></span>
                </div>
                <div style="display: flex; justify-content: space-between; margin: 1rem 0;">
                    <span>Shipping</span>
                    <span><?= $shipping == 0 ? '<span style="color: var(--success);">FREE</span>' : '£' . number_format($shipping, 2) ?></span>
                </div>
                <?php if ($shipping > 0): ?>
                    <p style="font-size: 0.8rem; color: var(--text-muted); margin-top: -0.5rem;">Add £<?= number_format(100.01 - $subtotal, 2) ?> more for free shipping!</p>
                <?php endif; ?>
                <hr style="border: 0; border-top: 1px solid rgba(255,255,255,0.1); margin: 1rem 0;">
                <div style="display: flex; justify-content: space-between; margin: 1.5rem 0; font-size: 1.25rem; font-weight: bold;">
                    <span>Total</span>
                    <span style="color: var(--primary);">£<?= number_format($total, 2) ?></span>
                </div>
                
                <a href="checkout.php" class="btn" style="width: 100%; text-align: center; font-size: 1.1rem;">Proceed to Checkout</a>
                <a href="shop.php" style="display: block; text-align: center; margin-top: 1rem; color: var(--text-muted);">Continue Shopping</a>
            </div>
        </aside>
    </div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
