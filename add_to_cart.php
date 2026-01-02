<?php
session_start();
require 'db_config.php';

if (!isset($_SESSION["user"])) {
    $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI']; // Save the current page
    header("Location: login.php"); // Redirect to login
    exit();
}

$user_id = $_SESSION['user']['id'];
$product_id = $_GET['id'] ?? null;

if ($product_id) {
    $stmt = $conn->prepare("INSERT INTO cart (user_id, product_id) VALUES (?, ?) ON DUPLICATE KEY UPDATE quantity = quantity + 1");
    $stmt->bind_param("ii", $user_id, $product_id);
    $stmt->execute();
    $stmt->close();
}

header("Location: shop.php"); // Redirect back to shop
exit();
?>
