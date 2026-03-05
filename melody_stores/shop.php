<?php
require_once 'includes/db.php';
include 'includes/header.php';

$conn = getDBConnection();

// Get the filters from the URL
$category_id = isset($_GET['category']) ? (int)$_GET['category'] : 0;
$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'newest';

$where_clauses = [];
if ($category_id > 0) $where_clauses[] = "category_id = $category_id";
if ($search) $where_clauses[] = "(name LIKE '%$search%' OR brand LIKE '%$search%')";

$where_sql = count($where_clauses) > 0 ? "WHERE " . implode(' AND ', $where_clauses) : "";

$order_sql = "ORDER BY created_at DESC";
if ($sort === 'price_asc') $order_sql = "ORDER BY price ASC";
if ($sort === 'price_desc') $order_sql = "ORDER BY price DESC";

$prod_res = $conn->query("
    SELECT p.*, AVG(r.rating) as avg_rating, COUNT(r.id) as review_count 
    FROM products p 
    LEFT JOIN reviews r ON p.id = r.product_id 
    $where_sql 
    GROUP BY p.id 
    $order_sql
");
$products = $prod_res->fetch_all(MYSQLI_ASSOC);

$cat_res = $conn->query("SELECT * FROM categories");
$categories = $cat_res->fetch_all(MYSQLI_ASSOC);

closeDBConnection($conn);
?>

<div style="display: grid; grid-template-columns: 250px 1fr; gap: 2rem; margin-top: 2rem;">
    <!-- Sidebar Filters -->
    <aside>
        <div class="card" style="position: sticky; top: 100px;">
            <h3>Filters</h3>
            <form action="shop.php" method="GET">
                <div class="form-group">
                    <label>Search</label>
                    <input type="text" name="search" class="form-control" value="<?= htmlspecialchars($search) ?>" placeholder="Brand, name...">
                </div>
                
                <div class="form-group">
                    <label>Category</label>
                    <select name="category" class="form-control" style="background-color: var(--bg-dark); border: 1px solid rgba(255,255,255,0.1); color: white;">
                        <option value="0">All Categories</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>" <?= $category_id == $cat['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Sort By</label>
                    <select name="sort" class="form-control" style="background-color: var(--bg-dark); border: 1px solid rgba(255,255,255,0.1); color: white;">
                        <option value="newest" <?= $sort == 'newest' ? 'selected' : '' ?>>Newest Arrivals</option>
                        <option value="price_asc" <?= $sort == 'price_asc' ? 'selected' : '' ?>>Price: Low to High</option>
                        <option value="price_desc" <?= $sort == 'price_desc' ? 'selected' : '' ?>>Price: High to Low</option>
                    </select>
                </div>

                <button type="submit" class="btn" style="width: 100%;">Apply Filters</button>
                <a href="shop.php" style="display: block; text-align: center; margin-top: 1rem; font-size: 0.9rem;">Clear All</a>
            </form>
        </div>
    </aside>

    <!-- Product Listing -->
    <section>
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h2>Our Collection</h2>
            <p style="color: var(--text-muted);"><?= count($products) ?> items found</p>
        </div>

        <div style="display: flex; flex-direction: column; gap: 1.5rem;">
            <?php if ($products): ?>
                <?php foreach ($products as $product): ?>
                    <div class="card" style="
                        display: grid; 
                        grid-template-columns: 200px 1fr auto; 
                        gap: 2rem; 
                        align-items: center; 
                        padding: 1.5rem;
                        transition: transform 0.3s ease, box-shadow 0.3s ease;
                        border: 1px solid rgba(255, 255, 255, 0.1);
                    " onmouseover="this.style.transform='translateX(10px)'; this.style.backgroundColor='rgba(255,255,255,0.05)';" onmouseout="this.style.transform='translateX(0)'; this.style.backgroundColor='var(--bg-card)';">
                        
                        <!-- Image Section -->
                        <div style="height: 150px; width: 200px; background: #0F172A; border-radius: 8px; overflow: hidden;">
                             <img src="<?= htmlspecialchars($product['image_url'] ?: 'assets/images/placeholder.jpg') ?>" alt="<?= htmlspecialchars($product['name']) ?>" style="width: 100%; height: 100%; object-fit: cover;">
                        </div>
                        
                        <!-- Info Section -->
                        <div>
                            <h4 style="font-size: 1.3rem; margin-bottom: 0.5rem; color: #fff;"><?= htmlspecialchars($product['name']) ?></h4>
                            <p style="color: var(--text-muted); font-size: 0.95rem; margin-bottom: 0.5rem;"><?= htmlspecialchars($product['brand']) ?></p>
                            
                            <div style="margin-bottom: 1rem; color: var(--primary); font-size: 1rem;">
                                <?php 
                                $rating = round($product['avg_rating'] ?: 0);
                                echo str_repeat('★', $rating) . str_repeat('☆', 5 - $rating);
                                ?>
                                <span style="color: var(--text-muted); font-size: 0.8rem; margin-left: 0.5rem;">(<?= $product['review_count'] ?> reviews)</span>
                            </div>

                            <p style="font-weight: bold; font-size: 1.6rem; color: var(--primary);">£<?= number_format($product['price'], 2) ?></p>
                        </div>

                        <!-- Action Section -->
                        <div style="display: flex; flex-direction: column; gap: 0.75rem; min-width: 160px;">
                            <a href="product.php?id=<?= $product['id'] ?>" class="btn btn-outline" style="text-align: center; padding: 0.75rem; font-size: 0.9rem;">View Details</a>
                            <form action="cart.php" method="POST">
                                <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                                <input type="hidden" name="action" value="add">
                                <button type="submit" class="btn" style="width: 100%; padding: 0.75rem; font-size: 0.9rem;">Add to Cart 🛒</button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="text-center" style="padding: 4rem;">
                    <h3 style="color: var(--text-muted);">No products match your criteria.</h3>
                    <p>Try adjusting your search or category filter.</p>
                </div>
            <?php endif; ?>
        </div>
    </section>
</div>

<?php include 'includes/footer.php'; ?>
