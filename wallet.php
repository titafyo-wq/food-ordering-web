<?php 
require 'config.php';

if(!isLoggedIn()) redirect('login.php');

$walletBalance = getUserWallet();
$discountRate = 10;
$message = "";
$messageType = "";

// LINK BANK ACCOUNT
if(isset($_POST['link_bank'])) {
    $_SESSION['linked_bank'] = [
        'bank_name' => $_POST['bank_name'],
        'account_number' => substr($_POST['account_number'], -4),
        'account_holder' => $_POST['account_holder']
    ];
    $message = "Bank linked successfully!";
    $messageType = "success";
}

// UNLINK BANK
if(isset($_GET['unlink'])) {
    unset($_SESSION['linked_bank']);
    $message = "Bank unlinked!";
    $messageType = "success";
}

// DEPOSIT MONEY - SIMPLE VERSION
if(isset($_POST['deposit_amount'])) {
    $amount = (float)$_POST['amount'];
    $account_number = $_POST['account_number'];
    
    if($amount <= 0) {
        $message = "Please enter valid amount!";
        $messageType = "error";
    } elseif($amount < 10) {
        $message = "Minimum deposit is 10 ETB!";
        $messageType = "error";
    } elseif(empty($account_number)) {
        $message = "Please enter your account number!";
        $messageType = "error";
    } else {
        // UPDATE BALANCE
        $update = $conn->prepare("UPDATE users SET wallet_balance = wallet_balance + ? WHERE id = ?");
        $update->execute([$amount, $_SESSION['user_id']]);
        
        // SAVE TRANSACTION
        $trans = $conn->prepare("INSERT INTO wallet_transactions (user_id, amount, type, reference) VALUES (?, ?, 'deposit', ?)");
        $trans->execute([$_SESSION['user_id'], $amount, "Bank deposit - Account: $account_number"]);
        
        $message = "✅ Deposited " . number_format($amount, 2) . " ETB successfully!";
        $messageType = "success";
        $walletBalance = getUserWallet(); // Refresh balance
    }
}

// WITHDRAW MONEY
if(isset($_POST['withdraw_amount'])) {
    $amount = (float)$_POST['amount'];
    $bank_account = $_POST['bank_account'];
    
    if($amount <= 0) {
        $message = "Please enter valid amount!";
        $messageType = "error";
    } elseif($amount > $walletBalance) {
        $message = "Insufficient balance!";
        $messageType = "error";
    } elseif($amount < 50) {
        $message = "Minimum withdrawal is 50 ETB!";
        $messageType = "error";
    } elseif(empty($bank_account)) {
        $message = "Please enter your bank account!";
        $messageType = "error";
    } else {
        $update = $conn->prepare("UPDATE users SET wallet_balance = wallet_balance - ? WHERE id = ?");
        $update->execute([$amount, $_SESSION['user_id']]);
        
        $trans = $conn->prepare("INSERT INTO wallet_transactions (user_id, amount, type, reference) VALUES (?, ?, 'withdraw', ?)");
        $trans->execute([$_SESSION['user_id'], -$amount, "Withdrawal to account: $bank_account"]);
        
        $message = "✅ Withdrawn " . number_format($amount, 2) . " ETB successfully!";
        $messageType = "success";
        $walletBalance = getUserWallet();
    }
}

