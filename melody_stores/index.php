<?php
require_once 'includes/db.php';
include 'includes/header.php';

$conn = getDBConnection();

// Get a few categories to show on the main page
$cat_res = $conn->query("SELECT * FROM categories LIMIT 6");
$categories = $cat_res->fetch_all(MYSQLI_ASSOC);

// Get the best products and their star ratings
$prod_res = $conn->query("
    SELECT p.*, AVG(r.rating) as avg_rating, COUNT(r.id) as review_count 
    FROM products p 
    LEFT JOIN reviews r ON p.id = r.product_id 
    GROUP BY p.id 
    ORDER BY p.created_at DESC 
    LIMIT 4
");
$featured_products = $prod_res->fetch_all(MYSQLI_ASSOC);

// Get the newest reviews to show as testimonials
$rev_res = $conn->query("
    SELECT r.*, u.first_name, u.profile_image, p.name as product_name 
    FROM reviews r 
    JOIN users u ON r.user_id = u.id 
    JOIN products p ON r.product_id = p.id 
    ORDER BY r.created_at DESC 
    LIMIT 3
");
$latest_reviews = $rev_res->fetch_all(MYSQLI_ASSOC);

closeDBConnection($conn);
?>

<style>
    body {
        background-image: linear-gradient(rgba(15, 23, 42, 0.85), rgba(15, 23, 42, 0.85)), url('assets/images/products/background.jpeg');
        background-size: cover;
        background-position: right center;
        background-attachment: fixed;
        background-repeat: no-repeat;
    }
    
    /* Modern Glassmorphism refinements */
    .card {
        background: rgba(30, 41, 59, 0.6) !important;
        backdrop-filter: blur(12px) saturate(180%);
        -webkit-backdrop-filter: blur(12px) saturate(180%);
        border: 1px solid rgba(255, 255, 255, 0.08) !important;
        box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
    }

    /* Hero section enhancement */
    section[style*="hero.jpg"] {
        background: rgba(30, 41, 59, 0.5) !important;
        backdrop-filter: blur(8px);
        border: 1px solid rgba(245, 158, 11, 0.3) !important;
        box-shadow: 0 10px 50px rgba(0,0,0,0.5);
    }
</style>

<!-- Hero Section -->
<section style="
    background: linear-gradient(90deg, rgba(15, 23, 42, 0.95) 40%, rgba(15, 23, 42, 0.4) 100%), url('assets/images/products/home.jpeg'); 
    background-size: cover; 
    background-position: right center; 
    padding: 100px 3rem; 
    border-radius: 24px; 
    margin-bottom: 4rem; 
    border: 1px solid rgba(255, 255, 255, 0.1);
    display: flex;
    align-items: center;
    min-height: 450px;
    box-shadow: 0 20px 50px rgba(0,0,0,0.4);
">
    <div style="max-width: 600px; text-align: left;">
        <h1 style="font-size: 3.8rem; line-height: 1.1; margin-bottom: 1.5rem; color: #fff;">Unleash Your <span style="color: var(--primary); text-shadow: 0 0 20px rgba(245, 158, 11, 0.3);">Melody</span></h1>
        <p style="font-size: 1.3rem; color: #cbd5e1; margin-bottom: 2.5rem; line-height: 1.6;">Discover the finest collection of musical instruments, crafted for professionals and beginners alike. Start your musical journey today.</p>
        <div style="display: flex; gap: 1.2rem;">
            <a href="shop.php" class="btn" style="padding: 1rem 2.5rem; font-size: 1.1rem;">Shop Collection</a>
            <a href="auth/register.php" class="btn btn-outline" style="padding: 1rem 2.5rem; font-size: 1.1rem; border-color: rgba(255,255,255,0.3); color: #fff;">Join the Community</a>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="mb-2">
    <h2 class="text-center" style="margin-bottom: 3rem;">Browse by Category</h2>
    <div class="grid grid-cols-3" style="gap: 2rem;">
        <?php if ($categories): ?>
            <?php foreach ($categories as $cat): ?>
                <a href="shop.php?category=<?= $cat['id'] ?>" class="card text-center" style="
                    padding: 0; 
                    overflow: hidden; 
                    position: relative; 
                    height: 250px; 
                    border: 1px solid rgba(255, 255, 255, 0.1);
                    transition: transform 0.3s ease, box-shadow 0.3s ease;
                " onmouseover="this.style.transform='translateY(-10px)'; this.style.boxShadow='0 20px 40px rgba(0,0,0,0.4)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
                    
                    <!-- Background Image -->
                    <div style="
                        position: absolute; 
                        top: 0; 
                        left: 0; 
                        width: 100%; 
                        height: 100%; 
                        background: url('<?= htmlspecialchars($cat['image_url'] ?: 'assets/images/placeholder.jpg') ?>') center/cover no-repeat;
                        transition: transform 0.5s ease;
                    " onmouseover="this.style.transform='scale(1.1)';" onmouseout="this.style.transform='scale(1)';"></div>
                    
                    <!-- Dark Overlay -->
                    <div style="
                        position: absolute; 
                        top: 0; 
                        left: 0; 
                        width: 100%; 
                        height: 100%; 
                        background: linear-gradient(to top, rgba(15, 23, 42, 0.9), rgba(15, 23, 42, 0.2));
                    "></div>
                    
                    <!-- Content -->
                    <div style="
                        position: relative; 
                        height: 100%; 
                        display: flex; 
                        flex-direction: column; 
                        justify-content: flex-end; 
                        padding: 2rem;
                        z-index: 2;
                    ">
                        <h3 style="color: var(--primary); margin-bottom: 0.5rem;"><?= htmlspecialchars($cat['name']) ?></h3>
                        <p style="color: rgba(255,255,255,0.7); font-size: 0.9rem;">Explore Collection →</p>
                    </div>
                </a>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="text-center" style="grid-column: span 3; color: var(--text-muted);">No categories available yet. Visit Admin to add some!</p>
        <?php endif; ?>
    </div>
</section>

<!-- Featured Products -->
<section class="mb-2">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h2>Featured Instruments</h2>
        <a href="shop.php">View All →</a>
    </div>
    <div class="grid grid-cols-4">
        <?php if ($featured_products): ?>
            <?php foreach ($featured_products as $product): ?>
                <div class="card">
                    <div style="height: 200px; background: #0F172A; border-radius: 8px; margin-bottom: 1rem; overflow: hidden;">
                        <img src="<?= htmlspecialchars($product['image_url'] ?: 'assets/images/placeholder.jpg') ?>" alt="<?= htmlspecialchars($product['name']) ?>" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <h4><?= htmlspecialchars($product['name']) ?></h4>
                    <p style="color: var(--text-muted); font-size: 0.8rem;"><?= htmlspecialchars($product['brand']) ?></p>
                    
                    <div style="margin: 0.5rem 0; color: var(--primary); font-size: 0.9rem;">
                        <?php 
                        $rating = round($product['avg_rating'] ?: 0);
                        echo str_repeat('★', $rating) . str_repeat('☆', 5 - $rating);
                        ?>
                        <span style="color: var(--text-muted); font-size: 0.75rem; margin-left: 0.5rem;">(<?= $product['review_count'] ?>)</span>
                    </div>

                    <p style="font-weight: bold; font-size: 1.25rem; color: var(--primary); margin: 0.5rem 0;">£<?= number_format($product['price'], 2) ?></p>
                    <a href="product.php?id=<?= $product['id'] ?>" class="btn" style="width: 100%; text-align: center;">View Details</a>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="text-center" style="grid-column: span 4; color: var(--text-muted);">New products coming soon!</p>
        <?php endif; ?>
    </div>
</section>

<!-- Testimonials Section -->
<?php if ($latest_reviews): ?>
<section class="mt-4 mb-4">
    <h2 class="text-center" style="margin-bottom: 3rem;">What Our Customers Say</h2>
    <div class="grid grid-cols-3" style="gap: 2rem;">
        <?php foreach ($latest_reviews as $rev): ?>
            <div class="card" style="display: flex; flex-direction: column; gap: 1rem; padding: 2rem;">
                <div style="display: flex; align-items: center; gap: 1rem;">
                    <img src="<?= $rev['profile_image'] ? $rev['profile_image'] : 'assets/images/default-avatar.png' ?>" alt="<?= htmlspecialchars($rev['first_name']) ?>" style="width: 50px; height: 50px; border-radius: 50%; border: 2px solid var(--primary); object-fit: cover;">
                    <div>
                        <h4 style="margin: 0; font-size: 1rem;"><?= htmlspecialchars($rev['first_name']) ?></h4>
                        <div style="color: var(--primary); font-size: 0.8rem;">
                            <?= str_repeat('★', $rev['rating']) ?><?= str_repeat('☆', 5 - $rev['rating']) ?>
                        </div>
                    </div>
                </div>
                <p style="font-style: italic; color: var(--text-light); line-height: 1.6;">"<?= htmlspecialchars(substr($rev['comment'], 0, 100)) ?><?= strlen($rev['comment']) > 100 ? '...' : '' ?>"</p>
                <div style="margin-top: auto; font-size: 0.8rem; color: var(--text-muted);">
                    On <?= htmlspecialchars($rev['product_name']) ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<!-- Promotional Section -->
<section class="card mt-2" style="background: linear-gradient(90deg, var(--bg-card), rgba(245, 158, 11, 0.1)); border-left: 4px solid var(--primary);">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 2rem;">
        <div>
            <h2>Free Shipping on Orders Over £100</h2>
            <p style="color: var(--text-muted);">Get your instruments delivered to your door at no extra cost when you spend £100 or more.</p>
        </div>
        <a href="shop.php" class="btn">Start Shopping</a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
