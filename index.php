<?php include 'includes/header.php'; ?>
<link rel="stylesheet" href="styles.css">

<!-- Video Slider -->
<div class="video-slider-container">
    <div class="video-slide active">
        <video muted autoplay loop playsinline>
            <source src="assets\video\video1.mp4" type="video/mp4">
        </video>
        <div class="video-caption">Discover Our Exclusive Diamond Collection</div>
    </div>
    <div class="video-slide">
        <video muted autoplay loop playsinline>
            <source src="assets\video\video2.mp4" type="video/mp4">
        </video>
        <div class="video-caption">Elegance in Every Piece</div>
    </div>
    <a class="prev" onclick="changeVideo(-1)">&#10094;</a>
    <a class="next" onclick="changeVideo(1)">&#10095;</a>
</div>
<script>
    let currentVideoIndex = 0;
    const videos = document.querySelectorAll('.video-slide');

    function changeVideo(step) {
        videos[currentVideoIndex].classList.remove('active');
        currentVideoIndex = (currentVideoIndex + step + videos.length) % videos.length;
        videos[currentVideoIndex].classList.add('active');
    }

    // Auto-switch videos every 5 seconds
    setInterval(() => changeVideo(1), 5000);
</script>

<!-- Special Offers Banner -->
<div class="special-offers">
    <div class="offer-card">
        <i class="fas fa-gift"></i>
        <h3>Special Launch Offer</h3>
        <p>Get 10% off on your first purchase</p>
        <a href="shop.php" class="cta-button">Shop Now</a>
    </div>
    <div class="offer-card">
        <i class="fas fa-percent"></i>
        <h3>Festival Discounts</h3>
        <p>Up to 25% off on diamond jewelry</p>
        <a href="shop.php?category=diamond" class="cta-button">View Collection</a>
    </div>
    <div class="offer-card">
        <i class="fas fa-truck"></i>
        <h3>Free Shipping</h3>
        <p>On orders above ₹25,000</p>
        <a href="shop.php" class="cta-button">Start Shopping</a>
    </div>
</div>

<section class="women-sparkle">
    <div class="sparkle-header">
        <h2>Women Sparkle</h2>
        <p class="tagline">Discover Timeless Elegance & Modern Grace</p>
    </div>

    <div class="sparkle-grid">
        <div class="sparkle-card">
            <div class="card-image">
                <img src="assets/images/gemaura_model.png" alt="Luxurious Necklaces">
                <div class="card-overlay">
                    <span class="category">Necklaces</span>
                    <p>Stunning pieces that frame your beauty</p>
                    <a href="shop.php?category=necklaces" class="explore-btn">Explore Collection</a>
                </div>
            </div>
        </div>

        <div class="sparkle-card">
            <div class="card-image">
                <img src="assets\images\0000.jpg" alt="Designer Bracelets">
                <div class="card-overlay">
                    <span class="category">Bracelets</span>
                    <p>Adorn your wrists with elegance</p>
                    <a href="shop.php?category=bracelets" class="explore-btn">Explore Collection</a>
                </div>
            </div>
        </div>

        <div class="sparkle-card featured">
            <div class="card-image">
                <img src="assets\images\0001.jpg" alt="Diamond Sets">
                <div class="card-overlay">
                    <span class="category">Diamond Sets</span>
                    <p>Complete ensembles for special moments</p>
                    <a href="shop.php?category=diamond" class="explore-btn">View Luxury Sets</a>
                </div>
            </div>
        </div>

        <div class="sparkle-card">
            <div class="card-image">
                <img src="assets\images\0002.jpg" alt="Designer Earrings">
                <div class="card-overlay">
                    <span class="category">Earrings</span>
                    <p>Frame your face with brilliance</p>
                    <a href="shop.php?category=earrings" class="explore-btn">Explore Collection</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- New Section with Video and Image -->
<section class="dual-content">
    <div class="video-side">
        <div class="video-wrapper">
            <video autoplay muted loop>
                <source src="assets\video\video4.mp4" type="video/mp4">
            </video>
            <div class="video-overlay">
                <span>Explore Our Collection</span>
            </div>
        </div>
    </div>
    <div class="image-side">
        <img src="assets\gemaura Trust.jpg" alt="Jewelry Collection" class="full-width-image">
    </div>
</section>

<!-- Full Width Banner Image -->
<section class="banner-section">
    <img src="assets\banner2.jpg" alt="Luxury Jewelry Banner" class="banner-image">
</section>

<!-- New Arrivals Section -->
<section class="new-arrivals">
    <h2>New Arrivals</h2>
    <div class="arrivals-grid">
        <!-- Add your new arrival products here -->
    </div>
</section>

