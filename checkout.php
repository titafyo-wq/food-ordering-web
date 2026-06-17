<?php 
require 'config.php';

if(!isLoggedIn()) {
    redirect('login.php');
}

// Get cart items
$stmt = $conn->prepare("SELECT c.quantity, m.* FROM cart c JOIN menu m ON c.menu_id = m.id WHERE c.user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$cartItems = $stmt->fetchAll();

if(empty($cartItems)) {
    redirect('cart.php');
}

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

// Process order
$error = null;

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = htmlspecialchars(trim($_POST['name']));
    $phone = htmlspecialchars(trim($_POST['phone']));
    $address = htmlspecialchars(trim($_POST['address']));
    $payment = $_POST['payment'];
    $orderId = 'ORD' . time() . rand(100, 999);
    
    // For wallet payment, check bank account
    if($payment == 'wallet') {
        $bank_account = htmlspecialchars(trim($_POST['bank_account'] ?? ''));
        if(empty($bank_account)) {
            $error = "Please enter your bank account number!";
        } elseif($walletBalance < $walletTotal) {
            $error = "Insufficient wallet balance! Your balance: " . number_format($walletBalance, 2) . " ETB, Need: " . number_format($walletTotal, 2) . " ETB";
        }
    }
    
    if(!$error) {
        try {
            $conn->beginTransaction();
            
            $finalTotal = ($payment == 'wallet') ? $walletTotal : $total;
            
            if($payment == 'wallet') {
                // Deduct from wallet
                $stmt = $conn->prepare("UPDATE users SET wallet_balance = wallet_balance - ? WHERE id = ?");
                $stmt->execute([$walletTotal, $_SESSION['user_id']]);
                
                // Record wallet transaction - FIXED: Use reference instead of bank_account if column doesn't exist
                $bankInfo = "Wallet payment for order " . $orderId . " - Bank: " . ($_POST['bank_account'] ?? 'N/A');
                
                // Try to insert with bank_account column, if fails use reference
                try {
                    $transStmt = $conn->prepare("INSERT INTO wallet_transactions (user_id, amount, type, bank_account, status) VALUES (?, ?, 'payment', ?, 'completed')");
                    $transStmt->execute([$_SESSION['user_id'], -$finalTotal, $bankInfo]);
                } catch(PDOException $e) {
                    // If bank_account column doesn't exist, use reference instead
                    $transStmt = $conn->prepare("INSERT INTO wallet_transactions (user_id, amount, type, reference, status) VALUES (?, ?, 'payment', ?, 'completed')");
                    $transStmt->execute([$_SESSION['user_id'], -$finalTotal, $bankInfo]);
                }
            }
            
            // Save order
            $itemsJson = json_encode($cartItems);
            $orderStmt = $conn->prepare("INSERT INTO orders (id, user_id, customer_name, phone, address, items, total, payment_method, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Pending')");
            $orderStmt->execute([$orderId, $_SESSION['user_id'], $name, $phone, $address, $itemsJson, $finalTotal, $payment]);
            
            // Clear cart
            $clearStmt = $conn->prepare("DELETE FROM cart WHERE user_id = ?");
            $clearStmt->execute([$_SESSION['user_id']]);
            
            $conn->commit();
            
            $_SESSION['last_order_id'] = $orderId;
            $_SESSION['last_order_total'] = $finalTotal;
            
            header("Location: order-success.php");
            exit();
            
        } catch(Exception $e) {
            $conn->rollBack();
            $error = "Order failed: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Checkout | GurshaGo</title>
    <link rel="stylesheet" href="css/global.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background: #0a0a0a; color: white; font-family: 'Poppins', sans-serif; }
        
        .navbar { display: flex; justify-content: space-between; align-items: center; padding: 20px 5%; background: rgba(0,0,0,0.95); border-bottom: 1px solid #333; flex-wrap: wrap; }
        .logo { font-size: 28px; font-weight: 700; color: #FFD700; }
        .nav-links { display: flex; gap: 25px; flex-wrap: wrap; }
        .nav-links a { color: white; text-decoration: none; }
        .nav-links a:hover { color: #FFD700; }
        
        .checkout-container { display: flex; gap: 40px; max-width: 1200px; margin: 40px auto; padding: 0 20px; flex-wrap: wrap; }
        .checkout-form { flex: 2; background: #1a1a1a; padding: 30px; border-radius: 15px; border: 1px solid #333; }
        .order-summary { flex: 1; background: #1a1a1a; padding: 30px; border-radius: 15px; border: 1px solid #333; position: sticky; top: 100px; height: fit-content; }
        
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; color: #aaa; }
        .form-group input, .form-group textarea, .form-group select { width: 100%; padding: 12px; border-radius: 8px; border: 1px solid #444; background: #111; color: white; }
        
        .payment-option { display: flex; align-items: center; gap: 15px; padding: 15px; border: 1px solid #333; border-radius: 10px; margin-bottom: 10px; cursor: pointer; transition: all 0.3s; }
        .payment-option:hover { border-color: #FFD700; }
        .payment-option.selected { border-color: #FFD700; background: rgba(255, 215, 0, 0.05); }
        .payment-option input { width: auto; margin: 0; }
        
        .bank-details { display: none; margin-top: 15px; padding: 15px; background: #111; border-radius: 8px; }
        .bank-details.show { display: block; }
        
        .discount-box { background: rgba(46, 213, 115, 0.1); padding: 12px; border-radius: 8px; margin-bottom: 15px; text-align: center; }
        .wallet-balance { color: #FFD700; font-weight: bold; }
        .error-msg { background: rgba(255, 71, 87, 0.1); border-left: 3px solid #ff4757; padding: 12px; margin-bottom: 20px; color: #ff4757; }
        
        .btn { padding: 12px 24px; border-radius: 30px; font-weight: 600; cursor: pointer; border: none; transition: all 0.3s; }
        .btn-primary { background: #FFD700; color: black; width: 100%; }
        .btn-primary:hover { background: #e6c200; transform: translateY(-2px); }
        
        .highlight { color: #FFD700; }
        .summary-row { display: flex; justify-content: space-between; margin-bottom: 15px; }
        .total { font-size: 1.2rem; font-weight: bold; color: #FFD700; }
        
        footer { text-align: center; padding: 20px; background: #1a1a1a; margin-top: 50px; color: #aaa; }
        
        @media (max-width: 768px) { .checkout-container { flex-direction: column; } .order-summary { position: static; } }
    </style>
</head>
<body>

    <nav class="navbar">
        <div class="logo">🍽️ GurshaGo</div>
        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="menu.php">Menu</a>
            <a href="cart.php">Cart</a>
            <a href="wallet.php">💰 Wallet (<?php echo number_format($walletBalance, 2); ?> ETB)</a>
            <a href="logout.php">Logout</a>
        </div>
    </nav>

    <div class="checkout-container">
        <div class="checkout-form">
            <h2>Checkout <span class="highlight">Details</span></h2>
            
            <?php if(isset($error)): ?>
                <div class="error-msg">⚠️ <?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST" id="checkoutForm">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="name" value="<?php echo $_SESSION['user_name']; ?>" required>
                </div>
                <div class="form-group">
                    <label>Phone Number</label>
                    <input type="tel" name="phone" placeholder="0911XXXXXX" required>
                </div>
                <div class="form-group">
                    <label>Delivery Address</label>
                    <textarea name="address" rows="3" placeholder="Enter your full address" required></textarea>
                </div>
                
                <h3 style="margin: 20px 0 15px;">Payment Method</h3>
                
                <!-- Cash on Delivery -->
                <div class="payment-option" onclick="selectPayment('cash')">
                    <input type="radio" name="payment" value="cash" id="cash" checked>
                    <label for="cash" style="flex:1; cursor:pointer;">💰 Cash on Delivery</label>
                </div>
                
                <!-- Wallet Payment -->
                <div class="payment-option" onclick="selectPayment('wallet')">
                    <input type="radio" name="payment" value="wallet" id="wallet">
                    <label for="wallet" style="flex:1; cursor:pointer;">
                        💳 Pay with Wallet 
                        <?php if($walletBalance >= $walletTotal): ?>
                            <span style="background:rgba(46,213,115,0.2); padding:2px 8px; border-radius:20px; font-size:0.7rem; margin-left:10px;">
                                🎉 Save <?php echo number_format($discountAmount, 2); ?> ETB
                            </span>
                        <?php endif; ?>
                    </label>
                </div>
                
                <!-- Bank Account Details -->
                <div id="bankDetails" class="bank-details">
                    <div class="discount-box">
                        💳 <strong>Wallet Balance:</strong> <?php echo number_format($walletBalance, 2); ?> ETB<br>
                        <?php if($walletBalance >= $walletTotal): ?>
                            ✅ You have enough balance! Total to pay: <strong class="wallet-balance"><?php echo number_format($walletTotal, 2); ?> ETB</strong>
                            <br><small>(Original: <?php echo number_format($total, 2); ?> ETB - Save <?php echo number_format($discountAmount, 2); ?> ETB)</small>
                        <?php else: ?>
                            ⚠️ Insufficient balance! Need <strong><?php echo number_format($walletTotal - $walletBalance, 2); ?> ETB</strong> more.
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group">
                        <label>Bank Account Number (for transaction record)</label>
                        <input type="text" name="bank_account" id="bank_account" placeholder="Enter your bank account number">
                        <small style="color: #aaa;">Required for wallet payment verification</small>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary" id="placeOrderBtn" style="margin-top:20px;">
                    Place Order
                </button>
            </form>
        </div>
        
        <div class="order-summary">
            <h3>Order Summary</h3>
            
            <div style="max-height: 300px; overflow-y: auto; margin-bottom: 20px;">
                <?php foreach($cartItems as $item): ?>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 10px; padding: 5px 0; border-bottom: 1px solid #333;">
                        <span><?php echo $item['quantity']; ?>x <?php echo htmlspecialchars($item['name']); ?></span>
                        <span><?php echo number_format($item['price'] * $item['quantity'], 2); ?> ETB</span>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <div style="border-top: 1px solid #333; padding-top: 15px;">
                <div class="summary-row">
                    <span>Subtotal:</span>
                    <span><?php echo number_format($subtotal, 2); ?> ETB</span>
                </div>
                <div class="summary-row">
                    <span>Delivery Fee:</span>
                    <span><?php echo number_format($delivery, 2); ?> ETB</span>
                </div>
                <div class="summary-row total">
                    <span>Total:</span>
                    <span><?php echo number_format($total, 2); ?> ETB</span>
                </div>
                
                <div id="walletSummary" style="display: none; background: rgba(46, 213, 115, 0.1); padding: 12px; border-radius: 8px; margin-top: 15px;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 5px;">
                        <span>💰 Wallet Discount (10%):</span>
                        <span style="color: #2ed573;">- <?php echo number_format($discountAmount, 2); ?> ETB</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; font-size: 1.1rem;">
                        <span><strong>Amount to Pay:</strong></span>
                        <span><strong class="wallet-balance"><?php echo number_format($walletTotal, 2); ?> ETB</strong></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer><p>&copy; 2024 GurshaGo. All Rights Reserved.</p></footer>

    <script>
        function selectPayment(type) {
            const cashRadio = document.getElementById('cash');
            const walletRadio = document.getElementById('wallet');
            const bankDetails = document.getElementById('bankDetails');
            const walletSummary = document.getElementById('walletSummary');
            const placeOrderBtn = document.getElementById('placeOrderBtn');
            
            if(type === 'cash') {
                cashRadio.checked = true;
                bankDetails.classList.remove('show');
                walletSummary.style.display = 'none';
                placeOrderBtn.innerHTML = 'Place Order (Cash on Delivery)';
            } else {
                walletRadio.checked = true;
                bankDetails.classList.add('show');
                walletSummary.style.display = 'block';
                placeOrderBtn.innerHTML = 'Place Order (Pay with Wallet)';
            }
        }
        
        // Check which payment is selected on page load
        document.addEventListener('DOMContentLoaded', function() {
            const walletRadio = document.getElementById('wallet');
            if(walletRadio && walletRadio.checked) {
                selectPayment('wallet');
            } else {
                selectPayment('cash');
            }
        });
    </script>
</body>
</html>