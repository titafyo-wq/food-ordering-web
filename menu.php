<?php 
require 'config.php';

// Pagination settings
$items_per_page = 3;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$category = isset($_GET['category']) ? $_GET['category'] : 'all';
$offset = ($page - 1) * $items_per_page;

// Get total count and items based on category
if($category == 'all') {
    $count_stmt = $conn->prepare("SELECT COUNT(*) as total FROM menu");
    $count_stmt->execute();
    $total_items = $count_stmt->fetch()['total'];
    
    $stmt = $conn->prepare("SELECT * FROM menu LIMIT :limit OFFSET :offset");
    $stmt->bindParam(':limit', $items_per_page, PDO::PARAM_INT);
    $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
} else {
    $count_stmt = $conn->prepare("SELECT COUNT(*) as total FROM menu WHERE category = :category");
    $count_stmt->bindParam(':category', $category);
    $count_stmt->execute();
    $total_items = $count_stmt->fetch()['total'];
    
    $stmt = $conn->prepare("SELECT * FROM menu WHERE category = :category LIMIT :limit OFFSET :offset");
    $stmt->bindParam(':category', $category);
    $stmt->bindParam(':limit', $items_per_page, PDO::PARAM_INT);
    $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
}

$menu_items = $stmt->fetchAll();
$total_pages = ceil($total_items / $items_per_page);

