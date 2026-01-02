<?php
session_start();
require 'db_config.php';
include 'includes/header.php';

if (!isset($_GET['id'])) {
    header("Location: shop.php");
    exit();
}

$product_id = intval($_GET['id']);
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

// Calculate estimated delivery date (random between 5-12 days)
$delivery_days = rand(5, 12);
$delivery_date = date('d M Y', strtotime("+$delivery_days days"));
?>

<link rel="stylesheet" href="css/order-modal.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<div class="order-container">
    <div class="order-content">
        <h2><i class="fas fa-shopping-bag"></i> Complete Your Purchase</h2>
        
        <div class="delivery-estimate">
            <i class="fas fa-truck"></i>
            <span>Estimated Delivery: <span class="delivery-date"><?php echo $delivery_date; ?></span></span>
        </div>

        <form id="orderForm" onsubmit="handleOrderSubmission(event)">
            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
            <input type="hidden" name="product_price" value="<?php echo $product['price']; ?>">
            
            <div class="form-section">
                <h3><i class="fas fa-user-circle"></i> Customer Information</h3>
                <div class="form-group">
                    <i class="fas fa-user form-icon"></i>
                    <input type="text" id="fullName" name="fullName" placeholder="Full Name *" required>
                </div>
                <div class="form-group">
                    <i class="fas fa-phone form-icon"></i>
                    <input type="tel" id="mobile" name="mobile" pattern="[0-9]{10}" placeholder="Mobile Number *" required>
                </div>
            </div>

            <div class="form-section">
                <h3><i class="fas fa-map-marker-alt"></i> Shipping Information</h3>
                <div class="form-group">
                    <i class="fas fa-home form-icon"></i>
                    <textarea id="address" name="address" placeholder="Shipping Address *" required></textarea>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <i class="fas fa-map-pin form-icon"></i>
                        <input type="text" id="pincode" name="pincode" pattern="[0-9]{6}" placeholder="Pin Code *" required>
                    </div>
                    <div class="form-group">
                        <i class="fas fa-city form-icon"></i>
                        <input type="text" id="city" name="city" placeholder="City *" required>
                    </div>
                    <div class="form-group">
                        <i class="fas fa-flag form-icon"></i>
                        <input type="text" id="state" name="state" placeholder="State *" required>
                    </div>
                </div>
            </div>

            <div class="form-section">
                <h3><i class="fas fa-box"></i> Order Summary</h3>
                <div class="product-summary">
                    <img src="assets/images/<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>">
                    <div class="product-info">
                        <h4><?php echo htmlspecialchars($product['name']); ?></h4>
                        <div class="quantity-selector">
                            <label><i class="fas fa-layer-group"></i> Quantity:</label>
                            <select id="quantity" name="quantity" onchange="updateTotalPrice()">
                                <?php for($i = 1; $i <= 10; $i++): ?>
                                    <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="price-details">
                    <div class="price-row">
                        <span><i class="fas fa-tag"></i> Gold Value:</span>
                        <span>₹<?php echo number_format($product['price'], 2); ?></span>
                    </div>
                    <div class="price-row">
                        <span><i class="fas fa-tools"></i> Making Charges (10%):</span>
                        <span id="makingCharges">₹<?php echo number_format($product['price'] * 0.10, 2); ?></span>
                    </div>
                    <div class="price-row">
                        <span><i class="fas fa-percent"></i> GST on Gold (3%):</span>
                        <span id="gstOnGold">₹<?php echo number_format($product['price'] * 0.03, 2); ?></span>
                    </div>
                    <div class="price-row">
                        <span><i class="fas fa-percent"></i> GST on Making (5%):</span>
                        <span id="gstOnMaking">₹<?php echo number_format($product['price'] * 0.10 * 0.05, 2); ?></span>
                    </div>
                    <div class="coupon-section">
                        <i class="fas fa-ticket-alt"></i>
                        <input type="text" id="couponCode" name="couponCode" placeholder="Enter Coupon Code">
                        <button type="button" onclick="applyCoupon()">Apply</button>
                    </div>
                    <div class="price-row total">
                        <strong><i class="fas fa-wallet"></i> Final Price:</strong>
                        <strong id="finalPrice">₹<?php 
                            $total = $product['price'] * (1 + 0.10 + 0.03 + (0.10 * 0.05));
                            echo number_format($total, 2); 
                        ?></strong>
                    </div>
                </div>

                <!-- Add JavaScript for dynamic price calculation -->
                <script>
                    function updateTotalPrice() {
                        const basePrice = <?php echo $product['price']; ?>;
                        const quantity = parseInt(document.getElementById('quantity').value);
                        
                        const making_charges = basePrice * 0.10;
                        const gst_on_gold = basePrice * 0.03;
                        const gst_on_making = making_charges * 0.05;
                        const total = (basePrice + making_charges + gst_on_gold + gst_on_making) * quantity;

                        document.getElementById('makingCharges').textContent = '₹' + (making_charges * quantity).toFixed(2);
                        document.getElementById('gstOnGold').textContent = '₹' + (gst_on_gold * quantity).toFixed(2);
                        document.getElementById('gstOnMaking').textContent = '₹' + (gst_on_making * quantity).toFixed(2);
                        document.getElementById('finalPrice').textContent = '₹' + total.toFixed(2);
                    }
                </script>

            <div class="payment-section">
                <h3><i class="fas fa-credit-card"></i> Payment Method</h3>
                <div class="payment-options">
                    <label class="payment-option selected">
                        <input type="radio" name="payment_method" value="cod" checked>
                        <i class="fas fa-money-bill-wave"></i> Cash on Delivery
                    </label>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="confirm-order">
                    <i class="fas fa-check-circle"></i> Confirm Order
                </button>
                <a href="product.php?id=<?php echo $product_id; ?>" class="cancel-order">
                    <i class="fas fa-times-circle"></i> Cancel Order
                </a>
            </div>
        </form>
    </div>
    <div class="success-popup" id="successPopup">
        <div class="popup-content">
            <i class="fas fa-check-circle"></i>
            <p>Order Confirmed Successfully!</p>
        </div>
    </div>