<!-- Category Showcase Section -->
<section class="category-showcase">
    <div class="showcase-grid">
        <div class="showcase-item gold-category">
            <div class="showcase-content">
                <h2>Gold Collection</h2>
                <p>Timeless elegance crafted in pure gold</p>
                <ul class="features">
                    <li><i class="fas fa-check"></i> BIS Hallmarked</li>
                    <li><i class="fas fa-check"></i> 916 KDM Gold</li>
                    <li><i class="fas fa-check"></i> Certificate of Authenticity</li>
                </ul>
                <a href="shop.php?category=gold" class="explore-btn">Explore Collection</a>
            </div>
            <div class="showcase-image">
                <img src="assets\images\18.jpg" alt="Gold Collection">
            </div>
        </div>

        <div class="showcase-item diamond-category">
            <div class="showcase-image">
                <img src="assets\images\31.jpg" alt="Diamond Collection">
            </div>
            <div class="showcase-content">
                <h2>Diamond Collection</h2>
                <p>Brilliance that lasts forever</p>
                <ul class="features">
                    <li><i class="fas fa-check"></i> IGI Certified</li>
                    <li><i class="fas fa-check"></i> Natural Diamonds</li>
                    <li><i class="fas fa-check"></i> Lifetime Warranty</li>
                </ul>
                <a href="shop.php?category=diamond" class="explore-btn">Explore Collection</a>
            </div>
        </div>

        <div class="showcase-item platinum-category">
            <div class="showcase-content">
                <h2>Platinum Collection</h2>
                <p>Pure, rare, and eternal</p>
                <ul class="features">
                    <li><i class="fas fa-check"></i> 95% Pure Platinum</li>
                    <li><i class="fas fa-check"></i> PGI Certified</li>
                    <li><i class="fas fa-check"></i> Luxury Craftsmanship</li>
                </ul>
                <a href="shop.php?category=platinum" class="explore-btn">Explore Collection</a>
            </div>
            <div class="showcase-image">
                <img src="assets\images\61.jpg" alt="Platinum Collection">
            </div>
        </div>
    </div>
</section>

<!-- Featured Collections Section -->
<section class="featured-collections">
    <h2>Exclusive Collections</h2>
    <div class="collections-grid">
        <div class="collection-item">
            <div class="collection-image">
                <img src="assets/images/daimond/diamond1.jpg" alt="Bridal Collection">
                <div class="collection-overlay">
                    <h3>Bridal Collection</h3>
                    <p>Make your special day unforgettable</p>
                    <a href="shop.php?category=bridal" class="explore-btn">Explore Now</a>
                </div>
            </div>
        </div>
        <div class="collection-item">
            <div class="collection-image">
                <img src="assets/images/03.jpg" alt="Diamond Collection">
                <div class="collection-overlay">
                    <h3>Diamond Collection</h3>
                    <p>Timeless elegance in every piece</p>
                    <a href="shop.php?category=diamond" class="explore-btn">Explore Now</a>
                </div>
            </div>
        </div>
        <div class="collection-item">
            <div class="collection-image">
                <img src="assets/images/02.jpg" alt="Gold Collection">
                <div class="collection-overlay">
                    <h3>Gold Collection</h3>
                    <p>Traditional beauty meets modern design</p>
                    <a href="shop.php?category=gold" class="explore-btn">Explore Now</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action Section -->
<section class="cta-section">
    <div class="cta-content">
        <h2>Experience Luxury</h2>
        <p>Discover our handcrafted jewelry collection</p>
        <div class="cta-buttons">
            <a href="shop.php" class="primary-btn">Shop Now</a>
            <a href="contact.php" class="secondary-btn">Contact Us</a>
        </div>
    </div>
</section>

<!-- Add Laxmi Chatbot -->
<div id="laxmi-chatbot" class="chatbot-container">
    <div class="chatbot-icon" onclick="toggleChatbot()">
        <img src="assets/chatbot image.jpeg" alt="Laxmi Chatbot">
        <span class="chatbot-label">Laxmi Chatbot</span>
    </div>
    <div class="chatbot-window" id="chatbotWindow">
        <div class="chatbot-header">
            <h3><i class="fas fa-robot"></i> Laxmi - Your Jewelry Assistant</h3>
            <button class="close-btn" onclick="toggleChatbot()">×</button>
        </div>
        <div class="chatbot-messages" id="chatbotMessages">
            <div class="message bot-message">
                Hi! I'm Laxmi, your personal jewelry assistant. How can I help you today?
            </div>
        </div>
        <div class="chatbot-help" id="chatbotHelp">
            <h4>What you can ask:</h4>
            <ul>
                <li>💍 "Recommend me some diamond necklaces."</li>
                <li>📦 "How can I track my order?"</li>
                <li>🎁 "Are there any discounts available?"</li>
                <li>🛒 "How do I add items to my cart?"</li>
                <li>💡 "Give me tips to care for gold jewelry."</li>
                <li>📞 "How can I contact customer support?"</li>
                <li>🗣️ "Can you respond in Hindi?"</li>
            </ul>
        </div>
        <div class="chatbot-input">
            <input type="text" id="chatInput" placeholder="Type your message..." onkeypress="handleChatInput(event)">
            <button onclick="sendMessage()"><i class="fas fa-paper-plane"></i></button>
        </div>
        <button class="help-btn" onclick="toggleHelp()">What can I ask?</button>
    </div>
