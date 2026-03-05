<?php
//session is started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
//items in the cart
$cart_count = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item_id => $qty) {
        $cart_count += $qty;
    }
}
$is_logged_in = isset($_SESSION['user_id']);
$user_role = $_SESSION['role'] ?? 'guest';
$base_url = '/melody_stores'; // The folder where the site is

$profile_img = $base_url . '/assets/images/default-avatar.png';
if ($is_logged_in) {
    require_once __DIR__ . '/db.php';
    $h_conn = getDBConnection();
    $u_id = $_SESSION['user_id'];
    $u_res = $h_conn->query("SELECT profile_image FROM users WHERE id = $u_id");
    if ($u_row = $u_res->fetch_assoc()) {
        if ($u_row['profile_image']) {
            $profile_img = $base_url . '/' . $u_row['profile_image'];
        }
    }
    closeDBConnection($h_conn);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Melody Masters Instrument Shop</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="<?= $base_url ?>/assets/css/style.css?v=<?= time() ?>">
    <style>
        /* Mobile nav toggle placeholder */
        .menu-toggle { display: none; color: var(--text-light); border: none; background: transparent; font-size: 1.5rem; cursor: pointer; }
        @media (max-width: 768px) {
            .nav-links { display: none; flex-direction: column; width: 100%; position: absolute; top: 100%; left: 0; background-color: var(--bg-card); padding: 1rem; border-top: 1px solid rgba(255,255,255,0.1); }
            .nav-links.active { display: flex; }
            .menu-toggle { display: block; }
        }
    </style>
</head>
<body>
    <header>
        <div class="nav-container">
            <a href="<?= $base_url ?>/index.php" class="logo">♪ Melody Masters</a>
            <button class="menu-toggle" id="mobile-menu-btn">☰</button>
            <nav class="nav-links" id="nav-links">
                <a href="<?= $base_url ?>/index.php">Home</a>
                <a href="<?= $base_url ?>/shop.php">Shop</a>
                <a href="<?= $base_url ?>/about.php">About</a>
                <a href="<?= $base_url ?>/contact.php">Contact</a>
                
                <?php if ($is_logged_in): ?>
                    <div style="display: flex; align-items: center; gap: 0.75rem;">
                        <img src="<?= $profile_img ?>" alt="Profile" style="width: 32px; height: 32px; border-radius: 50%; object-fit: cover; border: 2px solid var(--primary);">
                        <?php if ($user_role === 'admin'): ?>
                            <a href="<?= $base_url ?>/admin/index.php">Admin Dashboard</a>
                        <?php elseif ($user_role === 'staff'): ?>
                            <a href="<?= $base_url ?>/staff/index.php">Staff Dashboard</a>
                        <?php else: ?>
                            <a href="<?= $base_url ?>/customer/dashboard.php">My Account</a>
                        <?php endif; ?>
                    </div>
                    <a href="<?= $base_url ?>/auth/logout.php" class="btn btn-outline" style="padding: 0.5rem 1rem;">Logout</a>
                <?php else: ?>
                    <a href="<?= $base_url ?>/auth/login.php">Login</a>
                    <a href="<?= $base_url ?>/auth/register.php" class="btn btn-outline" style="padding: 0.5rem 1rem;">Register</a>
                <?php endif; ?>
                
                <a href="<?= $base_url ?>/cart.php" class="btn" style="padding: 0.5rem 1rem;">
                    🛒 Cart <span id="cart-count">(<?= $cart_count ?>)</span>
                </a>
            </nav>
        </div>
    </header>
    <main class="container mt-2 mb-2">
