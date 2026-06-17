<?php 
session_start();
require 'config.php';

if(!isset($_SESSION['admin_logged_in'])) header("Location: login.php");

$host = 'localhost'; $dbname = 'gurshago'; $username = 'root'; $password = '';
$conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);

// Update event booking status
if(isset($_POST['update_status'])) {
    $stmt = $conn->prepare("UPDATE event_bookings SET status = ? WHERE id = ?");
    $stmt->execute([$_POST['status'], $_POST['booking_id']]);
    $success = "Booking status updated!";
}

// Delete event booking
if(isset($_GET['delete'])) {
    $stmt = $conn->prepare("DELETE FROM event_bookings WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    $success = "Booking deleted!";
}

$bookings = $conn->query("SELECT * FROM event_bookings ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head><title>Manage Events</title>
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
            <a href="manage_events.php" class="active">🎉 Manage Events</a>
            <a href="manage_users.php">👥 Manage Users</a>
            <a href="manage_messages.php">💬 Messages</a>
            <a href="logout.php">🚪 Logout</a>
        </div>
        <div class="admin-content">
            <h2>Manage Event Bookings</h2>
            <?php if(isset($success)) echo "<div class='success-msg'>$success</div>"; ?>
            
            <table class="admin-table">
                <thead>
                    <tr><th>Booking ID</th><th>Customer</th><th>Event Type</th><th>Guests</th><th>Package</th><th>Price</th><th>Event Date</th><th>Status</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    <?php foreach($bookings as $booking): ?>
                    <tr>
                        <td><?php echo $booking['id']; ?></td>
                        <td><?php echo $booking['customer_name']; ?><br><small><?php echo $booking['phone']; ?></small></td>
                        <td><?php echo $booking['event_type']; ?></td>
                        <td><?php echo $booking['guests']; ?></td>
                        <td><?php echo substr($booking['package_name'], 0, 30); ?>...</td>
                        <td><?php echo $booking['package_price']; ?> ETB</td>
                        <td><?php echo date('M d, Y', strtotime($booking['event_datetime'])); ?></td>
                        <td>
                            <form method="POST" style="display:flex; gap:5px;">
                                <input type="hidden" name="booking_id" value="<?php echo $booking['id']; ?>">
                                <select name="status" class="status-select">
                                    <option <?php echo $booking['status']=='Pending'?'selected':''; ?>>Pending</option>
                                    <option <?php echo $booking['status']=='Confirmed'?'selected':''; ?>>Confirmed</option>
                                    <option <?php echo $booking['status']=='Completed'?'selected':''; ?>>Completed</option>
                                    <option <?php echo $booking['status']=='Cancelled'?'selected':''; ?>>Cancelled</option>
                                </select>
                                <button type="submit" name="update_status" class="btn btn-primary btn-sm">Update</button>
                            </form>
                        </td>
                        <td><a href="?delete=<?php echo $booking['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete booking?')">Delete</a></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>