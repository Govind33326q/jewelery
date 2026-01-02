<?php
require 'db_config.php';

$user_id = $_SESSION["user_id"];
$query = "SELECT o.id, p.name as product_name, o.total_price, o.order_date 
          FROM orders o 
          JOIN products p ON o.product_id = p.id 
          WHERE o.user_id = ? 
          ORDER BY o.order_date DESC";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<p>Order ID: {$row['id']} - Product: {$row['product_name']} - Amount: ₹{$row['total_price']} - Date: {$row['order_date']}</p>";
    }
} else {
    echo "<p>No orders found.</p>";
}

$stmt->close();
$conn->close();
?>
