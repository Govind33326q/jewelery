<?php
session_start();
require 'db_config.php';

if (!isset($_GET['id'])) {
    header("Location: shop.php");
    exit();
}

$product_id = intval($_GET['id']);
$query = "SELECT * FROM products WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();

if (!$product) {
    header("Location: shop.php");
    exit();
}

$stmt->close();

// Fetch similar products for "You May Also Like" section
$category = $product['category'];
$similar_query = "SELECT * FROM products WHERE category = ? AND id != ? LIMIT 6";
$similar_stmt = $conn->prepare($similar_query);
$similar_stmt->bind_param("si", $category, $product_id);
$similar_stmt->execute();
$similar_result = $similar_stmt->get_result();

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['name']); ?> - Jewelry Store</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .product-page {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            padding: 20px;
            max-width: 1200px;
            margin: auto;
        }

        .product-images {
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 10px;
            position: sticky;
            top: 20px;
        }

        .slideshow-container {
            position: relative;
            width: 100%;
            overflow: hidden;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
            height: 400px; /* Fixed height */
        }

        .slides {
            display: none;
            width: 100%;
            height: 400px; /* Match container height */
            object-fit: contain; /* Changed from cover to contain */
            border-radius: 12px;
            transition: transform 0.5s ease, opacity 0.5s ease;
        }

        .active-slide {
            display: block;
            animation: zoomInFade 0.5s ease-out;
        }

        @keyframes zoomInFade {
            from {
                opacity: 0;
                transform: scale(1.1);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .dots {
            text-align: center;
            margin: 5px 0; /* Reduce margins */
            position: absolute; /* Position dots absolutely */
            bottom: 15px; /* Move dots up from bottom */
            left: 0;
            right: 20px;
            width: 100%;
            display: flex;
            justify-content: center;
            gap: 8px;
            z-index: 2; /* Ensure dots appear above image */
           
            padding-right: 500px;
        }

        .dot {
            height: 8px;
            width: 8px;
            
            margin: 0;
            background-color: rgba(255, 255, 255, 0.5); /* More visible on images */
            border-radius: 50%;
            display: inline-block;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .dot.active {
            background-color: #fff; /* White color for active dot */
            transform: scale(1.2);
        }

        .dot:hover {
            background-color: #fff;
            transform: scale(1.1);
        }

        .product-details {
            flex: 1;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            position: relative;
            height: fit-content;
            margin-bottom: 10px;
        }

        .product-details h2 {
            font-size: 24px;
            margin-bottom: 10px;
        }

        .product-details p {
            font-size: 16px;
            margin-bottom: 10px;
        }

        .product-details .price {
            font-size: 22px;
            color: rgb(236, 133, 38);
            margin-bottom: 10px;
        }

        .product-details .discount {
            font-size: 16px;
            color: #e74c3c;
            margin-bottom: 10px;
        }

        .product-details .stock {
            font-size: 16px;
            margin-bottom: 10px;
        }

        .product-details .stock.in-stock {
            color: green;
        }

        .product-details .stock.out-of-stock {
            color: red;
        }

        .product-details .buttons {
            display: flex;
            gap: 10px;
            margin-bottom: 10px;
        }

        .product-details .buttons button {
            padding: 10px 20px;
            font-size: 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s ease-in-out;
        }

        .product-details .buttons .add-to-cart {
            background-color: rgb(229, 147, 46);
            color: white;
        }

        .product-details .buttons .add-to-cart:hover {
            background-color: rgb(237, 198, 67);
        }

        .product-details .buttons .buy-now {
            background-color: #ff4081;
            color: white;
        }

        .product-details .buttons .buy-now:hover {
            background-color: #d8356d;
        }

        .product-details .icons {
            display: flex;
            gap: 20px;
            margin-top: 10px;
            justify-content: left;
        }

        .product-details .icons .icon-container {
            text-align: center;
        }

        .product-details .icons img {
            width: 50px;
            height: 50px;
            vertical-align: middle;
        }

        .product-details .icons .icon-text {
            margin-top: 5px;
            font-size: 14px;
            color: #333;
            font-weight: bold;
            font-family: Arial, sans-serif;
        }

        .product-details .detailed-info {
            margin-top: 20px;
        }

        .product-details .detailed-info h3 {
            margin-bottom: 10px;
            font-size: 20px;
        }

        .product-details .detailed-info ul {
            list-style-type: disc;
            padding-left: 20px;
        }

        .product-details .detailed-info ul li {
            margin-bottom: 5px;
            font-size: 16px;
        }

        .star-rating {
            display: flex;
            gap: 5px;
            margin-bottom: 10px;
        }

        .star-rating i {
            font-size: 24px;
            cursor: pointer;
            color: #ddd;
        }

        .star-rating i.active {
            color: #FFD700;
        }

        .feedback {
            margin-top: 20px;
        }

        .feedback textarea {
            width: 100%;
            padding: 10px;
            font-size: 16px;
            border: 1px solid #ddd;
            border-radius: 5px;
            margin-bottom: 10px;
        }

        .feedback button {
            padding: 10px 20px;
            font-size: 16px;
            border: none;
            border-radius: 5px;
            background-color: #2980b9;
            color: white;
            cursor: pointer;
            transition: background-color 0.3s ease-in-out;
        }

        .feedback button:hover {
            background-color: #3498db;
        }

        .you-may-also-like {
            margin-top: 20px; /* Reduced from 40px */
            padding-top: 20px; /* Reduced from 40px */
            border-top: 1px solid #eee;
        }

        .you-may-also-like h3 {
            text-align: center;
            margin-bottom: 30px;
            position: relative;
            font-family: 'Playfair Display', serif;
            color: #333;
        }

        .you-may-also-like h3 span {
            background: #fff;
            padding: 0 20px;
            position: relative;
            z-index: 1;
            font-size: 28px;
        }

        .you-may-also-like h3:before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 1px;
            background: #ddd;
            z-index: 0;
        }

        .similar-products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); /* Adjusted size */
            gap: 15px;
            margin-top: 15px;
        }

        .similar-product {
            position: relative;
            overflow: hidden;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .similar-product a {
            text-decoration: none; /* Remove underline */
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .similar-product .product-image {
            position: relative;
            padding-top: 100%; /* 1:1 aspect ratio */
            overflow: hidden;
        }

        .similar-product .product-image img {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: contain; /* Changed from cover to contain */
        }

        .similar-product .product-info {
            padding: 15px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .similar-product:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }

        .similar-product h4 {
            margin: 0;
            font-size: 16px;
            color: #333;
            font-weight: 500;
            line-height: 1.4;
            margin-bottom: 8px;
            transition: color 0.3s ease;
        }

        .similar-product:hover h4 {
            color: #d4af37;
        }

        .similar-product .price {
            color: #d4af37;
            font-weight: bold;
            font-size: 18px;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .similar-products-grid {
                grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
                gap: 15px;
            }

            .you-may-also-like h3 span {
                font-size: 24px;
            }
        }

        footer {
            text-align: center;
            background-color: #2c3e50;
            color: #ecf0f1;
            padding: 10px;
            margin-top: 20px;
            font-size: 0.9em;
            position: relative;
            bottom: 0;
            width: 100%;
        }

        /* Added/Modified Styles */
        .reviews {
            margin-top: 30px;
            border-top: 1px solid #eee;
            padding-top: 20px;
        }

        .review {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px;
            border-bottom: 1px solid #f5f5f5;
            margin-bottom: 15px;
        }

        .review img {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
        }

        .review .reviewer {
            font-weight: bold;
            color: #333;
            margin-bottom: 5px;
        }

        .review p {
            margin: 0;
            color: #666;
        }

        .feedback {
            margin-top: 30px;
            border-top: 1px solid #eee;
            padding-top: 20px;
        }

        .feedback h3 {
            cursor: pointer;
            color: #2980b9;
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
        }

        .feedback h3:hover {
            color: #3498db;
        }

        #feedbackForm {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 8px;
            margin-top: 15px;
        }

        .feedback textarea {
            width: 100%;
            min-height: 100px;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            margin-bottom: 15px;
            resize: vertical;
        }

        .feedback button {
            background: #2980b9;
            color: white;
            padding: 10px 25px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .feedback button:hover {
            background: #3498db;
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0, 0, 0, 0.4);
        }

        .modal-content {
            background-color: #fefefe;
            margin: 15% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 80%;
            max-width: 600px;
            border-radius: 10px;
        }

        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
        }

        .close:hover,
        .close:focus {
            color: black;
            text-decoration: none;
            cursor: pointer;
        }

        .form-section {
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        .form-row {
            display: flex;
            gap: 10px;
        }

        .form-row .form-group {
            flex: 1;
        }

        .price-details {
            margin-top: 20px;
        }

        .price-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }

        .price-row.total {
            font-weight: bold;
        }

        .coupon-section {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        .coupon-section input {
            flex: 1;
        }

        .form-actions {
            display: flex;
            justify-content: space-between;
        }

        .form-actions button {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .confirm-order {
            background-color: #27ae60;
            color: white;
        }

        .confirm-order:hover {
            background-color: #2ecc71;
        }

        .cancel-order {
            background-color: #e74c3c;
            color: white;
        }

        .cancel-order:hover {
            background-color: #c0392b;
        }
    </style>
</head>
<body>
<?php include 'includes/header.php'; ?>

<div class="product-page">
    <div class="product-images">
        <div class="slideshow-container">
            <img class="slides active-slide" src="assets/images/<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
            <?php if (!empty($product['image2'])): ?>
                <img class="slides" src="assets/images/<?php echo htmlspecialchars($product['image2']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?> - View 2">
            <?php endif; ?>
            <?php if (!empty($product['image3'])): ?>
                <img class="slides" src="assets/images/<?php echo htmlspecialchars($product['image3']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?> - View 3">
            <?php endif; ?>
        </div>
        <div class="dots">
            <span class="dot active" onclick="currentSlide(1)"></span>
            <?php if (!empty($product['image2'])): ?>
                <span class="dot" onclick="currentSlide(2)"></span>
            <?php endif; ?>
            <?php if (!empty($product['image3'])): ?>
                <span class="dot" onclick="currentSlide(3)"></span>
            <?php endif; ?>
        </div>
    </div>

    <div class="product-details">
        <h2><?php echo htmlspecialchars($product['name']); ?></h2>
        <div class="star-rating">
            <i class="fas fa-star" onclick="rateProduct(1)"></i>
            <i class="fas fa-star" onclick="rateProduct(2)"></i>
            <i class="fas fa-star" onclick="rateProduct(3)"></i>
            <i class="fas fa-star" onclick="rateProduct(4)"></i>
            <i class="fas fa-star" onclick="rateProduct(5)"></i>
        </div>
        <p><?php echo htmlspecialchars($product['description']); ?></p>
        <div class="price">₹<?php echo number_format($product['price'], 2); ?></div>
        <?php if (isset($product['discount']) && $product['discount'] > 0): ?>
            <div class="discount">Discount: <?php echo $product['discount']; ?>%</div>
        <?php endif; ?>
        <div class="stock <?php echo $product['stock'] > 0 ? 'in-stock' : 'out-of-stock'; ?>">
            <?php echo $product['stock'] > 0 ? 'In Stock' : 'Out of Stock'; ?>
        </div>
        <div class="buttons">
            <form action="cart.php" method="POST">
                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                <button type="submit" class="add-to-cart">Add to Cart</button>
            </form>
            <button class="buy-now" onclick="location.href='buy_now.php?id=<?php echo $product['id']; ?>'">
                <i class="fas fa-shopping-cart"></i> Buy Now
            </button>
        </div>
        <div class="icons">
            <div class="icon-container">
                <img src="assets/cash-on-delivery.png" alt="Cash on Delivery">
                <div class="icon-text">COD</div>
            </div>
            <div class="icon-container">
                <img src="assets/7-days.png" alt="Easy 7-Day Returns">
                <div class="icon-text">7-Day Returns</div>
            </div>
            <div class="icon-container">
                <img src="assets/free-delivery.png" alt="Free Shipping">
                <div class="icon-text">Free Shipping</div>
            </div>
            <div class="icon-container">
                <img src="assets/guaranteed.png" alt="Certified Diamonds">
                <div class="icon-text">Certified</div>
            </div>
        </div>
        <div class="detailed-info">
            <h3>Product Details</h3>
            <ul>
                <?php
                $details = explode("\n", $product['Productdetail']);
                foreach ($details as $detail) {
                    echo "<li>" . htmlspecialchars($detail) . "</li>";
                }
                ?>
            </ul>
        </div>
    </div>
</div>

<!-- You May Also Like Section -->
<div class="you-may-also-like">
    <h3><span>You May Also Like</span></h3>
    <div class="similar-products-grid">
        <?php while ($similar_product = $similar_result->fetch_assoc()): ?>
            <div class="similar-product">
                <a href="product.php?id=<?php echo $similar_product['id']; ?>">
                    <div class="product-image">
                        <img src="assets/images/<?php echo htmlspecialchars($similar_product['image']); ?>" alt="<?php echo htmlspecialchars($similar_product['name']); ?>">
                    </div>
                    <div class="product-info">
                        <h4><?php echo htmlspecialchars($similar_product['name']); ?></h4>
                        <div class="price">₹<?php echo number_format($similar_product['price'], 2); ?></div>
                    </div>
                </a>
            </div>
        <?php endwhile; ?>
    </div>
</div>

<!-- Add this modal at the bottom of the file before closing body tag -->
<div id="buyNowModal" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h2>Complete Your Purchase</h2>
        <form id="orderForm" action="process_order.php" method="POST">
            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
            <input type="hidden" name="product_price" value="<?php echo $product['price']; ?>">
            
            <div class="form-section">
                <h3>Customer Information</h3>
                <div class="form-group">
                    <label for="fullName">Full Name *</label>
                    <input type="text" id="fullName" name="fullName" required>
                </div>
                <div class="form-group">
                    <label for="mobile">Mobile Number *</label>
                    <input type="tel" id="mobile" name="mobile" pattern="[0-9]{10}" required>
                </div>
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email">
                </div>
                <div class="form-group">
                    <label for="address">Shipping Address *</label>
                    <textarea id="address" name="address" required></textarea>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="pincode">Pin Code *</label>
                        <input type="text" id="pincode" name="pincode" pattern="[0-9]{6}" required>
                    </div>
                    <div class="form-group">
                        <label for="city">City *</label>
                        <input type="text" id="city" name="city" required>
                    </div>
                    <div class="form-group">
                        <label for="state">State *</label>
                        <input type="text" id="state" name="state" required>
                    </div>
                </div>
            </div>

            <div class="form-section">
                <h3>Product Details</h3>
                <div class="product-summary">
                    <p><strong>Product:</strong> <?php echo htmlspecialchars($product['name']); ?></p>
                    <div class="form-group">
                        <label for="quantity">Quantity:</label>
                        <input type="number" id="quantity" name="quantity" value="1" min="1" max="10" onchange="updateTotalPrice()">
                    </div>
                </div>
                <div class="price-details">
                    <div class="price-row">
                        <span>Product Price:</span>
                        <span>₹<?php echo number_format($product['price'], 2); ?></span>
                    </div>
                    <div class="price-row">
                        <span>Making Charges (5%):</span>
                        <span id="makingCharges">₹<?php echo number_format($product['price'] * 0.05, 2); ?></span>
                    </div>
                    <div class="price-row">
                        <span>GST (3%):</span>
                        <span id="gst">₹<?php echo number_format($product['price'] * 0.03, 2); ?></span>
                    </div>
                    <div class="coupon-section">
                        <input type="text" id="couponCode" name="couponCode" placeholder="Enter Coupon Code">
                        <button type="button" onclick="applyCoupon()">Apply</button>
                    </div>
                    <div class="price-row total">
                        <strong>Final Price:</strong>
                        <strong id="finalPrice">₹<?php echo number_format($product['price'] * 1.08, 2); ?></strong>
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="confirm-order">Confirm Order</button>
                <button type="button" class="cancel-order" onclick="closeBuyNowModal()">Cancel Order</button>
            </div>
        </form>
    </div>
</div>

<script>
    let slideIndex = 0;
    const slides = document.querySelectorAll('.slides');
    const dots = document.querySelectorAll('.dot');

    function showSlides() {
        slides.forEach((slide, index) => {
            slide.classList.remove('active-slide');
            dots[index].classList.remove('active');
        });
        if (slideIndex >= slides.length) { slideIndex = 0; }
        slides[slideIndex].classList.add('active-slide');
        dots[slideIndex].classList.add('active');
        slideIndex++;
        setTimeout(showSlides, 5000); // Change image every 5 seconds
    }

    function currentSlide(n) {
        slideIndex = n - 1;
        showSlides();
    }

    function rateProduct(rating) {
        const stars = document.querySelectorAll('.star-rating i');
        stars.forEach((star, index) => {
            if (index < rating) {
                star.classList.add('active');
            } else {
                star.classList.remove('active');
            }
        });
        // Send rating to server (implement AJAX request here)
        console.log(`Rated ${rating} stars`);
    }

    showSlides();

    // Add this to your existing JavaScript
    function openBuyNowModal() {
        document.getElementById('buyNowModal').style.display = 'block';
    }

    function closeBuyNowModal() {
        document.getElementById('buyNowModal').style.display = 'none';
    }

    function updateTotalPrice() {
        const basePrice = <?php echo $product['price']; ?>;
        const quantity = parseInt(document.getElementById('quantity').value);
        const makingCharges = basePrice * 0.05;
        const gst = basePrice * 0.03;
        const total = (basePrice + makingCharges + gst) * quantity;

        document.getElementById('makingCharges').textContent = '₹' + makingCharges.toFixed(2);
        document.getElementById('gst').textContent = '₹' + gst.toFixed(2);
        document.getElementById('finalPrice').textContent = '₹' + total.toFixed(2);
    }

    function applyCoupon() {
        const couponCode = document.getElementById('couponCode').value;
        fetch('verify_coupon.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({ coupon: couponCode })
        })
        .then(response => response.json())
        .then(data => {
            if (data.valid) {
                // Apply discount
                updateTotalPrice();
                alert('Coupon applied successfully!');
            } else {
                alert('Invalid coupon code');
            }
        });
    }

    // Close modal when clicking outside
    window.onclick = function(event) {
        const modal = document.getElementById('buyNowModal');
        if (event.target == modal) {
            modal.style.display = 'none';
        }
    }
</script>

<?php include 'includes/footer.php'; ?>
</body>
</html>
