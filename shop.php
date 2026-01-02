<?php
session_start();
require 'db_config.php';
include("includes/header.php");

$category = $_GET['category'] ?? 'all';
$search_query = $_GET['search'] ?? '';
$sort = $_GET['sort'] ?? 'name_asc';
$price_range = $_GET['price_range'] ?? 'all';
$type = $_GET['type'] ?? 'all';

// Base query
$query = "SELECT * FROM products WHERE 1=1";

// Category filter
if ($category !== 'all') {
    $query .= " AND category = ?";
}

// Search filter
if (!empty($search_query)) {
    $query .= " AND name LIKE ?";
}

// Price range filter
switch($price_range) {
    case 'under_10000':
        $query .= " AND price < 10000";
        break;
    case '10000_50000':
        $query .= " AND price BETWEEN 10000 AND 50000";
        break;
    case 'over_50000':
        $query .= " AND price > 50000";
        break;
}

// Type filter
if ($type !== 'all') {
    $query .= " AND type = ?";
}

// Sorting
switch($sort) {
    case 'price_asc':
        $query .= " ORDER BY price ASC";
        break;
    case 'price_desc':
        $query .= " ORDER BY price DESC";
        break;
    case 'name_asc':
        $query .= " ORDER BY name ASC";
        break;
    case 'name_desc':
        $query .= " ORDER BY name DESC";
        break;
    case 'newest':
        $query .= " ORDER BY created_at DESC";
        break;
}

$stmt = $conn->prepare($query);

// Bind parameters if needed
if ($category !== 'all' && !empty($search_query)) {
    $search_param = "%$search_query%";
    $stmt->bind_param("ss", $category, $search_param);
} elseif ($category !== 'all') {
    $stmt->bind_param("s", $category);
} elseif (!empty($search_query)) {
    $search_param = "%$search_query%";
    $stmt->bind_param("s", $search_param);
}

$stmt->execute();
$result = $stmt->get_result();
?>
<link rel="stylesheet" href="shop.css">

<div class="shop-header">
    <div class="shop-header-content">
        <h1>Discover Timeless Elegance</h1>
        <p>Each piece tells a story of craftsmanship and beauty</p>
    </div>
</div>

