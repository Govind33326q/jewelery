<?php include 'includes/header.php'; ?>

<div class="about-container">
    <div class="hero-section">
        <h1>About GemAura</h1>
        <p>Crafting Dreams into Reality Since 1995</p>
    </div>

    <div class="about-content">
        <div class="story-section">
            <h2>Our Story</h2>
            <p>GemAura combines tradition with innovation, creating stunning pieces that reflect our commitment to quality and craftsmanship. From humble beginnings as a family jeweler to becoming a trusted name in luxury jewelry, our journey is defined by passion, expertise, and unwavering dedication to bringing your jewelry dreams to life.</p>
            <img src="assets\gemaura store images (2).jpg" alt="Our Story">
        </div>

        <div class="values-section">
            <h2>Our Values</h2>
            <div class="values-grid">
                <div class="value-card">
                    <i class="fas fa-gem"></i>
                    <h3>Quality</h3>
                    <p>We use only the finest materials and maintain strict quality control standards.</p>
                </div>
                <div class="value-card">
                    <i class="fas fa-heart"></i>
                    <h3>Passion</h3>
                    <p>Every piece is crafted with love and attention to detail.</p>
                </div>
                <div class="value-card">
                    <i class="fas fa-certificate"></i>
                    <h3>Trust</h3>
                    <p>We believe in complete transparency and authentic certification.</p>
                </div>
                <div class="value-card">
                    <i class="fas fa-handshake"></i>
                    <h3>Service</h3>
                    <p>Customer satisfaction is at the heart of everything we do.</p>
                </div>
            </div>
        </div>

        <div class="craftmanship-section">
            <h2>Our Craftsmanship</h2>
            <div class="craft-content">
                <div class="craft-text">
                    <p>Each piece of jewelry at GemAura is meticulously crafted by skilled artisans who combine traditional techniques with modern innovation. Our workshops maintain the highest standards of quality and precision.</p>
                    <ul>
                        <li>Traditional hand-crafting methods</li>
                        <li>Modern technology integration</li>
                        <li>Rigorous quality control</li>
                        <li>Sustainable practices</li>
                    </ul>
                </div>
                <img src="assets\jewelery making.jpg" alt="Our Craftsmanship">
            </div>
        </div>
    </div>
</div>

<style>
.about-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

.hero-section {
    text-align: center;
    padding: 60px 20px;
    background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('assets/images/about-hero.jpg');
    background-size: cover;
    background-position: center;
    color: #fff;
    border-radius: 15px;
    margin-bottom: 50px;
}

.hero-section h1 {
    font-size: 3em;
    margin-bottom: 20px;
    font-family: 'Playfair Display', serif;
}

.hero-section p {
    font-size: 1.2em;
    color: #d4af37;
}

.about-content {
    display: flex;
    flex-direction: column;
    gap: 50px;
}

.story-section, .craftmanship-section {
    display: flex;
    flex-direction: column;
    gap: 30px;
}

.story-section h2, .values-section h2, .craftmanship-section h2 {
    color: #333;
    font-size: 2em;
    text-align: center;
    margin-bottom: 30px;
    font-family: 'Playfair Display', serif;
}

.story-section img, .craftmanship-section img {
    width: 100%;
    border-radius: 15px;
    box-shadow: 0 10px 20px rgba(0,0,0,0.1);
}

.values-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 30px;
    padding: 20px 0;
}

.value-card {
    text-align: center;
    padding: 30px;
    background: #fff;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    transition: transform 0.3s ease;
}

.value-card:hover {
    transform: translateY(-10px);
}

.value-card i {
    font-size: 2.5em;
    color: #d4af37;
    margin-bottom: 20px;
}

.value-card h3 {
    color: #333;
    margin-bottom: 15px;
    font-family: 'Playfair Display', serif;
}

.craft-content {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 30px;
    align-items: center;
}

.craft-text ul {
    list-style: none;
    padding: 0;
    margin-top: 20px;
}

.craft-text ul li {
    margin-bottom: 10px;
    padding-left: 25px;
    position: relative;
}

.craft-text ul li:before {
    content: '✦';
    position: absolute;
    left: 0;
    color: #d4af37;
}

@media (max-width: 768px) {
    .craft-content {
        grid-template-columns: 1fr;
    }
    
    .hero-section {
        padding: 40px 20px;
    }
    
    .hero-section h1 {
        font-size: 2em;
    }
}
</style>

<?php include 'includes/footer.php'; ?>
