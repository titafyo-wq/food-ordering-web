<?php 

session_start();
require 'config.php';

if(!isset($_SESSION['admin_logged_in'])) header("Location: login.php");

$host = 'localhost'; $dbname = 'gurshago'; $username = 'root'; $password = '';
$conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);

if(isset($_POST['update_status'])) {
    $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->execute([$_POST['status'], $_POST['order_id']]);
    $success = "Order status updated!";
}

if(isset($_GET['delete'])) {
    $stmt = $conn->prepare("DELETE FROM orders WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    $success = "Order deleted!";
}

$orders = $conn->query("SELECT * FROM orders ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head><title>Manage Orders</title><link rel="stylesheet" href="../css/style.css"><link rel="stylesheet" href="../css/admin.css"></head>
<body>
    <div class="admin-container">
        <div class="admin-sidebar">
            <h2>🍽️ GurshaGo Admin</h2>
            <a href="index.php">📊 Dashboard</a>
            <a href="manage_orders.php" class="active">📦 Manage Orders</a>
            <a href="manage_food.php">🍔 Manage Food</a>
            <a href="manage_events.php">🎉 Manage Events</a>
            <a href="manage_users.php">👥 Manage Users</a>
            <a href="manage_messages.php">💬 Messages</a>
            <a href="logout.php">🚪 Logout</a>
        </div>
        <div class="admin-content">
            <h2>Manage Orders</h2>
            <?php if(isset($success)) echo "<div class='success-msg'>$success</div>"; ?>
            
            <table class="admin-table">
                <thead>
                    <tr><th>Order ID</th><th>Customer</th><th>Phone</th><th>Address</th><th>Items</th><th>Total</th><th>Payment</th><th>Status</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    <?php foreach($orders as $order): 
                        $items = json_decode($order['items'], true);
                        $itemsList = '';
                        foreach($items as $item) {
                            $itemsList .= $item['quantity'] . 'x ' . $item['name'] . '<br>';
                        }
                    ?>
                    <tr>
                        <td><?php echo $order['id']; ?></td>
                        <td><?php echo $order['customer_name']; ?></td>
                        <td><?php echo $order['phone']; ?></td>
                        <td style="max-width:200px;"><?php echo substr($order['address'], 0, 50); ?>...</td>
                        <td style="max-width:200px;"><?php echo $itemsList; ?></td>
                        <td><?php echo $order['total']; ?> ETB</td>
                        <td><?php echo $order['payment_method']; ?></td>
                        <td>
                            <form method="POST" style="display:flex; gap:5px;">
                                <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                <select name="status" class="status-select">
                                    <option <?php echo $order['status']=='Pending'?'selected':''; ?>>Pending</option>
                                    <option <?php echo $order['status']=='Delivering'?'selected':''; ?>>Delivering</option>
                                    <option <?php echo $order['status']=='Delivered'?'selected':''; ?>>Delivered</option>
                                </select>
                                <button type="submit" name="update_status" class="btn btn-primary btn-sm">Update</button>
                            </form>
                        </td>
                        <td><a href="?delete=<?php echo $order['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete order?')">Delete</a></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>