<section class="products-wrapper">
    <!-- Filter Button -->
    <div class="filter-button-container">
        <button onclick="toggleFilters()" class="filter-toggle-btn">
            <i class="fas fa-filter"></i> Filters & Sort
        </button>
    </div>

    <!-- Filter Panel (Initially Hidden) -->
    <div id="filterPanel" class="filter-panel" style="display: none;">
        <form method="GET" action="shop.php" class="filter-form">
            <!-- Category Filter -->
            <div class="filter-group">
                <label><i class="fas fa-tags"></i> Category</label>
                <select name="category" onchange="this.form.submit()">
                    <option value="all" <?php echo $category === 'all' ? 'selected' : ''; ?>>All Collections</option>
                    <option value="diamond" <?php echo $category === 'diamond' ? 'selected' : ''; ?>>Diamond Elegance</option>
                    <option value="gold" <?php echo $category === 'gold' ? 'selected' : ''; ?>>Gold Heritage</option>
                    <option value="silver" <?php echo $category === 'silver' ? 'selected' : ''; ?>>Silver Grace</option>
                    <option value="platinum" <?php echo $category === 'platinum' ? 'selected' : ''; ?>>Platinum Luxury</option>
                </select>
            </div>

            <!-- Price Range Filter -->
            <div class="filter-group">
                <label><i class="fas fa-rupee-sign"></i> Price Range</label>
                <select name="price_range" onchange="this.form.submit()">
                    <option value="all" <?php echo $price_range === 'all' ? 'selected' : ''; ?>>All Prices</option>
                    <option value="under_10000" <?php echo $price_range === 'under_10000' ? 'selected' : ''; ?>>Under ₹10,000</option>
                    <option value="10000_50000" <?php echo $price_range === '10000_50000' ? 'selected' : ''; ?>>₹10,000 - ₹50,000</option>
                    <option value="over_50000" <?php echo $price_range === 'over_50000' ? 'selected' : ''; ?>>Over ₹50,000</option>
                </select>
            </div>

            <!-- Type Filter -->
            <div class="filter-group">
                <label><i class="fas fa-gem"></i> Type</label>
                <select name="type" onchange="this.form.submit()">
                    <option value="all" <?php echo $type === 'all' ? 'selected' : ''; ?>>All Types</option>
                    <option value="ring" <?php echo $type === 'ring' ? 'selected' : ''; ?>>Rings</option>
                    <option value="necklace" <?php echo $type === 'necklace' ? 'selected' : ''; ?>>Necklaces</option>
                    <option value="earring" <?php echo $type === 'earring' ? 'selected' : ''; ?>>Earrings</option>
                    <option value="bracelet" <?php echo $type === 'bracelet' ? 'selected' : ''; ?>>Bracelets</option>
                </select>
            </div>

            <!-- Sort Options -->
            <div class="filter-group">
                <label><i class="fas fa-sort"></i> Sort By</label>
                <select name="sort" onchange="this.form.submit()">
                    <option value="name_asc" <?php echo $sort === 'name_asc' ? 'selected' : ''; ?>>Name (A-Z)</option>
                    <option value="name_desc" <?php echo $sort === 'name_desc' ? 'selected' : ''; ?>>Name (Z-A)</option>
                    <option value="price_asc" <?php echo $sort === 'price_asc' ? 'selected' : ''; ?>>Price (Low to High)</option>
                    <option value="price_desc" <?php echo $sort === 'price_desc' ? 'selected' : ''; ?>>Price (High to Low)</option>
                    <option value="newest" <?php echo $sort === 'newest' ? 'selected' : ''; ?>>Newest First</option>
                </select>
            </div>

            <!-- Clear Filters Button -->
            <button type="button" onclick="window.location.href='shop.php'" class="clear-filters">
                <i class="fas fa-times"></i> Clear Filters
            </button>
        </form>
    </div>

    <button class="metal-rates-btn" onclick="showMetalRates()">
        <i class="fas fa-coins"></i> Metal Rates
    </button>

    <!-- Metal Rates Modal -->
    <div id="metalRatesModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeMetalRates()">&times;</span>
            <h2><i class="fas fa-coins"></i> Current Metal Rates</h2>
            <div class="rates-grid">
                <?php
                $rates_query = "SELECT * FROM metal_rates ORDER BY id";
                $rates_result = $conn->query($rates_query);
                if ($rates_result->num_rows > 0):
                    while($rate = $rates_result->fetch_assoc()): ?>
                        <div class="rate-card <?php echo strtolower($rate['metal_type']); ?>">
                            <i class="<?php echo $rate['metal_type'] === 'Diamond' ? 'fas fa-gem' : 'fas fa-coins'; ?>"></i>
                            <div class="rate-info">
                                <h3><?php echo $rate['metal_type']; ?></h3>
                                <p>₹<?php echo number_format($rate['price'], 2); ?><span>/<?php echo $rate['unit']; ?></span></p>
                            </div>
                        </div>
                    <?php endwhile;
                endif; ?>
            </div>
        </div>
    </div>

    <div class="inspiration-text">
        <?php
        $quotes = [
            'diamond' => "Diamonds: Where elegance meets eternity",
            'gold' => "Gold: A legacy of luxury, a symbol of tradition",
            'silver' => "Silver: Grace in every glimmer",
            'platinum' => "Platinum: Pure perfection, timeless allure",
            'bangles' => "Bangles: The rhythm of tradition in every circle",
            'all' => "Curated collections that celebrate your unique style"
        ];
        echo "<p>" . ($quotes[$category] ?? $quotes['all']) . "</p>";
        ?>
    </div>

    <div class="product-grid">
        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="product">
                    <div class="product-card">
                        <a href="product.php?id=<?php echo $row['id']; ?>">
                            <div class="product-image">
                                <img src="assets/images/<?php echo htmlspecialchars($row['image']); ?>" 
                                     alt="<?php echo htmlspecialchars($row['name']); ?>">
                                <div class="hover-info">
                                    <span class="view-details">View Details</span>
                                </div>
                            </div>
                            <div class="product-details">
                                <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                                <p class="price">₹<?php echo number_format($row['price'], 2); ?></p>
                            </div>
                        </a>
                        <div class="buttons">
                            <form action="cart.php" method="POST">
                                <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
                                <button type="submit" class="add-to-cart">
                                    <i class="fa-solid fa-cart-plus"></i> Add to Cart
                                </button>
                            </form>
                            <form action="wishlist.php" method="POST">
                                <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
                                <button type="submit" class="wishlist">
                                    <i class="fa-solid fa-heart"></i> Wishlist
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="no-products">
                <i class="fas fa-gem"></i>
                <p>We're currently crafting new pieces for this collection.</p>
                <p>Please check back soon!</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<script>
function toggleFilters() {
    const filterPanel = document.getElementById('filterPanel');
    filterPanel.style.display = filterPanel.style.display === 'none' ? 'block' : 'none';
}

// Auto-hide messages after 3 seconds
document.addEventListener('DOMContentLoaded', function() {
    const messageContainer = document.querySelector('.message-container');
    if (messageContainer) {
        setTimeout(() => {
            messageContainer.style.opacity = '0';
            messageContainer.style.transition = 'opacity 0.5s ease';
            setTimeout(() => {
                messageContainer.remove();
            }, 500);
        }, 3000);
    }
});

function showMetalRates() {
    document.getElementById('metalRatesModal').style.display = 'block';
}

function closeMetalRates() {
    document.getElementById('metalRatesModal').style.display = 'none';
}

window.onclick = function(event) {
    let modal = document.getElementById('metalRatesModal');
    if (event.target == modal) {
        modal.style.display = 'none';
    }
}
</script>

<?php 
$stmt->close();
$conn->close();
include("includes/footer.php");
?>
