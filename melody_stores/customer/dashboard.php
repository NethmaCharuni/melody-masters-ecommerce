<?php
require_once '../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$conn = getDBConnection();

// Get the user's data
$user_res = $conn->query("SELECT * FROM users WHERE id = $user_id");
$user_data = $user_res->fetch_assoc();

// Save a review 
$review_success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_review'])) {
    $product_id = (int)$_POST['product_id'];
    $rating = (int)$_POST['rating'];
    $comment = $conn->real_escape_string($_POST['comment']);
    
    // bought it first
    $check_stmt = $conn->prepare("SELECT oi.id FROM order_items oi JOIN orders o ON oi.order_id = o.id WHERE o.user_id = ? AND oi.product_id = ?");
    $check_stmt->bind_param("ii", $user_id, $product_id);
    $check_stmt->execute();
    if ($check_stmt->get_result()->num_rows > 0) {
        $stmt = $conn->prepare("INSERT INTO reviews (product_id, user_id, rating, comment) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiis", $product_id, $user_id, $rating, $comment);
        $stmt->execute();
        $review_success = "Review submitted successfully!";
    }
}

// Update profile info
$profile_success = '';
$profile_error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $first_name = $conn->real_escape_string($_POST['first_name']);
    $last_name = $conn->real_escape_string($_POST['last_name']);
    $email = $conn->real_escape_string($_POST['email']);
    $address = $conn->real_escape_string($_POST['address']);
    $city = $conn->real_escape_string($_POST['city']);
    $postal_code = $conn->real_escape_string($_POST['postal_code']);
    
    // Upload the profile picture
    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        $filename = $_FILES['profile_image']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            $new_filename = "profile_" . $user_id . "_" . time() . "." . $ext;
            $target = "../uploads/profiles/" . $new_filename;
            
            if (move_uploaded_file($_FILES['profile_image']['tmp_name'], $target)) {
                // Get rid of the old photo
                if ($user_data['profile_image'] && file_exists("../" . $user_data['profile_image'])) {
                    unlink("../" . $user_data['profile_image']);
                }
                
                $img_path = "uploads/profiles/" . $new_filename;
                $conn->query("UPDATE users SET profile_image = '$img_path' WHERE id = $user_id");
            }
        }
    }
    
    // Save name, email, and address
    $update_stmt = $conn->prepare("UPDATE users SET first_name = ?, last_name = ?, email = ?, address = ?, city = ?, postal_code = ? WHERE id = ?");
    $update_stmt->bind_param("ssssssi", $first_name, $last_name, $email, $address, $city, $postal_code, $user_id);
    
    if ($update_stmt->execute()) {
        $_SESSION['first_name'] = $first_name;
        $_SESSION['last_name'] = $last_name;
        $profile_success = "Profile updated successfully!";
        // Refresh user data
        $user_res = $conn->query("SELECT * FROM users WHERE id = $user_id");
        $user_data = $user_res->fetch_assoc();
    } else {
        $profile_error = "Error updating profile: " . $conn->error;
    }
}


// Get the orders list
$order_res = $conn->query("SELECT * FROM orders WHERE user_id = $user_id ORDER BY created_at DESC");
$orders = $order_res->fetch_all(MYSQLI_ASSOC);

