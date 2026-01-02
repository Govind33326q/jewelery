<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require 'db_config.php';
include 'includes/header.php';
?>

<div class="container">
    <h2 class="page-title">Shopping Cart</h2>
    
    <?php if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])): ?>
        <div class="empty-state">
            <i class="fas fa-shopping-cart"></i>
            <h3>Your cart is empty!</h3>
            <p>Add some products to your cart and they will appear here.</p>
            <a href="shop.php" class="continue-shopping">Continue Shopping</a>
        </div>
    <?php else: ?>
        <div class="items-container">
            <?php 
                $cart_items = implode(',', array_map('intval', $_SESSION['cart']));
                $query = "SELECT * FROM products WHERE id IN ($cart_items)";
                $result = $conn->query($query);
                $total = 0;
            ?>
            <div class="product-list">
                <?php while ($row = $result->fetch_assoc()): 
                    $total += $row['price'];
                ?>
                    <div class="product-item">
                        <img src="assets/images/<?php echo htmlspecialchars($row['image']); ?>" 
                             alt="<?php echo htmlspecialchars($row['name']); ?>">
                        <div class="item-details">
                            <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                            <p class="price">₹<?php echo number_format($row['price'], 2); ?></p>
                            <form action="remove_from_cart.php" method="GET">
                                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                <button type="submit" class="remove-btn">
                                    <i class="fa-solid fa-trash"></i> Remove
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
            <div class="cart-summary">
                <h3>Order Summary</h3>
                <div class="summary-item">
                    <span>Subtotal</span>
                    <span>₹<?php echo number_format($total, 2); ?></span>
                </div>
                <div class="summary-item">
                    <span>Delivery</span>
                    <span>Free</span>
                </div>
                <div class="summary-total">
                    <span>Total</span>
                    <span>₹<?php echo number_format($total, 2); ?></span>
                </div>
                <button onclick="window.location='checkout.php'" class="checkout-btn">
                    <i class="fas fa-lock"></i> Proceed to Checkout
                </button>
            </div>
        </div>
    <?php endif; ?>
</div>

<style>
.container {
    max-width: 1200px;
    margin: 30px auto;
    padding: 0 20px;
}

.page-title {
    text-align: center;
    margin-bottom: 30px;
    color: #333;
    font-size: 2em;
}

.empty-state {
    text-align: center;
    padding: 50px 20px;
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
}

.empty-state i {
    font-size: 50px;
    color: #ccc;
    margin-bottom: 20px;
}

.empty-state h3 {
    color: #333;
    margin-bottom: 10px;
}

.empty-state p {
    color: #666;
    margin-bottom: 20px;
}

.continue-shopping {
    display: inline-block;
    padding: 10px 20px;
    background: #8e44ad;
    color: white;
    text-decoration: none;
    border-radius: 5px;
    transition: transform 0.3s ease;
}

.continue-shopping:hover {
    transform: translateY(-2px);
}

.items-container {
    display: flex;
    gap: 30px;
    align-items: flex-start;
}

.product-list {
    flex: 2;
}

.product-item {
    display: flex;
    gap: 20px;
    background: white;
    padding: 20px;
    border-radius: 10px;
    margin-bottom: 20px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.product-item img {
    width: 120px;
    height: 120px;
    object-fit: cover;
    border-radius: 8px;
}

.item-details {
    flex: 1;
}

.item-details h3 {
    margin: 0 0 10px 0;
    color: #333;
}

.price {
    font-size: 1.2em;
    color: #8e44ad;
    margin: 10px 0;
}

.remove-btn {
    background: transparent;
    color: #e74c3c;
    border: none;
    padding: 5px 10px;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 5px;
    transition: color 0.3s ease;
}

.remove-btn:hover {
    color: #c0392b;
}

.cart-summary {
    flex: 1;
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    position: sticky;
    top: 20px;
}

.summary-item {
    display: flex;
    justify-content: space-between;
    padding: 10px 0;
    border-bottom: 1px solid #eee;
}

.summary-total {
    display: flex;
    justify-content: space-between;
    padding: 15px 0;
    font-size: 1.2em;
    font-weight: bold;
    color: #8e44ad;
}

.checkout-btn {
    width: 100%;
    padding: 15px;
    background: #8e44ad;
    color: white;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-size: 1.1em;
    margin-top: 20px;
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 10px;
    transition: all 0.3s ease;
}

.checkout-btn:hover {
    background: #9b59b6;
    transform: translateY(-2px);
}

@media (max-width: 768px) {
    .items-container {
        flex-direction: column;
    }
    
    .cart-summary {
        position: relative;
    }
}
</style>

<?php 
$conn->close();
include 'includes/footer.php';
?>
