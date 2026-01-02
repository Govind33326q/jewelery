<?php
session_start();
require 'db_config.php';
include 'includes/header.php';
?>

<div class="container">
    <h2 class="page-title">My Wishlist</h2>
    
    <?php if (!isset($_SESSION['wishlist']) || empty($_SESSION['wishlist'])): ?>
        <div class="empty-state">
            <i class="fas fa-heart"></i>
            <h3>Your wishlist is empty!</h3>
            <p>Add some items to your wishlist and they will appear here.</p>
            <a href="shop.php" class="continue-shopping">Continue Shopping</a>
        </div>
    <?php else: ?>
        <div class="items-container">
            <?php 
                $wishlist_items = implode(',', array_map('intval', $_SESSION['wishlist']));
                $query = "SELECT * FROM products WHERE id IN ($wishlist_items)";
                $result = $conn->query($query);
            ?>
            <div class="product-grid">
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="product-card">
                        <img src="assets/images/<?php echo htmlspecialchars($row['image']); ?>" 
                             alt="<?php echo htmlspecialchars($row['name']); ?>">
                        <div class="product-info">
                            <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                            <p class="price">₹<?php echo number_format($row['price'], 2); ?></p>
                            <div class="product-actions">
                                <form action="remove_from_wishlist.php" method="GET">
                                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                    <button type="submit" class="remove-btn">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                                <form action="cart.php" method="POST">
                                    <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
                                    <button type="submit" class="cart-btn">
                                        <i class="fa-solid fa-cart-plus"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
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
    color: #ff69b4;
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
    background: #ff69b4;
    color: white;
    text-decoration: none;
    border-radius: 5px;
    transition: all 0.3s ease;
}

.continue-shopping:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(255, 105, 180, 0.3);
}

.product-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    gap: 25px;
    padding: 20px 0;
}

.product-card {
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    transition: transform 0.3s ease;
}

.product-card:hover {
    transform: translateY(-5px);
}

.product-card img {
    width: 100%;
    height: 200px;
    object-fit: cover;
}

.product-info {
    padding: 15px;
}

.product-info h3 {
    margin: 0 0 10px 0;
    color: #333;
    font-size: 1.1em;
}

.price {
    color: #8e44ad;
    font-weight: bold;
    margin: 10px 0;
}

.product-actions {
    display: flex;
    justify-content: space-between;
    margin-top: 15px;
}

.remove-btn, .cart-btn {
    padding: 8px 15px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.remove-btn {
    background: #ff4d4d;
    color: white;
}

.cart-btn {
    background: #4CAF50;
    color: white;
}

.remove-btn:hover, .cart-btn:hover {
    transform: translateY(-2px);
    opacity: 0.9;
}

.move-to-cart {
    background-color: #4CAF50;
    color: white;
    padding: 10px 12px;
    font-size: 14px;
    border-radius: 4px;
    border: none;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 5px;
}

.move-to-cart:hover {
    background-color: #45a049;
    transform: translateY(-2px);
}

.product .buttons {
    display: flex;
    gap: 10px;
    justify-content: center;
}
</style>

<?php 
$conn->close();
include 'includes/footer.php';
?>
