<?php 
require 'config.php'; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GurshaGo | Ethiopian Food Delivery</title>
    <link rel="stylesheet" href="css/global.css">
    <link rel="stylesheet" href="css/index.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=PT+Serif:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">
    <style>
        /* Additional styles to match your screenshot */
        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .flag {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            object-fit: cover;
        }
        .logo h1 {
            font-size: 28px;
            margin: 0;
        }
        .cart-icon {
            position: relative;
            text-decoration: none;
            color: white;
        }
        .cart-count {
            position: absolute;
            top: -10px;
            right: -15px;
            background: var(--primary-color);
            color: black;
            border-radius: 50%;
            padding: 2px 8px;
            font-size: 12px;
            font-weight: bold;
        }
        .nav-links {
            display: flex;
            align-items: center;
            gap: 25px;
            list-style: none;
            margin: 0;
            padding: 0;
        }
        .nav-links a {
            text-decoration: none;
            color: white;
            transition: color 0.3s;
        }
        .nav-links a:hover {
            color: var(--primary-color);
        }
        .hero {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 100px 5%;
            min-height: 80vh;
            position: relative;
            overflow: hidden;
        }
        .hero::before {
            content: "";
            position: absolute;
            inset: 0;
            background-image: url("https://i.pinimg.com/736x/d3/29/ef/d329ef147c001b9552c6525316a667c6.jpg");
            background-repeat: no-repeat;
            background-size: cover;
            background-position: center;
            filter: blur(5px);
            transform: scale(1.05);
            z-index: -1;
        }
        .hero-content {
            flex: 1;
            max-width: 800px;
            position: relative;
            z-index: 1;
        }
        .hero-content h1 {
            font-size: 4rem;
            line-height: 1.2;
            margin-bottom: 20px;
            font-family: "PT Serif", serif;
        }
        .highlight {
            color: var(--primary-color);
        }
        .hero-content p {
            font-size: 1.1rem;
            color: var(--text-muted);
            margin-bottom: 40px;
        }
        .hero-buttons {
            display: flex;
            gap: 20px;
        }
        .hero-image {
            flex: 1;
            display: flex;
            justify-content: flex-end;
            position: relative;
            z-index: 1;
        }
        footer {
            text-align: center;
            padding: 20px;
            background-color: var(--card-bg);
            margin-top: 0;
            color: var(--text-muted);
        }
        @media (max-width: 992px) {
            .hero {
                flex-direction: column;
                text-align: center;
            }
            .hero-content h1 {
                font-size: 2.5rem;
            }
            .hero-buttons {
                justify-content: center;
            }
            .hero-image {
                margin-top: 30px;
                justify-content: center;
            }
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar">
        <div class="logo">
            <img class="flag" src="https://upload.wikimedia.org/wikipedia/commons/thumb/7/71/Flag_of_Ethiopia.svg/40px-Flag_of_Ethiopia.svg.png" alt="Ethiopian Flag">
            <h1>GurshaGo</h1>
        </div>
      
        <ul class="nav-links">
            <li><a href="index.php" style="color: var(--primary-color)">Home</a></li>
            <li><a href="menu.php">Menu</a></li>
            <li><a href="event-menu.php">Events</a></li>
            <li><a href="about.php">About</a></li>
            <li><a href="contact.php">Contact</a></li>
            
            <?php if(isLoggedIn()): ?>
                <li><a href="logout.php">Logout (<?php echo $_SESSION['user_name']; ?>)</a></li>
            <?php else: ?>
                <li><a href="login.php">Login</a></li>
                <li><a href="register.php">Register</a></li>
            <?php endif; ?>
            
            <li><a href="admin/login.php">Admin</a></li>
            
            <li>
                <a href="cart.php" class="cart-icon">
                    🛒 Cart <span class="cart-count" id="cart-count"><?php echo getCartCount(); ?></span>
                </a>
            </li>
        </ul>
    </nav>

    <!-- Hero Section Only -->
    <section class="hero">
        <div class="hero-content">
            <h1>Delicious Food, Delivered Across <span class="highlight">Ethiopia</span></h1>
            <p>Experience the rich taste of authentic Ethiopian cuisine and fast foods delivered right to your doorstep. Fast, fresh, and flavorful.</p>
            <div class="hero-buttons">
                <a href="menu.php" class="btn btn-primary">Order Now</a>
                <a href="menu.php" class="btn btn-outline">View Menu</a>
            </div>
        </div>
        <div class="hero-image">
            <!-- Hero image via CSS background -->
        </div>
    </section>

    <footer>
        <p>&copy; 2024 GurshaGo. All Rights Reserved.</p>
    </footer>

</body>
</html>