// ========== FIXED ADD TO CART HANDLER ==========
if(isset($_GET['add_to_cart'])) {
    $menu_id = (int)$_GET['add_to_cart'];
    
    // FIRST: Check if user is logged in
    if(!isset($_SESSION['user_id'])) {
        $_SESSION['cart_message'] = "⚠️ Please login to add items to cart!";
        header("Location: login.php");
        exit();
    }
    
    // SECOND: Verify that the user actually exists in database
    $verify_user = $conn->prepare("SELECT id FROM users WHERE id = ?");
    $verify_user->execute([$_SESSION['user_id']]);
    if(!$verify_user->fetch()) {
        // User doesn't exist in database - destroy session and redirect to login
        session_destroy();
        $_SESSION['cart_message'] = "⚠️ Session expired. Please login again!";
        header("Location: login.php");
        exit();
    }
    
    // Check if item already in cart
    $check_stmt = $conn->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND menu_id = ?");
    $check_stmt->execute([$_SESSION['user_id'], $menu_id]);
    
    if($existing = $check_stmt->fetch()) {
        // Update quantity
        $update_stmt = $conn->prepare("UPDATE cart SET quantity = quantity + 1 WHERE id = ?");
        $update_stmt->execute([$existing['id']]);
        $_SESSION['cart_message'] = "✓ Item quantity updated!";
    } else {
        // Insert new cart item
        $insert_stmt = $conn->prepare("INSERT INTO cart (user_id, menu_id, quantity) VALUES (?, ?, 1)");
        $insert_stmt->execute([$_SESSION['user_id'], $menu_id]);
        $_SESSION['cart_message'] = "✓ Item added to cart!";
    }
    
    header("Location: menu.php?page=$page&category=$category");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Menu | GurshaGo</title>
    <link rel="stylesheet" href="css/global.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background: #0a0a0a; color: white; font-family: 'Poppins', sans-serif; }
        
        .navbar { display: flex; justify-content: space-between; align-items: center; padding: 20px 5%; background: rgba(0,0,0,0.95); border-bottom: 1px solid #333; flex-wrap: wrap; }
        .logo { font-size: 28px; font-weight: 700; color: #FFD700; }
        .nav-links { display: flex; gap: 25px; flex-wrap: wrap; }
        .nav-links a { color: white; text-decoration: none; }
        .nav-links a:hover, .nav-links a.active { color: #FFD700; }
        
        .menu-container { padding: 40px 5%; max-width: 1200px; margin: 0 auto; }
        .menu-title { text-align: center; font-size: 2.5rem; margin-bottom: 30px; }
        .highlight { color: #FFD700; }
        
        .menu-filters { display: flex; justify-content: center; gap: 15px; margin-bottom: 30px; flex-wrap: wrap; }
        .btn { padding: 10px 24px; border-radius: 30px; font-weight: 600; cursor: pointer; border: none; transition: all 0.3s; text-decoration: none; display: inline-block; }
        .btn-primary { background: #FFD700; color: black; }
        .btn-primary:hover { background: #e6c200; transform: translateY(-2px); }
        .btn-outline { background: transparent; color: #FFD700; border: 2px solid #FFD700; }
        .btn-outline:hover { background: #FFD700; color: black; }
        
        .food-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px; margin-top: 20px; }
        @media (max-width: 992px) { .food-grid { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 768px) { .food-grid { grid-template-columns: 1fr; } }
        
        .food-card { background: #1a1a1a; border-radius: 15px; overflow: hidden; border: 1px solid #333; transition: all 0.3s; }
        .food-card:hover { transform: translateY(-10px); border-color: #FFD700; }
        .food-img { width: 100%; height: 200px; object-fit: cover; }
        .food-info { padding: 20px; }
        .food-name { font-size: 1.2rem; margin-bottom: 10px; }
        .food-desc { color: #aaa; font-size: 0.85rem; margin-bottom: 15px; }
        .food-price { font-size: 1.3rem; color: #FFD700; font-weight: bold; margin-bottom: 15px; }
        .food-actions { display: flex; gap: 10px; }
        
        .pagination-wrapper { margin-top: 40px; text-align: center; }
        .pagination-container { display: flex; justify-content: center; gap: 10px; flex-wrap: wrap; align-items: center; }
        .pagination-btn { padding: 8px 20px; border-radius: 25px; background: #1a1a1a; color: white; border: 1px solid #FFD700; text-decoration: none; }
        .pagination-btn:hover { background: #FFD700; color: black; }
        .pagination-btn.disabled { opacity: 0.5; pointer-events: none; }
        .page-number { padding: 8px 15px; border-radius: 25px; background: #1a1a1a; color: white; text-decoration: none; border: 1px solid #333; }
        .page-number.active, .page-number:hover { background: #FFD700; color: black; border-color: #FFD700; }
        
        .cart-message { position: fixed; top: 20px; right: 20px; background: #2ed573; color: black; padding: 12px 20px; border-radius: 10px; z-index: 1000; animation: slideIn 0.3s, fadeOut 3s 2s forwards; }
        @keyframes slideIn { from { transform: translateX(100%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
        @keyframes fadeOut { to { opacity: 0; visibility: hidden; } }
        
        .items-info { text-align: center; color: #aaa; margin-bottom: 20px; }
        
        footer { text-align: center; padding: 20px; background: #1a1a1a; margin-top: 50px; color: #aaa; }
    </style>
</head>
<body>

    <nav class="navbar">
        <div class="logo">🍽️ GurshaGo</div>
        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="menu.php" class="active">Menu</a>
            <a href="cart.php">Cart <?php 
                if(isLoggedIn()) {
                    $count_stmt = $conn->prepare("SELECT SUM(quantity) as total FROM cart WHERE user_id = ?");
                    $count_stmt->execute([$_SESSION['user_id']]);
                    $count = $count_stmt->fetch()['total'] ?? 0;
                    if($count > 0) echo '(' . $count . ')';
                }
            ?></a>
            <?php if(isLoggedIn()): ?>
                <a href="wallet.php">💰 Wallet</a>
                <a href="logout.php">Logout (<?php echo $_SESSION['user_name']; ?>)</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="register.php">Register</a>
            <?php endif; ?>
        </div>
    </nav>

    <div class="menu-container">
        <h2 class="menu-title">Our <span class="highlight">Menu</span></h2>
        
        <?php if(isset($_SESSION['cart_message'])): ?>
            <div class="cart-message"><?php echo $_SESSION['cart_message']; unset($_SESSION['cart_message']); ?></div>
        <?php endif; ?>
        
        <!-- Filter Buttons -->
        <div class="menu-filters">
            <a href="?page=1&category=all" class="btn <?php echo $category == 'all' ? 'btn-primary' : 'btn-outline'; ?>">All</a>
            <a href="?page=1&category=traditional" class="btn <?php echo $category == 'traditional' ? 'btn-primary' : 'btn-outline'; ?>">Traditional</a>
            <a href="?page=1&category=fastfood" class="btn <?php echo $category == 'fastfood' ? 'btn-primary' : 'btn-outline'; ?>">Fast Food</a>
            <a href="?page=1&category=drinks" class="btn <?php echo $category == 'drinks' ? 'btn-primary' : 'btn-outline'; ?>">Drinks</a>
        </div>
        
        <!-- Items Info -->
        <div class="items-info">
            Showing <?php echo count($menu_items); ?> of <?php echo $total_items; ?> items 
            <?php if($category != 'all'): ?>
                in <span class="highlight"><?php echo ucfirst($category); ?></span> category
            <?php endif; ?>
            | Page <?php echo $page; ?> of <?php echo max(1, $total_pages); ?>
        </div>
        
        <!-- Food Grid -->
        <div class="food-grid">
            <?php if(count($menu_items) > 0): ?>
                <?php foreach($menu_items as $item): ?>
                    <div class="food-card">
                        <img src="<?php echo $item['img']; ?>" class="food-img" onerror="this.src='https://via.placeholder.com/300?text=Food'">
                        <div class="food-info">
                            <h3 class="food-name"><?php echo htmlspecialchars($item['name']); ?></h3>
                            <p class="food-desc"><?php echo substr(htmlspecialchars($item['description']), 0, 80); ?>...</p>
                            <div class="food-price"><?php echo number_format($item['price'], 2); ?> ETB</div>
                            <div class="food-actions">
                                <a href="?add_to_cart=<?php echo $item['id']; ?>&page=<?php echo $page; ?>&category=<?php echo $category; ?>" class="btn btn-primary">Add to Cart</a>
                                <a href="checkout.php?order_now=<?php echo $item['id']; ?>" class="btn btn-outline">Order Now</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div style="text-align: center; grid-column: 1/-1; padding: 50px;">
                    <p>No items found in this category.</p>
                    <a href="?category=all&page=1" class="btn btn-primary">View All Items</a>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- Pagination -->
        <?php if($total_pages > 1): ?>
            <div class="pagination-wrapper">
                <div class="pagination-container">
                    <?php if($page > 1): ?>
                        <a href="?page=<?php echo $page-1; ?>&category=<?php echo $category; ?>" class="pagination-btn">⬅ Previous</a>
                    <?php else: ?>
                        <span class="pagination-btn disabled">⬅ Previous</span>
                    <?php endif; ?>
                    
                    <?php 
                    $start_page = max(1, $page - 2);
                    $end_page = min($total_pages, $page + 2);
                    
                    if($start_page > 1) {
                        echo '<a href="?page=1&category='.$category.'" class="page-number">1</a>';
                        if($start_page > 2) echo '<span style="color:#aaa;">...</span>';
                    }
                    
                    for($i = $start_page; $i <= $end_page; $i++): 
                    ?>
                        <a href="?page=<?php echo $i; ?>&category=<?php echo $category; ?>" class="page-number <?php echo $i == $page ? 'active' : ''; ?>">
                            <?php echo $i; ?>
                        </a>
                    <?php endfor; 
                    
                    if($end_page < $total_pages) {
                        if($end_page < $total_pages - 1) echo '<span style="color:#aaa;">...</span>';
                        echo '<a href="?page='.$total_pages.'&category='.$category.'" class="page-number">'.$total_pages.'</a>';
                    }
                    ?>
                    
                    <?php if($page < $total_pages): ?>
                        <a href="?page=<?php echo $page+1; ?>&category=<?php echo $category; ?>" class="pagination-btn">Next ➡</a>
                    <?php else: ?>
                        <span class="pagination-btn disabled">Next ➡</span>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <footer>
        <p>&copy; 2024 GurshaGo. All Rights Reserved.</p>
    </footer>
</body>
</html>