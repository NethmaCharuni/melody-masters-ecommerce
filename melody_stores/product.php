<?php
require_once 'includes/db.php';
include 'includes/header.php';

$conn = getDBConnection();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $conn->prepare("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if (!$product) {
    echo "<div class='text-center' style='padding: 4rem;'><h2>Product Not Found</h2><a href='shop.php'>Return to Shop</a></div>";
    include 'includes/footer.php';
    exit();
}

// Check for digital product
$is_digital = $product['is_digital'];
$digital_info = null;
if ($is_digital) {
    $d_stmt = $conn->prepare("SELECT * FROM digital_products WHERE product_id = ?");
    $d_stmt->bind_param("i", $id);
    $d_stmt->execute();
    $digital_info = $d_stmt->get_result()->fetch_assoc();
}

// Handle review submission
$review_success = '';
$review_error = '';
$user_id = $_SESSION['user_id'] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_review'])) {
    if (!$user_id) {
        $review_error = "Please login to submit a review.";
    } else {
        $rating = (int)$_POST['rating'];
        $comment = $conn->real_escape_string($_POST['comment']);
        
        //Check if user purchased this product
        $check_stmt = $conn->prepare("SELECT oi.id FROM order_items oi JOIN orders o ON oi.order_id = o.id WHERE o.user_id = ? AND oi.product_id = ?");
        $check_stmt->bind_param("ii", $user_id, $id);
        $check_stmt->execute();
        
        if ($check_stmt->get_result()->num_rows > 0) {
            $stmt = $conn->prepare("INSERT INTO reviews (product_id, user_id, rating, comment) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("iiis", $id, $user_id, $rating, $comment);
            if ($stmt->execute()) {
                $review_success = "Thank you! Your review has been submitted.";
            } else {
                $review_error = "Error submitting review.";
            }
        } else {
            $review_error = "Only verified purchasers can leave a review.";
        }
    }
}

// Fetch reviews
$r_stmt = $conn->prepare("SELECT r.*, u.first_name, u.profile_image FROM reviews r JOIN users u ON r.user_id = u.id WHERE r.product_id = ? ORDER BY r.created_at DESC");
$r_stmt->bind_param("i", $id);
$r_stmt->execute();
$reviews = $r_stmt->get_result()->fetch_all(MYSQLI_ASSOC);

closeDBConnection($conn);
?>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; margin-top: 2rem;">
    <!-- Product Image -->
    <div style="background: var(--bg-card); border-radius: 20px; overflow: hidden; border: 1px solid rgba(255,255,255,0.05);">
        <img src="<?= htmlspecialchars($product['image_url'] ?: 'assets/images/placeholder.jpg') ?>" alt="<?= htmlspecialchars($product['name']) ?>" style="width: 100%; height: auto; display: block;">
    </div>

    <!-- Details -->
    <div>
        <span style="color: var(--primary); font-weight: bold; text-transform: uppercase; font-size: 0.9rem; letter-spacing: 1px;">
            <?= htmlspecialchars($product['brand']) ?> / <?= htmlspecialchars($product['category_name']) ?>
        </span>
        <h1 style="font-size: 2.5rem; margin-top: 0.5rem;"><?= htmlspecialchars($product['name']) ?></h1>
        
        <p style="font-size: 2rem; color: var(--primary); font-weight: bold; margin: 1rem 0;">£<?= number_format($product['price'], 2) ?></p>
        
        <div style="margin-bottom: 2rem;">
            <p style="color: var(--text-muted); font-size: 1.1rem;"><?= nl2br(htmlspecialchars($product['description'])) ?></p>
        </div>

        <div class="card" style="background: rgba(15, 23, 42, 0.4); border: 1px solid rgba(255,255,255,0.1);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                <span>Availability:</span>
                <span style="font-weight: bold; color: <?= $product['stock_quantity'] > 0 ? 'var(--success)' : 'var(--danger)' ?>;">
                    <?= $product['stock_quantity'] > 0 ? ($is_digital ? 'Instant Delivery' : $product['stock_quantity'] . ' In Stock') : 'Out of Stock' ?>
                </span>
            </div>
            
            <?php if ($product['stock_quantity'] > 0): ?>
                <form action="cart.php" method="POST">
                    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                    <input type="hidden" name="action" value="add">
                    <div class="form-group">
                        <label>Quantity</label>
                        <input type="number" name="quantity" value="1" min="1" max="<?= $product['stock_quantity'] ?>" class="form-control" style="width: 100px;">
                    </div>
                    <button type="submit" class="btn" style="width: 100%; font-size: 1.1rem;">Add to Cart 🛒</button>
                </form>
            <?php endif; ?>
        </div>

        <?php if ($is_digital): ?>
            <p style="margin-top: 1rem; font-size: 0.9rem; color: var(--text-muted);">
                ℹ️ This is a digital product. You will receive a download link after checkout.
            </p>
        <?php endif; ?>
    </div>
