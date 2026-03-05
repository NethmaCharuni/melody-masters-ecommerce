<?php
require_once 'includes/db.php';

if (!isset($_SESSION['user_id'])) {
    $_SESSION['redirect_after_login'] = 'checkout.php';
    header("Location: auth/login.php");
    exit();
}

if (empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit();
}

$conn = getDBConnection();

// calculate totals
$ids = implode(',', array_keys($_SESSION['cart']));
$res = $conn->query("SELECT * FROM products WHERE id IN ($ids)");
$cart_items = [];
$subtotal = 0;
while ($row = $res->fetch_assoc()) {
    $qty = $_SESSION['cart'][$row['id']];
    $row['quantity'] = $qty;
    $row['item_total'] = $row['price'] * $qty;
    $subtotal += $row['item_total'];
    $cart_items[] = $row;
}
$shipping = ($subtotal > 100) ? 0 : 15.00;
$total = $subtotal + $shipping;

// Get the user's info
$user_id = $_SESSION['user_id'];
$user_res = $conn->query("SELECT * FROM users WHERE id = $user_id");
$user = $user_res->fetch_assoc();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $address = trim($_POST['address']);
    $city = trim($_POST['city']);
    $postal_code = trim($_POST['postal_code']);
    
    if (empty($address) || empty($city) || empty($postal_code)) {
        $error = "Please fill in all shipping details.";
    } else {
        // Try to save the order
        $conn->begin_transaction();
        try {
            // 1. Save the main order info
            $stmt = $conn->prepare("INSERT INTO orders (user_id, total_amount, shipping_cost, shipping_address, shipping_city, shipping_postal_code) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("iddsss", $user_id, $total, $shipping, $address, $city, $postal_code);
            $stmt->execute();
            $order_id = $stmt->insert_id;
            
            // 2. Add order and update stock
            $item_stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price_at_purchase) VALUES (?, ?, ?, ?)");
            $stock_stmt = $conn->prepare("UPDATE products SET stock_quantity = stock_quantity - ? WHERE id = ?");
            
            foreach ($cart_items as $item) {
                $item_stmt->bind_param("iiid", $order_id, $item['id'], $item['quantity'], $item['price']);
                $item_stmt->execute();
                
                // Only take from stock if it's a physical item
                if (!$item['is_digital']) {
                    $stock_stmt->bind_param("ii", $item['quantity'], $item['id']);
                    $stock_stmt->execute();
                }
            }
            
            $conn->commit();
            $_SESSION['cart'] = []; // Clear cart
            header("Location: customer/dashboard.php?order_success=" . $order_id);
            exit();
            
        } catch (Exception $e) {
            $conn->rollback();
            $error = "Something went wrong processing your order: " . $e->getMessage();
        }
    }
}

include 'includes/header.php';
?>

<h1 class="mb-2">Checkout</h1>

<div style="display: grid; grid-template-columns: 1fr 400px; gap: 3rem;">
    <!-- Shipping Form -->
    <div>
        <div class="card">
            <h3>Shipping Information</h3>
            <?php if ($error): ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label>Shipping Address</label>
                    <input type="text" name="address" class="form-control" required value="<?= htmlspecialchars($user['address'] ?? '') ?>">
                </div>
                <div class="grid grid-cols-2">
                    <div class="form-group">
                        <label>City</label>
                        <input type="text" name="city" class="form-control" required value="<?= htmlspecialchars($user['city'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label>Postal Code</label>
                        <input type="text" name="postal_code" class="form-control" required value="<?= htmlspecialchars($user['postal_code'] ?? '') ?>">
                    </div>
                </div>

                <h3 style="margin-top: 2rem;">Payment Preference</h3>
                <div style="display: flex; gap: 2rem; margin-bottom: 2rem;">
                    <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                        <input type="radio" name="payment" value="cod" checked onclick="toggleCardFields(false)"> Cash on Delivery / Pay in Store
                    </label>
                    <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                        <input type="radio" name="payment" value="card" onclick="toggleCardFields(true)"> Credit / Debit Card
                    </label>
                </div>

                <!-- Credit Card Details -->
                <div id="card_details" style="display: none; background: rgba(255,255,255,0.03); padding: 1.5rem; border-radius: 12px; border: 1px solid rgba(255,158,11,0.2); margin-bottom: 2rem; animation: fadeIn 0.3s ease;">
                    <h4 style="margin-bottom: 1rem; color: var(--primary);">Card Details</h4>
                    <div class="form-group">
                        <label>Card Number</label>
                        <input type="text" name="card_number" class="form-control" placeholder="0000 0000 0000 0000" style="letter-spacing: 2px;">
                    </div>
                    <div class="grid grid-cols-2">
                        <div class="form-group">
                            <label>Expiry Date</label>
                            <input type="text" name="card_expiry" class="form-control" placeholder="MM / YY">
                        </div>
                        <div class="form-group">
                            <label>CVV</label>
                            <input type="password" name="card_cvv" class="form-control" placeholder="***">
                        </div>
                    </div>
                </div>

                <script>
                function toggleCardFields(show) {
                    const cardDiv = document.getElementById('card_details');
                    if (show) {
                        cardDiv.style.display = 'block';
                    } else {
                        cardDiv.style.display = 'none';
                    }
                }
                </script>

                <style>
                @keyframes fadeIn {
                    from { opacity: 0; transform: translateY(-10px); }
                    to { opacity: 1; transform: translateY(0); }
                }
                </style>

                <div class="alert alert-success" style="background: rgba(245, 158, 11, 0.05); border: 1px dashed var(--primary); color: var(--text-light);">
                    <p>By placing this order, you agree to our terms of service. Digital items will be available immediately after confirmation.</p>
                </div>

                <button type="submit" class="btn" style="width: 100%; font-size: 1.2rem; margin-top: 1rem;">Complete Purchase</button>
            </form>
        </div>
    </div>

    <!-- Order Review -->
    <aside>
        <div class="card">
            <h3>Your Order</h3>
            <div style="max-height: 300px; overflow-y: auto; margin: 1rem 0;">
                <?php foreach ($cart_items as $item): ?>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 0.75rem; font-size: 0.9rem;">
                        <span><?= $item['quantity'] ?>x <?= htmlspecialchars($item['name']) ?></span>
                        <span style="color: var(--text-muted);">£<?= number_format($item['item_total'], 2) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
            <hr style="border: 0; border-top: 1px solid rgba(255,255,255,0.1); margin: 1rem 0;">
            <div style="display: flex; justify-content: space-between; margin: 0.5rem 0;">
                <span>Subtotal</span>
                <span>£<?= number_format($subtotal, 2) ?></span>
            </div>
            <div style="display: flex; justify-content: space-between; margin: 0.5rem 0;">
                <span>Shipping</span>
                <span><?= $shipping == 0 ? 'FREE' : '£' . number_format($shipping, 2) ?></span>
            </div>
            <div style="display: flex; justify-content: space-between; margin: 1.5rem 0; font-size: 1.5rem; font-weight: bold; color: var(--primary);">
                <span>Total</span>
                <span>£<?= number_format($total, 2) ?></span>
            </div>
        </div>
    </aside>
</div>

<?php 
closeDBConnection($conn);
include 'includes/footer.php'; 
?>
