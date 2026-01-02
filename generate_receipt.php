<?php
session_start();
require 'db_config.php';
require 'dompdf/autoload.inc.php'; // Include Dompdf autoloader

use Dompdf\Dompdf;

if (!isset($_SESSION['user_id']) || !isset($_GET['order_id'])) {
    header('Location: profile.php');
    exit;
}

$order_id = intval($_GET['order_id']);
$user_id = $_SESSION['user_id'];

// Fetch order details
$query = "SELECT o.*, p.name as product_name, p.image, u.name as customer_name, u.email, u.mobile, 
          o.shipping_address, o.order_date, o.total_price 
          FROM orders o 
          JOIN products p ON o.product_id = p.id 
          JOIN users u ON o.user_id = u.id 
          WHERE o.id = ? AND o.user_id = ?";
          
$stmt = $conn->prepare($query);
$stmt->bind_param("ii", $order_id, $user_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

if (!$order) {
    header('Location: profile.php');
    exit;
}

// Calculate price breakdowns
$base_price = $order['total_price'] / (1 + 0.10 + 0.03 + (0.10 * 0.05));
$making_charges = $base_price * 0.10;
$gst_on_gold = $base_price * 0.03;
$gst_on_making = $making_charges * 0.05;

// Generate HTML content for the receipt
$html = '
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Order Receipt - #' . $order_id . '</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .logo {
            width: 150px;
            margin-bottom: 10px;
        }
        .company-name {
            font-size: 24px;
            font-weight: bold;
            color: #8e44ad;
            margin: 10px 0;
        }
        .receipt-box {
            border: 1px solid #ddd;
            padding: 20px;
            border-radius: 10px;
        }
        .section {
            margin-bottom: 20px;
            padding-bottom: 20px;
            border-bottom: 1px solid #eee;
        }
        .section h2 {
            color: #8e44ad;
            font-size: 18px;
            margin-bottom: 10px;
        }
        .price-row {
            display: flex;
            justify-content: space-between;
            margin: 5px 0;
        }
        .total {
            font-size: 18px;
            font-weight: bold;
            color: #8e44ad;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 2px solid #8e44ad;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            color: #666;
            font-style: italic;
        }
    </style>
</head>
<body>
    <div class="receipt-box">
        <div class="header">
            <img src="assets/images/gemaura LOGO.jpg" class="logo" alt="GemAura Logo">
            <div class="company-name">GemAura</div>
            <div>Luxury Jewelry Store</div>
            <div>Contact: +91 8010338719, +91 7276343004, +91 7249464888</div>
        </div>

        <div class="section">
            <h2>Order Details</h2>
            <p>Order #: ' . $order_id . '</p>
            <p>Date: ' . date('d M Y', strtotime($order['order_date'])) . '</p>
        </div>

        <div class="section">
            <h2>Customer Details</h2>
            <p>Name: ' . htmlspecialchars($order['customer_name']) . '</p>
            <p>Email: ' . htmlspecialchars($order['email']) . '</p>
            <p>Mobile: ' . htmlspecialchars($order['mobile']) . '</p>
            <p>Shipping Address: ' . htmlspecialchars($order['shipping_address']) . '</p>
        </div>

        <div class="section">
            <h2>Product Details</h2>
            <p>Product: ' . htmlspecialchars($order['product_name']) . '</p>
            <p>Quantity: ' . $order['quantity'] . '</p>
        </div>

        <div class="section">
            <h2>Price Details</h2>
            <div class="price-row">
                <span>Base Price:</span>
                <span>₹' . number_format($base_price, 2) . '</span>
            </div>
            <div class="price-row">
                <span>Making Charges (10%):</span>
                <span>₹' . number_format($making_charges, 2) . '</span>
            </div>
            <div class="price-row">
                <span>GST on Gold (3%):</span>
                <span>₹' . number_format($gst_on_gold, 2) . '</span>
            </div>
            <div class="price-row">
                <span>GST on Making (5%):</span>
                <span>₹' . number_format($gst_on_making, 2) . '</span>
            </div>
            <div class="price-row total">
                <span>Total Amount:</span>
                <span>₹' . number_format($order['total_price'], 2) . '</span>
            </div>
        </div>

        <div class="section">
            <h2>Delivery Information</h2>
            <p>Expected Delivery: ' . date('d M Y', strtotime($order['order_date'] . ' + 7 days')) . '</p>
        </div>

        <div class="footer">
            <p>Thank you for shopping with GemAura!</p>
            <p>For any queries, please contact us at support@gemaura.com</p>
        </div>
    </div>
</body>
</html>
';

// Initialize Dompdf and render the HTML
$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

// Stream the PDF to the browser
$dompdf->stream("receipt_{$order_id}.pdf", ["Attachment" => true]);
?>