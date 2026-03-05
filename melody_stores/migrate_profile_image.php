<?php
require_once 'd:/XAMMP/htdocs/melody_stores/includes/db.php';

$conn = getDBConnection();
$sql = "ALTER TABLE users ADD COLUMN profile_image VARCHAR(255) AFTER postal_code";

if ($conn->query($sql)) {
    echo "Successfully added profile_image to users table.";
} else {
    echo "Error adding column: " . $conn->error;
}

closeDBConnection($conn);
?>