// Get the digital products can download
$download_res = $conn->query("
    SELECT p.name, dp.file_path, dp.download_limit, p.id as p_id 
    FROM order_items oi 
    JOIN orders o ON oi.order_id = o.id 
    JOIN products p ON oi.product_id = p.id 
    JOIN digital_products dp ON p.id = dp.product_id
    WHERE o.user_id = $user_id AND o.status = 'completed'
");
$downloads = $download_res->fetch_all(MYSQLI_ASSOC);

// Get items that aren't ready yet
$pending_res = $conn->query("
    SELECT p.name 
    FROM order_items oi 
    JOIN orders o ON oi.order_id = o.id 
    JOIN products p ON oi.product_id = p.id 
    JOIN digital_products dp ON p.id = dp.product_id
    WHERE o.user_id = $user_id AND o.status != 'completed' AND o.status != 'cancelled'
");
$pending_downloads = $pending_res->fetch_all(MYSQLI_ASSOC);

// Get items they bought so they can leave reviews
$purchased_res = $conn->query("
    SELECT DISTINCT p.id, p.name, p.image_url, r.rating, r.comment, r.created_at as review_date
    FROM order_items oi 
    JOIN orders o ON oi.order_id = o.id 
    JOIN products p ON oi.product_id = p.id 
    LEFT JOIN reviews r ON (p.id = r.product_id AND r.user_id = $user_id)
    WHERE o.user_id = $user_id
    ORDER BY o.created_at DESC
");
$purchased_items = $purchased_res->fetch_all(MYSQLI_ASSOC);

// Calculate some stats
$total_spent = 0;
foreach ($orders as $o) {
    if ($o['status'] !== 'cancelled') {
        $total_spent += $o['total_amount'];
    }
}
$order_count = count($orders);
$last_order_id = $order_count > 0 ? $orders[0]['id'] : null;
$review_count = $conn->query("SELECT COUNT(*) as count FROM reviews WHERE user_id = $user_id")->fetch_assoc()['count'];

include '../includes/header.php';
?>

<!-- Premium Dashboard Header -->
<div class="card" style="margin-bottom: 2rem; padding: 0; overflow: hidden; border: none; background: linear-gradient(135deg, rgba(30, 41, 59, 0.8), rgba(15, 23, 42, 0.9));">
    <div style="height: 120px; background: linear-gradient(90deg, var(--primary), #D97706); opacity: 0.15;"></div>
    <div style="padding: 0 2rem 2rem 2rem; margin-top: -50px; display: flex; align-items: flex-end; justify-content: space-between; flex-wrap: wrap; gap: 2rem;">
        <div style="display: flex; align-items: flex-end; gap: 2rem;">
            <div style="position: relative;">
                <img src="<?= $user_data['profile_image'] ? '../' . $user_data['profile_image'] : '../assets/images/default-avatar.png' ?>" alt="Profile" style="width: 120px; height: 120px; border-radius: 20px; object-fit: cover; border: 4px solid var(--bg-card); box-shadow: 0 10px 25px rgba(0,0,0,0.3);">
            </div>
            <div style="padding-bottom: 0.5rem;">
                <h1 style="margin-bottom: 0.25rem; color: white;">Hello, <?= htmlspecialchars($user_data['first_name']) ?>!</h1>
                <p style="color: var(--text-muted); font-size: 0.9rem;">Music Enthusiast since <?= date('M Y') ?></p>
            </div>
        </div>
        
        <div style="display: flex; gap: 1.5rem; padding-bottom: 0.5rem;">
            <div style="text-align: center; padding: 0.75rem 1.5rem; background: rgba(255,255,255,0.03); border-radius: 12px; border: 1px solid rgba(255,255,255,0.05);">
                <span style="display: block; font-size: 1.5rem; font-weight: bold; color: var(--primary);">£<?= number_format($total_spent, 0) ?></span>
                <span style="font-size: 0.7rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 1px;">Total Spent</span>
            </div>
            <div style="text-align: center; padding: 0.75rem 1.5rem; background: rgba(255,255,255,0.03); border-radius: 12px; border: 1px solid rgba(255,255,255,0.05);">
                <span style="display: block; font-size: 1.5rem; font-weight: bold; color: var(--primary);"><?= $order_count ?></span>
                <span style="font-size: 0.7rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 1px;">Orders</span>
            </div>
            <div style="text-align: center; padding: 0.75rem 1.5rem; background: rgba(255,255,255,0.03); border-radius: 12px; border: 1px solid rgba(255,255,255,0.05);">
                <span style="display: block; font-size: 1.5rem; font-weight: bold; color: var(--primary);"><?= $review_count ?></span>
                <span style="font-size: 0.7rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 1px;">Reviews</span>
            </div>
        </div>
    </div>
</div>

<!-- Success/Error Messages -->
<div id="status-container">
    <?php if (isset($_GET['order_success'])): ?>
        <div class="alert alert-success mt-2 mb-2">
            <h3>Order Placed Successfully!</h3>
            <p>Your order #<?= (int)$_GET['order_success'] ?> has been received. You can track its status below.</p>
            <p style="font-size: 0.9rem; margin-top: 1rem; color: #6EE7B7;">
                <i class="fas fa-info-circle"></i> Purchasing digital products? They will appear in your <strong>Digital Library</strong> once your payment is confirmed.
            </p>
        </div>
    <?php endif; ?>

    <?php if ($review_success): ?>
        <div class="alert alert-success"><?= $review_success ?></div>
    <?php endif; ?>

    <?php if ($profile_success): ?>
        <div class="alert alert-success mt-2 mb-2"><?= $profile_success ?></div>
    <?php endif; ?>

    <?php if ($profile_error): ?>
        <div class="alert alert-error mt-2 mb-2"><?= $profile_error ?></div>
    <?php endif; ?>
</div>

<!-- Tab Navigation -->
<div style="display: flex; gap: 1rem; margin-bottom: 2rem; border-bottom: 1px solid rgba(255,255,255,0.05); padding-bottom: 0.5rem; overflow-x: auto; scrollbar-width: none;">
    <button class="tab-btn active" onclick="switchTab('overview')">Overview</button>
    <button class="tab-btn" onclick="switchTab('orders')">My Orders</button>
    <button class="tab-btn" onclick="switchTab('feedback')">Rate Your Gear</button>
    <button class="tab-btn" onclick="switchTab('downloads')">Digital Library</button>
    <button class="tab-btn" onclick="switchTab('settings')">Settings</button>
</div>

<style>
    .tab-btn {
        background: transparent;
        border: none;
        color: var(--text-muted);
        padding: 0.75rem 1.5rem;
        font-weight: 600;
        cursor: pointer;
        white-space: nowrap;
        border-radius: 8px;
        transition: all 0.3s ease;
    }
    .tab-btn:hover { color: white; background: rgba(255,255,255,0.03); }
    .tab-btn.active { color: var(--primary); background: rgba(245, 158, 11, 0.1); }
    .tab-content { display: none; }
    .tab-content.active { display: block; animation: fadeIn 0.4s ease; }
    
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

<!-- Tab Contents -->
<div class="dashboard-content">
    
    <!-- Overview Tab -->
    <div id="tab-overview" class="tab-content active">
        <div class="grid grid-cols-2">
            <div class="card">
                <h3>Welcome Back</h3>
                <p style="color: var(--text-muted); line-height: 1.8;">You have <strong><?= count($orders) ?></strong> recent orders and <strong><?= count($downloads) ?></strong> digital items ready for download. Your music journey continues here!</p>
                <div style="margin-top: 2rem; display: flex; gap: 1rem;">
                    <a href="../shop.php" class="btn">Browse Shop</a>
                    <button class="btn btn-outline" onclick="switchTab('orders')">View Orders</button>
                </div>
            </div>
            <div class="card">
                <h3>Quick Actions</h3>
                <div style="display: grid; gap: 1rem;">
                    <button class="btn btn-outline" style="text-align: left;" onclick="switchTab('settings')">⚙ Account Settings</button>
                    <button class="btn btn-outline" style="text-align: left;" onclick="switchTab('feedback')">⭐ Rate Purchased Items</button>
                    <?php if ($last_order_id): ?>
                        <a href="order_details.php?id=<?= $last_order_id ?>" class="btn btn-outline" style="text-align: left;">📦 Track Last Order</a>
                    <?php else: ?>
                        <button class="btn btn-outline" style="text-align: left; opacity: 0.5; cursor: not-allowed;" disabled>📦 No Orders to Track</button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Orders Tab -->
    <div id="tab-orders" class="tab-content">
        <div class="card">
            <h3>Recent Orders</h3>
            <?php if ($orders): ?>
                <table style="width: 100%; border-collapse: collapse; margin-top: 1rem;">
                    <thead>
                        <tr style="text-align: left; border-bottom: 1px solid rgba(255,255,255,0.1); color: var(--text-muted);">
                            <th style="padding: 1rem 0;">Order #</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Total</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                            <tr style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                                <td style="padding: 1rem 0;">#<?= $order['id'] ?></td>
                                <td><?= date('M d, Y', strtotime($order['created_at'])) ?></td>
                                <td>
                                    <span style="padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.8rem; background: rgba(255,255,255,0.1); text-transform: capitalize;">
                                        <?= $order['status'] ?>
                                    </span>
                                </td>
                                <td>£<?= number_format($order['total_amount'], 2) ?></td>
                                <td><a href="order_details.php?id=<?= $order['id'] ?>" style="font-size: 0.9rem;">Details</a></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p style="color: var(--text-muted); padding: 2rem 0;">You haven't placed any orders yet.</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Feedback Tab -->
    <div id="tab-feedback" class="tab-content">
        <div class="card">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                <h3>Rate Your Instruments</h3>
                <p style="font-size: 0.8rem; color: var(--text-muted);"><?= count($purchased_items) ?> Items Purchased</p>
            </div>
            
            <?php if ($purchased_items): ?>
                <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                    <?php foreach ($purchased_items as $item): ?>
                        <div style="display: grid; grid-template-columns: 80px 1fr; gap: 1.5rem; padding: 1.5rem; background: rgba(15, 23, 42, 0.3); border-radius: 12px; border: 1px solid rgba(255,255,255,0.05);">
                            <img src="../<?= htmlspecialchars($item['image_url'] ?: 'assets/images/placeholder.jpg') ?>" alt="<?= htmlspecialchars($item['name']) ?>" style="width: 80px; height: 80px; object-fit: cover; border-radius: 8px;">
                            
                            <div>
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
                                    <h4 style="margin: 0; font-size: 1.1rem; color: white;"><?= htmlspecialchars($item['name']) ?></h4>
                                    <?php if ($item['rating']): ?>
                                        <span style="font-size: 0.75rem; background: rgba(16, 185, 129, 0.1); color: #6EE7B7; padding: 0.25rem 0.75rem; border-radius: 20px;">Review Posted</span>
                                    <?php endif; ?>
                                </div>

                                <?php if (!$item['rating']): ?>
                                    <form method="POST">
                                        <input type="hidden" name="submit_review" value="1">
                                        <input type="hidden" name="product_id" value="<?= $item['id'] ?>">
                                        
                                        <div style="display: flex; align-items: center; gap: 2rem; margin-top: 1rem;">
                                            <div class="star-rating-alt" style="display: flex; gap: 0.25rem; font-size: 1.4rem; color: var(--primary);">
                                                <?php for($i=5; $i>=1; $i--): ?>
                                                    <input type="radio" name="rating" value="<?= $i ?>" id="star-<?= $item['id'] ?>-<?= $i ?>" required style="display:none;">
                                                    <label for="star-<?= $item['id'] ?>-<?= $i ?>" onclick="setGroupRating(<?= $item['id'] ?>, <?= $i ?>)" style="cursor:pointer; transition: transform 0.2s;">☆</label>
                                                <?php endfor; ?>
                                            </div>
                                            <textarea name="comment" required placeholder="Write a short feedback..." style="flex: 1; background: var(--bg-dark); border: 1px solid rgba(255,255,255,0.1); color: white; border-radius: 6px; padding: 0.5rem; height: 40px; font-size: 0.9rem; outline: none; transition: height 0.3s;" onfocus="this.style.height='100px'"></textarea>
                                            <button type="submit" class="btn" style="padding: 0.5rem 1rem; font-size: 0.85rem;">Post</button>
                                        </div>
                                    </form>
                                <?php else: ?>
                                    <div style="color: var(--primary); font-size: 0.9rem; margin: 0.5rem 0;">
                                        <?= str_repeat('★', $item['rating']) ?><?= str_repeat('☆', 5 - $item['rating']) ?>
                                        <span style="color: var(--text-muted); font-size: 0.8rem; margin-left: 0.5rem;">on <?= date('M d, Y', strtotime($item['review_date'])) ?></span>
                                    </div>
                                    <p style="color: var(--text-muted); font-size: 0.9rem; font-style: italic;">"<?= htmlspecialchars($item['comment']) ?>"</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p style="color: var(--text-muted); padding: 2rem 0;">Purchase an instrument to leave your first review!</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Downloads Tab -->
    <div id="tab-downloads" class="tab-content">
        <div class="card">
            <h3>Digital Library</h3>
            <?php if ($downloads): ?>
                <div class="grid grid-cols-2">
                    <?php foreach ($downloads as $dl): ?>
                        <div style="padding: 1.5rem; background: rgba(255,255,255,0.03); border-radius: 12px; border: 1px solid rgba(255,255,255,0.05); display: flex; justify-content: space-between; align-items: center;">
                            <div>
                                <h4 style="margin: 0; color: white;"><?= htmlspecialchars($dl['name']) ?></h4>
                                <p style="font-size: 0.8rem; color: var(--text-muted); margin-top: 0.25rem;">Unlimited Downloads</p>
                            </div>
                            <a href="download.php?id=<?= $dl['p_id'] ?>" class="btn">Download ↓</a>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p style="color: var(--text-muted); padding: 2rem 0;">No digital products ready for download yet.</p>
            <?php endif; ?>

            <?php if ($pending_downloads): ?>
                <div class="alert alert-success" style="background: rgba(245, 158, 11, 0.05); border: 1px dashed var(--primary); margin-top: 1rem;">
                    <p style="font-size: 0.9rem; color: var(--text-light);">
                        <strong>Pending Confirmation:</strong> <?= count($pending_downloads) ?> digital item(s) will be available here once your payment is confirmed by our staff.
                    </p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Settings Tab -->
    <div id="tab-settings" class="tab-content">
        <div class="card">
            <h3>Account Settings</h3>
            <p style="color: var(--text-muted); margin-bottom: 2rem; font-size: 0.9rem;">Update your profile information and shipping preferences.</p>
            
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="update_profile" value="1">
                
                <div style="display: flex; align-items: center; gap: 2rem; margin-bottom: 2rem; padding-bottom: 2rem; border-bottom: 1px solid rgba(255,255,255,0.05);">
                    <div style="position: relative; width: 80px; height: 80px;">
                        <img src="<?= $user_data['profile_image'] ? '../' . $user_data['profile_image'] : '../assets/images/default-avatar.png' ?>" alt="Profile" style="width: 100%; height: 100%; border-radius: 20%; object-fit: cover; border: 2px solid var(--primary);">
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Change Photo</label>
                        <input type="file" name="profile_image" class="form-control" accept="image/*" style="font-size: 0.8rem;">
                    </div>
                </div>

                <div class="grid grid-cols-2">
                    <div class="form-group">
                        <label>First Name</label>
                        <input type="text" name="first_name" required class="form-control" value="<?= htmlspecialchars($user_data['first_name']) ?>">
                    </div>
                    <div class="form-group">
                        <label>Last Name</label>
                        <input type="text" name="last_name" required class="form-control" value="<?= htmlspecialchars($user_data['last_name']) ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" required class="form-control" value="<?= htmlspecialchars($user_data['email']) ?>">
                </div>
                
                <div class="form-group">
                    <label>Shipping Address</label>
                    <input type="text" name="address" class="form-control" placeholder="123 Harmony Lane" value="<?= htmlspecialchars($user_data['address'] ?? '') ?>">
                </div>
                
                <div class="grid grid-cols-2">
                    <div class="form-group">
                        <label>City</label>
                        <input type="text" name="city" class="form-control" placeholder="Harmony Bay" value="<?= htmlspecialchars($user_data['city'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label>Postal Code</label>
                        <input type="text" name="postal_code" class="form-control" placeholder="12345" value="<?= htmlspecialchars($user_data['postal_code'] ?? '') ?>">
                    </div>
                </div>
                
                <button type="submit" class="btn" style="margin-top: 1rem;">Update Profile</button>
            </form>
        </div>
    </div>

</div>

<script>
    function switchTab(tabName) {
        // Update URL hash without jumping
        history.pushState(null, null, '#' + tabName);
        
        // Remove active class from all buttons and contents
        document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
        document.querySelectorAll('.tab-content').forEach(content => content.classList.remove('active'));
        
        // Add active class to selected button and content
        event.currentTarget.classList.add('active');
        document.getElementById('tab-' + tabName).classList.add('active');
    }

    // Handle initial tab from URL hash
    window.onload = function() {
        const hash = window.location.hash.replace('#', '');
        if (hash) {
            const btn = document.querySelector(`.tab-btn[onclick*="${hash}"]`);
            if (btn) btn.click();
        }
    };

    function setGroupRating(productId, rating) {
        const labels = event.currentTarget.parentElement.querySelectorAll('label');
        labels.forEach((l, i) => {
            l.innerText = (5 - i <= rating) ? '★' : '☆';
            l.style.transform = (5 - i <= rating) ? 'scale(1.2)' : 'scale(1)';
        });
    }
</script>

<?php 
closeDBConnection($conn);
include '../includes/footer.php'; 
?>
