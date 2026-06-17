<?php 
require 'config.php'; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Test | GurshaGo</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #0a0a0a;
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }
        .test-container {
            background: #1a1a1a;
            padding: 30px;
            border-radius: 15px;
            max-width: 600px;
            width: 100%;
            border: 1px solid #333;
        }
        h1 {
            color: #FFD700;
            text-align: center;
        }
        .success {
            background: rgba(46, 213, 115, 0.2);
            border-left: 4px solid #2ed573;
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
        }
        .error {
            background: rgba(255, 71, 87, 0.2);
            border-left: 4px solid #ff4757;
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #333;
        }
        th {
            color: #FFD700;
        }
        .status-icon {
            font-size: 2rem;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="test-container">
        <h1>🔌 Database Connection Test</h1>
        
        <?php
        // Test 1: Check if connection exists
        if(isset($conn)) {
            echo '<div class="success">';
            echo '✅ <strong>Connection Successful!</strong> Database is connected.';
            echo '</div>';
        } else {
            echo '<div class="error">';
            echo '❌ <strong>Connection Failed!</strong> Database is NOT connected.';
            echo '</div>';
            exit;
        }
        
        // Test 2: Check if users table exists and has data
        try {
            $stmt = $conn->query("SELECT COUNT(*) as count FROM users");
            $userCount = $stmt->fetch()['count'];
            echo '<div class="success">';
            echo "✅ <strong>Users Table Found!</strong> ($userCount users in database)";
            echo '</div>';
        } catch(PDOException $e) {
            echo '<div class="error">';
            echo '❌ <strong>Users Table Missing!</strong> Please import the SQL file.';
            echo '</div>';
        }
        
        // Test 3: Check if menu table exists
        try {
            $stmt = $conn->query("SELECT COUNT(*) as count FROM menu");
            $menuCount = $stmt->fetch()['count'];
            echo '<div class="success">';
            echo "✅ <strong>Menu Table Found!</strong> ($menuCount food items in database)";
            echo '</div>';
        } catch(PDOException $e) {
            echo '<div class="error">';
            echo '❌ <strong>Menu Table Missing!</strong> Please import the SQL file.';
            echo '</div>';
        }
        
        // Test 4: Show users from database
        try {
            $stmt = $conn->query("SELECT id, name, email, role, wallet_balance FROM users LIMIT 5");
            $users = $stmt->fetchAll();
            
            if(count($users) > 0) {
                echo '<h3>📋 Users in Database:</h3>';
                echo '<table>';
                echo '<tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Wallet</th></tr>';
                foreach($users as $user) {
                    echo '<tr>';
                    echo '<td>' . $user['id'] . '</td>';
                    echo '<td>' . $user['name'] . '</td>';
                    echo '<td>' . $user['email'] . '</td>';
                    echo '<td>' . $user['role'] . '</td>';
                    echo '<td>' . number_format($user['wallet_balance'], 2) . ' ETB</td>';
                    echo '</tr>';
                }
                echo '</table>';
            }
        } catch(PDOException $e) {
            echo '<div class="error">Could not fetch users: ' . $e->getMessage() . '</div>';
        }
        
        // Test 5: Show menu items
        try {
            $stmt = $conn->query("SELECT id, name, category, price FROM menu LIMIT 5");
            $menu = $stmt->fetchAll();
            
            if(count($menu) > 0) {
                echo '<h3>🍔 Menu Items in Database:</h3>';
                echo '<table>';
                echo '<tr><th>ID</th><th>Name</th><th>Category</th><th>Price</th></tr>';
                foreach($menu as $item) {
                    echo '<tr>';
                    echo '<td>' . $item['id'] . '</td>';
                    echo '<td>' . $item['name'] . '</td>';
                    echo '<td>' . $item['category'] . '</td>';
                    echo '<td>' . number_format($item['price'], 2) . ' ETB</td>';
                    echo '</tr>';
                }
                echo '</table>';
            }
        } catch(PDOException $e) {
            echo '<div class="error">Could not fetch menu: ' . $e->getMessage() . '</div>';
        }
        ?>
        
        <div class="status-icon">
            <?php if(isset($conn)): ?>
                🎉 Database is READY! You can now use the website.
            <?php endif; ?>
        </div>
        
        <p style="text-align: center; margin-top: 20px; color: #888;">
            <a href="index.php" style="color: #FFD700;">Go to Homepage →</a>
        </p>
    </div>
</body>
</html>