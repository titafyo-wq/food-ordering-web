<?php 

session_start();
require 'config.php';

if(!isset($_SESSION['admin_logged_in'])) header("Location: login.php");

$host = 'localhost'; $dbname = 'gurshago'; $username = 'root'; $password = '';
$conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);

// Delete user
if(isset($_GET['delete'])) {
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ? AND role != 'admin'");
    $stmt->execute([$_GET['delete']]);
    $success = "User deleted!";
}

$users = $conn->query("SELECT * FROM users ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head><title>Manage Users</title>
<link rel="stylesheet" href="../css/style.css">
<link rel="stylesheet" href="../css/admin.css">
</head>
<body>
    <div class="admin-container">
        <div class="admin-sidebar">
            <h2>🍽️ GurshaGo Admin</h2>
            <a href="index.php">📊 Dashboard</a>
            <a href="manage_orders.php">📦 Manage Orders</a>
            <a href="manage_food.php">🍔 Manage Food</a>
            <a href="manage_events.php">🎉 Manage Events</a>
            <a href="manage_users.php" class="active">👥 Manage Users</a>
            <a href="manage_messages.php">💬 Messages</a>
            <a href="logout.php">🚪 Logout</a>
        </div>
        <div class="admin-content">
            <h2>Manage Users</h2>
            <?php if(isset($success)) echo "<div class='success-msg'>$success</div>"; ?>
            
            <table class="admin-table">
                <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Wallet Balance</th><th>Joined Date</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php foreach($users as $user): ?>
                    <tr>
                        <td><?php echo $user['id']; ?></td>
                        <td><?php echo $user['name']; ?></td>
                        <td><?php echo $user['email']; ?></td>
                        <td><span class="badge <?php echo $user['role']=='admin'?'badge-admin':'badge-user'; ?>"><?php echo $user['role']; ?></span></td>
                        <td><?php echo number_format($user['wallet_balance'], 2); ?> ETB</td>
                        <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                        <td>
                            <?php if($user['role'] != 'admin'): ?>
                                <a href="?delete=<?php echo $user['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete user?')">Delete</a>
                            <?php else: ?>
                                <span class="text-muted">Admin</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>