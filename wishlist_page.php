<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_SESSION['wishlist']) || count($_SESSION['wishlist']) === 0) {
    echo "<h2>Your Wishlist is Empty</h2>";
} else {
    echo "<h2>Your Wishlist:</h2>";
    foreach ($_SESSION['wishlist'] as $item) {
        echo "<p>Product ID: " . htmlspecialchars($item) . "</p>";
    }
}
?>
