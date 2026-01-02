<?php
session_start();

// Database connection
$conn = new mysqli("localhost", "root", "", "jewelry_shop");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch user data
$user_id = $_SESSION['user_id'] ?? 1; // Default user for testing
$query = "SELECT * FROM users WHERE id = $user_id";
$result = $conn->query($query);
$user = $result->fetch_assoc();

// Mask phone number
function maskPhoneNumber($phone) {
    if (strlen($phone) >= 6) {
        return substr($phone, 0, 2) . 'xxxx' . substr($phone, -2);
    }
    return $phone;
}

// Mask email
function maskEmail($email) {
    $email_parts = explode("@", $email);
    $email_parts[0] = substr($email_parts[0], 0, 2) . '****';
    return implode("@", $email_parts);
}

// Handle form submission for updating profile
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $address = $_POST['address'];

    $conn->query("UPDATE users SET name='$name', email='$email', mobile='$mobile', address='$address' WHERE id=$user_id");
    header("Location: profile.php");
}
?>

<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile - GemAura</title>
    <link rel="stylesheet" href="profile.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600&family=Lora:wght@400;500&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
</head>
<body>
<?php include 'includes/header.php'; ?>

    <div class="profile-container">
        <div class="theme-toggle">
            <i class="fas fa-moon"></i>
        </div>
        
        <div class="profile-header">
            <div class="profile-pic-container">
                <img src="<?= isset($user['profile_pic']) ? 'uploads/profiles/' . $user['profile_pic'] : 'assets/human.png' ?>" 
                     alt="Profile Picture" class="profile-pic">
                <label for="profile-upload" class="change-photo">
                    <i class="fas fa-camera"></i>
                </label>
                <input type="file" id="profile-upload" hidden accept="image/*">
            </div>
            <h2><?= htmlspecialchars($user['name']) ?></h2>
            <button class="logout-btn" onclick="location.href='logout.php'">
                <i class="fas fa-sign-out-alt"></i>
                <span>Sign Out</span>
            </button>
            <?php if(isset($user['loyalty_points'])): ?>
                <div class="loyalty-points">
                    <i class="fas fa-crown"></i>
                    <span><?php echo $user['loyalty_points']; ?> Points</span>
                    <button class="redeem-btn">Redeem Now</button>
                </div>
            <?php endif; ?>
        </div>

        <div class="profile-details">
            <div class="info-card">
                <div class="info-header">
                    <h3><i class="fas fa-user-circle"></i> Personal Information</h3>
                </div>
                <div class="info-content">
                    <p><i class="fas fa-user"></i> <?= htmlspecialchars($user['name']) ?></p>
                    <p><i class="fas fa-envelope"></i> <?= htmlspecialchars(maskEmail($user['email'])) ?></p>
                    <p><i class="fas fa-phone"></i> <?= isset($user['mobile']) ? htmlspecialchars(maskPhoneNumber($user['mobile'])) : '' ?></p>
                    <p><i class="fas fa-birthday-cake"></i> Age: <?= htmlspecialchars($user['age'] ?? 'Not specified') ?></p>
                    <p><i class="fas fa-venus-mars"></i> Gender: <?= htmlspecialchars(ucfirst($user['gender'] ?? 'Not specified')) ?></p>
                    <p><i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($user['address'] ?? 'No address added') ?></p>
                </div>
            </div>

            <!-- Wishlist Section -->
            <div class="wishlist-preview">
                <div class="section-header">
                    <h3><i class="fas fa-heart"></i> My Wishlist</h3>
                    <a href="wishlist.php" class="view-all-btn">View All <i class="fas fa-arrow-right"></i></a>
                </div>
                <div class="product-grid">
                    <?php
                    if (isset($_SESSION['wishlist']) && !empty($_SESSION['wishlist'])) {
                        $wishlist_items = implode(',', array_map('intval', $_SESSION['wishlist']));
                        $wishlist_query = "SELECT * FROM products WHERE id IN ($wishlist_items) LIMIT 4";
                        $wishlist_result = $conn->query($wishlist_query);
                        
                        if ($wishlist_result && $wishlist_result->num_rows > 0) {
                            while($item = $wishlist_result->fetch_assoc()): ?>
                                <div class="product-card">
                                    <img src="assets/images/<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>">
                                    <div class="product-info">
                                        <h4><?= htmlspecialchars($item['name']) ?></h4>
                                        <p class="price">₹<?= number_format($item['price'], 2) ?></p>
                                    </div>
                                </div>
                            <?php endwhile;
                        } else { ?>
                            <p class="no-items">No items in wishlist</p>
                        <?php }
                    } else { ?>
                        <p class="no-items">Your wishlist is empty</p>
                    <?php } ?>
                </div>
            </div>

            <!-- Cart Items Section -->
            <div class="cart-preview">
                <div class="section-header">
                    <h3><i class="fas fa-shopping-cart"></i> My Cart</h3>
                    <a href="cart_view.php" class="view-all-btn">View All <i class="fas fa-arrow-right"></i></a>
                </div>
                <div class="product-grid">
                    <?php
                    if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
                        $cart_items = implode(',', array_map('intval', $_SESSION['cart']));
                        $cart_query = "SELECT * FROM products WHERE id IN ($cart_items) LIMIT 4";
                        $cart_result = $conn->query($cart_query);
                        
                        if ($cart_result && $cart_result->num_rows > 0) {
                            while($item = $cart_result->fetch_assoc()): ?>
                                <div class="product-card">
                                    <img src="assets/images/<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>">
                                    <div class="product-info">
                                        <h4><?= htmlspecialchars($item['name']) ?></h4>
                                        <p class="price">₹<?= number_format($item['price'], 2) ?></p>
                                    </div>
                                </div>
                            <?php endwhile;
                        } else { ?>
                            <p class="no-items">No items in cart</p>
                        <?php }
                    } else { ?>
                        <p class="no-items">Your cart is empty</p>
                    <?php } ?>
                </div>
            </div>

            <!-- Remove Recent Orders Section -->
            
            <!-- Order Tracking Section -->
            <div class="order-tracking">
                <div class="section-header">
                    <h3><i class="fas fa-truck"></i> My Orders</h3>
                </div>
                <div class="orders-grid">
                    <?php
                    $tracking_query = "SELECT o.*, p.name, p.image, p.price 
                                     FROM orders o 
                                     JOIN products p ON o.product_id = p.id 
                                     WHERE o.user_id = ? 
                                     ORDER BY o.order_date DESC";
                    $tracking_stmt = $conn->prepare($tracking_query);
                    $tracking_stmt->bind_param("i", $user_id);
                    $tracking_stmt->execute();
                    $tracking_result = $tracking_stmt->get_result();

                    if ($tracking_result->num_rows > 0) {
                        while($order = $tracking_result->fetch_assoc()): ?>
                            <div class="order-card">
                                <img src="assets/images/<?= htmlspecialchars($order['image']) ?>" 
                                     alt="<?= htmlspecialchars($order['name']) ?>">
                                <div class="order-info">
                                    <h4><?= htmlspecialchars($order['name']) ?></h4>
                                    <p class="price">₹<?= number_format($order['total_price'], 2) ?></p>
                                    <p class="order-date">Ordered: <?= date('d M Y', strtotime($order['order_date'])) ?></p>
                                    <p class="delivery-date">Delivery by: <?= date('d M Y', strtotime($order['order_date'] . ' + 7 days')) ?></p>
                                    <div class="order-status <?= strtolower($order['order_status']) ?>">
                                        <?= ucfirst($order['order_status']) ?>
                                    </div>
                                    <div class="order-actions">
                                        <?php if ($order['order_status'] !== 'cancelled'): ?>
                                            <form action="cancel_order.php" method="POST" class="cancel-order-form">
                                                <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                                                <button type="submit" class="cancel-order-btn">
                                                    <i class="fas fa-times-circle"></i> Cancel Order
                                                </button>
                                            </form>
                                            <a href="generate_receipt.php?order_id=<?= $order['id'] ?>" 
                                               class="download-receipt-btn" 
                                               target="_blank">
                                                <i class="fas fa-download"></i> Download Receipt
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile;
                    } else { ?>
                        <p class="no-orders">No orders found</p>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>

<script src="js/profile.js"></script>
<script>
document.getElementById('profile-upload').addEventListener('change', function(e) {
    if (e.target.files && e.target.files[0]) {
        const formData = new FormData();
        formData.append('profile_pic', e.target.files[0]);
        
        fetch('upload_profile.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.querySelector('.profile-pic').src = data.image_url;
            }
        });
    }
});
</script>

<?php include 'includes/footer.php'; ?>
</body>
</html>
