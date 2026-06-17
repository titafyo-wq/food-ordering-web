<?php session_start();
if(!isset($_SESSION['admin_logged_in'])) header("Location: login.php");

$host = 'localhost'; $dbname = 'gurshago'; $username = 'root'; $password = '';
$conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);

// Update order status
if(isset($_POST['update_status'])) {
    $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->execute([$_POST['status'], $_POST['order_id']]);
}

// Get stats
$totalOrders = $conn->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$totalRevenue = $conn->query("SELECT SUM(total) FROM orders WHERE status='Delivered'")->fetchColumn();
$pendingOrders = $conn->query("SELECT COUNT(*) FROM orders WHERE status='Pending'")->fetchColumn();

// Get orders
$orders = $conn->query("SELECT * FROM orders ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head><title>Admin Dashboard</title><link rel="stylesheet" href="../css/style.css"><link rel="stylesheet" href="../css/admin.css"></head>
<body>
    <div class="admin-container">
        <div class="admin-sidebar">
            <h2>GurshaGo Admin</h2>
            <a href="index.php" class="active">📊 Dashboard</a>
            <a href="logout.php">🚪 Logout</a>
        </div>
        <div class="admin-content">
            <h2>Admin Dashboard</h2>
            <div class="stats-grid">
                <div class="stat-card"><h3>Total Orders</h3><p><?php echo $totalOrders; ?></p></div>
                <div class="stat-card"><h3>Total Revenue</h3><p><?php echo number_format($totalRevenue, 2); ?> ETB</p></div>
                <div class="stat-card"><h3>Pending Orders</h3><p><?php echo $pendingOrders; ?></p></div>
            </div>
            
            <h3 style="margin:30px 0 20px;">All Orders</h3>
            <table class="admin-table">
                <thead><tr><th>Order ID</th><th>Customer</th><th>Total</th><th>Status</th><th>Action</th></tr></thead>
                <tbody>
                    <?php foreach($orders as $order): ?>
                    <tr>
                        <td><?php echo $order['id']; ?></td>
                        <td><?php echo $order['customer_name']; ?></td>
                        <td><?php echo $order['total']; ?> ETB</td>
                        <td>
                            <form method="POST" style="display:flex; gap:10px;">
                                <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                <select name="status" class="status-select">
                                    <option <?php echo $order['status']=='Pending'?'selected':''; ?>>Pending</option>
                                    <option <?php echo $order['status']=='Delivering'?'selected':''; ?>>Delivering</option>
                                    <option <?php echo $order['status']=='Delivered'?'selected':''; ?>>Delivered</option>
                                </select>
                                <button type="submit" name="update_status" class="btn btn-primary" style="padding:5px 15px;">Update</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>