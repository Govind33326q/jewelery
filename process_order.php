<?php
session_start();
require 'db_config.php';

// Ensure proper content type is set before any output
header('Content-Type: application/json');

// Ensure no errors or warnings are output
error_reporting(0);

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode([
        'success' => false,
        'message' => 'Please login to place an order'
    ]);
    exit;
}

// Validate required fields
$required_fields = ['address', 'pincode', 'city', 'state', 'product_id', 'quantity'];
$missing_fields = [];

foreach ($required_fields as $field) {
    if (!isset($_POST[$field]) || empty($_POST[$field])) {
        $missing_fields[] = $field;
    }
}

if (!empty($missing_fields)) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Missing required fields: ' . implode(', ', $missing_fields)
    ]);
    exit;
}

// Sanitize and validate input
$user_id = $_SESSION['user_id'];
$product_id = intval($_POST['product_id']);
$quantity = intval($_POST['quantity']);
$shipping_address = htmlspecialchars($_POST['address']);
$pin_code = htmlspecialchars($_POST['pincode']);
$city = htmlspecialchars($_POST['city']);
$state = htmlspecialchars($_POST['state']);
$coupon_code = htmlspecialchars($_POST['couponCode']);
$email = htmlspecialchars($_POST['email']);

try {
    // Start transaction
    $conn->begin_transaction();

    // Get product details
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    if (!$stmt) {
        throw new Exception('Prepare statement failed: ' . $conn->error);
    }
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $product = $stmt->get_result()->fetch_assoc();

    if (!$product) {
        throw new Exception('Product not found');
    }

    // Calculate total price with new charges structure
    $base_price = $product['price'] * $quantity;
    $making_charges = $base_price * 0.10; // 10% making charges
    $gst_on_gold = $base_price * 0.03;   // 3% GST on gold value
    $gst_on_making = $making_charges * 0.05; // 5% GST on making charges
    $total_price = $base_price + $making_charges + $gst_on_gold + $gst_on_making;

    // Create order
    $stmt = $conn->prepare("INSERT INTO orders (user_id, product_id, quantity, total_price, 
                           shipping_address, pin_code, city, state, coupon_code, order_status) 
                           VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')");
    if (!$stmt) {
        throw new Exception('Prepare statement failed: ' . $conn->error);
    }
    $stmt->bind_param("iiidsssss", 
        $user_id, $product_id, $quantity, $total_price, 
        $shipping_address, $pin_code, $city, $state, $coupon_code
    );

    // After successful order creation and stock update
    if ($stmt->execute()) {
        $order_id = $conn->insert_id;
        $conn->commit();

        echo json_encode([
            'success' => true,
            'message' => 'Order placed successfully! Please check your profile page to download the receipt.',
            'order_id' => $order_id,
            'redirect' => 'profile.php'
        ]);
        exit;
    } else {
        throw new Exception('Failed to create order: ' . $stmt->error);
    }

} catch (Exception $e) {
    $conn->rollback();
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error: ' . $e->getMessage()
    ]);
    exit;
}

$conn->close();
?>
