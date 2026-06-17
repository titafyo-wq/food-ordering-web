<?php 
require 'config.php';

// Redirect to login if not logged in
if(!isLoggedIn()) {
    $_SESSION['cart_message'] = "Please login to view your cart!";
    header("Location: login.php");
    exit();
}

// Update quantity
if(isset($_POST['update_qty'])) {
    $cart_id = $_POST['cart_id'];
    $quantity = max(1, (int)$_POST['quantity']);
    $stmt = $conn->prepare("UPDATE cart SET quantity = ? WHERE id = ? AND user_id = ?");
    $stmt->execute([$quantity, $cart_id, $_SESSION['user_id']]);
    $_SESSION['cart_message'] = "Cart updated!";
    header("Location: cart.php");
    exit();
}

// Remove item
if(isset($_GET['remove'])) {
    $stmt = $conn->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
    $stmt->execute([$_GET['remove'], $_SESSION['user_id']]);
    $_SESSION['cart_message'] = "Item removed from cart!";
    header("Location: cart.php");
    exit();
}

// Clear entire cart
if(isset($_GET['clear'])) {
    $stmt = $conn->prepare("DELETE FROM cart WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $_SESSION['cart_message'] = "Cart cleared!";
    header("Location: cart.php");
    exit();
}

// Get cart items
$stmt = $conn->prepare("SELECT c.id as cart_id, c.quantity, m.* FROM cart c JOIN menu m ON c.menu_id = m.id WHERE c.user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$cartItems = $stmt->fetchAll();

$subtotal = 0;
foreach($cartItems as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}
$delivery = 50;
$total = $subtotal + $delivery;
$walletBalance = getUserWallet();
$discountRate = 10;
$discountAmount = ($total * $discountRate) / 100;
$walletTotal = $total - $discountAmount;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cart | GurshaGo</title>
    <link rel="stylesheet" href="css/global.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background: #0a0a0a; color: white; font-family: 'Poppins', sans-serif; }
        
        .navbar { display: flex; justify-content: space-between; align-items: center; padding: 20px 5%; background: rgba(0,0,0,0.95); border-bottom: 1px solid #333; flex-wrap: wrap; }
        .logo { font-size: 28px; font-weight: 700; color: #FFD700; }
        .nav-links { display: flex; gap: 25px; flex-wrap: wrap; }
        .nav-links a { color: white; text-decoration: none; }
        .nav-links a:hover, .nav-links a.active { color: #FFD700; }
        
        .container { max-width: 1200px; margin: 0 auto; padding: 40px 20px; }
        .cart-title { font-size: 2rem; margin-bottom: 30px; }
        .highlight { color: #FFD700; }
        
        .cart-container { display: flex; gap: 40px; flex-wrap: wrap; }
        .cart-items { flex: 2; }
        .cart-summary { flex: 1; background: #1a1a1a; padding: 25px; border-radius: 15px; border: 1px solid #333; position: sticky; top: 100px; height: fit-content; }
        
        .cart-item { display: flex; align-items: center; background: #1a1a1a; padding: 15px; border-radius: 12px; margin-bottom: 15px; border: 1px solid #333; gap: 15px; flex-wrap: wrap; }
        .cart-item-img { width: 80px; height: 80px; object-fit: cover; border-radius: 10px; }
        .cart-item-info { flex: 1; }
        .cart-item-name { font-size: 1.1rem; margin-bottom: 5px; }
        .cart-item-price { color: #FFD700; font-weight: bold; }
        
        .qty-form { display: flex; align-items: center; gap: 10px; }
        .qty-input { width: 60px; padding: 8px; border-radius: 8px; border: 1px solid #444; background: #111; color: white; text-align: center; }
        .update-btn { padding: 8px 15px; background: #FFD700; color: black; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; }
        .remove-btn { padding: 8px 15px; background: #ff4757; color: white; border: none; border-radius: 8px; cursor: pointer; text-decoration: none; display: inline-block; }
        
        .summary-row { display: flex; justify-content: space-between; margin-bottom: 15px; }
        .total { font-size: 1.3rem; color: #FFD700; font-weight: bold; }
        
        .wallet-info { background: rgba(46, 213, 115, 0.1); border: 1px solid #2ed573; border-radius: 10px; padding: 15px; margin: 20px 0; text-align: center; }
        .discount-badge { color: #2ed573; font-weight: bold; }
        
        .btn { padding: 12px 24px; border-radius: 30px; font-weight: 600; cursor: pointer; border: none; transition: all 0.3s; text-decoration: none; display: inline-block; text-align: center; }
        .btn-primary { background: #FFD700; color: black; }
        .btn-primary:hover { background: #e6c200; transform: translateY(-2px); }
        .btn-outline { background: transparent; color: #FFD700; border: 2px solid #FFD700; }
        .btn-outline:hover { background: #FFD700; color: black; }
        .btn-danger { background: #ff4757; color: white; }
        
        .w-100 { width: 100%; }
        .mt-20 { margin-top: 20px; }
        .text-center { text-align: center; }
        
        .empty-cart { text-align: center; padding: 60px; background: #1a1a1a; border-radius: 15px; }
        .empty-cart .icon { font-size: 4rem; margin-bottom: 20px; }
        .empty-cart a { color: #FFD700; }
        
        .cart-message { position: fixed; top: 20px; right: 20px; background: #2ed573; color: black; padding: 12px 20px; border-radius: 10px; z-index: 1000; animation: slideIn 0.3s, fadeOut 3s 2s forwards; }
        @keyframes slideIn { from { transform: translateX(100%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
        @keyframes fadeOut { to { opacity: 0; visibility: hidden; } }
        
        .clear-cart { margin-top: 20px; text-align: center; }
        
        footer { text-align: center; padding: 20px; background: #1a1a1a; margin-top: 50px; color: #aaa; }
        
        @media (max-width: 768px) {
            .cart-container { flex-direction: column; }
            .cart-summary { position: static; }
            .cart-item { flex-direction: column; text-align: center; }
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <div class="logo">🍽️ GurshaGo</div>
        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="menu.php">Menu</a>
            <a href="cart.php" class="active">Cart</a>
            <a href="wallet.php">💰 Wallet (<?php echo number_format($walletBalance, 2); ?> ETB)</a>
            <a href="logout.php">Logout (<?php echo $_SESSION['user_name']; ?>)</a>
        </div>
    </nav>

    <div class="container">
        <h2 class="cart-title">Your <span class="highlight">Shopping Cart</span></h2>
        
        <?php if(isset($_SESSION['cart_message'])): ?>
            <div class="cart-message"><?php echo $_SESSION['cart_message']; unset($_SESSION['cart_message']); ?></div>
        <?php endif; ?>
        
        <?php if(empty($cartItems)): ?>
            <div class="empty-cart">
                <div class="icon">🛒</div>
                <h3>Your cart is empty</h3>
                <p>Looks like you haven't added any items to your cart yet.</p>
                <a href="menu.php" class="btn btn-primary" style="margin-top: 20px;">Browse Menu</a>
            </div>
        <?php else: ?>
            <div class="cart-container">
                <div class="cart-items">
                    <?php foreach($cartItems as $item): ?>
                        <div class="cart-item">
                            <img src="<?php echo $item['img']; ?>" class="cart-item-img" onerror="this.src='https://via.placeholder.com/80'">
                            <div class="cart-item-info">
                                <h4 class="cart-item-name"><?php echo htmlspecialchars($item['name']); ?></h4>
                                <div class="cart-item-price"><?php echo number_format($item['price'], 2); ?> ETB</div>
                            </div>
                            <form method="POST" class="qty-form">
                                <input type="hidden" name="cart_id" value="<?php echo $item['cart_id']; ?>">
                                <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" min="1" class="qty-input">
                                <button type="submit" name="update_qty" class="update-btn">Update</button>
                            </form>
                            <a href="?remove=<?php echo $item['cart_id']; ?>" class="remove-btn" onclick="return confirm('Remove this item?')">Remove</a>
                        </div>
                    <?php endforeach; ?>
                    
                    <div class="clear-cart">
                        <a href="?clear=1" class="btn btn-danger" onclick="return confirm('Clear entire cart?')">Clear Cart</a>
                    </div>
                </div>
                
                <div class="cart-summary">
                    <h3>Order Summary</h3>
                    <div class="summary-row">
                        <span>Subtotal:</span>
                        <span><?php echo number_format($subtotal, 2); ?> ETB</span>
                    </div>
                    <div class="summary-row">
                        <span>Delivery Fee:</span>
                        <span><?php echo number_format($delivery, 2); ?> ETB</span>
                    </div>
                    <hr style="border-color: #333; margin: 15px 0;">
                    <div class="summary-row total">
                        <span>Total:</span>
                        <span><?php echo number_format($total, 2); ?> ETB</span>
                    </div>
                    
                    <?php if($walletBalance >= $total): ?>
                        <div class="wallet-info">
                            💰 <strong>Pay with Wallet & Save!</strong><br>
                            <span class="discount-badge">🎉 <?php echo $discountRate; ?>% DISCOUNT</span><br>
                            Pay only <strong><?php echo number_format($walletTotal, 2); ?> ETB</strong> instead of <?php echo number_format($total, 2); ?> ETB<br>
                            <small>(Save <?php echo number_format($discountAmount, 2); ?> ETB)</small>
                        </div>
                    <?php else: ?>
                        <div class="wallet-info" style="border-color: #ffc107;">
                            💰 <strong>Wallet Balance: <?php echo number_format($walletBalance, 2); ?> ETB</strong><br>
                            <small>Add <?php echo number_format($total - $walletBalance, 2); ?> ETB more to get <?php echo $discountRate; ?>% discount!</small><br>
                            <a href="wallet.php" class="btn btn-outline" style="margin-top:10px; padding:8px 15px;">➕ Add Money to Wallet</a>
                        </div>
                    <?php endif; ?>
                    
                    <a href="checkout.php" class="btn btn-primary w-100 mt-20">Proceed to Checkout →</a>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <footer>
        <p>&copy; 2024 GurshaGo. All Rights Reserved.</p>
    </footer>

</body>
</html>