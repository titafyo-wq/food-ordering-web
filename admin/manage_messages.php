<?php 

session_start();
require 'config.php';

if(!isset($_SESSION['admin_logged_in'])) header("Location: login.php");

$host = 'localhost'; $dbname = 'gurshago'; $username = 'root'; $password = '';
$conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);

// Mark as read
if(isset($_GET['read'])) {
    $stmt = $conn->prepare("UPDATE contact_messages SET is_read = 1 WHERE id = ?");
    $stmt->execute([$_GET['read']]);
}

// Delete message
if(isset($_GET['delete'])) {
    $stmt = $conn->prepare("DELETE FROM contact_messages WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    $success = "Message deleted!";
}

$messages = $conn->query("SELECT * FROM contact_messages ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head><title>Manage Messages</title><link rel="stylesheet" href="../css/style.css"><link rel="stylesheet" href="../css/admin.css"></head>
<body>
    <div class="admin-container">
        <div class="admin-sidebar">
            <h2>🍽️ GurshaGo Admin</h2>
            <a href="index.php">📊 Dashboard</a>
            <a href="manage_orders.php">📦 Manage Orders</a>
            <a href="manage_food.php">🍔 Manage Food</a>
            <a href="manage_events.php">🎉 Manage Events</a>
            <a href="manage_users.php">👥 Manage Users</a>
            <a href="manage_messages.php" class="active">💬 Messages</a>
            <a href="logout.php">🚪 Logout</a>
        </div>
        <div class="admin-content">
            <h2>Contact Messages</h2>
            <?php if(isset($success)) echo "<div class='success-msg'>$success</div>"; ?>
            
            <table class="admin-table">
                <thead><tr><th>ID</th><th>From</th><th>Subject</th><th>Message</th><th>Date</th><th>Status</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php foreach($messages as $msg): ?>
                    <tr <?php if(!$msg['is_read']) echo 'style="background:rgba(255,215,0,0.1);"'; ?>>
                        <td><?php echo $msg['id']; ?></td>
                        <td><?php echo $msg['name']; ?><br><small><?php echo $msg['email']; ?></small></td>
                        <td><?php echo $msg['subject']; ?></td>
                        <td style="max-width:300px;"><?php echo substr($msg['message'], 0, 100); ?>...</td>
                        <td><?php echo date('M d, H:i', strtotime($msg['created_at'])); ?></td>
                        <td><?php echo $msg['is_read'] ? 'Read' : '<span class="highlight">Unread</span>'; ?></td>
                        <td>
                            <?php if(!$msg['is_read']): ?>
                                <a href="?read=<?php echo $msg['id']; ?>" class="btn btn-primary btn-sm">Mark Read</a>
                            <?php endif; ?>
                            <a href="?delete=<?php echo $msg['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete message?')">Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>