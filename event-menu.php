<?php 
require 'config.php';

// Pagination settings
$items_per_page = 3; // ONLY 3 packages per page!
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$category = isset($_GET['category']) ? $_GET['category'] : 'all';
$offset = ($page - 1) * $items_per_page;

// Fetch event packages from database
$packages = [];

try {
    if($category == 'all') {
        // Count total packages
        $count_stmt = $conn->prepare("SELECT COUNT(*) as total FROM event_packages WHERE is_active = 1");
        $count_stmt->execute();
        $total_items = $count_stmt->fetch()['total'];
        
        // Get packages for current page
        $stmt = $conn->prepare("SELECT * FROM event_packages WHERE is_active = 1 LIMIT :limit OFFSET :offset");
        $stmt->bindParam(':limit', $items_per_page, PDO::PARAM_INT);
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        $packages = $stmt->fetchAll();
    } else {
        // Count packages in category
        $count_stmt = $conn->prepare("SELECT COUNT(*) as total FROM event_packages WHERE category = :category AND is_active = 1");
        $count_stmt->bindParam(':category', $category);
        $count_stmt->execute();
        $total_items = $count_stmt->fetch()['total'];
        
        // Get packages for current page in category
        $stmt = $conn->prepare("SELECT * FROM event_packages WHERE category = :category AND is_active = 1 LIMIT :limit OFFSET :offset");
        $stmt->bindParam(':category', $category);
        $stmt->bindParam(':limit', $items_per_page, PDO::PARAM_INT);
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        $packages = $stmt->fetchAll();
    }
} catch(PDOException $e) {
    // If table doesn't exist yet, use default array
    $packages = [];
    $total_items = 0;
}

$total_pages = ceil($total_items / $items_per_page);