</div>

<!-- Reviews Section -->
<section class="mt-2">
    <hr style="border: 0; border-top: 1px solid rgba(255,255,255,0.1); margin: 4rem 0;">
    
    <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 3rem;">
        <div>
            <h2>Customer Reviews</h2>
            <p style="color: var(--text-muted);">Share your experience with the community.</p>
        </div>
        <?php if ($is_logged_in): ?>
            <button onclick="document.getElementById('review-form').style.display='block'; this.style.display='none';" class="btn btn-outline">Write a Review</button>
        <?php endif; ?>
    </div>

    <?php if ($review_success): ?>
        <div class="alert alert-success mb-2"><?= $review_success ?></div>
    <?php endif; ?>

    <?php if ($review_error): ?>
        <div class="alert alert-error mb-2"><?= $review_error ?></div>
    <?php endif; ?>

    <!-- Review Submission Form  -->
    <div id="review-form" class="card mb-4" style="display: <?= ($review_success || $review_error) ? 'block' : 'none' ?>; background: rgba(15, 23, 42, 0.4);">
        <h3 style="margin-bottom: 1.5rem;">Your Feedback</h3>
        <form method="POST">
            <input type="hidden" name="submit_review" value="1">
            
            <div class="form-group">
                <label>Rating</label>
                <div class="star-rating" style="display: flex; gap: 0.5rem; font-size: 1.5rem; color: var(--primary);">
                    <input type="radio" name="rating" value="5" id="s5" required style="display:none;"><label for="s5" onclick="setRating(5)" style="cursor:pointer;">☆</label>
                    <input type="radio" name="rating" value="4" id="s4" style="display:none;"><label for="s4" onclick="setRating(4)" style="cursor:pointer;">☆</label>
                    <input type="radio" name="rating" value="3" id="s3" style="display:none;"><label for="s3" onclick="setRating(3)" style="cursor:pointer;">☆</label>
                    <input type="radio" name="rating" value="2" id="s2" style="display:none;"><label for="s2" onclick="setRating(2)" style="cursor:pointer;">☆</label>
                    <input type="radio" name="rating" value="1" id="s1" style="display:none;"><label for="s1" onclick="setRating(1)" style="cursor:pointer;">☆</label>
                </div>
                <script>
                    function setRating(r) {
                        const labels = document.querySelectorAll('.star-rating label');
                        labels.forEach((l, i) => {
                            l.innerText = (5 - i <= r) ? '★' : '☆';
                        });
                    }
                </script>
            </div>

            <div class="form-group mt-1">
                <label>Your Comment</label>
                <textarea name="comment" required class="form-control" rows="4" placeholder="What did you think of this instrument?"></textarea>
            </div>
            
            <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                <button type="submit" class="btn">Submit Review</button>
                <button type="button" class="btn btn-outline" onclick="document.getElementById('review-form').style.display='none';">Cancel</button>
            </div>
        </form>
    </div>
    
    <div style="margin-top: 2rem;">
        <?php if ($reviews): ?>
            <div class="grid grid-cols-2">
                <?php foreach ($reviews as $rev): ?>
                    <div class="card">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 1rem;">
                            <div style="display: flex; align-items: center; gap: 0.75rem;">
                                <img src="<?= $rev['profile_image'] ? $rev['profile_image'] : 'assets/images/default-avatar.png' ?>" alt="User" style="width: 32px; height: 32px; border-radius: 50%; object-fit: cover; border: 1px solid var(--primary);">
                                <span style="font-weight: bold; color: var(--primary);"><?= htmlspecialchars($rev['first_name']) ?></span>
                            </div>
                            <span style="color: var(--primary);">
                                <?= str_repeat('★', $rev['rating']) ?><?= str_repeat('☆', 5 - $rev['rating']) ?>
                            </span>
                        </div>
                        <p style="color: var(--text-light); line-height: 1.6;"><?= htmlspecialchars($rev['comment']) ?></p>
                        <span style="display: block; margin-top: 1rem; font-size: 0.8rem; color: var(--text-muted);"><?= date('M d, Y', strtotime($rev['created_at'])) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p style="color: var(--text-muted);">No reviews yet for this product. Be the first to share your thoughts!</p>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
