<?php
session_start();
require 'db_config.php';

if (!isset($_SESSION['user_id']) || !isset($_POST['order_id'])) {
    header("Location: profile.php");
    exit();
}

$order_id = intval($_POST['order_id']);
$user_id = $_SESSION['user_id'];  

try {
    // Start transaction
    $conn->begin_transaction();

    // First check if order exists and belongs to user
    $check_stmt = $conn->prepare("SELECT id, order_status FROM orders WHERE id = ? AND user_id = ?");
    $check_stmt->bind_param("ii", $order_id, $user_id);
    $check_stmt->execute();
    $order_exists = $check_stmt->get_result()->fetch_assoc();

    if (!$order_exists) {
        throw new Exception('Order not found');
    }

    if ($order_exists['order_status'] === 'cancelled') {
        throw new Exception('Order is already cancelled');
    }

    // Update order status
    $stmt = $conn->prepare("UPDATE orders SET order_status = 'cancelled' WHERE id = ? AND user_id = ? AND order_status != 'cancelled'");
    $stmt->bind_param("ii", $order_id, $user_id);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        // Get order details to restore stock
        $stock_stmt = $conn->prepare("SELECT product_id, quantity FROM orders WHERE id = ?");
        $stock_stmt->bind_param("i", $order_id);
        $stock_stmt->execute();
        $order = $stock_stmt->get_result()->fetch_assoc();

        // Restore stock
        if ($order) {
            $restore_stmt = $conn->prepare("UPDATE products SET stock = stock + ? WHERE id = ?");
            $restore_stmt->bind_param("ii", $order['quantity'], $order['product_id']);
            $restore_stmt->execute();
        }

        $conn->commit();
        
        $_SESSION['message'] = [
            'type' => 'success',
            'text' => 'Order cancelled successfully!',
            'icon' => 'fa-check-circle'
        ];
    } else {
        throw new Exception('Order not found or already cancelled');
    }
} catch (Exception $e) {
    $conn->rollback();
    $_SESSION['message'] = [
        'type' => 'error',
        'text' => 'Failed to cancel the order. ' . $e->getMessage(),
        'icon' => 'fa-times-circle'
    ];
}

$conn->close();
header("Location: profile.php");
exit();
?>
