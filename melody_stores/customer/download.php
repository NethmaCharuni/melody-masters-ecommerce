<?php
require_once '../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

if (!isset($_GET['id'])) {
    die("Product ID is required.");
}

$user_id = $_SESSION['user_id'];
$product_id = (int)$_GET['id'];

$conn = getDBConnection();


$stmt = $conn->prepare("
    SELECT dp.file_path, p.name 
    FROM digital_products dp
    JOIN products p ON dp.product_id = p.id
    JOIN order_items oi ON p.id = oi.product_id
    JOIN orders o ON oi.order_id = o.id
    WHERE o.user_id = ? AND dp.product_id = ? AND o.status = 'completed'
    LIMIT 1
");

$stmt->bind_param("ii", $user_id, $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    $file = "../" . $row['file_path'];
    
    if (file_exists($file)) {
        // it's a PNG 
        $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        $content_types = [
            'pdf' => 'application/pdf',
            'png' => 'image/png',
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg'
        ];
        $content_type = $content_types[$extension] ?? 'application/octet-stream';

        // Clean up any extra
        while (ob_get_level()) {
            ob_end_clean();
        }
        
        // Send the file
        header('Content-Description: File Transfer');
        header('Content-Type: ' . $content_type);
        header('Content-Disposition: attachment; filename="' . basename($file) . '"');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Content-Length: ' . filesize($file));
        
        // Double check
        if (!headers_sent()) {
            readfile($file);
            exit;
        } else {
            die("Error: Headers already sent. Cannot serve file.");
        }
    } else {
        die("Error: The requested file could not be found on our server. Please contact support.");
    }
} else {
    // If they didn't buy
    $status_check = $conn->prepare("
        SELECT o.status 
        FROM orders o 
        JOIN order_items oi ON o.id = oi.order_id 
        WHERE o.user_id = ? AND oi.product_id = ? 
        ORDER BY o.created_at DESC LIMIT 1
    ");
    $status_check->bind_param("ii", $user_id, $product_id);
    $status_check->execute();
    $status_res = $status_check->get_result();
    
    if ($status_row = $status_res->fetch_assoc()) {
        die("Access Denied: Your order is currently '" . $status_row['status'] . "'. Downloads are only available after payment is 'completed'.");
    } else {
        die("Access Denied: You do not have a record of purchasing this product.");
    }
}

closeDBConnection($conn);