</div>

<script src="js/laxmi-chatbot.js"></script>
<link rel="stylesheet" href="css/laxmi-chatbot.css">

<!-- CSS -->
<style>
.video-slider-container {
    position: relative;
    max-width: 100%;
    height: 550px;
    overflow: hidden;
    border-radius: 10px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
}

.video-slide {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 550px;
    opacity: 0;
    transition: opacity 1s ease-in-out;
}

.video-slide.active {
    opacity: 1;
}

.video-slide video {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 10px;
}

.video-caption {
    position: absolute;
    bottom: 20%;
    left: 50%;
    transform: translateX(-50%);
    background: rgba(0, 0, 0, 0.5);
    color: #fff;
    padding: 15px 30px;
    border-radius: 5px;
    font-size: 1.5em;
    text-align: center;
    font-family: 'Georgia', serif;
}

/* Women's Day Sparkle Section */
.womens-day-sparkle {
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 60px 20px;
    background: #fff;
    margin: 0;
}

.sparkle-container {
    display: flex;
    align-items: center;
    gap: 40px;
}

.sparkle-image-wrapper {
    flex: 1;
    position: relative;
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
    border-radius: 10px;
    overflow: hidden;
    transition: transform 0.3s ease-in-out;
}

.sparkle-main-image {
    width: 100%;
    border-radius: 10px;
}

.sparkle-image-wrapper:hover {
    transform: scale(1.05);
}

.sparkle-products {
    flex: 1;
    text-align: center;
}

.carousel {
    position: relative;
    display: flex;
    justify-content: center;
    align-items: center;
    overflow: hidden;
}

.carousel-track {
    display: flex;
    transition: transform 1s ease-in-out;
}

.carousel-item {
    flex: 0 0 33.33%;
    text-align: center;
    padding: 10px;
    transition: transform 0.2s ease-in-out;
}

.carousel-item img {
    width: 80%;
    border-radius: 10px;
    transition: transform 0.3s;
}

.carousel-item:hover img {
    transform: scale(1.1);
}

.carousel-item h3 {
    font-size: 1.2em;
    color: #333;
    margin: 10px 0;
    font-family: 'Georgia', serif;
}

.carousel-item .price {
    font-size: 1.1em;
    color: #d4af37;
    font-family: 'Arial', sans-serif;
}

.carousel-item .old-price {
    text-decoration: line-through;
    color: #999;
    font-size: 0.9em;
}

.prev, .next {
    cursor: pointer;
    position: absolute;
    top: 50%;
    width: auto;
    margin-top: -22px;
    padding: 16px;
    color: white;
    font-weight: bold;
    font-size: 18px;
    transition: background-color 0.3s ease;
    border-radius: 50%;
    user-select: none;
    background-color: rgba(0, 0, 0, 0.5);
}

.next {
    right: 10px;
}

.prev {
    left: 10px;
}

.prev:hover, .next:hover {
    background-color: rgba(0, 0, 0, 0.8);
}

.view-collection {
    margin-top: 20px;
    padding: 10px 20px;
    background-color: #6c63ff;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 16px;
    transition: background-color 0.3s ease;
}

.view-collection:hover {
    background-color: #4b47cc;
}

/* Updated Dual Content Section */
.dual-content {
    display: flex;
    gap: 0;
    padding: 0;
    background: #fff;
    margin: 0;
}

.video-side, .image-side {
    flex: 1;
    position: relative;
    overflow: hidden;
}

.video-wrapper {
    position: relative;
    height: 600px;
}

.video-side video {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.full-width-image {
    width: 100%;
    height: 600px;
    object-fit: cover;
    display: block;
}

/* Banner Section */
.banner-section {
    margin: 40px 0;
    padding: 0;
}

.banner-image {
    width: 100%;
    height: auto;
    display: block;
}

/* New Arrivals Section */
.new-arrivals {
    padding: 60px 20px;
    text-align: center;
    background: #f9f9f9;
}

.new-arrivals h2 {
    font-size: 32px;
    color: #333;
    margin-bottom: 30px;
    font-family: 'Georgia', serif;
}

.arrivals-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 30px;
    max-width: 1200px;
    margin: 0 auto;
}

