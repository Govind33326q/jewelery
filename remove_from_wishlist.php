<?php
session_start();

if (isset($_GET['id'])) {
    $product_id = intval($_GET['id']);
    if (($key = array_search($product_id, $_SESSION['wishlist'])) !== false) {
        unset($_SESSION['wishlist'][$key]);
        $_SESSION['wishlist'] = array_values($_SESSION['wishlist']); // Reindex array
    }
}

header("Location: wishlist_view.php");
exit;
?>