// GET TRANSACTIONS
$transactions = $conn->prepare("SELECT * FROM wallet_transactions WHERE user_id = ? ORDER BY created_at DESC LIMIT 10");
$transactions->execute([$_SESSION['user_id']]);
$transactions = $transactions->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Wallet | GurshaGo</title>
    <link rel="stylesheet" href="css/global.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background: #0a0a0a; color: white; font-family: 'Poppins', sans-serif; }
        
        .navbar { display: flex; justify-content: space-between; align-items: center; padding: 20px 5%; background: rgba(0,0,0,0.95); border-bottom: 1px solid #333; flex-wrap: wrap; }
        .logo { font-size: 28px; font-weight: 700; color: #FFD700; }
        .nav-links { display: flex; gap: 25px; flex-wrap: wrap; }
        .nav-links a { color: white; text-decoration: none; }
        .nav-links a:hover, .nav-links a.active { color: #FFD700; }
        
        .container { max-width: 800px; margin: 0 auto; padding: 40px 20px; }
        
        .wallet-card { background: #1a1a1a; border-radius: 20px; padding: 30px; text-align: center; border: 1px solid #333; margin-bottom: 25px; }
        .balance { font-size: 3rem; color: #FFD700; font-weight: bold; }
        .highlight { color: #FFD700; }
        
        .btn-group { display: flex; gap: 15px; justify-content: center; margin: 20px 0; flex-wrap: wrap; }
        .btn { padding: 12px 24px; border-radius: 30px; font-weight: 600; cursor: pointer; border: none; transition: all 0.3s; text-decoration: none; display: inline-block; }
        .btn-primary { background: #FFD700; color: black; }
        .btn-primary:hover { background: #e6c200; transform: translateY(-2px); }
        .btn-outline { background: transparent; color: #FFD700; border: 2px solid #FFD700; }
        .btn-outline:hover { background: #FFD700; color: black; }
        
        .bank-card { background: #1a1a1a; border: 1px solid #333; border-radius: 15px; padding: 20px; margin-bottom: 20px; }
        .bank-card h4 { color: #FFD700; margin-bottom: 15px; }
        .bank-detail { display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #333; }
        .bank-label { color: #aaa; }
        .bank-value { color: white; }
        
        .form-panel { display: none; background: #111; padding: 20px; border-radius: 10px; margin-top: 20px; text-align: left; }
        .form-panel input { width: 100%; padding: 12px; margin-bottom: 15px; border-radius: 8px; border: 1px solid #444; background: #1a1a1a; color: white; }
        .form-panel button { width: 100%; }
        
        .transaction-list { background: #1a1a1a; border-radius: 15px; padding: 20px; margin-top: 20px; }
        .transaction-item { display: flex; justify-content: space-between; padding: 12px; border-bottom: 1px solid #333; flex-wrap: wrap; gap: 10px; }
        .deposit { color: #2ed573; }
        .withdraw { color: #ff4757; }
        
        .discount-badge { background: rgba(46, 213, 115, 0.2); border: 1px solid #2ed573; border-radius: 10px; padding: 15px; text-align: center; margin-bottom: 20px; }
        .discount-rate { font-size: 1.5rem; color: #2ed573; font-weight: bold; }
        
        .success-msg { background: rgba(46, 213, 115, 0.2); border-left: 3px solid #2ed573; padding: 12px; margin-bottom: 15px; color: #2ed573; border-radius: 5px; }
        .error-msg { background: rgba(255, 71, 87, 0.2); border-left: 3px solid #ff4757; padding: 12px; margin-bottom: 15px; color: #ff4757; border-radius: 5px; }
        
        .unlink-btn { background: #ff4757; color: white; border: none; padding: 5px 12px; border-radius: 5px; cursor: pointer; margin-top: 10px; }
        
        footer { text-align: center; padding: 20px; background: #1a1a1a; margin-top: 50px; color: #aaa; }
        
        @media (max-width: 768px) { .balance { font-size: 2rem; } }
    </style>
</head>
<body>

    <nav class="navbar">
        <div class="logo">🍽️ GurshaGo</div>
        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="menu.php">Menu</a>
            <a href="cart.php">Cart</a>
            <a href="wallet.php" class="active">💰 Wallet</a>
            <a href="logout.php">Logout</a>
        </div>
    </nav>

    <div class="container">
        <?php if($message): ?>
            <div class="<?php echo $messageType; ?>-msg"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <div class="discount-badge">
            <span class="discount-rate">🎉 <?php echo $discountRate; ?>% DISCOUNT</span>
            <p>Pay with wallet and get <strong><?php echo $discountRate; ?>% off</strong> on all orders!</p>
        </div>

        <div class="wallet-card">
            <h2>My <span class="highlight">Wallet</span></h2>
            <div class="balance"><?php echo number_format($walletBalance, 2); ?> ETB</div>
            
            <div class="btn-group">
                <button class="btn btn-primary" onclick="showPanel('deposit')">➕ Deposit</button>
                <button class="btn btn-outline" onclick="showPanel('withdraw')">➖ Withdraw</button>
                <button class="btn btn-outline" onclick="showPanel('link')">🔗 Link Bank</button>
            </div>
            
            <!-- DEPOSIT FORM -->
            <div id="deposit-panel" class="form-panel">
                <h3>💰 Deposit Money</h3>
                <form method="POST" action="wallet.php">
                    <input type="text" name="account_number" placeholder="Your Bank Account Number" required>
                    <input type="number" name="amount" placeholder="Amount (ETB)" step="1" min="10" required>
                    <button type="submit" name="deposit_amount" class="btn btn-primary">Confirm Deposit</button>
                </form>
            </div>
            
            <!-- WITHDRAW FORM -->
            <div id="withdraw-panel" class="form-panel">
                <h3>🏦 Withdraw Money</h3>
                <?php if(!isset($_SESSION['linked_bank'])): ?>
                    <p style="color:#ffc107; margin-bottom:15px;">⚠️ Please link a bank account first!</p>
                <?php endif; ?>
                <form method="POST" action="wallet.php">
                    <input type="text" name="bank_account" placeholder="Your Bank Account Number" required>
                    <input type="number" name="amount" placeholder="Amount (ETB)" step="1" min="50" max="<?php echo $walletBalance; ?>" required>
                    <button type="submit" name="withdraw_amount" class="btn btn-primary" <?php echo !isset($_SESSION['linked_bank']) ? 'disabled' : ''; ?>>Confirm Withdrawal</button>
                </form>
            </div>
            
            <!-- LINK BANK FORM -->
            <div id="link-panel" class="form-panel">
                <h3>🔗 Link Bank Account</h3>
                <form method="POST" action="wallet.php">
                    <input type="text" name="bank_name" placeholder="Bank Name" required>
                    <input type="text" name="account_number" placeholder="Account Number" required>
                    <input type="text" name="account_holder" placeholder="Account Holder Name" value="<?php echo $_SESSION['user_name']; ?>" required>
                    <button type="submit" name="link_bank" class="btn btn-primary">Link Bank</button>
                </form>
            </div>
        </div>

        <!-- Linked Bank Info -->
        <div class="bank-card">
            <h4>🏦 Linked Bank Account</h4>
            <?php if(isset($_SESSION['linked_bank'])): ?>
                <div class="bank-detail"><span class="bank-label">Bank:</span><span class="bank-value"><?php echo $_SESSION['linked_bank']['bank_name']; ?></span></div>
                <div class="bank-detail"><span class="bank-label">Account:</span><span class="bank-value">****<?php echo $_SESSION['linked_bank']['account_number']; ?></span></div>
                <div class="bank-detail"><span class="bank-label">Holder:</span><span class="bank-value"><?php echo $_SESSION['linked_bank']['account_holder']; ?></span></div>
                <a href="?unlink=1" onclick="return confirm('Unlink bank account?')" class="unlink-btn">Unlink Bank</a>
            <?php else: ?>
                <p style="color:#aaa;">No bank account linked. Click "Link Bank" above.</p>
            <?php endif; ?>
        </div>

        <!-- Transaction History -->
        <div class="transaction-list">
            <h3>📋 Transaction History</h3>
            <?php if(empty($transactions)): ?>
                <p style="text-align:center; color:#aaa; padding: 20px;">No transactions yet</p>
            <?php else: ?>
                <?php foreach($transactions as $trans): ?>
                    <div class="transaction-item">
                        <span><?php echo date('M d, H:i', strtotime($trans['created_at'])); ?></span>
                        <span class="<?php echo $trans['type']; ?>">
                            <?php echo $trans['type'] == 'deposit' ? '+' : ''; ?><?php echo number_format($trans['amount'], 2); ?> ETB
                        </span>
                        <span><?php echo $trans['reference']; ?></span>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
    
    <script>
        function showPanel(panelName) {
            document.getElementById('deposit-panel').style.display = 'none';
            document.getElementById('withdraw-panel').style.display = 'none';
            document.getElementById('link-panel').style.display = 'none';
            document.getElementById(panelName + '-panel').style.display = 'block';
        }
    </script>
    
    <footer><p>&copy; 2024 GurshaGo. All Rights Reserved.</p></footer>
</body>
</html>