/* Featured Collections Styling */
.featured-collections {
    text-align: center;
    padding: 60px 20px;
    background: #fff;
    margin: 0;
}

.collections-grid {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 20px;
}

.collection-item {
    background-color: #ecf0f1;
    padding: 20px;
    border-radius: 10px;
    width: 250px;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    text-align: center;
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
}

.collection-item img {
    width: 100%;
    border-radius: 10px;
}

.collection-info {
    margin-top: 10px;
}

.collection-info h3 {
    margin-bottom: 10px;
    color: #2980b9;
    font-family: 'Times New Roman', Times, serif;
}

.collection-info p {
    color: #7f8c8d;
    font-family: 'Arial', sans-serif;
}

.collection-item:hover {
    transform: translateY(-10px);
    box-shadow: 0 8px 16px rgba(0,0,0,0.2);
}

/* Special Offers Styling */
.special-offers {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 20px;
    padding: 40px 20px;
    background: #f9f9f9;
}

.offer-card {
    background: white;
    padding: 30px;
    text-align: center;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    transition: transform 0.3s ease;
}

.offer-card:hover {
    transform: translateY(-10px);
}

.offer-card i {
    font-size: 2.5em;
    color: #d4af37;
    margin-bottom: 20px;
}

.cta-button {
    display: inline-block;
    padding: 10px 25px;
    background: #d4af37;
    color: white;
    text-decoration: none;
    border-radius: 25px;
    margin-top: 15px;
    transition: all 0.3s ease;
}

.cta-button:hover {
    background: #b39529;
    transform: translateY(-2px);
}

.collection-item {
    position: relative;
    overflow: hidden;
    border-radius: 15px;
    height: 400px;
}

.collection-image {
    height: 100%;
}

.collection-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.collection-item:hover img {
    transform: scale(1.1);
}

.collection-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: linear-gradient(transparent, rgba(0,0,0,0.8));
    padding: 30px;
    color: white;
    transform: translateY(100px);
    transition: transform 0.3s ease;
}

.collection-item:hover .collection-overlay {
    transform: translateY(0);
}

.explore-btn {
    display: inline-block;
    padding: 10px 25px;
    background: #d4af37;
    color: white;
    text-decoration: none;
    border-radius: 25px;
    margin-top: 15px;
    opacity: 0;
    transform: translateY(20px);
    transition: all 0.3s ease;
}

.collection-item:hover .explore-btn {
    opacity: 1;
    transform: translateY(0);
}

/* Call to Action Section */
.cta-section {
    background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('assets/images/jewelry-banner.jpg');
    background-size: cover;
    background-position: center;
    color: white;
    text-align: center;
    padding: 100px 20px;
}

.cta-content h2 {
    font-size: 3em;
    margin-bottom: 20px;
    font-family: 'Playfair Display', serif;
}

.cta-buttons {
    display: flex;
    gap: 20px;
    justify-content: center;
    margin-top: 30px;
}

.primary-btn, .secondary-btn {
    padding: 15px 40px;
    border-radius: 30px;
    text-decoration: none;
    font-weight: bold;
    transition: all 0.3s ease;
}

.primary-btn {
    background: #d4af37;
    color: white;
}

.secondary-btn {
    background: transparent;
    color: white;
    border: 2px solid white;
}

.primary-btn:hover, .secondary-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.3);
}

@media (max-width: 768px) {
    .dual-content {
        flex-direction: column;
    }
    
    .video-wrapper, .full-width-image {
        height: 400px;
    }
    
    .womens-day-sparkle, .featured-collections, .testimonials {
        padding: 40px 20px;
    }

    .collection-overlay {
        transform: translateY(0);
        background: linear-gradient(transparent, rgba(0,0,0,0.9));
    }

    .explore-btn {
        opacity: 1;
        transform: translateY(0);
    }

    .cta-buttons {
        flex-direction: column;
    }
}
</style>

<script>
    let index = 0;
    const items = document.querySelectorAll('.carousel-item');
    const totalItems = items.length;
    const track = document.querySelector('.carousel-track');

    function showSlides() {
        items.forEach((item, idx) => {
            item.classList.remove('active');
        });
        index++;
        if (index > totalItems) { index = 1; }
        items[index - 1].classList.add('active');
        track.style.transform = `translateX(-${(index - 1) * 100 / totalItems}%)`;
        setTimeout(showSlides, 5000); // Change image every 5 seconds
    }

    function changeSlide(step) {
        index = (index + step + totalItems) % totalItems;
        items.forEach((item, idx) => {
            item.classList.remove('active');
        });
        items[index].classList.add('active');
        track.style.transform = `translateX(-${index * 100 / totalItems}%)`;
    }

    showSlides();
</script>

<?php include 'includes/footer.php'; ?>