</div>

<script>
function handleOrderSubmission(event) {
    event.preventDefault();
    const form = event.target;
    const formData = new FormData(form);

    // Show loading state
    document.querySelector('.confirm-order').disabled = true;
    document.querySelector('.confirm-order').innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';

    // Show success popup immediately
    const successPopup = document.getElementById('successPopup');
    successPopup.style.display = 'block';

    fetch('process_order.php', {
        method: 'POST',
        body: formData
    })
    .then(response => {
        // First check if the response is ok
        if (!response.ok) {
            return response.text().then(text => {
                throw new Error('Server Error: ' + text);
            });
        }
        // Try to parse the JSON
        return response.text().then(text => {
            try {
                return JSON.parse(text);
            } catch (e) {
                throw new Error('Invalid JSON response: ' + text);
            }
        });
    })
    .then(data => {
        if (data.success) {
            // Show success message
            successPopup.querySelector('p').textContent = data.message || 'Order placed successfully!';
            
            // Redirect after delay
            setTimeout(() => {
                window.location.href = data.redirect || 'profile.php';
            }, 2000);
        } else {
            throw new Error(data.message || 'Failed to place order');
        }
    })
    .catch(error => {
        // Reset button state
        document.querySelector('.confirm-order').disabled = false;
        document.querySelector('.confirm-order').innerHTML = '<i class="fas fa-check-circle"></i> Confirm Order';
        
        // Hide success popup
        successPopup.style.display = 'none';
        
        // Show error message
        console.error('Order submission error:', error);
        alert('Error: ' + (error.message || 'Failed to process order. Please try again.'));
    });
}
</script>

<?php include 'includes/footer.php'; ?>
