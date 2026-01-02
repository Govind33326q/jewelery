<?php
require 'db_config.php';

$user_id = $_SESSION["user_id"];
$query = "SELECT * FROM orders WHERE user_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<p>Order ID: {$row['id']} - Product: {$row['product_name']} - Status: {$row['status']} - Date: {$row['order_date']}</p>";
    }
} else {
    echo "<p>No orders available.</p>";
}

$stmt->close();
$conn->close();
?>
