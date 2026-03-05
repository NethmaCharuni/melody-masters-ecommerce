<?php
require_once 'd:/XAMMP/htdocs/melody_stores/includes/db.php';

$conn = getDBConnection();

// Check users
$user_res = $conn->query("SELECT id, first_name FROM users");
echo "Users:\n";
while($u = $user_res->fetch_assoc()) print_r($u);

// Check products
$prod_res = $conn->query("SELECT id, name FROM products");
echo "\nProducts:\n";
while($p = $prod_res->fetch_assoc()) print_r($p);

// Check reviews
$rev_res = $conn->query("SELECT * FROM reviews");
echo "\nReviews:\n";
while($r = $rev_res->fetch_assoc()) print_r($r);

// Test query for index.php
echo "\nTesting Index Logic:\n";
$prod_query = "
    SELECT p.id, p.name, AVG(r.rating) as avg_rating, COUNT(r.id) as review_count 
    FROM products p 
    LEFT JOIN reviews r ON p.id = r.product_id 
    GROUP BY p.id 
    LIMIT 4
";
$test_res = $conn->query($prod_query);
if (!$test_res) {
    echo "SQL Error: " . $conn->error . "\n";
} else {
    while($row = $test_res->fetch_assoc()) print_r($row);
}

closeDBConnection($conn);
?>
