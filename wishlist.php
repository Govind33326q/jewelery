<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

if (!isset($_SESSION['wishlist'])) {
    $_SESSION['wishlist'] = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {
    $product_id = $_POST['product_id'];

    if (!in_array($product_id, $_SESSION['wishlist'])) {
        $_SESSION['wishlist'][] = $product_id;
        $_SESSION['message'] = [
            'type' => 'success',
            'text' => 'Item added to wishlist successfully!',
            'icon' => 'fa-heart'
        ];
    }
}

// Return to previous page
header("Location: " . $_SERVER['HTTP_REFERER']);
exit();
?>
