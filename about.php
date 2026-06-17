<?php 
require 'config.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | GurshaGo</title>
<link rel="stylesheet" href="css/global.css">
    <link rel="stylesheet" href="css/about.css"></head>
<body>

    <nav class="navbar">
        <div class="logo">🍽️ GurshaGo</div>
        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="menu.php">Menu</a>
            <a href="event-menu.php">Events</a>
            <a href="about.php" class="active">About</a>
            <a href="contact.php">Contact</a>
            <a href="cart.php">🛒 Cart <?php if(getCartCount()>0) echo '<span class="cart-count">'.getCartCount().'</span>'; ?></a>
            <?php if(isLoggedIn()): ?>
                <a href="wallet.php">💰 Wallet</a>
                <a href="logout.php">Logout (<?php echo $_SESSION['user_name']; ?>)</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="register.php">Register</a>
            <?php endif; ?>
        </div>
    </nav>

    <div class="about-container">
        <!-- Hero Section -->
        <div class="about-hero">
            <h2>The Story Behind <span class="highlight">GurshaGo</span></h2>
            <p>Born from a deep love for Ethiopian culture and cuisine, GurshaGo was created to bridge the gap between authentic traditional food and modern convenience. "Gursha" means the act of feeding someone with your hands—a symbol of love, respect, and community in Ethiopia. We bring that exact feeling straight to your door.</p>
        </div>

        <!-- Mission & Vision -->
        <div class="values-grid">
            <div class="value-card">
                <div class="icon">🎯</div>
                <h3>Our Mission</h3>
                <p>To deliver authentic Ethiopian cuisine with love, speed, and excellence, making traditional food accessible to everyone, anywhere in the city.</p>
            </div>
            <div class="value-card">
                <div class="icon">👁️</div>
                <h3>Our Vision</h3>
                <p>To become Ethiopia's most loved food delivery platform, celebrating our rich culinary heritage while embracing modern technology.</p>
            </div>
        </div>

        <!-- Values Section -->
        <h2 style="text-align: center; margin: 60px 0 30px;">Our <span class="highlight">Core Values</span></h2>
        <div class="values-grid">
            <div class="value-card">
                <div class="icon">🍲</div>
                <h3>Authentic Taste</h3>
                <p>Our meals are prepared by expert local chefs using spices sourced directly from Ethiopian markets. Every recipe is traditional and true to its origins.</p>
            </div>
            <div class="value-card">
                <div class="icon">🚀</div>
                <h3>Fast Delivery</h3>
                <p>We ensure that your food arrives hot and fresh, with our dedicated delivery riders navigating the city efficiently and quickly.</p>
            </div>
            <div class="value-card">
                <div class="icon">🤝</div>
                <h3>Community First</h3>
                <p>Every order supports local farmers, cooks, and delivery partners. We believe in growing together with our community.</p>
            </div>
            <div class="value-card">
                <div class="icon">💚</div>
                <h3>Quality Guarantee</h3>
                <p>We use only fresh ingredients and maintain the highest hygiene standards in every meal we prepare.</p>
            </div>
            <div class="value-card">
                <div class="icon">💰</div>
                <h3>Fair Prices</h3>
                <p>Great food shouldn't break the bank. We offer competitive prices without compromising on quality.</p>
            </div>
            <div class="value-card">
                <div class="icon">🌍</div>
                <h3>Cultural Pride</h3>
                <p>We celebrate Ethiopian heritage through food, sharing our rich culinary traditions with the world.</p>
            </div>
        </div>

        <!-- Team Section -->
        <h2 style="text-align: center; margin: 60px 0 30px;">Meet Our <span class="highlight">Team</span></h2>
        <div class="values-grid">
            <div class="value-card">
                <div class="icon">👨‍🍳</div>
                <h3>Master Chefs</h3>
                <p>Our experienced chefs bring decades of traditional cooking expertise to every dish.</p>
            </div>
            <div class="value-card">
                <div class="icon">🛵</div>
                <h3>Delivery Riders</h3>
                <p>Dedicated riders ensuring your food arrives hot and on time.</p>
            </div>
            <div class="value-card">
                <div class="icon">💻</div>
                <h3>Support Team</h3>
                <p>24/7 customer support ready to assist you with any questions.</p>
            </div>
        </div>
    </div>

    <footer>
        <p>&copy; 2026 GurshaGo. All Rights Reserved.</p>
    </footer>

</body>
</html>