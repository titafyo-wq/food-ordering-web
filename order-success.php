<?php require 'config.php';

if(!isLoggedIn()) redirect('index.php');

$orderId = $_SESSION['last_order_id'] ?? null;
$orderTotal = $_SESSION['last_order_total'] ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Success | GurshaGo</title>
    <link rel="stylesheet" href="css/global.css">
    <link rel="stylesheet" href="css/order-success.css">
    <style>
        .success-container {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 70vh;
            padding: 40px;
        }
        .success-card {
            background: var(--card-bg);
            padding: 50px;
            border-radius: 20px;
            text-align: center;
            max-width: 500px;
            border: 1px solid #333;
        }
        .success-icon {
            font-size: 4rem;
            background: #2ed573;
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }
        .order-details {
            background: #111;
            padding: 20px;
            border-radius: 10px;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="logo">🍽️ GurshaGo</div>
        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="menu.php">Menu</a>
            <a href="cart.php">Cart</a>
            <a href="wallet.php">Wallet</a>
            <a href="logout.php">Logout</a>
        </div>
    </nav>

    <div class="success-container">
        <div class="success-card">
            <div class="success-icon">✓</div>
            <h2>Order <span class="highlight">Successful!</span></h2>
            <p>Thank you for choosing GurshaGo. Your food is being prepared.</p>
            
            <div class="order-details">
                <?php if($orderId): ?>
                    <p><strong>Order ID:</strong> <?php echo $orderId; ?></p>
                <?php endif; ?>
                <?php if($orderTotal): ?>
                    <p><strong>Amount Paid:</strong> <span class="highlight"><?php echo number_format($orderTotal, 2); ?> ETB</span></p>
                <?php endif; ?>
                <p><strong>Status:</strong> <span style="color:#2ed573;">Pending Delivery</span></p>
            </div>
            
            <a href="menu.php" class="btn btn-primary">Order More Food</a>
            <a href="index.php" class="btn btn-outline" style="margin-left: 10px;">Back to Home</a>
        </div>
    </div>

    <footer><p>&copy; 2026 GurshaGo</p></footer>
</body>
</html>