// If no packages in database, use default packages array
if(empty($packages) && $total_items == 0) {
    $default_packages = [
        ['id' => 1, 'name' => 'Doro Wat Wedding Special', 'category' => 'wedding', 'price' => 25000, 'description' => 'Large traditional Doro Wat buffet with injera and eggs. Serves 50-100 people.', 'img' => 'https://i.pinimg.com/736x/85/a9/40/85a940b092860c38aa49b86b230c5291.jpg'],
        ['id' => 2, 'name' => 'Kitfo Deluxe', 'category' => 'wedding', 'price' => 30000, 'description' => 'Premium kitfo served with ayib and kocho. Serves 50-80 people.', 'img' => 'https://i.pinimg.com/736x/19/cb/96/19cb9651cab7b10f0f2b39f8ebf60cd6.jpg'],
        ['id' => 3, 'name' => 'Birthday Burger Combo', 'category' => 'birthday', 'price' => 8000, 'description' => 'Mini burgers with fries and sauces. Perfect for kids parties!', 'img' => 'https://i.pinimg.com/736x/e0/86/30/e086303037272642c6a6fe7c89399d9b.jpg'],
        ['id' => 4, 'name' => 'Pizza Party Pack', 'category' => 'birthday', 'price' => 12000, 'description' => 'Large pizza varieties for birthday celebrations. Serves 20-30 people.', 'img' => 'https://i.pinimg.com/736x/cf/83/f4/cf83f4a7a1bc306cdf6fc59951a68091.jpg'],
        ['id' => 5, 'name' => 'Corporate Lunch Buffet', 'category' => 'corporate', 'price' => 18000, 'description' => 'Professional buffet with fasting and non-fasting meals. Serves 30-50 people.', 'img' => 'https://i.pinimg.com/736x/2b/fd/0f/2bfd0fde097fc49560612e575f85b124.jpg'],
        ['id' => 6, 'name' => 'Coffee Break Snacks', 'category' => 'corporate', 'price' => 6000, 'description' => 'Pastries, cookies, and Ethiopian coffee. Serves 20-30 people.', 'img' => 'https://i.pinimg.com/736x/1c/99/86/1c9986ba476bb48f984249b1dcd64c55.jpg'],
        ['id' => 7, 'name' => 'Roasted Lamb Feast', 'category' => 'wedding', 'price' => 45000, 'description' => 'Whole roasted lamb with traditional spices. Serves 100-150 people.', 'img' => 'https://i.pinimg.com/1200x/b2/67/2b/b2672bece65d03d55af239d646c950f6.jpg'],
        ['id' => 8, 'name' => 'Tibs Wedding Plate', 'category' => 'wedding', 'price' => 28000, 'description' => 'Hot sizzling tibs with vegetables. Serves 50-70 people.', 'img' => 'https://i.pinimg.com/736x/59/82/12/5982128aaf96418ab0ca0af16b3a09b9.jpg'],
        ['id' => 9, 'name' => 'Wedding Cake Deluxe', 'category' => 'wedding', 'price' => 35000, 'description' => 'Large multi-layer vanilla and chocolate wedding cake.', 'img' => 'https://i.pinimg.com/736x/69/51/68/695168a6642696d894f5e95264b2b51d.jpg'],
        ['id' => 10, 'name' => 'Executive Tibs Meal', 'category' => 'corporate', 'price' => 15000, 'description' => 'Premium beef tibs served hot. Serves 20-30 people.', 'img' => 'https://i.pinimg.com/736x/78/61/a6/7861a6745591e7815e8a83ffdb3ab352.jpg'],
    ];
    
    // Filter default packages by category
    if($category != 'all') {
        $filtered = array_filter($default_packages, function($pkg) use ($category) {
            return $pkg['category'] == $category;
        });
        $packages = array_slice($filtered, $offset, $items_per_page);
        $total_items = count($filtered);
    } else {
        $packages = array_slice($default_packages, $offset, $items_per_page);
        $total_items = count($default_packages);
    }
    $total_pages = ceil($total_items / $items_per_page);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Packages | GurshaGo</title>
    <link rel="stylesheet" href="css/global.css">
    <link rel="stylesheet" href="css/event-menu.css">
    <style>
        /* Pagination Container */
        .pagination-wrapper {
            margin-top: 50px;
            margin-bottom: 30px;
        }
        
        .pagination-container {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }
        
        .pagination-btn {
            padding: 12px 30px;
            font-size: 1rem;
            font-weight: 600;
            border-radius: 50px;
            cursor: pointer;
            transition: all 0.3s;
            background: var(--card-bg);
            color: var(--text-light);
            border: 2px solid var(--primary-color);
            text-decoration: none;
            display: inline-block;
        }
        
        .pagination-btn:hover:not(.disabled) {
            background: var(--primary-color);
            color: black;
            transform: translateY(-3px);
        }
        
        .pagination-btn.disabled {
            opacity: 0.4;
            cursor: not-allowed;
            pointer-events: none;
        }
        
        .page-number {
            padding: 10px 16px;
            border-radius: 50px;
            background: var(--card-bg);
            color: var(--text-light);
            text-decoration: none;
            border: 1px solid #333;
            transition: all 0.3s;
        }
        
        .page-number:hover, .page-number.active {
            background: var(--primary-color);
            color: black;
            border-color: var(--primary-color);
        }
        
        .page-info {
            font-size: 1rem;
            font-weight: 600;
            color: var(--primary-color);
            background: var(--card-bg);
            padding: 10px 25px;
            border-radius: 50px;
            border: 1px solid #333;
        }
        
        .items-info {
            text-align: center;
            color: var(--text-muted);
            font-size: 0.85rem;
            margin: 20px 0;
            padding: 10px;
            background: var(--card-bg);
            border-radius: 10px;
            display: inline-block;
            width: auto;
        }
        
        .items-info-wrapper {
            text-align: center;
            margin-bottom: 20px;
        }
        
        /* Package Grid - Exactly 3 items per row */
        .package-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
            margin-top: 20px;
        }
        
        @media (max-width: 992px) {
            .package-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        
        @media (max-width: 768px) {
            .package-grid {
                grid-template-columns: 1fr;
            }
        }
        
        /* Package Card Styling */
        .package-card {
            background-color: var(--card-bg);
            border-radius: 20px;
            overflow: hidden;
            border: 1px solid #333;
            transition: all 0.4s ease;
        }
        
        .package-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 30px rgba(255, 215, 0, 0.15);
            border-color: var(--primary-color);
        }
        
        .package-img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        
        .package-card:hover .package-img {
            transform: scale(1.05);
        }
        
        .package-info {
            padding: 25px;
        }
        
        .package-category {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 600;
            margin-bottom: 12px;
        }
        
        .category-wedding {
            background: rgba(255, 71, 87, 0.2);
            color: #ff4757;
        }
        
        .category-birthday {
            background: rgba(46, 213, 115, 0.2);
            color: #2ed573;
        }
        
        .category-corporate {
            background: rgba(13, 110, 253, 0.2);
            color: #0d6efd;
        }
        
        .package-name {
            font-size: 1.3rem;
            margin-bottom: 10px;
            color: var(--text-light);
        }
        
        .package-desc {
            color: var(--text-muted);
            font-size: 0.85rem;
            line-height: 1.5;
            margin-bottom: 15px;
        }
        
        .package-price {
            font-size: 1.4rem;
            color: var(--primary-color);
            font-weight: bold;
            margin-bottom: 20px;
        }
        
        .package-price small {
            font-size: 0.7rem;
            color: var(--text-muted);
        }
        
        .select-btn {
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            background: transparent;
            border: 2px solid var(--primary-color);
            color: var(--primary-color);
            text-align: center;
            text-decoration: none;
            display: inline-block;
        }
        
        .select-btn:hover {
            background: var(--primary-color);
            color: black;
        }
        
        /* Filter Buttons */
        .filter-active {
            background: var(--primary-color);
            color: black;
        }
        
        /* No items message */
        .no-items {
            text-align: center;
            padding: 60px;
            background: var(--card-bg);
            border-radius: 15px;
            grid-column: 1/-1;
        }
        
        .no-items .icon {
            font-size: 4rem;
            margin-bottom: 15px;
        }
        
        /* Category title */
        .category-title {
            text-align: center;
            margin: 20px 0;
            padding: 10px;
            background: rgba(255, 215, 0, 0.1);
            border-radius: 10px;
        }
        
        .category-title span {
            color: var(--primary-color);
            font-weight: bold;
        }
        
        .event-header h2 {
            font-size: 2.5rem;
        }
        
        @media (max-width: 768px) {
            .event-header h2 {
                font-size: 1.8rem;
            }
            .pagination-container {
                gap: 10px;
            }
            .pagination-btn {
                padding: 8px 20px;
                font-size: 0.85rem;
            }
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <div class="logo">🍽️ GurshaGo</div>
        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="menu.php">Menu</a>
            <a href="event-menu.php" class="active">Events</a>
            <a href="cart.php">🛒 Cart <?php if(getCartCount() > 0) echo '<span class="cart-count">'.getCartCount().'</span>'; ?></a>
            <?php if(isLoggedIn()): ?>
                <a href="wallet.php">💰 Wallet</a>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="register.php">Register</a>
            <?php endif; ?>
        </div>
    </nav>

    <div class="event-menu-container">
        <div class="event-header">
            <h2>Catering <span class="highlight">Packages</span></h2>
            <p>Select the perfect catering package for your special occasion. We handle everything!</p>
        </div>

        <!-- Category Filter Buttons -->
        <div class="menu-filters">
            <a href="?page=1&category=all" class="btn <?php echo $category == 'all' ? 'btn-primary' : 'btn-outline'; ?>">🍽️ All Packages</a>
            <a href="?page=1&category=wedding" class="btn <?php echo $category == 'wedding' ? 'btn-primary' : 'btn-outline'; ?>">💍 Wedding</a>
            <a href="?page=1&category=birthday" class="btn <?php echo $category == 'birthday' ? 'btn-primary' : 'btn-outline'; ?>">🎂 Birthday</a>
            <a href="?page=1&category=corporate" class="btn <?php echo $category == 'corporate' ? 'btn-primary' : 'btn-outline'; ?>">🏢 Corporate</a>
        </div>

        <!-- Category Display -->
        <div class="category-title">
            Showing: <span><?php 
                if($category == 'all') echo 'All Packages';
                elseif($category == 'wedding') echo '💍 Wedding Packages';
                elseif($category == 'birthday') echo '🎂 Birthday Packages';
                elseif($category == 'corporate') echo '🏢 Corporate Packages';
            ?></span>
        </div>

        <!-- Items Count Info -->
        <div class="items-info-wrapper">
            <div class="items-info">
                📦 Showing <?php echo count($packages); ?> of <?php echo $total_items; ?> packages 
                | Page <?php echo $page; ?> of <?php echo max(1, $total_pages); ?>
            </div>
        </div>

        <!-- Packages Grid - ONLY 3 PACKAGES PER PAGE -->
        <div class="package-grid" id="package-grid">
            <?php if(count($packages) > 0): ?>
                <?php foreach($packages as $pkg): ?>
                    <div class="package-card">
                        <img src="<?php echo $pkg['img']; ?>" alt="<?php echo $pkg['name']; ?>" class="package-img" onerror="this.src='https://via.placeholder.com/300x200?text=Package'">
                        <div class="package-info">
                            <span class="package-category category-<?php echo $pkg['category']; ?>">
                                <?php 
                                    if($pkg['category'] == 'wedding') echo '💍 Wedding';
                                    elseif($pkg['category'] == 'birthday') echo '🎂 Birthday';
                                    elseif($pkg['category'] == 'corporate') echo '🏢 Corporate';
                                ?>
                            </span>
                            <h3 class="package-name"><?php echo htmlspecialchars($pkg['name']); ?></h3>
                            <p class="package-desc"><?php echo substr(htmlspecialchars($pkg['description']), 0, 100); ?>...</p>
                            <div class="package-price"><?php echo number_format($pkg['price'], 2); ?> ETB</div>
                            <a href="event-order.php?package=<?php echo urlencode(json_encode($pkg)); ?>" class="select-btn">Select Package →</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="no-items">
                    <div class="icon">🎉</div>
                    <h3>No packages found</h3>
                    <p>No catering packages available in this category.</p>
                    <a href="?category=all&page=1" class="btn btn-primary">View All Packages</a>
                </div>
            <?php endif; ?>
        </div>

        <!-- PAGINATION - NEXT/PREVIOUS BUTTONS (NO SCROLLING!) -->
        <?php if($total_pages > 1): ?>
            <div class="pagination-wrapper">
                <div class="pagination-container">
                    <!-- Previous Button -->
                    <?php if($page > 1): ?>
                        <a href="?page=<?php echo $page - 1; ?>&category=<?php echo $category; ?>" class="pagination-btn">
                            ⬅ Previous
                        </a>
                    <?php else: ?>
                        <span class="pagination-btn disabled">⬅ Previous</span>
                    <?php endif; ?>
                    
                    <!-- Page Numbers -->
                    <div style="display: flex; gap: 8px; flex-wrap: wrap; justify-content: center;">
                        <?php 
                        $start_page = max(1, $page - 2);
                        $end_page = min($total_pages, $page + 2);
                        
                        if($start_page > 1) {
                            echo '<a href="?page=1&category='.$category.'" class="page-number">1</a>';
                            if($start_page > 2) echo '<span class="page-number disabled" style="opacity:0.5;">...</span>';
                        }
                        
                        for($i = $start_page; $i <= $end_page; $i++): 
                        ?>
                            <a href="?page=<?php echo $i; ?>&category=<?php echo $category; ?>" class="page-number <?php echo $i == $page ? 'active' : ''; ?>">
                                <?php echo $i; ?>
                            </a>
                        <?php endfor; 
                        
                        if($end_page < $total_pages) {
                            if($end_page < $total_pages - 1) echo '<span class="page-number disabled" style="opacity:0.5;">...</span>';
                            echo '<a href="?page='.$total_pages.'&category='.$category.'" class="page-number">'.$total_pages.'</a>';
                        }
                        ?>
                    </div>
                    
                    <!-- Next Button -->
                    <?php if($page < $total_pages): ?>
                        <a href="?page=<?php echo $page + 1; ?>&category=<?php echo $category; ?>" class="pagination-btn">
                            Next ➡
                        </a>
                    <?php else: ?>
                        <span class="pagination-btn disabled">Next ➡</span>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Pagination Info Text -->
            <div style="text-align: center; margin-top: 15px; color: var(--text-muted); font-size: 0.8rem;">
                Click <strong>Next</strong> to see more packages | Page <?php echo $page; ?> of <?php echo $total_pages; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Why Choose Us Section -->
    <div style="background: var(--card-bg); padding: 50px 5%; margin-top: 30px;">
        <div style="max-width: 1200px; margin: 0 auto;">
            <h2 style="text-align: center; margin-bottom: 40px;">Why Choose Our <span class="highlight">Catering Service</span>?</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 30px;">
                <div style="text-align: center;">
                    <div style="font-size: 2.5rem;">👨‍🍳</div>
                    <h3>Expert Chefs</h3>
                    <p style="color: var(--text-muted);">Traditional recipes by experienced chefs</p>
                </div>
                <div style="text-align: center;">
                    <div style="font-size: 2.5rem;">🚚</div>
                    <h3>Free Setup</h3>
                    <p style="color: var(--text-muted);">We deliver and set up everything</p>
                </div>
                <div style="text-align: center;">
                    <div style="font-size: 2.5rem;">✨</div>
                    <h3>Fresh Ingredients</h3>
                    <p style="color: var(--text-muted);">Only finest and freshest ingredients</p>
                </div>
                <div style="text-align: center;">
                    <div style="font-size: 2.5rem;">💯</div>
                    <h3>Satisfaction</h3>
                    <p style="color: var(--text-muted);">100% satisfaction guaranteed</p>
                </div>
            </div>
        </div>
    </div>

    <footer>
        <p>&copy; 2024 GurshaGo. All Rights Reserved.</p>
    </footer>

</body>
</html>